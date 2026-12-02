<?php /* Daftarkan service worker + tombol "Install Aplikasi" */ ?>
<script>
(function(){
	if(!('serviceWorker' in navigator)){ return; }
	// service worker hanya jalan di https:// atau localhost
	window.addEventListener('load', function(){
		navigator.serviceWorker.register('<?php echo SITE_ADDR; ?>sw.js', { scope: '<?php echo SITE_ADDR; ?>' }).catch(function(){});
	});
	var deferred = null;
	var btn = document.getElementById('pwa-install-btn');
	window.addEventListener('beforeinstallprompt', function(e){
		e.preventDefault();
		deferred = e;
		if(btn){ btn.hidden = false; }
	});
	if(btn){
		btn.addEventListener('click', function(){
			if(!deferred){ return; }
			deferred.prompt();
			deferred.userChoice.finally(function(){ deferred = null; btn.hidden = true; });
		});
	}
	window.addEventListener('appinstalled', function(){ if(btn){ btn.hidden = true; } });
})();
</script>
