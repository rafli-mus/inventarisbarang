<?php
/**
 * Form bersama untuk Tambah & Edit Barang.
 * Variabel yang dibutuhkan dari file pemanggil: $mode ('add'|'edit'), $comp_model, $csrf_token, $data, $page_id
 */
$fv = function($field, $default = '') use ($mode, $data){
    if($mode == 'add'){ return $this->set_field_value($field, $default); }
    return (isset($data[$field]) ? $data[$field] : $default);
};
/* angka -> format ribuan Indonesia untuk ditampilkan di input (10950000 -> 10.950.000) */
$rp = function($v){
    $d = preg_replace('/[^0-9]/', '', (string)$v);
    return $d === '' ? '' : number_format((float)$d, 0, ',', '.');
};
$esc = function($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$req = '<span class="text-danger">*</span>';

/* satu field input teks / angka / tanggal */
$input = function($name, $label, $type = 'text', $required = false, $placeholder = '', $full = false, $extra = '') use ($fv, $esc, $req){
    ?>
    <div class="form-group <?php echo $full ? 'col-12' : 'col-xl-4 col-md-6'; ?>">
        <label class="control-label" for="ctrl-<?php echo $name; ?>"><?php echo $label; ?> <?php if($required){ echo $req; } ?></label>
        <input id="ctrl-<?php echo $name; ?>" name="<?php echo $name; ?>" type="<?php echo $type; ?>" value="<?php echo $esc($fv($name)); ?>" placeholder="<?php echo $esc($placeholder); ?>" <?php echo $required ? 'required=""' : ''; ?> <?php echo $extra; ?> class="form-control" />
    </div>
    <?php
};

/* field otomatis (hanya tampil, tidak dikirim ke server) */
$auto = function($label, $value, $id = '') use ($esc){
    ?>
    <div class="form-group col-xl-3 col-md-6">
        <label class="control-label"><?php echo $label; ?> <span class="auto-tag">otomatis</span></label>
        <input <?php echo $id ? 'id="'.$id.'"' : ''; ?> type="text" value="<?php echo $esc($value); ?>" readonly tabindex="-1" class="form-control form-control-auto" />
    </div>
    <?php
};

/* satu field select dari model */
$select = function($name, $label, $options, $required = true) use ($fv, $req){
    $rec = $fv($name);
    ?>
    <div class="form-group col-xl-4 col-md-6">
        <label class="control-label" for="ctrl-<?php echo $name; ?>"><?php echo $label; ?> <?php if($required){ echo $req; } ?></label>
        <select <?php echo $required ? 'required=""' : ''; ?> id="ctrl-<?php echo $name; ?>" name="<?php echo $name; ?>" class="custom-select">
            <option value="">Pilih salah satu ...</option>
            <?php
            if(!empty($options)){
                foreach($options as $option){
                    $value = (!empty($option['value']) ? $option['value'] : null);
                    $label_opt = (!empty($option['label']) ? $option['label'] : $value);
                    $selected = ($value == $rec && $rec !== '' ? 'selected' : null);
                    ?>
                    <option <?php echo $selected; ?> value="<?php echo $value; ?>"><?php echo $label_opt; ?></option>
                    <?php
                }
            }
            ?>
        </select>
    </div>
    <?php
};
?>
<form novalidate id="barang-<?php echo $mode; ?>-form" role="form" enctype="multipart/form-data" class="form page-form needs-validation" action="<?php print_link($mode == 'add' ? "barang/add?csrf_token=$csrf_token" : "barang/edit/$page_id/?csrf_token=$csrf_token"); ?>" method="post">

    <div class="form-card">
        <div class="form-card-head"><span class="num">1</span> Data Instansi</div>
        <div class="form-row">
            <?php $auto('Kab/Kota', SCHOOL_KABKOTA); ?>
            <div class="form-group col-xl-3 col-md-6">
                <label class="control-label" for="ctrl-KIB">KIB <?php echo $req; ?></label>
                <select id="ctrl-KIB" name="KIB" required="" class="custom-select">
                    <?php $kib_now = $fv('KIB', DEFAULT_KIB);
                    foreach(kib_options() as $kode => $label_kib){ ?>
                    <option value="<?php echo $kode; ?>" <?php echo ($kode == $kib_now ? 'selected' : ''); ?>><?php echo $esc(preg_replace('/^KIB /', '', $label_kib)); ?></option>
                    <?php } ?>
                </select>
            </div>
            <?php
            $auto('Kode Lokasi', SCHOOL_KODE_LOKASI);
            $auto('Nama Lokasi', SCHOOL_NAMA_LOKASI);
            ?>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-head"><span class="num">2</span> Dokumen &amp; Pengadaan</div>
        <div class="form-row">
            <?php
            $input('No_Dokumen', 'No. Dokumen', 'text', false, 'Contoh: BLI-SIPLah-S10008006621-1');
            $input('Tgl_Dokumen', 'Tgl. Dokumen', 'date');
            $input('Nama_Penyedia', 'Nama Penyedia', 'text', false, 'Contoh: ERA BARU DIGITAMA');
            $input('Asal_Anggaran', 'Asal Anggaran', 'text', false, 'Contoh: BOSREG');
            $input('Asal_Perolehan', 'Asal Perolehan', 'text', true, 'Contoh: Dinas Pendidikan Prov');
            $input('Tgl_Perolehan', 'Tgl. Perolehan', 'date', true);
            $input('Tahun_Perolehan', 'Tahun Perolehan', 'number', true, 'Contoh: 2026', false, 'step="1"');
            $input('Simas', 'Simas', 'text', false, 'Kode SIMAS (jika ada)');
            ?>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-head"><span class="num">3</span> Identitas Barang</div>
        <div class="form-row">
            <?php
            $select('Id_Kategori', 'Jenis / Kategori', $comp_model->barang_Id_Kategori_option_list());
            $input('Nama_Barang', 'Nama Barang', 'text', true, 'Contoh: AC Split 2PK');
            $input('Merek', 'Merk', 'text', true, 'Contoh: PANASONIC');
            $input('Kode_Barang_108', 'Kode Barang 108', 'text', false, 'Contoh: 1.3.2.09.02.03.010');
            $input('Nama_Barang_108', 'Nama Barang 108', 'text', false, 'Nama sesuai kode 108');
            $input('Tipe', 'Type', 'text', false, 'Contoh: CS-PN18');
            $input('Ukuran', 'Ukuran', 'text', false, 'Contoh: 2PK');
            $input('Bahan', 'Bahan', 'text', false, 'Contoh: CAMPURAN');
            $input('Warna', 'Warna', 'text', false, 'Contoh: PUTIH');
            $select('Id_Kondisi', 'Kondisi', $comp_model->barang_Id_Kondisi_option_list());
            $select('Id_Ruangan', 'Ruangan', $comp_model->barang_Id_Ruangan_option_list());
            $input('Deskripsi_Barang', 'Deskripsi Barang', 'text', false, 'Deskripsi singkat barang', true);
            ?>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-head"><span class="num">4</span> Nilai Aset</div>
        <div class="form-row">
            <?php $input('Jumlah_Aset', 'Jumlah', 'number', true, 'Contoh: 2', false, 'step="1" min="0"'); ?>
            <div class="form-group col-xl-4 col-md-6">
                <label class="control-label" for="ctrl-Nilai_Per_Aset">Harga Satuan <?php echo $req; ?></label>
                <div class="input-group">
                    <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                    <input id="ctrl-Nilai_Per_Aset" name="Nilai_Per_Aset" type="text" inputmode="numeric" required="" value="<?php echo $esc($rp($fv('Nilai_Per_Aset'))); ?>" placeholder="Contoh: 10.950.000" class="form-control input-rupiah" />
                </div>
                <small class="form-text text-muted">Subtotal (jumlah &times; harga): Rp <span id="calc-subtotal">0</span></small>
            </div>
            <div class="form-group col-xl-4 col-md-6">
                <label class="control-label" for="ctrl-PPN">PPN <small class="text-muted">(isi sendiri)</small></label>
                <div class="input-group">
                    <div class="input-group-prepend"><span class="input-group-text">Rp</span></div>
                    <input id="ctrl-PPN" name="PPN" type="text" inputmode="numeric" value="<?php echo $esc($rp($fv('PPN'))); ?>" placeholder="0" class="form-control input-rupiah" />
                </div>
                <small class="form-text text-muted">Kosongkan bila tidak ada PPN.</small>
            </div>
            <div class="form-group col-12">
                <div class="total-box">
                    <span class="total-box-label">Harga Total <span class="auto-tag">otomatis</span><small>Jumlah &times; Harga Satuan + PPN</small></span>
                    <span class="total-box-value">Rp <output id="ctrl-Harga_Total">0</output></span>
                </div>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-head"><span class="num">5</span> Data Kendaraan <small>(isi hanya untuk kendaraan)</small></div>
        <div class="form-row">
            <?php
            $input('No_Rangka', 'No. Rangka');
            $input('No_Mesin', 'No. Mesin');
            $input('No_Polisi', 'No. Polisi');
            $input('No_BPKB', 'No. BPKB');
            ?>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-head"><span class="num">6</span> Gambar Barang</div>
        <div class="form-row">
            <div class="form-group col-12">
                <label class="control-label" for="ctrl-Gambar_Barang">Foto barang <?php echo $req; ?></label>
                <div class="dropzone required" input="#ctrl-Gambar_Barang" fieldname="Gambar_Barang" data-multiple="false" dropmsg="Pilih file atau tarik &amp; lepas gambar di sini" btntext="Browse" filesize="3" maximum="1">
                    <input name="Gambar_Barang" id="ctrl-Gambar_Barang" required="" class="dropzone-input form-control" value="<?php echo $esc($fv('Gambar_Barang')); ?>" type="text" />
                    <div class="dz-file-limit animated bounceIn text-center text-danger"></div>
                </div>
                <?php if($mode == 'edit'){ Html :: uploaded_files_list($data['Gambar_Barang'], '#ctrl-Gambar_Barang'); } ?>
            </div>
        </div>
    </div>

    <div class="form-card">
        <div class="form-card-head"><span class="num">7</span> Keterangan</div>
        <div class="form-row">
            <div class="form-group col-12">
                <textarea id="ctrl-Keterangan" name="Keterangan" rows="3" placeholder="Catatan tambahan (opsional)" class="form-control"><?php echo $esc($fv('Keterangan')); ?></textarea>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <div class="form-ajax-status"></div>
        <a class="btn btn-outline-secondary" href="<?php print_link('barang'); ?>">Batal</a>
        <button class="btn btn-primary btn-lg-soft" type="submit">
            <i class="fa fa-check"></i> <?php echo $mode == 'add' ? 'Simpan Barang' : 'Simpan Perubahan'; ?>
        </button>
    </div>

    <script>
    (function(){
        var qty = document.getElementById('ctrl-Jumlah_Aset');
        var price = document.getElementById('ctrl-Nilai_Per_Aset');
        var ppn = document.getElementById('ctrl-PPN');
        var total = document.getElementById('ctrl-Harga_Total');
        var sub = document.getElementById('calc-subtotal');
        var tgl = document.getElementById('ctrl-Tgl_Perolehan');
        var tahun = document.getElementById('ctrl-Tahun_Perolehan');
        if(!qty || !price || !total){ return; }
        function num(v){ v = String(v || '').replace(/[^0-9]/g, ''); return v ? parseInt(v, 10) : 0; }
        function fmt(n){ return n.toLocaleString('id-ID'); }
        function calc(){
            var subtotal = num(qty.value) * num(price.value);
            if(sub){ sub.textContent = fmt(subtotal); }
            total.textContent = fmt(subtotal + (ppn ? num(ppn.value) : 0));
        }
        /* format ribuan otomatis saat mengetik: 10950000 -> 10.950.000 */
        [price, ppn].forEach(function(el){
            if(!el){ return; }
            el.addEventListener('input', function(){
                var raw = el.value.replace(/[^0-9]/g, '');
                el.value = raw === '' ? '' : fmt(parseInt(raw, 10));
                calc();
            });
        });
        qty.addEventListener('input', calc);
        /* tahun perolehan otomatis mengikuti tanggal perolehan */
        if(tgl && tahun){
            tgl.addEventListener('change', function(){
                if(tgl.value && (!tahun.value || tahun.getAttribute('data-auto') === '1')){
                    tahun.value = tgl.value.substring(0, 4);
                    tahun.setAttribute('data-auto', '1');
                }
            });
        }
        calc();
    })();
    </script>
</form>
