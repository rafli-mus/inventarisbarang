<div class="login-page">
	<div class="login-card animated fadeInUp text-center">
		<div class="login-brand">
			<span class="auth-icon auth-icon-err"><i class="fa fa-times"></i></span>
			<h3>Reset Password Gagal</h3>
			<p><?php echo !empty($this->view_data) && is_string($this->view_data) ? htmlspecialchars($this->view_data) : 'Link reset tidak valid atau sudah kedaluwarsa. Silakan minta link baru.'; ?></p>
		</div>
		<a href="<?php print_link('passwordmanager'); ?>" class="btn btn-primary btn-block btn-login">Minta Link Baru</a>
		<div class="auth-foot">
			<a href="<?php print_link(''); ?>"><i class="fa fa-arrow-left"></i> Kembali ke halaman login</a>
		</div>
	</div>
</div>
