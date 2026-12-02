<?php
/**
 * Barang Page Controller
 * @category  Controller
 */
class BarangController extends SecureController{
	/* kolom yang boleh diisi dari form tambah / edit */
	protected $form_fields = array("KIB","Id_Kategori","Nama_Barang","Merek","Gambar_Barang","Jumlah_Aset","Nilai_Per_Aset","PPN","Id_Ruangan","Id_Kondisi","Asal_Perolehan","Tahun_Perolehan","Kode_Barang_108","Nama_Barang_108","No_Dokumen","Tgl_Dokumen","Nama_Penyedia","Asal_Anggaran","Tgl_Perolehan","Deskripsi_Barang","Tipe","Ukuran","Bahan","Warna","No_Rangka","No_Mesin","No_Polisi","No_BPKB","Keterangan","Simas");

	protected $form_rules = array(
		'KIB' => 'required',
		'Id_Kategori' => 'required',
		'Nama_Barang' => 'required',
		'Merek' => 'required',
		'Gambar_Barang' => 'required',
		'Jumlah_Aset' => 'required|numeric',
		'Nilai_Per_Aset' => 'required|numeric',
		'PPN' => 'numeric',
		'Id_Ruangan' => 'required',
		'Id_Kondisi' => 'required',
		'Asal_Perolehan' => 'required',
		'Tgl_Perolehan' => 'required|date',
		'Tahun_Perolehan' => 'required|numeric',
	);

	function __construct(){
		parent::__construct();
		$this->tablename = "barang";
	}

	/* semua kolom teks dibersihkan dengan sanitize_string */
	protected function form_sanitize(){
		$arr = array();
		foreach($this->form_fields as $f){ $arr[$f] = 'sanitize_string'; }
		return $arr;
	}

	/**
	 * Rapikan input sebelum divalidasi:
	 * - Jumlah, Harga Satuan, PPN hanya angka (titik pemisah ribuan dibuang)
	 * - KIB hanya A-F
	 * - Tahun perolehan otomatis dari tanggal perolehan bila kosong
	 */
	protected function normalize_postdata($postdata){
		foreach(array('Jumlah_Aset', 'Nilai_Per_Aset', 'PPN') as $f){
			if(array_key_exists($f, $postdata)){
				$kosong = (trim((string)$postdata[$f]) === '');
				// PPN boleh kosong (= 0); Jumlah & Harga tetap wajib diisi
				$postdata[$f] = ($kosong && $f !== 'PPN') ? '' : angka_bersih($postdata[$f]);
			}
		}
		if(array_key_exists('KIB', $postdata)){
			$kib = strtoupper(trim((string)$postdata['KIB']));
			$postdata['KIB'] = array_key_exists($kib, kib_options()) ? $kib : '';
		}
		if(!empty($postdata['Tgl_Perolehan']) && empty($postdata['Tahun_Perolehan'])){
			$postdata['Tahun_Perolehan'] = substr($postdata['Tgl_Perolehan'], 0, 4);
		}
		if(array_key_exists('Gambar_Barang', $postdata)){
			// simpan path relatif (uploads/files/...) agar tidak terikat ke localhost
			$postdata['Gambar_Barang'] = implode(',', array_map(function($s){
				$s = trim($s);
				$i = stripos($s, 'uploads/');
				return $i !== false ? substr($s, $i) : $s;
			}, explode(',', (string)$postdata['Gambar_Barang'])));
		}
		return $postdata;
	}

	/* urutan default: sesuai tanggal perolehan, paling lama di atas */
	protected function default_order($db){
		$db->orderBy("barang.Tgl_Perolehan", "ASC");
		$db->orderBy("barang.Id_Barang", "ASC");
	}

