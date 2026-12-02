<div class="login-page">
    <div class="login-card animated fadeInUp">
        <div class="login-brand">
            <img src="<?php print_link(SITE_LOGO); ?>" alt="Logo SMAN Ambulu" />
            <h3>Inventaris Aset</h3>
            <p>SMA Negeri Ambulu</p>
        </div>
        <?php $this :: display_page_errors(); ?>
        <form name="loginForm" action="<?php print_link('index/login/?csrf_token=' . Csrf::$token); ?>" class="needs-validation form page-form" method="post">
            <div class="form-group">
                <label class="control-label" for="login-username">Username atau Email</label>
                <div class="input-group">
                    <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-user"></i></span></div>
                    <input id="login-username" placeholder="Masukkan username" name="username" required="required" class="form-control" type="text" />
                </div>
            </div>
            <div class="form-group">
                <label class="control-label" for="login-password">Password</label>
                <div class="input-group">
                    <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-lock"></i></span></div>
                    <input id="login-password" placeholder="Masukkan password" required="required" name="password" class="form-control" type="password" />
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3 login-extra">
                <label class="mb-0"><input value="true" type="checkbox" name="rememberme" /> Ingat saya</label>
                <a href="<?php print_link('passwordmanager') ?>">Lupa password?</a>
            </div>
            <button class="btn btn-primary btn-block btn-login" type="submit">Masuk <i class="fa fa-sign-in"></i></button>
        </form>
    </div>
</div>
