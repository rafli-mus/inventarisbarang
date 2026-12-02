<?php
$comp_model = new SharedController;
$page_element_id = "edit-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
$data = $this->view_data;
$page_id = $this->route->page_id;
$show_header = $this->show_header;
$view_title = $this->view_title;
$redirect_to = $this->redirect_to;
$mode = 'edit';
?>
<section class="page page-barang-form" id="<?php echo $page_element_id; ?>" data-page-type="edit" data-display-type="" data-page-url="<?php print_link($current_page); ?>">
    <?php if( $show_header == true ){ ?>
    <div class="page-head">
        <div class="container-fluid">
            <div class="page-head-row">
                <div class="page-head-title">
                    <a class="back-link" href="<?php print_link("barang/view/$page_id"); ?>" title="Kembali ke detail"><i class="fa fa-arrow-left"></i></a>
                    <div>
                        <h4 class="record-title">Edit Barang</h4>
                        <p class="page-head-sub">Perbarui data aset. Kolom bertanda <span class="text-danger">*</span> wajib diisi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php } ?>
    <div class="page-body">
        <div class="container-fluid">
            <?php $this :: display_page_errors(); ?>
            <div class="animated fadeIn page-content">
                <?php if(!empty($data)){ include __DIR__ . '/_form.php'; } else { ?>
                <div class="empty-state"><i class="fa fa-ban"></i><h5>Data tidak ditemukan</h5></div>
                <?php } ?>
            </div>
        </div>
    </div>
</section>
