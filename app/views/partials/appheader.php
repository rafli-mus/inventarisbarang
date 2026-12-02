<div id="topbar" class="navbar navbar-expand-md fixed-top navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="<?php print_link(HOME_PAGE) ?>">
            <img class="img-responsive brand-logo" src="<?php print_link(SITE_LOGO); ?>" alt="Logo SMAN Ambulu" />
            <span class="brand-text"><strong>Inventaris Aset</strong><small>SMAN Ambulu</small></span>
            </a>
            <?php 
            if(user_login_status() == true ){ 
            ?>
            <button type="button" class="navbar-toggler dropdown-toggle" data-toggle="collapse" data-target=".navbar-responsive-collapse">
            </button>
            <button type="button" id="sidebarCollapse" class="btn btn-dark">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="navbar-collapse collapse navbar-responsive-collapse">
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item"><button type="button" id="pwa-install-btn" class="btn btn-sm btn-install" hidden title="Pasang aplikasi di perangkat ini"><i class="fa fa-download"></i> <span>Install Aplikasi</span></button></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown">
                            <span class="avatar-icon"><i class="fa fa-user"></i></span> 
                            <span>Hi <?php echo ucwords(USER_NAME); ?> !</span>
                        </a>
                        <ul class="dropdown-menu">
                            <a class="dropdown-item" href="<?php print_link('account') ?>"><i class="fa fa-user"></i> My Account</a>
                            <a class="dropdown-item" href="<?php print_link('index/logout?csrf_token=' . Csrf::$token) ?>"><i class="fa fa-sign-out"></i> Logout</a>
                        </ul>
                    </li>
                </ul>
            </div>
            <?php 
            } 
            ?>
        </div>
    </div>
    <?php 
    if(user_login_status() == true ){ 
    ?>
    <nav id="sidebar" class="navbar-dark bg-dark">
        <ul class="nav navbar-nav w-100 flex-column align-self-start">
            <li class="menu-profile text-center nav-item">
                <a class="avatar" href="<?php print_link('account') ?>">
                    <span class="avatar-icon"><i class="fa fa-user"></i></span>
                </a>
                <h5 class="user-name">Hi 
                    <?php echo ucwords(USER_NAME); ?>
                    <small class="user-role"><?php echo ACL::$user_role; ?></small>
                </h5>
            </li>
        </ul>
        <?php Html :: render_menu(Menu :: $navbarsideleft  , "nav navbar-nav w-100 flex-column align-self-start"  , "accordion"); ?>
        <div class="sidebar-mobile-extra">
            <a class="nav-link" href="<?php print_link('account') ?>"><i class="fa fa-user-circle"></i><span class="menu-label">Akun Saya</span></a>
            <a class="nav-link nav-link-logout" href="<?php print_link('index/logout?csrf_token=' . Csrf::$token) ?>"><i class="fa fa-sign-out"></i><span class="menu-label">Keluar</span></a>
        </div>
    </nav>
    <div id="sidebar-backdrop"></div>
    <?php 
    } 
    ?>