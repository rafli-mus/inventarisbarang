<?php
/**
 * ReportExport
 * Membuat laporan yang rapi untuk format: excel, pdf, word, print, csv.
 *
 * Konfigurasi ($cfg):
 *  title        string  Judul laporan (huruf besar)
 *  filename     string  Nama file tanpa ekstensi
 *  orientation  string  'landscape' | 'portrait' (PDF / Word / Print)
 *  columns      array   Kolom TAMPILAN (PDF / Word / Print):
 *                       array('label'=>, 'key'=>, 'align'=>left|center|right, 'width'=>persen, 'type'=>text|number|money)
 *  excel_columns array  Kolom LENGKAP (Excel / CSV), format sama + 'xw' => lebar kolom Excel
 *  rows         array   Data (array asosiatif, nilai sudah siap tampil)
 *  totals       array   key kolom => nilai total (opsional)
 *  info         array   Baris info di bawah judul, mis. array('Dicetak'=>'..','Jumlah data'=>'..')
 *  signature    bool    Tampilkan kotak tanda tangan
 */
class ReportExport
{
	const GREEN_DARK = '#0b3d24';
	const GREEN      = '#14532d';
	const GREEN_SOFT = '#e8f5ec';
	const LINE       = '#b9cdbf';

	/* ------------------------------------------------------------------
	 * Helper angka & tanggal
	 * ---------------------------------------------------------------- */
	public static function to_int($v)
	{
		$v = preg_replace('/[^0-9]/', '', (string)$v);
		return $v === '' ? 0 : (int)$v;
	}

	public static function rupiah($n)
	{
		return number_format((float)$n, 0, ',', '.');
	}

	public static function today()
	{
		return function_exists('format_tanggal_id') ? format_tanggal_id(date('Y-m-d')) : date('d-m-Y');
	}

	protected static function clean_output()
	{
		while (ob_get_level() > 0) {
			@ob_end_clean();
		}
	}

	protected static function h($v)
	{
		return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
	}

	/* ------------------------------------------------------------------
	 * Pintu masuk
	 * ---------------------------------------------------------------- */
	public static function run($format, array $cfg)
	{
		$format = strtolower($format);
		$cfg = array_merge(array(
			'title' => 'LAPORAN',
			'filename' => 'laporan',
			'orientation' => 'portrait',
			'columns' => array(),
			'excel_columns' => null,
			'rows' => array(),
			'totals' => array(),
			'info' => array(),
			'signature' => false,
		), $cfg);
		if (empty($cfg['excel_columns'])) {
			$cfg['excel_columns'] = $cfg['columns'];
		}
		self::clean_output();
		switch ($format) {
			case 'excel':
				return self::excel($cfg);
			case 'csv':
				return self::csv($cfg);
			case 'pdf':
				return self::pdf($cfg);
			case 'word':
				return self::word($cfg);
			default:
				return self::printout($cfg);
		}
	}


	/* ------------------------------------------------------------------
	 * Laporan sederhana 2 kolom (Kategori, Kondisi, Ruang)
	 * ---------------------------------------------------------------- */
	public static function simple($format, $title, $filename, $id_label, $id_key, $name_label, $name_key, $records, $search = '')
	{
		$rows = array();
		foreach ((array)$records as $r) {
			$rows[] = array('id' => '#' . $r[$id_key], 'name' => $r[$name_key]);
		}
		$info = array('Dicetak' => self::today(), 'Jumlah data' => count($rows));
		if ($search !== '') { $info['Pencarian'] = $search; }
		$cols = array(
			array('label' => 'No', 'key' => '_no', 'align' => 'center', 'width' => 8, 'type' => 'no', 'xw' => 7),
			array('label' => $id_label, 'key' => 'id', 'align' => 'center', 'width' => 22, 'xw' => 16),
			array('label' => $name_label, 'key' => 'name', 'align' => 'left', 'width' => 70, 'xw' => 42),
		);
		return self::run($format, array(
			'title' => $title,
			'filename' => $filename,
			'orientation' => 'portrait',
			'columns' => $cols,
			'rows' => $rows,
			'info' => $info,
		));
	}

