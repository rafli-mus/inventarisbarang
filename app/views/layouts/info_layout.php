<!DOCTYPE html>
<html lang="id">
	<head>
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta http-equiv="content-type" content="text/html;charset=utf-8" />
		<title><?php echo $this->get_page_title(); ?></title>
		<link rel="preconnect" href="https://fonts.googleapis.com" /><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
		<?php $this->render_view('pwa_head.php'); ?>
		<?php
			Html ::  page_meta('viewport',META_VIEWPORT);
			Html ::  page_css('font-awesome.min.css');
			Html ::  page_css('animate.css');
			Html ::  page_css('bootstrap-theme-default.css');
			Html ::  page_css('custom-style.css');
			Html ::  page_css('modern-theme.css');
			Html ::  page_js('jquery-3.3.1.min.js');
		?>
	</head>
	<body id="index" class="auth-body">
		<div id="page-wrapper">
			<div id="topbar" class="navbar navbar-expand-md fixed-top navbar-dark bg-dark">
				<div class="container-fluid">
					<a class="navbar-brand" href="<?php print_link(user_login_status() ? HOME_PAGE : '') ?>">
						<img class="img-responsive brand-logo" src="<?php print_link(SITE_LOGO); ?>" alt="Logo SMAN Ambulu" />
						<span class="brand-text"><strong>Inventaris Aset</strong><small>SMAN Ambulu</small></span>
					</a>
				</div>
			</div>
			<div id="main-content">
				<div id="page-content">
					<?php $this->render_body();?>
				</div>
				<?php $this->render_view('appfooter.php'); ?>
			</div>
		</div>
		<?php
			Html ::  page_js('popper.js');
			Html ::  page_js('bootstrap-4.3.1.min.js');
		?>
		<?php $this->render_view('pwa_footer.php'); ?>
	</body>
</html>
