<div class="login-page">
	<div class="login-card animated fadeInUp">
		<div class="login-brand">
			<span class="auth-icon"><i class="fa fa-lock"></i></span>
			<h3>Buat Password Baru</h3>
			<p>Gunakan minimal 6 karakter. Kombinasi huruf dan angka lebih aman.</p>
		</div>
		<?php $page_link = $this->set_current_page_link(); ?>
		<?php $this :: display_page_errors(); ?>
		<form method="post" action="<?php print_link($page_link); ?>">
			<?php Html::csrf_token(); ?>
			<div class="form-group">
				<label class="control-label" for="txtpass">Password baru</label>
				<div class="input-group">
					<div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-lock"></i></span></div>
					<input placeholder="Password baru" required minlength="6" class="form-control" name="password" id="txtpass" type="password" autocomplete="new-password" />
				</div>
			</div>
			<div class="form-group">
				<label class="control-label" for="txtcpass">Ulangi password baru</label>
				<div class="input-group">
					<div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-check"></i></span></div>
					<input placeholder="Ketik ulang password" required minlength="6" class="form-control" name="cpassword" id="txtcpass" type="password" autocomplete="new-password" />
				</div>
			</div>
			<button class="btn btn-primary btn-block btn-login" type="submit">Simpan Password <i class="fa fa-check"></i></button>
		</form>
		<div class="auth-foot">
			<a href="<?php print_link(''); ?>"><i class="fa fa-arrow-left"></i> Kembali ke halaman login</a>
		</div>
	</div>
</div>
