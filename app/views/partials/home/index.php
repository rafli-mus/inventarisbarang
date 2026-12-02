<?php
$page_id = null;
$comp_model = new SharedController;
$current_page = $this->set_current_page_link();
$ringkasan = $comp_model->dashboard_ringkasan();
$per_kondisi = $comp_model->dashboard_per_kondisi();
$terbaru = $comp_model->dashboard_terbaru(5);
$count_ruang = $comp_model->getcount_ruang();
$count_user = $comp_model->getcount_user();
$total_jenis = (int)$ringkasan['jenis'];
$can_add = ACL::is_allowed("barang/add");
?>
<div class="page page-home">
    <div class="container-fluid">
        <div class="home-hero">
            <img class="home-hero-logo" src="<?php print_link(SITE_LOGO); ?>" alt="Logo SMAN Ambulu" />
            <div class="home-hero-text">
                <span class="home-hero-kicker">Selamat datang, <?php echo htmlspecialchars(ucwords(USER_NAME)); ?></span>
                <h2>Sistem Inventaris Aset <span>SMAN Ambulu</span></h2>
                <p>Kelola, awasi, dan telusuri kondisi seluruh aset sekolah dalam satu tempat: dari data pengadaan, lokasi ruangan, hingga nilai aset.</p>
                <div class="home-hero-actions">
                    <a class="btn btn-light" href="<?php print_link('barang'); ?>"><i class="fa fa-cubes"></i> Lihat Data Barang</a>
                    <?php if($can_add){ ?>
                    <a class="btn btn-outline-light" href="<?php print_link('barang/add'); ?>"><i class="fa fa-plus"></i> Tambah Barang</a>
                    <?php } ?>
                </div>
            </div>
        </div>

        <div class="row stat-cards">
            <div class="col-xl-3 col-sm-6 mb-4">
                <a class="stat-card stat-card-green" href="<?php print_link("barang") ?>">
                    <span class="stat-card-icon"><i class="fa fa-cubes"></i></span>
                    <span class="stat-card-body">
                        <span class="stat-card-label">Data Barang</span>
                        <span class="stat-card-value"><?php echo number_format($total_jenis, 0, ',', '.'); ?></span>
                        <span class="stat-card-note"><?php echo number_format((float)$ringkasan['unit'], 0, ',', '.'); ?> unit</span>
                    </span>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6 mb-4">
                <a class="stat-card stat-card-dark" href="<?php print_link("barang") ?>">
                    <span class="stat-card-icon"><i class="fa fa-money"></i></span>
                    <span class="stat-card-body">
                        <span class="stat-card-label">Total Nilai Aset</span>
                        <span class="stat-card-value stat-card-money" title="Rp <?php echo number_format((float)$ringkasan['nilai'], 0, ',', '.'); ?>"><?php echo rupiah_singkat($ringkasan['nilai']); ?></span>
                        <span class="stat-card-note">termasuk PPN</span>
                    </span>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6 mb-4">
                <a class="stat-card stat-card-gold" href="<?php print_link("ruang") ?>">
                    <span class="stat-card-icon"><i class="fa fa-building"></i></span>
                    <span class="stat-card-body">
                        <span class="stat-card-label">Ruangan</span>
                        <span class="stat-card-value"><?php echo (int)$count_ruang; ?></span>
                        <span class="stat-card-note">lokasi penyimpanan</span>
                    </span>
                </a>
            </div>
            <div class="col-xl-3 col-sm-6 mb-4">
                <a class="stat-card stat-card-blue" href="<?php print_link("user") ?>">
                    <span class="stat-card-icon"><i class="fa fa-users"></i></span>
                    <span class="stat-card-body">
                        <span class="stat-card-label">Pengguna</span>
                        <span class="stat-card-value"><?php echo (int)$count_user; ?></span>
                        <span class="stat-card-note">akun aktif</span>
                    </span>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-5 mb-4">
                <div class="info-card h-100">
                    <div class="info-card-head"><i class="fa fa-heartbeat"></i> Kondisi Barang</div>
                    <div class="kondisi-list">
                        <?php if(empty($per_kondisi)){ ?>
                        <p class="text-muted p-3 mb-0">Belum ada data barang.</p>
                        <?php } ?>
                        <?php foreach((array)$per_kondisi as $k){
                            $pct = $total_jenis > 0 ? round($k['jumlah'] * 100 / $total_jenis) : 0;
                            $nm = (string)$k['Kondisi'];
                            $cls = 'bar-muted';
                            if(stripos($nm, 'baik') !== false){ $cls = 'bar-ok'; }
                            elseif(stripos($nm, 'ringan') !== false || stripos($nm, 'perbaikan') !== false){ $cls = 'bar-warn'; }
                            elseif(stripos($nm, 'rusak') !== false || stripos($nm, 'hilang') !== false || stripos($nm, 'tidak') !== false){ $cls = 'bar-bad'; }
                        ?>
                        <a class="kondisi-row" href="<?php print_link('barang/index/Id_Kondisi/' . urlencode($k['Id_Kondisi']) . '?tag=Kondisi&label=' . urlencode($nm)); ?>">
                            <span class="kondisi-name"><?php echo htmlspecialchars($nm); ?></span>
                            <span class="kondisi-bar"><span class="<?php echo $cls; ?>" style="width: <?php echo max(3, $pct); ?>%"></span></span>
                            <span class="kondisi-num"><?php echo (int)$k['jumlah']; ?> <small>data</small></span>
                        </a>
                        <?php } ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-7 mb-4">
                <div class="info-card h-100">
                    <div class="info-card-head d-flex justify-content-between align-items-center">
                        <span><i class="fa fa-clock-o"></i> Perolehan Terbaru</span>
                        <a class="small font-weight-bold" href="<?php print_link('barang'); ?>">Lihat semua <i class="fa fa-angle-right"></i></a>
                    </div>
                    <div class="recent-list">
                        <?php if(empty($terbaru)){ ?>
                        <p class="text-muted p-3 mb-0">Belum ada data barang.</p>
                        <?php } ?>
                        <?php foreach((array)$terbaru as $b){ ?>
                        <a class="recent-row" href="<?php print_link('barang/view/' . urlencode($b['Id_Barang'])); ?>">
                            <span class="thumb recent-thumb"><?php if(!empty($b['Gambar_Barang'])){ ?><img src="<?php echo htmlspecialchars(media_url(explode(',', $b['Gambar_Barang'])[0]), ENT_QUOTES, 'UTF-8'); ?>" loading="lazy" alt="" onerror="this.remove()" /><?php } ?></span>
                            <span class="recent-main">
                                <b><?php echo htmlspecialchars(trim((string)$b['Nama_Barang'])); ?></b>
                                <small><?php echo htmlspecialchars(format_tanggal_id($b['Tgl_Perolehan'])); ?> &middot; <?php echo htmlspecialchars((string)$b['Ruangan']); ?></small>
                            </span>
                            <span class="recent-value">Rp <?php echo number_format(hitung_total_aset($b['Jumlah_Aset'], $b['Nilai_Per_Aset'], $b['PPN']), 0, ',', '.'); ?></span>
                        </a>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
