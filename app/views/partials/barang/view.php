<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("barang/add");
$can_edit = ACL::is_allowed("barang/edit");
$can_view = ACL::is_allowed("barang/view");
$can_delete = ACL::is_allowed("barang/delete");
?>
<?php
$comp_model = new SharedController;
$page_element_id = "view-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
//Page Data Information from Controller
$data = $this->view_data;
$page_id = $this->route->page_id; //Page id from url
$view_title = $this->view_title;
$show_header = $this->show_header;
$show_edit_btn = $this->show_edit_btn;
$show_delete_btn = $this->show_delete_btn;
$show_export_btn = $this->show_export_btn;

/* helper kecil untuk satu baris informasi */
if(!function_exists('barang_info_row')){
    function barang_info_row($label, $valueHtml, $full = false){
        echo '<div class="info-item'.($full ? ' info-item-full' : '').'"><div class="info-label">'.$label.'</div><div class="info-value">'.$valueHtml.'</div></div>';
    }
}
?>
<section class="page page-barang-view" id="<?php echo $page_element_id; ?>" data-page-type="view" data-display-type="table" data-page-url="<?php print_link($current_page); ?>">
    <?php if( $show_header == true ){ ?>
    <div class="page-head">
        <div class="container">
            <div class="page-head-row">
                <div class="page-head-title">
                    <a class="back-link" href="<?php print_link('barang'); ?>" title="Kembali ke daftar"><i class="fa fa-arrow-left"></i></a>
                    <div>
                        <h4 class="record-title">Detail Barang</h4>
                        <p class="page-head-sub">Informasi lengkap aset sesuai Kartu Inventaris Barang</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
    <div class="page-body">
        <div class="container">
            <?php $this :: display_page_errors(); ?>
            <div class="animated fadeIn page-content">
                <?php
                if(!empty($data)){
                    $rec_id = (!empty($data['Id_Barang']) ? urlencode($data['Id_Barang']) : null);
                    $jumlah = parse_angka($data['Jumlah_Aset']);
                    $harga_satuan = parse_angka($data['Nilai_Per_Aset']);
                    $ppn = parse_angka(isset($data['PPN']) ? $data['PPN'] : 0);
                    $subtotal = $jumlah * $harga_satuan;
                    $harga_total = $subtotal + $ppn;
                    $kib_list = kib_options();
                    $kib_label = isset($kib_list[$data['KIB']]) ? $kib_list[$data['KIB']] : $data['KIB'];
                    $kondisi = (string)$data['kondisi_Kondisi'];
                    $kondisi_cls = 'badge-secondary';
                    if(stripos($kondisi,'baik') !== false && stripos($kondisi,'rusak') === false){ $kondisi_cls = 'badge-success'; }
                    elseif(stripos($kondisi,'ringan') !== false){ $kondisi_cls = 'badge-warning'; }
                    elseif(stripos($kondisi,'rusak') !== false){ $kondisi_cls = 'badge-danger'; }
                    $has_vehicle = (trim($data['No_Rangka'].$data['No_Mesin'].$data['No_Polisi'].$data['No_BPKB']) !== '');
                ?>
                <div id="page-report-body">
                    <!-- Kartu utama -->
                    <div class="detail-hero">
                        <div class="detail-photo"><?php if(trim((string)$data['Gambar_Barang']) !== ''){ Html :: page_img($data['Gambar_Barang'],null,null,1); } else { ?><img src="<?php print_link('assets/images/no-image-available.png'); ?>" alt="" /><?php } ?></div>
                        <div class="detail-summary">
                            <div class="detail-chips">
                                <span class="chip chip-id">#<?php echo $data['Id_Barang']; ?></span>
                                <span class="chip chip-kib">KIB <?php echo htmlspecialchars((string)$data['KIB']); ?></span>
                                <span class="chip chip-cat"><i class="fa fa-tag"></i> <?php echo htmlspecialchars((string)$data['kategori_Kategori']); ?></span>
                                <span class="badge <?php echo $kondisi_cls; ?> badge-condition"><?php echo htmlspecialchars($kondisi); ?></span>
                            </div>
                            <h3 class="detail-title"><?php echo htmlspecialchars((string)$data['Nama_Barang']); ?></h3>
                            <p class="detail-sub">
                                <?php echo val_or_dash($data['Merek']); ?>
                                <?php if(trim((string)$data['Tipe']) !== ''){ echo ' &middot; '.htmlspecialchars((string)$data['Tipe']); } ?>
                            </p>
                            <div class="stat-row">
                                <div class="stat"><span class="stat-label">Jumlah</span><span class="stat-value"><?php echo number_format($jumlah,0,',','.'); ?> <small>unit</small></span></div>
                                <div class="stat"><span class="stat-label">Harga Satuan</span><span class="stat-value"><?php echo format_rupiah($data['Nilai_Per_Aset']); ?></span></div>
                                <div class="stat"><span class="stat-label">PPN</span><span class="stat-value"><?php echo format_rupiah($ppn); ?></span></div>
                                <div class="stat stat-accent"><span class="stat-label">Harga Total</span><span class="stat-value"><?php echo 'Rp '.number_format($harga_total,0,',','.'); ?></span></div>
                            </div>
                            <div class="detail-actions">
                                <?php if($can_edit){ ?>
                                <a class="btn btn-primary" href="<?php print_link("barang/edit/$rec_id"); ?>"><i class="fa fa-edit"></i> Edit</a>
                                <?php } ?>
                                <?php if($can_delete){ ?>
                                <a class="btn btn-soft-danger record-delete-btn" href="<?php print_link("barang/delete/$rec_id/?csrf_token=$csrf_token&redirect=barang"); ?>" data-prompt-msg="Yakin ingin menghapus data barang ini?" data-display-style="modal"><i class="fa fa-trash"></i> Hapus</a>
                                <?php } ?>
                                <div class="dropdown export-btn-holder d-inline-block">
                                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fa fa-download"></i> Export</button>
                                    <div class="dropdown-menu">
                                        <?php $export_print_link = $this->set_current_page_link(array('format' => 'print')); ?>
                                        <a class="dropdown-item export-link-btn" data-format="print" href="<?php print_link($export_print_link); ?>" target="_blank"><img src="<?php print_link('assets/images/print.png') ?>" class="mr-2" /> PRINT</a>
                                        <?php $export_pdf_link = $this->set_current_page_link(array('format' => 'pdf')); ?>
                                        <a class="dropdown-item export-link-btn" data-format="pdf" href="<?php print_link($export_pdf_link); ?>" target="_blank"><img src="<?php print_link('assets/images/pdf.png') ?>" class="mr-2" /> PDF</a>
                                        <?php $export_word_link = $this->set_current_page_link(array('format' => 'word')); ?>
                                        <a class="dropdown-item export-link-btn" data-format="word" href="<?php print_link($export_word_link); ?>" target="_blank"><img src="<?php print_link('assets/images/doc.png') ?>" class="mr-2" /> WORD</a>
                                        <?php $export_csv_link = $this->set_current_page_link(array('format' => 'csv')); ?>
                                        <a class="dropdown-item export-link-btn" data-format="csv" href="<?php print_link($export_csv_link); ?>" target="_blank"><img src="<?php print_link('assets/images/csv.png') ?>" class="mr-2" /> CSV</a>
                                        <?php $export_excel_link = $this->set_current_page_link(array('format' => 'excel')); ?>
                                        <a class="dropdown-item export-link-btn" data-format="excel" href="<?php print_link($export_excel_link); ?>" target="_blank"><img src="<?php print_link('assets/images/xsl.png') ?>" class="mr-2" /> EXCEL</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Identitas barang -->
                        <div class="col-lg-6 mb-4">
                            <div class="info-card">
                                <div class="info-card-head"><i class="fa fa-cube"></i> Identitas Barang</div>
                                <div class="info-grid">
                                    <?php
                                    barang_info_row('Kode Barang 108', val_or_dash($data['Kode_Barang_108']));
                                    barang_info_row('Nama Barang 108', val_or_dash($data['Nama_Barang_108']));
                                    barang_info_row('Nama Barang', val_or_dash($data['Nama_Barang']));
                                    barang_info_row('Kategori', val_or_dash($data['kategori_Kategori']));
                                    barang_info_row('Merk', val_or_dash($data['Merek']));
                                    barang_info_row('Type', val_or_dash($data['Tipe']));
                                    barang_info_row('Ukuran', val_or_dash($data['Ukuran']));
                                    barang_info_row('Bahan', val_or_dash($data['Bahan']));
                                    barang_info_row('Warna', val_or_dash($data['Warna']));
                                    barang_info_row('Kondisi', '<span class="badge '.$kondisi_cls.'">'.htmlspecialchars($kondisi).'</span>');
                                    barang_info_row('Deskripsi Barang', val_or_dash($data['Deskripsi_Barang']), true);
                                    ?>
                                </div>
                            </div>
                        </div>
                        <!-- Pengadaan -->
                        <div class="col-lg-6 mb-4">
                            <div class="info-card">
                                <div class="info-card-head"><i class="fa fa-file-text-o"></i> Pengadaan &amp; Dokumen</div>
                                <div class="info-grid">
                                    <?php
                                    barang_info_row('No. Dokumen', val_or_dash($data['No_Dokumen']), true);
                                    barang_info_row('Tgl. Dokumen', htmlspecialchars(format_tanggal_id($data['Tgl_Dokumen'])));
                                    barang_info_row('Tgl. Perolehan', htmlspecialchars(format_tanggal_id($data['Tgl_Perolehan'])));
                                    barang_info_row('Nama Penyedia', val_or_dash($data['Nama_Penyedia']), true);
                                    barang_info_row('Asal Anggaran', val_or_dash($data['Asal_Anggaran']));
                                    barang_info_row('Asal Perolehan', val_or_dash($data['Asal_Perolehan']));
                                    barang_info_row('Tahun Perolehan', val_or_dash($data['Tahun_Perolehan']));
                                    barang_info_row('Simas', val_or_dash($data['Simas']));
                                    ?>
                                </div>
                            </div>
                        </div>
                        <!-- Nilai -->
                        <div class="col-lg-6 mb-4">
                            <div class="info-card">
                                <div class="info-card-head"><i class="fa fa-money"></i> Nilai Aset</div>
                                <div class="info-grid">
                                    <?php
                                    barang_info_row('Jumlah', number_format($jumlah,0,',','.'));
                                    barang_info_row('Harga Satuan', htmlspecialchars(format_rupiah($data['Nilai_Per_Aset'])));
                                    barang_info_row('Subtotal (Jumlah × Harga)', htmlspecialchars(format_rupiah($subtotal)));
                                    barang_info_row('PPN', htmlspecialchars(format_rupiah($ppn)));
                                    barang_info_row('Harga Total', '<strong>Rp '.number_format($harga_total,0,',','.').'</strong>', true);
                                    ?>
                                </div>
                            </div>
                        </div>
                        <!-- Lokasi -->
                        <div class="col-lg-6 mb-4">
                            <div class="info-card">
                                <div class="info-card-head"><i class="fa fa-map-marker"></i> Lokasi</div>
                                <div class="info-grid">
                                    <?php
                                    barang_info_row('Kab/Kota', htmlspecialchars(SCHOOL_KABKOTA));
                                    barang_info_row('KIB', htmlspecialchars($kib_label));
                                    barang_info_row('Kode Lokasi', htmlspecialchars(SCHOOL_KODE_LOKASI));
                                    barang_info_row('Nama Lokasi', htmlspecialchars(SCHOOL_NAMA_LOKASI));
                                    barang_info_row('Ruangan', val_or_dash($data['ruang_Ruangan']), true);
                                    ?>
                                </div>
                            </div>
                        </div>
                        <?php if($has_vehicle){ ?>
                        <!-- Kendaraan -->
                        <div class="col-lg-6 mb-4">
                            <div class="info-card">
                                <div class="info-card-head"><i class="fa fa-car"></i> Data Kendaraan</div>
                                <div class="info-grid">
                                    <?php
                                    barang_info_row('No. Rangka', val_or_dash($data['No_Rangka']));
                                    barang_info_row('No. Mesin', val_or_dash($data['No_Mesin']));
                                    barang_info_row('No. Polisi', val_or_dash($data['No_Polisi']));
                                    barang_info_row('No. BPKB', val_or_dash($data['No_BPKB']));
                                    ?>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        <!-- Keterangan -->
                        <div class="col-lg-<?php echo $has_vehicle ? '6' : '12'; ?> mb-4">
                            <div class="info-card">
                                <div class="info-card-head"><i class="fa fa-sticky-note-o"></i> Keterangan</div>
                                <div class="info-note"><?php echo trim((string)$data['Keterangan']) === '' ? '<span class="text-muted">Tidak ada keterangan.</span>' : nl2br(htmlspecialchars((string)$data['Keterangan'])); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } else { ?>
                <div class="empty-state">
                    <i class="fa fa-ban"></i>
                    <h5>Data tidak ditemukan</h5>
                    <p><a href="<?php print_link('barang'); ?>">Kembali ke daftar barang</a></p>
                </div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
