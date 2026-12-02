<?php /* Meta untuk aplikasi (PWA): bisa di-install di HP / laptop dari browser */ ?>
<meta name="theme-color" content="<?php echo META_THEME_COLOR; ?>" />
<meta name="application-name" content="<?php echo SITE_SHORT_NAME; ?>" />
<meta name="mobile-web-app-capable" content="yes" />
<meta name="apple-mobile-web-app-capable" content="yes" />
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent" />
<meta name="apple-mobile-web-app-title" content="<?php echo SITE_SHORT_NAME; ?>" />
<link rel="manifest" href="<?php print_link('manifest.webmanifest'); ?>" />
<link rel="icon" type="image/png" sizes="192x192" href="<?php print_link('assets/images/icon-192.png'); ?>" />
<link rel="shortcut icon" href="<?php print_link(SITE_FAVICON); ?>" />
<link rel="apple-touch-icon" href="<?php print_link('assets/images/apple-touch-icon.png'); ?>" />
