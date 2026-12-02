<?php
/**
 * Template bersama halaman Tambah / Edit / Detail untuk Kategori, Kondisi, Ruang.
 * Variabel dari file pemanggil:
 *   $mc = array(
 *     'path'  => 'kategori',          // url & nama tabel
 *     'title' => 'Kategori',          // judul
 *     'id'    => 'Id_Kategori',       // kolom primary key
 *     'field' => 'Kategori',          // kolom nama
 *     'icon'  => 'fa-tags',
 *     'desc'  => 'Penjelasan singkat',
 *     'help'  => 'Contoh isian',
 *   );
 *   $mode = 'add' | 'edit' | 'view'
 */
$csrf_token = Csrf::$token;
$current_page = $this->set_current_page_link();
$page_id = $this->route->page_id;
$data = ($mode == 'add') ? array() : (array)$this->view_data;
$path = $mc['path'];
$esc = function($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
$value = ($mode == 'add') ? $this->set_field_value($mc['field'], '') : (isset($data[$mc['field']]) ? $data[$mc['field']] : '');
$rec_id = isset($data[$mc['id']]) ? urlencode($data[$mc['id']]) : '';
$titles = array('add' => 'Tambah ' . $mc['title'], 'edit' => 'Ubah ' . $mc['title'], 'view' => 'Detail ' . $mc['title']);
$jumlah_barang = 0;
if($mode == 'view' && $rec_id !== ''){
	$comp_model = new SharedController;
	$jumlah_barang = $comp_model->count_barang_by($mc['id'], $data[$mc['id']]);
}
?>
<section class="page page-master-form" data-page-type="<?php echo $mode; ?>" data-page-url="<?php print_link($current_page); ?>">
	<div class="page-head">
		<div class="container">
			<div class="page-head-row">
				<div class="page-head-title">
					<a class="back-link" href="<?php print_link($path); ?>" title="Kembali ke daftar"><i class="fa fa-arrow-left"></i></a>
					<div>
						<h4 class="record-title"><?php echo $titles[$mode]; ?></h4>
						<p class="page-head-sub"><?php echo $esc($mc['desc']); ?></p>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="page-body">
		<div class="container">
			<?php $this :: display_page_errors(); ?>
			<div class="master-card animated fadeIn page-content">
				<div class="master-card-icon"><i class="fa <?php echo $mc['icon']; ?>"></i></div>
				<?php if($mode == 'view'){ ?>
					<?php if(empty($data)){ ?>
						<div class="empty-state"><i class="fa fa-ban"></i><h5>Data tidak ditemukan</h5></div>
					<?php } else { ?>
					<div class="master-card-body">
						<span class="chip chip-id">#<?php echo $esc($data[$mc['id']]); ?></span>
						<h3 class="master-card-title"><?php echo $esc($value); ?></h3>
						<a class="count-pill<?php echo $jumlah_barang ? '' : ' count-pill-empty'; ?>" href="<?php print_link('barang/index/' . $mc['id'] . '/' . $rec_id . '?tag=' . urlencode($mc['title']) . '&label=' . urlencode($value)); ?>">
							<i class="fa fa-cubes"></i> <?php echo (int)$jumlah_barang; ?> barang memakai <?php echo strtolower($mc['title']); ?> ini
						</a>
						<div class="master-card-actions">
							<?php if(ACL::is_allowed("$path/edit")){ ?>
							<a class="btn btn-primary" href="<?php print_link("$path/edit/$rec_id"); ?>"><i class="fa fa-pencil"></i> Ubah</a>
							<?php } ?>
							<?php if(ACL::is_allowed("$path/delete")){ ?>
							<a class="btn btn-soft-danger record-delete-btn" href="<?php print_link("$path/delete/$rec_id/?csrf_token=$csrf_token&redirect=$path"); ?>" data-prompt-msg="Yakin ingin menghapus data ini?" data-display-style="modal"><i class="fa fa-trash"></i> Hapus</a>
							<?php } ?>
							<a class="btn btn-outline-secondary" href="<?php print_link($path); ?>">Kembali</a>
						</div>
						<?php if($jumlah_barang){ ?>
						<p class="master-note"><i class="fa fa-info-circle"></i> Data ini tidak bisa dihapus selama masih dipakai oleh barang.</p>
						<?php } ?>
					</div>
					<?php } ?>
				<?php } else { ?>
				<form novalidate role="form" class="form page-form needs-validation master-card-body" action="<?php print_link($mode == 'add' ? "$path/add?csrf_token=$csrf_token" : "$path/edit/$page_id/?csrf_token=$csrf_token"); ?>" method="post">
					<div class="form-group">
						<label class="control-label" for="ctrl-<?php echo $mc['field']; ?>">Nama <?php echo strtolower($mc['title']); ?> <span class="text-danger">*</span></label>
						<input id="ctrl-<?php echo $mc['field']; ?>" name="<?php echo $mc['field']; ?>" value="<?php echo $esc($value); ?>" type="text" required="" autofocus placeholder="<?php echo $esc($mc['help']); ?>" class="form-control form-control-lg" />
						<small class="form-text text-muted"><?php echo $esc($mc['help']); ?></small>
					</div>
					<div class="form-ajax-status"></div>
					<div class="master-card-actions">
						<button class="btn btn-primary" type="submit"><i class="fa fa-check"></i> Simpan</button>
						<a class="btn btn-outline-secondary" href="<?php print_link($path); ?>">Batal</a>
					</div>
				</form>
				<?php } ?>
			</div>
		</div>
	</div>
</section>