	/**
     * List page records
     * @param $fieldname (filter record by a field)
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function index($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("barang.Id_Barang",
			"barang.KIB",
			"barang.Nama_Barang",
			"barang.Merek",
			"barang.Gambar_Barang",
			"barang.Jumlah_Aset",
			"barang.Nilai_Per_Aset",
			"barang.PPN",
			"barang.Tgl_Perolehan",
			"barang.Tahun_Perolehan",
			"kategori.Kategori AS kategori_Kategori",
			"ruang.Ruangan AS ruang_Ruangan",
			"kondisi.Kondisi AS kondisi_Kondisi");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		$db->join("kategori", "barang.Id_Kategori = kategori.Id_Kategori", "INNER");
		$db->join("ruang", "barang.Id_Ruangan = ruang.Id_Ruangan", "INNER");
		$db->join("kondisi", "barang.Id_Kondisi = kondisi.Id_Kondisi", "INNER");
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search);
			$search_condition = "(
				barang.Id_Barang LIKE ? OR
				barang.Nama_Barang LIKE ? OR
				barang.Merek LIKE ? OR
				barang.Tipe LIKE ? OR
				barang.Kode_Barang_108 LIKE ? OR
				barang.Nama_Barang_108 LIKE ? OR
				barang.No_Dokumen LIKE ? OR
				barang.Nama_Penyedia LIKE ? OR
				barang.Asal_Anggaran LIKE ? OR
				barang.Tahun_Perolehan LIKE ? OR
				barang.KIB LIKE ? OR
				kategori.Kategori LIKE ? OR
				ruang.Ruangan LIKE ? OR
				kondisi.Kondisi LIKE ?
			)";
			$search_params = array_fill(0, 14, "%$text%");
			$db->where($search_condition, $search_params);
			$this->view->search_template = "barang/search.php";
		}
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : "ASC");
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$this->default_order($db);
		}
		if($fieldname){
			$db->where((strpos($fieldname, '.') === false ? "barang." . $fieldname : $fieldname), $fieldvalue); //filter by a single field name
		}
		//export (excel, pdf, word, print, csv): ambil SEMUA data hasil filter, bukan hanya satu halaman
		$export_format = strtolower((string)get_value('format'));
		if(in_array($export_format, array('print','pdf','word','excel','csv'))){
			$this->export_list($db, $tablename, $export_format, $fieldname, $fieldvalue);
		}
		$tc = $db->withTotalCount();
		$records = $db->get($tablename, $pagination, $fields);
		$records_count = count($records);
		$total_records = intval($tc->totalCount);
		$page_limit = $pagination[1];
		$total_pages = ceil($total_records / $page_limit);
		$data = new stdClass;
		$data->records = $records;
		$data->record_count = $records_count;
		$data->total_records = $total_records;
		$data->total_page = $total_pages;
		if($db->getLastError()){
			$this->set_page_error();
		}
		$page_title = $this->view->page_title = "Data Barang";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("barang/list.php", $data); //render the full page
	}

	/* satu baris data barang -> array siap export */
	protected function export_row($r){
		$tgl = function($d){
			$d = trim((string)$d);
			return ($d === '' || $d === '0000-00-00') ? '' : format_tanggal_id($d);
		};
		$qty = parse_angka($r['Jumlah_Aset']);
		$price = parse_angka($r['Nilai_Per_Aset']);
		$ppn = parse_angka(isset($r['PPN']) ? $r['PPN'] : 0);
		$kib_list = kib_options();
		return array(
			'nama' => $r['Nama_Barang'],
			'kab' => SCHOOL_KABKOTA,
			'jenis' => $r['kategori_Kategori'],
			'kib' => $r['KIB'],
			'kib_label' => isset($kib_list[$r['KIB']]) ? $kib_list[$r['KIB']] : $r['KIB'],
			'no_dok' => $r['No_Dokumen'],
			'tgl_dok' => $tgl($r['Tgl_Dokumen']),
			'penyedia' => $r['Nama_Penyedia'],
			'anggaran' => $r['Asal_Anggaran'],
			'kode_lokasi' => SCHOOL_KODE_LOKASI,
			'nama_lokasi' => SCHOOL_NAMA_LOKASI,
			'tgl_perolehan' => $tgl($r['Tgl_Perolehan']),
			'kode108' => $r['Kode_Barang_108'],
			'nama108' => $r['Nama_Barang_108'],
			'jumlah' => $qty,
			'satuan' => $price,
			'ppn' => $ppn,
			'total' => $qty * $price + $ppn,
			'deskripsi' => $r['Deskripsi_Barang'],
			'merek' => $r['Merek'],
			'tipe' => $r['Tipe'],
			'ukuran' => $r['Ukuran'],
			'bahan' => $r['Bahan'],
			'warna' => $r['Warna'],
			'rangka' => $r['No_Rangka'],
			'mesin' => $r['No_Mesin'],
			'polisi' => $r['No_Polisi'],
			'bpkb' => $r['No_BPKB'],
			'keterangan' => $r['Keterangan'],
			'simas' => $r['Simas'],
			'kondisi' => $r['kondisi_Kondisi'],
			'ruangan' => $r['ruang_Ruangan'],
			'asal' => $r['Asal_Perolehan'],
			'tahun' => $r['Tahun_Perolehan'],
		);
	}

