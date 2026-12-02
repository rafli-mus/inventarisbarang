<div class="login-page">
	<div class="login-card animated fadeInUp">
		<div class="login-brand">
			<span class="auth-icon"><i class="fa fa-key"></i></span>
			<h3>Lupa Password?</h3>
			<p>Masukkan email akun Anda. Kami akan mengirimkan link untuk membuat password baru.</p>
		</div>
		<?php $this :: display_page_errors(); ?>
		<form method="post" action="<?php print_link("passwordmanager/postresetlink?csrf_token=" . Csrf::$token); ?>" class="needs-validation">
			<div class="form-group">
				<label class="control-label" for="reset-email">Email terdaftar</label>
				<div class="input-group">
					<div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-envelope"></i></span></div>
					<input id="reset-email" value="<?php echo htmlspecialchars((string)get_form_field_value('email'), ENT_QUOTES, 'UTF-8'); ?>" placeholder="nama@email.com" required="required" class="form-control" name="email" type="email" autocomplete="email" />
				</div>
			</div>
			<button class="btn btn-primary btn-block btn-login" type="submit">Kirim Link Reset <i class="fa fa-paper-plane"></i></button>
		</form>
		<div class="auth-foot">
			<a href="<?php print_link(''); ?>"><i class="fa fa-arrow-left"></i> Kembali ke halaman login</a>
		</div>
		<div class="auth-note"><i class="fa fa-info-circle"></i> Link berlaku 1 hari. Jika email tidak masuk, periksa folder Spam atau hubungi admin.</div>
	</div>
</div>