	/* ------------------------------------------------------------------
	 * EXCEL (.xlsx)
	 * ---------------------------------------------------------------- */
	protected static function excel(array $cfg)
	{
		$cols = $cfg['excel_columns'];
		$n = count($cols);
		$sheet = 'Data';
		$header_types = array();
		$widths = array();
		foreach ($cols as $i => $c) {
			$t = 'string';
			if (isset($c['type']) && ($c['type'] === 'number' || $c['type'] === 'money')) { $t = '#,##0'; }
			if (isset($c['type']) && $c['type'] === 'no') { $t = 'GENERAL'; } // auto: angka tetap angka, teks judul aman
			$header_types[$c['label'] . ' ' . $i] = $t; // kunci dibuat unik
			$widths[] = isset($c['xw']) ? $c['xw'] : 16;
		}

		$w = new XLSXWriter();
		$w->setAuthor(defined('SITE_NAME') ? SITE_NAME : 'Inventaris');
		$w->setTitle($cfg['title']);

		$freeze_rows = 6;
		$w->writeSheetHeader($sheet, $header_types, array(
			'suppress_row' => true,
			'widths' => $widths,
			'freeze_rows' => $freeze_rows,
			'freeze_columns' => 0,
		));

		$empty = array_fill(0, $n, '');
		$school = defined('SCHOOL_NAMA_LOKASI') ? strtoupper(SCHOOL_NAMA_LOKASI) : strtoupper(SITE_NAME);
		$kab    = defined('SCHOOL_KABKOTA') ? SCHOOL_KABKOTA : '';

		// Baris 1: nama sekolah
		$r = $empty; $r[0] = $school;
		$w->writeSheetRow($sheet, $r, array(
			'height' => 26, 'fill' => self::GREEN_DARK, 'color' => '#ffffff',
			'font-style' => 'bold', 'font-size' => 15, 'valign' => 'center', 'halign' => 'left',
		));
		// Baris 2: judul laporan
		$r = $empty; $r[0] = $cfg['title'];
		$w->writeSheetRow($sheet, $r, array(
			'height' => 22, 'fill' => self::GREEN, 'color' => '#ffffff',
			'font-style' => 'bold', 'font-size' => 12, 'valign' => 'center', 'halign' => 'left',
		));
		// Baris 3: info
		$info = array();
		foreach ($cfg['info'] as $k => $v) { $info[] = $k . ': ' . $v; }
		if ($kab !== '') { array_unshift($info, $kab); }
		$r = $empty; $r[0] = implode('   |   ', $info);
		$w->writeSheetRow($sheet, $r, array(
			'height' => 18, 'fill' => self::GREEN_SOFT, 'color' => '#2f4a38',
			'font-size' => 10, 'valign' => 'center', 'halign' => 'left',
		));
		// Baris 4-5: spasi
		$w->writeSheetRow($sheet, $empty, array('height' => 6));
		$w->writeSheetRow($sheet, $empty, array('height' => 6));

		$last = $n - 1;
		for ($rr = 0; $rr <= 2; $rr++) {
			$w->markMergedCell($sheet, $rr, 0, $rr, $last);
		}

		// Baris 6: header kolom
		$hdr = array();
		foreach ($cols as $c) { $hdr[] = $c['label']; }
		$w->writeSheetRow($sheet, $hdr, array(
			'height' => 32, 'fill' => self::GREEN, 'color' => '#ffffff', 'font-style' => 'bold',
			'font-size' => 10, 'halign' => 'center', 'valign' => 'center', 'wrap_text' => true,
			'border' => 'left,right,top,bottom', 'border-style' => 'thin', 'border-color' => '#0b3d24',
		));

		// Data
		$styles_normal = array();
		$styles_zebra  = array();
		foreach ($cols as $c) {
			$al = isset($c['align']) ? $c['align'] : 'left';
			if ($al === 'right') { $ha = 'right'; } elseif ($al === 'center') { $ha = 'center'; } else { $ha = 'left'; }
			$base = array(
				'border' => 'left,right,top,bottom', 'border-style' => 'thin', 'border-color' => '#c9d8ce',
				'halign' => $ha, 'valign' => 'center', 'font-size' => 10,
			);
			$styles_normal[] = $base;
			$z = $base; $z['fill'] = '#f4faf6';
			$styles_zebra[] = $z;
		}

		$no = 0;
		foreach ($cfg['rows'] as $row) {
			$no++;
			$line = array();
			foreach ($cols as $c) {
				$k = $c['key'];
				if ($k === '_no') { $line[] = $no; continue; }
				$v = isset($row[$k]) ? $row[$k] : '';
				if (isset($c['type']) && ($c['type'] === 'number' || $c['type'] === 'money')) {
					$v = ($v === '' || $v === null) ? 0 : (float)$v;
				}
				$line[] = $v;
			}
			$w->writeSheetRow($sheet, $line, ($no % 2 === 0) ? $styles_zebra : $styles_normal);
		}

		// Total
		if (!empty($cfg['totals'])) {
			$tot = array();
			$label_done = false;
			$tstyles = array();
			foreach ($cols as $c) {
				$k = $c['key'];
				if (isset($cfg['totals'][$k])) {
					$tot[] = (float)$cfg['totals'][$k];
				} elseif (!$label_done && $k !== '_no') {
					$tot[] = 'TOTAL';
					$label_done = true;
				} else {
					$tot[] = '';
				}
				$al = isset($c['align']) ? $c['align'] : 'left';
				$tstyles[] = array(
					'fill' => '#dff0e4', 'font-style' => 'bold', 'font-size' => 10, 'valign' => 'center',
					'halign' => (isset($cfg['totals'][$k]) ? 'right' : 'left'),
					'border' => 'left,right,top,bottom', 'border-style' => 'thin', 'border-color' => '#0b3d24',
				);
			}
			$w->writeSheetRow($sheet, $tot, $tstyles);
		}

		// Catatan kaki
		$w->writeSheetRow($sheet, $empty, array('height' => 8));
		$r = $empty; $r[0] = 'Dicetak pada ' . self::today() . ' melalui ' . (defined('SITE_NAME') ? SITE_NAME : 'Sistem Inventaris');
		$w->writeSheetRow($sheet, $r, array('font-size' => 9, 'color' => '#6b7d70', 'font-style' => 'italic'));

		$fname = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $cfg['filename']) . '.xlsx';
		header('Content-Disposition: attachment; filename="' . $fname . '"');
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header('Content-Transfer-Encoding: binary');
		header('Cache-Control: must-revalidate');
		header('Pragma: public');
		$w->writeToStdOut();
		exit;
	}

	/* ------------------------------------------------------------------
	 * CSV (UTF-8 BOM + pemisah titik koma, cocok untuk Excel Indonesia)
	 * ---------------------------------------------------------------- */
	protected static function csv(array $cfg)
	{
		$cols = $cfg['excel_columns'];
		$fh = fopen('php://temp', 'w+');
		$hdr = array();
		foreach ($cols as $c) { $hdr[] = $c['label']; }
		fputcsv($fh, $hdr, ';');
		$no = 0;
		foreach ($cfg['rows'] as $row) {
			$no++;
			$line = array();
			foreach ($cols as $c) {
				$k = $c['key'];
				if ($k === '_no') { $line[] = $no; continue; }
				$line[] = isset($row[$k]) ? $row[$k] : '';
			}
			fputcsv($fh, $line, ';');
		}
		rewind($fh);
		$data = "\xEF\xBB\xBF" . stream_get_contents($fh);
		fclose($fh);
		$fname = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $cfg['filename']) . '.csv';
		header('Content-Type: text/csv; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $fname . '"');
		header('Content-Length: ' . strlen($data));
		echo $data;
		exit;
	}

	/* ------------------------------------------------------------------
	 * HTML laporan (dipakai PDF, Word, Print)
	 * $mode: pdf | word | print
	 * ---------------------------------------------------------------- */
	protected static function logo_src($mode)
	{
		$file = ROOT . 'assets/images/logo.png';
		if ($mode === 'pdf' && is_readable($file)) {
			return 'data:image/png;base64,' . base64_encode(file_get_contents($file));
		}
		if ($mode === 'print') {
			return SITE_ADDR . 'assets/images/logo.png';
		}
		return '';
	}

	/* kop surat (logo + nama sekolah) - dipakai laporan daftar & detail */
	protected static function kop_html($mode)
	{
		$school = defined('SCHOOL_NAMA_LOKASI') ? strtoupper(SCHOOL_NAMA_LOKASI) : strtoupper(SITE_NAME);
		$kab = defined('SCHOOL_KABKOTA') ? SCHOOL_KABKOTA : '';
		$kode = defined('SCHOOL_KODE_LOKASI') ? SCHOOL_KODE_LOKASI : '';
		$logo = self::logo_src($mode);
		$sub = array();
		if (defined('SITE_NAME')) { $sub[] = self::h(SITE_NAME); }
		if ($kab !== '') { $sub[] = self::h($kab); }
		if ($kode !== '') { $sub[] = 'Kode Lokasi: ' . self::h($kode); }
		$html = '<table class="kop" width="100%" cellspacing="0" cellpadding="0"><tr>';
		if ($logo !== '') {
			$html .= '<td width="62" style="width:62px;"><img src="' . $logo . '" width="54" height="54" style="width:54px;height:54px;" alt="" /></td>';
		}
		$html .= '<td><span class="nm">' . self::h($school) . '</span><br /><span class="sb">' . implode(' &nbsp;&bull;&nbsp; ', $sub) . '</span></td>';
		$html .= '</tr></table>';
		return $html;
	}

	/* ------------------------------------------------------------------
	 * Laporan DETAIL satu data (kartu barang)
	 * $cfg: title, subtitle, filename, sections => array('Judul' => array(label => nilai)), image
	 * ---------------------------------------------------------------- */
	public static function detail($format, array $cfg)
	{
		$format = strtolower($format);
		$cfg = array_merge(array('title' => 'DETAIL', 'subtitle' => '', 'filename' => 'detail', 'sections' => array(), 'image' => ''), $cfg);
		self::clean_output();
		if ($format === 'excel' || $format === 'csv') {
			$rows = array();
			foreach ($cfg['sections'] as $sec => $items) {
				foreach ($items as $label => $val) {
					$rows[] = array('bagian' => $sec, 'label' => $label, 'nilai' => (string)$val);
				}
			}
			$cols = array(
				array('label' => 'Bagian', 'key' => 'bagian', 'xw' => 22),
				array('label' => 'Data', 'key' => 'label', 'xw' => 24),
				array('label' => 'Isi', 'key' => 'nilai', 'xw' => 60),
			);
			return self::run($format, array(
				'title' => $cfg['title'] . ' - ' . $cfg['subtitle'],
				'filename' => $cfg['filename'],
				'columns' => $cols,
				'rows' => $rows,
				'info' => array('Dicetak' => self::today()),
			));
		}
		$mode = ($format === 'pdf' || $format === 'word') ? $format : 'print';
		$html = self::build_detail_html($cfg, $mode);
		if ($mode === 'pdf') {
			return self::pdf_from_html($html, $cfg['filename'], 'portrait');
		}
		if ($mode === 'word') {
			$fname = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $cfg['filename']) . '.doc';
			header('Content-Type: application/msword; charset=UTF-8');
			header('Content-Disposition: attachment; filename="' . $fname . '"');
			echo "\xEF\xBB\xBF" . $html;
			exit;
		}
		echo $html;
		exit;
	}

	/* gambar barang: base64 untuk PDF (tanpa akses jaringan), URL untuk print */
	protected static function image_src($src, $mode)
	{
		$src = trim((string)$src);
		if ($src === '') { return ''; }
		$parts = explode(',', $src);
		$first = trim($parts[0]);
		$pos = stripos($first, 'uploads/');
		if ($pos === false) { return ''; }
		$rel = substr($first, $pos);
		$file = ROOT . $rel;
		if ($mode === 'pdf') {
			if (!is_readable($file)) { return ''; }
			$data = @file_get_contents($file);
			$info = @getimagesizefromstring($data);
			if (!$info) { return ''; }
			// dompdf belum mendukung webp: ubah dulu ke JPEG lewat GD
			if (!in_array($info['mime'], array('image/jpeg', 'image/png', 'image/gif'))) {
				if (!function_exists('imagecreatefromstring')) { return ''; }
				$im = @imagecreatefromstring($data);
				if (!$im) { return ''; }
				ob_start(); imagejpeg($im, null, 85); $data = ob_get_clean(); imagedestroy($im);
				return 'data:image/jpeg;base64,' . base64_encode($data);
			}
			return 'data:' . $info['mime'] . ';base64,' . base64_encode($data);
		}
		if ($mode === 'print') {
			return SITE_ADDR . $rel;
		}
		return '';
	}

	protected static function build_detail_html(array $cfg, $mode)
	{
		$G = self::GREEN; $GD = self::GREEN_DARK; $LN = self::LINE;
		$img = self::image_src($cfg['image'], $mode);
		$img_w = 0; $img_h = 150;
		if ($img !== '') {
			$dim = (strpos($img, 'data:') === 0) ? @getimagesizefromstring(base64_decode(substr($img, strpos($img, ',') + 1))) : false;
			$img_w = ($dim && $dim[1] > 0) ? (int)round($dim[0] * $img_h / $dim[1]) : 200;
			if ($img_w > 300) { $img_h = (int)round($img_h * 300 / $img_w); $img_w = 300; }
		}
		$font = ($mode === 'word') ? 'Arial, Helvetica, sans-serif' : 'Helvetica, Arial, sans-serif';
		$kab = defined('SCHOOL_KABKOTA') ? preg_replace('/^(Kab\.|Kota)\s*/i', '', SCHOOL_KABKOTA) : '';
		ob_start();
		?>
<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<title><?php echo self::h($cfg['title'] . ' - ' . $cfg['subtitle']); ?></title>
<style>
	<?php if ($mode === 'word') { ?>
	@page Section1 { size: 595.3pt 841.9pt; margin: 42.5pt; }
	div.Section1 { page: Section1; }
	<?php } else { ?>
	@page { margin: <?php echo $mode === 'pdf' ? '28px 34px 44px 34px' : '12mm'; ?>; size: A4 portrait; }
	<?php } ?>
	body { font-family: <?php echo $font; ?>; color: #17261d; font-size: 9pt; margin: 0; padding: 0; }
	table { border-collapse: collapse; }
	.kop { width: 100%; border-bottom: 3px solid <?php echo $G; ?>; margin: 0 0 4px 0; }
	.kop td { vertical-align: middle; padding: 0 6px 8px 0; }
	.kop .nm { font-size: 14pt; font-weight: bold; color: <?php echo $GD; ?>; }
	.kop .sb { font-size: 8pt; color: #4b5d51; }
	.rule2 { width: 100%; border-top: 1px solid <?php echo $G; ?>; margin: 0 0 10px 0; }
	.head { width: 100%; margin: 0 0 8px 0; }
	.judul { text-align: center; font-size: 13pt; font-weight: bold; color: <?php echo $GD; ?>; padding: 10px 0 2px 0; }
	.subjudul { text-align: center; font-size: 10pt; color: #2f4a38; padding: 0 0 8px 0; }
	.foto { text-align: center; padding: 0 0 6px 0; }
	.sec { width: 100%; border: 1px solid <?php echo $LN; ?>; margin: 0 0 10px 0; }
	.sec th { background: <?php echo $G; ?>; color: #ffffff; text-align: left; font-size: 9pt; padding: 5px 8px; }
	.sec td { border-top: 1px solid <?php echo $LN; ?>; padding: 4px 8px; font-size: 9pt; vertical-align: top; }
	.sec td.lbl { width: 32%; color: #4b5d51; background: #f4faf6; }
	.ttd { width: 100%; margin-top: 22px; page-break-inside: avoid; }
	.ttd td { text-align: center; font-size: 9pt; vertical-align: top; }
	.ttd .gap { height: 56px; }
	.ttd .nama { font-weight: bold; text-decoration: underline; }
	<?php if ($mode === 'print') { ?>
	@media screen { body { padding: 16px 20px; max-width: 820px; margin: 0 auto; } }
	<?php } ?>
</style>
</head>
<body>
<div class="Section1">
	<?php echo self::kop_html($mode); ?>
	<table class="head" width="100%" cellspacing="0" cellpadding="0">
		<tr><td class="judul" align="center"><?php echo self::h($cfg['title']); ?></td></tr>
		<tr><td class="subjudul" align="center"><?php echo self::h($cfg['subtitle']); ?></td></tr>
		<?php if ($img !== '') { ?>
		<tr><td class="foto" align="center"><img src="<?php echo $img; ?>" width="<?php echo $img_w; ?>" height="<?php echo $img_h; ?>" style="width:<?php echo $img_w; ?>px;height:<?php echo $img_h; ?>px;" alt="" /></td></tr>
		<?php } ?>
	</table>
	<?php foreach ($cfg['sections'] as $sec => $items) { ?>
	<table class="sec" width="100%" cellspacing="0" cellpadding="0" border="1" bordercolor="<?php echo $LN; ?>">
		<tr><th colspan="2" bgcolor="<?php echo $G; ?>"><font color="#ffffff"><?php echo self::h($sec); ?></font></th></tr>
		<?php foreach ($items as $label => $val) {
			$val = trim((string)$val);
			$val = ($val === '') ? '-' : $val; ?>
		<tr><td class="lbl" width="32%"><?php echo self::h($label); ?></td><td><?php echo nl2br(self::h($val)); ?></td></tr>
		<?php } ?>
	</table>
	<?php } ?>
	<table class="ttd" width="100%" cellspacing="0" cellpadding="0">
		<tr>
			<td width="50%">Mengetahui,<br />Kepala Sekolah<div class="gap">&nbsp;</div><div class="nama">(................................................)</div>NIP. ......................................</td>
			<td width="50%"><?php echo self::h($kab); ?>, <?php echo self::h(self::today()); ?><br />Pengurus Barang<div class="gap">&nbsp;</div><div class="nama">(................................................)</div>NIP. ......................................</td>
		</tr>
	</table>
</div>
<?php if ($mode === 'print') { ?>
<script>window.onload = function(){ window.print(); };</script>
<?php } ?>
</body>
</html>
		<?php
		return ob_get_clean();
	}

	protected static function build_html(array $cfg, $mode)
	{
		$cols = $cfg['columns'];
		$landscape = ($cfg['orientation'] === 'landscape');
		$school = defined('SCHOOL_NAMA_LOKASI') ? strtoupper(SCHOOL_NAMA_LOKASI) : strtoupper(SITE_NAME);
		$kab = defined('SCHOOL_KABKOTA') ? SCHOOL_KABKOTA : '';
		$kode = defined('SCHOOL_KODE_LOKASI') ? SCHOOL_KODE_LOKASI : '';
		$logo = self::logo_src($mode);
		$font = ($mode === 'word') ? 'Arial, Helvetica, sans-serif' : 'Helvetica, Arial, sans-serif';

		$G  = self::GREEN;
		$GD = self::GREEN_DARK;
		$LN = self::LINE;

		ob_start();
		?>
<!DOCTYPE html>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word" xmlns="http://www.w3.org/TR/REC-html40">
<head>
<meta http-equiv="content-type" content="text/html; charset=utf-8" />
<title><?php echo self::h($cfg['title']); ?></title>
<?php if ($mode === 'word') { ?>
<!--[if gte mso 9]><xml><w:WordDocument><w:View>Print</w:View><w:Zoom>100</w:Zoom><w:DoNotOptimizeForBrowser/></w:WordDocument></xml><![endif]-->
<?php } ?>
<style>
	<?php if ($mode === 'word') { ?>
	@page Section1 { size: <?php echo $landscape ? '841.9pt 595.3pt' : '595.3pt 841.9pt'; ?>; <?php echo $landscape ? 'mso-page-orientation: landscape;' : ''; ?> margin: 42.5pt 42.5pt 42.5pt 42.5pt; }
	div.Section1 { page: Section1; }
	<?php } else { ?>
	@page { margin: <?php echo $mode === 'pdf' ? '28px 30px 44px 30px' : '12mm'; ?>; size: A4 <?php echo $landscape ? 'landscape' : 'portrait'; ?>; }
	<?php } ?>
	body { font-family: <?php echo $font; ?>; color: #17261d; font-size: <?php echo $mode === 'word' ? '9pt' : '8.5pt'; ?>; margin: 0; padding: 0; }
	table { border-collapse: collapse; }
	.kop { width: 100%; border-bottom: 3px solid <?php echo $G; ?>; margin: 0 0 4px 0; }
	.kop td { vertical-align: middle; padding: 0 6px 8px 0; }
	.kop .nm { font-size: 14pt; font-weight: bold; color: <?php echo $GD; ?>; }
	.kop .sb { font-size: 8pt; color: #4b5d51; }
	.rule2 { width: 100%; border-top: 1px solid <?php echo $G; ?>; margin: 0 0 10px 0; }
	.head { width: 100%; margin: 0 0 8px 0; }
	.judul { text-align: center; font-size: 13pt; font-weight: bold; color: <?php echo $GD; ?>; padding: 10px 0 2px 0; }
	.info { text-align: center; font-size: 8pt; color: #4b5d51; padding: 0 0 4px 0; }
	table.data { width: 100%; border: 1px solid <?php echo $LN; ?>; }
	table.data th { background: <?php echo $G; ?>; color: #ffffff; font-size: 8pt; font-weight: bold; text-align: center; padding: 6px 4px; border: 1px solid <?php echo $GD; ?>; }
	table.data td { padding: 5px 5px; border: 1px solid <?php echo $LN; ?>; vertical-align: top; font-size: 8.5pt; }
	table.data tr.alt td { background: #f4faf6; }
	table.data tr.tot td { background: #dff0e4; font-weight: bold; border-top: 2px solid <?php echo $GD; ?>; }
	.sub { color: #6b7d70; font-size: 7.5pt; }
	.ttd { width: 100%; margin-top: 26px; page-break-inside: avoid; }
	.ttd td { text-align: center; font-size: 9pt; vertical-align: top; }
	.ttd .gap { height: 62px; }
	.ttd .nama { font-weight: bold; text-decoration: underline; }
	thead { display: table-header-group; }
	tr { page-break-inside: avoid; }
	<?php if ($mode === 'print') { ?>
	@media screen { body { padding: 16px 20px; } }
	<?php } ?>
</style>
</head>
<body>
<div class="Section1">
	<?php echo self::kop_html($mode); ?>

	<table class="head" width="100%" cellspacing="0" cellpadding="0">
		<tr><td class="judul" align="center"><?php echo self::h($cfg['title']); ?></td></tr>
		<tr><td class="info" align="center">
		<?php
		$bits = array();
		foreach ($cfg['info'] as $k => $v) { $bits[] = '<b>' . self::h($k) . ':</b> ' . self::h($v); }
		echo implode(' &nbsp;&nbsp;|&nbsp;&nbsp; ', $bits);
		?>
		</td></tr>
	</table>

	<table class="data" width="100%" cellspacing="0" cellpadding="4" border="1" bordercolor="<?php echo $LN; ?>" style="border-collapse:collapse;">
		<thead>
			<tr>
				<?php foreach ($cols as $c) { ?>
				<th <?php echo isset($c['width']) ? 'width="' . $c['width'] . '%"' : ''; ?> bgcolor="<?php echo $G; ?>" style="background:<?php echo $G; ?>;color:#ffffff;"><font color="#ffffff"><?php echo self::h($c['label']); ?></font></th>
				<?php } ?>
			</tr>
		</thead>
		<tbody>
			<?php
			$no = 0;
			if (empty($cfg['rows'])) {
				echo '<tr><td colspan="' . count($cols) . '" style="text-align:center;padding:18px;color:#6b7d70;">Tidak ada data.</td></tr>';
			}
			foreach ($cfg['rows'] as $row) {
				$no++;
				$alt = ($no % 2 === 0);
				?>
				<tr class="<?php echo $alt ? 'alt' : ''; ?>" <?php echo $alt ? 'bgcolor="#f4faf6"' : ''; ?>>
					<?php foreach ($cols as $c) {
						$k = $c['key'];
						$al = isset($c['align']) ? $c['align'] : 'left';
						if ($k === '_no') { $val = $no; }
						else { $val = isset($row[$k]) ? $row[$k] : ''; }
						$type = isset($c['type']) ? $c['type'] : 'text';
						if ($type === 'money') { $val = self::rupiah($val); }
						elseif ($type === 'number') { $val = number_format((float)$val, 0, ',', '.'); }
						$sub = (!empty($c['sub']) && !empty($row[$c['sub']]) && trim($row[$c['sub']]) !== '-') ? $row[$c['sub']] : '';
						?>
						<td style="text-align:<?php echo $al; ?>;">
							<?php echo self::h($val); ?>
							<?php if ($sub !== '') { ?><br /><span class="sub"><?php echo self::h($sub); ?></span><?php } ?>
						</td>
					<?php } ?>
				</tr>
			<?php } ?>
			<?php if (!empty($cfg['totals']) && !empty($cfg['rows'])) {
				$printed_label = false; ?>
				<tr class="tot" bgcolor="#dff0e4">
					<?php foreach ($cols as $c) {
						$k = $c['key'];
						if (isset($cfg['totals'][$k])) {
							$t = $cfg['totals'][$k];
							$type = isset($c['type']) ? $c['type'] : 'number';
							$disp = ($type === 'money') ? self::rupiah($t) : number_format((float)$t, 0, ',', '.');
							echo '<td style="text-align:right;"><b>' . self::h($disp) . '</b></td>';
						} elseif (!$printed_label) {
							echo '<td style="text-align:left;"><b>TOTAL</b></td>';
							$printed_label = true;
						} else {
							echo '<td>&nbsp;</td>';
						}
					} ?>
				</tr>
			<?php } ?>
		</tbody>
	</table>

	<?php if (!empty($cfg['signature'])) { ?>
	<table class="ttd" width="100%" cellspacing="0" cellpadding="0">
		<tr>
			<td width="50%">Mengetahui,<br />Kepala Sekolah<div class="gap">&nbsp;</div><div class="nama">(................................................)</div>NIP. ......................................</td>
			<td width="50%"><?php echo self::h($kab !== '' ? preg_replace('/^(Kab\.|Kota)\s*/i', '', $kab) : ''); ?>, <?php echo self::h(self::today()); ?><br />Pengurus Barang<div class="gap">&nbsp;</div><div class="nama">(................................................)</div>NIP. ......................................</td>
		</tr>
	</table>
	<?php } ?>
</div>
<?php if ($mode === 'print') { ?>
<script>window.onload = function(){ window.print(); };</script>
<?php } ?>
</body>
</html>
		<?php
		return ob_get_clean();
	}

	/* ------------------------------------------------------------------
	 * PDF
	 * ---------------------------------------------------------------- */
	protected static function pdf(array $cfg)
	{
		$html = self::build_html($cfg, 'pdf');
		return self::pdf_from_html($html, isset($cfg['filename']) ? $cfg['filename'] : 'laporan', isset($cfg['orientation']) ? $cfg['orientation'] : 'portrait');
	}

	protected static function pdf_from_html($html, $filename, $orientation = 'portrait')
	{
		try {
			if (!class_exists('\Dompdf\Dompdf')) {
				throw new \RuntimeException('Library Dompdf tidak ditemukan. Pastikan folder vendor dan vendor/autoload.php ikut terpasang.');
			}
			@set_time_limit(120);
			@ini_set('memory_limit', '512M');
			$dompdf = new \Dompdf\Dompdf();
			$dompdf->set_option('isRemoteEnabled', false); // gambar sudah base64, tidak perlu akses jaringan
			$dompdf->set_option('isHtml5ParserEnabled', true);
			$dompdf->set_option('defaultFont', 'Helvetica');
			$dompdf->loadHtml($html, 'UTF-8');
			$dompdf->setPaper('A4', $orientation);
			$dompdf->render();
			try {
				$canvas = $dompdf->getCanvas();
				$fm = $dompdf->getFontMetrics();
				$font = $fm->getFont('Helvetica', 'normal');
				$w = $canvas->get_width();
				$h = $canvas->get_height();
				$left = (defined('COPYRIGHT_TEXT') ? COPYRIGHT_TEXT . '  -  ' : '') . 'Dicetak ' . self::today();
				$canvas->page_text(30, $h - 28, $left, $font, 7.5, array(0.42, 0.49, 0.44));
				$canvas->page_text($w - 120, $h - 28, 'Halaman {PAGE_NUM} dari {PAGE_COUNT}', $font, 7.5, array(0.42, 0.49, 0.44));
			} catch (\Throwable $ignored) {
				// Nomor halaman adalah pelengkap; abaikan perbedaan API Dompdf.
			}
			$filename = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $filename) . '.pdf';
			// tampil di tab browser (bisa langsung disimpan / dicetak dari viewer PDF)
			$dompdf->stream($filename, array('Attachment' => false));
			exit;
		} catch (\Throwable $e) {
			error_log('ReportExport PDF error: ' . $e->getMessage());
			http_response_code(500);
			header('Content-Type: text/html; charset=UTF-8');
			$msg = (defined('DEVELOPMENT_MODE') && DEVELOPMENT_MODE) ? self::h($e->getMessage()) : 'Silakan coba lagi, atau gunakan menu PRINT lalu pilih "Simpan sebagai PDF".';
			echo '<!doctype html><html><head><meta charset="utf-8"><title>Gagal membuat PDF</title></head><body style="font:16px Arial;padding:28px;color:#183b29"><h2>PDF gagal dibuat</h2><pre style="white-space:pre-wrap;background:#f5f7f5;padding:16px;border-radius:8px">' . $msg . '</pre></body></html>';
			exit;
		}
	}

	/* ------------------------------------------------------------------
	 * WORD (.doc - HTML bergaya Office, terbuka rapi di Microsoft Word)
	 * ---------------------------------------------------------------- */
	protected static function word(array $cfg)
	{
		$html = self::build_html($cfg, 'word');
		$fname = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', $cfg['filename']) . '.doc';
		header('Content-Type: application/msword; charset=UTF-8');
		header('Content-Disposition: attachment; filename="' . $fname . '"');
		header('Cache-Control: must-revalidate');
		header('Pragma: public');
		echo "\xEF\xBB\xBF" . $html;
		exit;
	}

	/* ------------------------------------------------------------------
	 * PRINT (halaman bersih lalu otomatis membuka dialog cetak)
	 * ---------------------------------------------------------------- */
	protected static function printout(array $cfg)
	{
		echo self::build_html($cfg, 'print');
		exit;
	}
}