	/**
	 * Export daftar barang ke Excel / PDF / Word / Print / CSV dengan tata letak rapi
	 */
	protected function export_list($db, $tablename, $format, $fieldname = null, $fieldvalue = null){
		$list = $db->get($tablename, null, array("barang.*", "kategori.Kategori AS kategori_Kategori", "ruang.Ruangan AS ruang_Ruangan", "kondisi.Kondisi AS kondisi_Kondisi"));
		if($db->getLastError()){
			echo "Gagal mengambil data untuk export.";
			exit;
		}
		$rows = array();
		$sum_qty = 0;
		$sum_ppn = 0;
		$sum_total = 0;
		foreach((array)$list as $r){
			$row = $this->export_row($r);
			$sum_qty += $row['jumlah'];
			$sum_ppn += $row['ppn'];
			$sum_total += $row['total'];
			$rows[] = $row;
		}
		// kolom lengkap untuk Excel & CSV (urutan mengikuti sheet)
		$excel_columns = array(
			array('label' => 'No', 'key' => '_no', 'type' => 'no', 'align' => 'center', 'xw' => 6),
			array('label' => 'Nama Barang', 'key' => 'nama', 'xw' => 30),
			array('label' => 'KAB/KOTA', 'key' => 'kab', 'xw' => 14),
			array('label' => 'Jenis', 'key' => 'jenis', 'xw' => 18),
			array('label' => 'KIB', 'key' => 'kib', 'align' => 'center', 'xw' => 7),
			array('label' => 'No. Dokumen', 'key' => 'no_dok', 'xw' => 32),
			array('label' => 'Tgl. Dokumen', 'key' => 'tgl_dok', 'xw' => 18),
			array('label' => 'Nama Penyedia', 'key' => 'penyedia', 'xw' => 30),
			array('label' => 'Asal Anggaran', 'key' => 'anggaran', 'xw' => 16),
			array('label' => 'Kode Lokasi', 'key' => 'kode_lokasi', 'xw' => 22),
			array('label' => 'Nama Lokasi', 'key' => 'nama_lokasi', 'xw' => 28),
			array('label' => 'Tgl. Perolehan', 'key' => 'tgl_perolehan', 'xw' => 18),
			array('label' => 'Kode Barang 108', 'key' => 'kode108', 'xw' => 24),
			array('label' => 'Nama Barang 108', 'key' => 'nama108', 'xw' => 30),
			array('label' => 'Jumlah', 'key' => 'jumlah', 'type' => 'number', 'align' => 'right', 'xw' => 10),
			array('label' => 'Harga Satuan (Rp)', 'key' => 'satuan', 'type' => 'money', 'align' => 'right', 'xw' => 18),
			array('label' => 'PPN (Rp)', 'key' => 'ppn', 'type' => 'money', 'align' => 'right', 'xw' => 16),
			array('label' => 'Harga Total (Rp)', 'key' => 'total', 'type' => 'money', 'align' => 'right', 'xw' => 20),
			array('label' => 'Deskripsi Barang', 'key' => 'deskripsi', 'xw' => 34),
			array('label' => 'Merk', 'key' => 'merek', 'xw' => 18),
			array('label' => 'Type', 'key' => 'tipe', 'xw' => 18),
			array('label' => 'Ukuran', 'key' => 'ukuran', 'xw' => 12),
			array('label' => 'Bahan', 'key' => 'bahan', 'xw' => 14),
			array('label' => 'Warna', 'key' => 'warna', 'xw' => 12),
			array('label' => 'No. Rangka', 'key' => 'rangka', 'xw' => 20),
			array('label' => 'No. Mesin', 'key' => 'mesin', 'xw' => 20),
			array('label' => 'No. Polisi', 'key' => 'polisi', 'xw' => 14),
			array('label' => 'No. BPKB', 'key' => 'bpkb', 'xw' => 18),
			array('label' => 'Keterangan', 'key' => 'keterangan', 'xw' => 32),
			array('label' => 'Simas', 'key' => 'simas', 'xw' => 14),
			array('label' => 'Kondisi', 'key' => 'kondisi', 'align' => 'center', 'xw' => 14),
			array('label' => 'Ruangan', 'key' => 'ruangan', 'xw' => 20),
			array('label' => 'Asal Perolehan', 'key' => 'asal', 'xw' => 26),
			array('label' => 'Tahun Perolehan', 'key' => 'tahun', 'align' => 'center', 'xw' => 12),
		);
		// kolom ringkas untuk PDF / Word / Print (muat di A4 landscape)
		$columns = array(
			array('label' => 'No', 'key' => '_no', 'align' => 'center', 'width' => 3),
			array('label' => 'Nama Barang', 'key' => 'nama', 'sub' => 'kode108', 'width' => 15),
			array('label' => 'KIB', 'key' => 'kib', 'align' => 'center', 'width' => 4),
			array('label' => 'Jenis', 'key' => 'jenis', 'width' => 10),
			array('label' => 'Tgl. Perolehan', 'key' => 'tgl_perolehan', 'width' => 9),
			array('label' => 'Jml', 'key' => 'jumlah', 'type' => 'number', 'align' => 'right', 'width' => 5),
			array('label' => 'Harga Satuan (Rp)', 'key' => 'satuan', 'type' => 'money', 'align' => 'right', 'width' => 10),
			array('label' => 'PPN (Rp)', 'key' => 'ppn', 'type' => 'money', 'align' => 'right', 'width' => 8),
			array('label' => 'Harga Total (Rp)', 'key' => 'total', 'type' => 'money', 'align' => 'right', 'width' => 11),
			array('label' => 'Kondisi', 'key' => 'kondisi', 'align' => 'center', 'width' => 7),
			array('label' => 'Ruangan', 'key' => 'ruangan', 'width' => 10),
			array('label' => 'Anggaran', 'key' => 'anggaran', 'align' => 'center', 'width' => 6),
		);
		$info = array(
			'Dicetak' => ReportExport::today(),
			'Jumlah data' => count($rows) . ' barang',
			'Total unit' => number_format($sum_qty, 0, ',', '.'),
			'Total nilai' => 'Rp ' . ReportExport::rupiah($sum_total),
		);
		$search = trim((string)get_value('search'));
		if($search !== ''){ $info['Pencarian'] = $search; }
		if(!empty($fieldname)){ $info['Filter'] = (get_value('label') ? get_value('label') : make_readable($fieldname) . ' = ' . urldecode((string)$fieldvalue)); }
		ReportExport::run($format, array(
			'title' => 'DAFTAR INVENTARIS BARANG',
			'filename' => date('Y-m-d') . '-Inventaris-Barang',
			'orientation' => 'landscape',
			'columns' => $columns,
			'excel_columns' => $excel_columns,
			'rows' => $rows,
			'totals' => array('jumlah' => $sum_qty, 'ppn' => $sum_ppn, 'total' => $sum_total),
			'info' => $info,
			'signature' => true,
		));
	}

