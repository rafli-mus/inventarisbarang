<?php $dev_link = $this->view_data; ?>
<div class="login-page">
	<div class="login-card animated fadeInUp text-center">
		<div class="login-brand">
			<span class="auth-icon auth-icon-ok"><i class="fa fa-envelope-open"></i></span>
			<h3>Cek Email Anda</h3>
			<p>Jika email tersebut terdaftar, link untuk membuat password baru sudah dikirim. Ikuti link di email untuk melanjutkan.</p>
		</div>
		<?php if(!empty($dev_link)){ ?>
		<div class="auth-dev">
			<b>Mode pengembangan (localhost):</b> email belum bisa dikirim dari komputer lokal, jadi link reset ditampilkan di sini.
			<a class="btn btn-sm btn-outline-secondary btn-block mt-2" href="<?php echo htmlspecialchars($dev_link, ENT_QUOTES, 'UTF-8'); ?>">Buka link reset password</a>
		</div>
		<?php } ?>
		<a href="<?php print_link(''); ?>" class="btn btn-primary btn-block btn-login">Kembali ke Login</a>
	</div>
</div>