	/**
	 * Export satu barang (halaman detail) ke PDF / Word / Print / Excel / CSV
	 */
	protected function export_detail($record, $format){
		$row = $this->export_row($record);
		$rp = function($n){ return 'Rp ' . ReportExport::rupiah($n); };
		$sections = array(
			'Data Instansi' => array(
				'Kab/Kota' => $row['kab'],
				'KIB' => $row['kib_label'],
				'Kode Lokasi' => $row['kode_lokasi'],
				'Nama Lokasi' => $row['nama_lokasi'],
				'Ruangan' => $row['ruangan'],
			),
			'Identitas Barang' => array(
				'Nama Barang' => $row['nama'],
				'Jenis / Kategori' => $row['jenis'],
				'Kode Barang 108' => $row['kode108'],
				'Nama Barang 108' => $row['nama108'],
				'Merk' => $row['merek'],
				'Type' => $row['tipe'],
				'Ukuran' => $row['ukuran'],
				'Bahan' => $row['bahan'],
				'Warna' => $row['warna'],
				'Kondisi' => $row['kondisi'],
				'Deskripsi Barang' => $row['deskripsi'],
			),
			'Dokumen & Pengadaan' => array(
				'No. Dokumen' => $row['no_dok'],
				'Tgl. Dokumen' => $row['tgl_dok'],
				'Nama Penyedia' => $row['penyedia'],
				'Asal Anggaran' => $row['anggaran'],
				'Asal Perolehan' => $row['asal'],
				'Tgl. Perolehan' => $row['tgl_perolehan'],
				'Tahun Perolehan' => $row['tahun'],
				'Simas' => $row['simas'],
			),
			'Nilai Aset' => array(
				'Jumlah' => number_format($row['jumlah'], 0, ',', '.') . ' unit',
				'Harga Satuan' => $rp($row['satuan']),
				'PPN' => $rp($row['ppn']),
				'Harga Total' => $rp($row['total']),
			),
		);
		if(trim($row['rangka'] . $row['mesin'] . $row['polisi'] . $row['bpkb'], " -") !== ''){
			$sections['Data Kendaraan'] = array(
				'No. Rangka' => $row['rangka'],
				'No. Mesin' => $row['mesin'],
				'No. Polisi' => $row['polisi'],
				'No. BPKB' => $row['bpkb'],
			);
		}
		$sections['Keterangan'] = array('Keterangan' => $row['keterangan']);
		ReportExport::detail($format, array(
			'title' => 'KARTU DATA BARANG',
			'subtitle' => $row['nama'] . ' (#' . $record['Id_Barang'] . ')',
			'filename' => date('Y-m-d') . '-Barang-' . $record['Id_Barang'],
			'sections' => $sections,
			'image' => $record['Gambar_Barang'],
		));
	}

	/**
     * View record detail
	 * @param $rec_id (select record by table primary key)
     * @param $value value (select record by value of field name(rec_id))
     * @return BaseView
     */
	function view($rec_id = null, $value = null){
		$request = $this->request;
		$db = $this->GetModel();
		$rec_id = $this->rec_id = urldecode($rec_id);
		$tablename = $this->tablename;
		$fields = array("barang.*",
			"kategori.Kategori AS kategori_Kategori",
			"ruang.Ruangan AS ruang_Ruangan",
			"kondisi.Kondisi AS kondisi_Kondisi");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("barang.Id_Barang", $rec_id); //select record based on primary key
		}
		$db->join("kategori", "barang.Id_Kategori = kategori.Id_Kategori", "INNER");
		$db->join("ruang", "barang.Id_Ruangan = ruang.Id_Ruangan", "INNER");
		$db->join("kondisi", "barang.Id_Kondisi = kondisi.Id_Kondisi", "INNER");
		$record = $db->getOne($tablename, $fields );
		if($record){
			$export_format = strtolower((string)get_value('format'));
			if(in_array($export_format, array('print','pdf','word','excel','csv'))){
				$this->export_detail($record, $export_format);
			}
			$page_title = $this->view->page_title = "Detail Barang";
		}
		else{
			if($db->getLastError()){
				$this->set_page_error();
			}
			else{
				$this->set_page_error("Data barang tidak ditemukan");
			}
		}
		return $this->render_view("barang/view.php", $record);
	}

	/**
     * Insert new record to the database table
	 * @param $formdata array() from $_POST
     * @return BaseView
     */
	function add($formdata = null){
		if($formdata){
			$db = $this->GetModel();
			$tablename = $this->tablename;
			$this->fields = $this->form_fields;
			$postdata = $this->normalize_postdata($this->format_request_data($formdata));
			$this->rules_array = $this->form_rules;
			$this->sanitize_array = $this->form_sanitize();
			$this->filter_vals = true; //set whether to remove empty fields
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if($this->validated()){
				$rec_id = $this->rec_id = $db->insert($tablename, $modeldata);
				if($rec_id){
					$this->set_flash_msg("Data barang berhasil disimpan", "success");
					return	$this->redirect("barang");
				}
				else{
					$this->set_page_error();
				}
			}
		}
		$page_title = $this->view->page_title = "Tambah Barang";
		$this->render_view("barang/add.php");
	}

	/**
     * Update table record with formdata
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
     * @return array
     */
	function edit($rec_id = null, $formdata = null){
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		$fields = $this->fields = array_merge(array("Id_Barang"), $this->form_fields);
		if($formdata){
			$postdata = $this->normalize_postdata($this->format_request_data($formdata));
			$this->rules_array = $this->form_rules;
			$this->sanitize_array = $this->form_sanitize();
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if($this->validated()){
				$db->where("barang.Id_Barang", $rec_id);
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				if($bool && $numRows){
					$this->set_flash_msg("Perubahan data barang berhasil disimpan", "success");
					return $this->redirect("barang/view/" . urlencode($rec_id));
				}
				else{
					if($db->getLastError()){
						$this->set_page_error();
					}
					elseif(!$numRows){
						$this->set_flash_msg("Tidak ada data yang berubah", "warning");
						return	$this->redirect("barang/view/" . urlencode($rec_id));
					}
				}
			}
		}
		$db->where("barang.Id_Barang", $rec_id);
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = "Edit Barang";
		if(!$data){
			$this->set_page_error();
		}
		return $this->render_view("barang/edit.php", $data);
	}

	/**
     * Update single field
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
     * @return array
     */
	function editfield($rec_id = null, $formdata = null){
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		$this->fields = $this->form_fields;
		$page_error = null;
		if($formdata){
			$postdata = array();
			$fieldname = $formdata['name'];
			$fieldvalue = $formdata['value'];
			$postdata[$fieldname] = $fieldvalue;
			$postdata = $this->normalize_postdata($this->format_request_data($postdata));
			$this->rules_array = $this->form_rules;
			$this->sanitize_array = $this->form_sanitize();
			$this->filter_rules = true; //filter validation rules by excluding fields not in the formdata
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if($this->validated()){
				$db->where("barang.Id_Barang", $rec_id);
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount();
				if($bool && $numRows){
					return render_json(
						array(
							'num_rows' =>$numRows,
							'rec_id' =>$rec_id,
						)
					);
				}
				else{
					if($db->getLastError()){
						$page_error = $db->getLastError();
					}
					elseif(!$numRows){
						$page_error = "No record updated";
					}
					render_error($page_error);
				}
			}
			else{
				render_error($this->view->page_error);
			}
		}
		return null;
	}

	/**
     * Delete record from the database
	 * Support multi delete by separating record id by comma.
     * @return BaseView
     */
	function delete($rec_id = null){
		Csrf::cross_check();
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$this->rec_id = $rec_id;
		//form multiple delete, split record id separated by comma into array
		$arr_rec_id = array_map('trim', explode(",", $rec_id));
		$db->where("barang.Id_Barang", $arr_rec_id, "in");
		$bool = $db->delete($tablename);
		if($bool){
			$this->set_flash_msg("Data barang berhasil dihapus", "success");
		}
		elseif($db->getLastError()){
			$page_error = $db->getLastError();
			$this->set_flash_msg($page_error, "danger");
		}
		return	$this->redirect("barang");
	}
}
