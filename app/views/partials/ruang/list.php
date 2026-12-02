<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("ruang/add");
$can_edit = ACL::is_allowed("ruang/edit");
$can_view = ACL::is_allowed("ruang/view");
$can_delete = ACL::is_allowed("ruang/delete");
?>
<?php
$comp_model = new SharedController;
$page_element_id = "list-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
//Page Data From Controller
$view_data = $this->view_data;
$records = $view_data->records;
$record_count = $view_data->record_count;
$total_records = $view_data->total_records;
$field_name = $this->route->field_name;
$field_value = $this->route->field_value;
$view_title = $this->view_title;
$show_header = $this->show_header;
$show_footer = $this->show_footer;
$show_pagination = $this->show_pagination;
?>
<section class="page page-ruang-list" id="<?php echo $page_element_id; ?>" data-page-type="list" data-display-type="table" data-page-url="<?php print_link($current_page); ?>">
    <?php if( $show_header == true ){ ?>
    <div class="page-head">
        <div class="container-fluid">
            <div class="page-head-row">
                <div class="page-head-title">
                    <span class="page-head-icon"><i class="fa fa-building"></i></span>
                    <div>
                        <h4 class="record-title">Ruang</h4>
                        <p class="page-head-sub"><?php echo number_format($total_records, 0, ',', '.'); ?> data terdaftar</p>
                    </div>
                </div>
                <div class="page-head-tools">
                    <form class="search" action="<?php print_link('ruang'); ?>" method="get">
                        <div class="input-group search-box">
                            <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-search"></i></span></div>
                            <input value="<?php echo htmlspecialchars((string)get_value('search')); ?>" class="form-control" type="text" name="search" placeholder="Cari ruangan..." />
                        </div>
                    </form>
                    <?php if($can_add){ ?>
                    <a class="btn btn-primary btn-add" href="<?php print_link("ruang/add") ?>">
                        <i class="fa fa-plus"></i> Tambah Ruang
                    </a>
                    <?php } ?>
                </div>
            </div>
            <?php if(!empty($field_name) || !empty($_GET['search'])){ ?>
            <nav class="page-header-breadcrumbs" aria-label="breadcrumb">
                <ul class="breadcrumb">
                    <?php if(!empty($field_name)){ ?>
                    <li class="breadcrumb-item"><a href="<?php print_link('ruang'); ?>"><i class="fa fa-angle-left"></i> Semua</a></li>
                    <li class="breadcrumb-item"><?php echo (get_value("tag") ? get_value("tag") : make_readable($field_name)); ?></li>
                    <li class="breadcrumb-item active"><?php echo (get_value("label") ? get_value("label") : make_readable(urldecode($field_value))); ?></li>
                    <?php } ?>
                    <?php if(get_value("search")){ ?>
                    <li class="breadcrumb-item"><a href="<?php print_link('ruang'); ?>"><i class="fa fa-angle-left"></i> Semua</a></li>
                    <li class="breadcrumb-item">Hasil pencarian</li>
                    <li class="breadcrumb-item active"><?php echo htmlspecialchars((string)get_value("search")); ?></li>
                    <?php } ?>
                </ul>
            </nav>
            <?php } ?>
        </div>
    </div>
    <?php } ?>
    <div class="page-body">

        <div class="container-fluid">
            <?php $this :: display_page_errors(); ?>
            <div class="data-card animated fadeIn page-content">
                <div id="ruang-list-records">
                    <div id="page-report-body" class="table-responsive">
                        <table class="table data-table ruang-table simple-table">
                            <thead>
                                <tr>
                                    <?php if($can_delete){ ?>
                                    <th class="td-checkbox">
                                        <label class="custom-control custom-checkbox custom-control-inline">
                                            <input class="toggle-check-all custom-control-input" type="checkbox" />
                                            <span class="custom-control-label"></span>
                                        </label>
                                    </th>
                                    <?php } ?>
                                    <th class="td-sno">No</th>
                                    <th class="td-Id_Ruangan">Id Ruangan</th>
                                    <th class="td-Ruangan">Ruang</th>
                                    <th class="td-jumlah text-center">Jumlah Barang</th>
                                    <th class="td-btn text-right">Aksi</th>
                                </tr>
                            </thead>
                            <?php if(!empty($records)){ ?>
                            <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                <!--record-->
                                <?php
                                $counter = 0;
                                foreach($records as $data){
                                    $rec_id = (!empty($data['Id_Ruangan']) ? urlencode($data['Id_Ruangan']) : null);
                                    $counter++;
                                ?>
                                <tr>
                                    <?php if($can_delete){ ?>
                                    <td class="td-checkbox">
                                        <label class="custom-control custom-checkbox custom-control-inline">
                                            <input class="optioncheck custom-control-input" name="optioncheck[]" value="<?php echo $data['Id_Ruangan'] ?>" type="checkbox" />
                                            <span class="custom-control-label"></span>
                                        </label>
                                    </td>
                                    <?php } ?>
                                    <td class="td-sno"><?php echo $counter; ?></td>
                                    <td class="td-ident td-Id_Ruangan">
                                        <a class="id-chip" href="<?php print_link("ruang/view/$data[Id_Ruangan]") ?>">#<?php echo $data['Id_Ruangan']; ?></a>
                                    </td>
                                    <td class="td-main td-Ruangan">
                                        <span class="bubble bubble-name"><i class="fa fa-building"></i>
                                            <span <?php if($can_edit){ ?>
                                                data-value="<?php echo htmlspecialchars((string)$data['Ruangan']); ?>"
                                                data-pk="<?php echo $data['Id_Ruangan'] ?>"
                                                data-url="<?php print_link("ruang/editfield/" . urlencode($data['Id_Ruangan'])); ?>"
                                                data-name="Ruangan"
                                                data-title="Ubah Ruang"
                                                data-placement="left"
                                                data-toggle="click"
                                                data-type="text"
                                                data-mode="popover"
                                                data-showbuttons="left"
                                                class="is-editable" <?php } ?>><?php echo htmlspecialchars((string)$data['Ruangan']); ?></span>
                                        </span>
                                    </td>
                                    <td class="td-jumlah text-center">
                                        <a class="count-pill<?php echo ((int)$data['jumlah_barang'] === 0 ? ' count-pill-empty' : ''); ?>" title="Lihat barang" href="<?php print_link('barang/index/Id_Ruangan/' . urlencode($data['Id_Ruangan']) . '?tag=Ruangan&label=' . urlencode($data['Ruangan'])); ?>"><i class="fa fa-cubes"></i> <?php echo (int)$data['jumlah_barang']; ?></a>
                                    </td>
                                    <td class="td-btn text-right">
                                        <?php if($can_view){ ?>
                                        <a class="btn btn-sm btn-soft-success has-tooltip" title="Lihat detail" href="<?php print_link("ruang/view/$rec_id"); ?>">
                                            <i class="fa fa-eye"></i><span class="btn-label"> Lihat</span>
                                        </a>
                                        <?php } ?>
                                        <?php if($can_edit){ ?>
                                        <a class="btn btn-sm btn-soft-info has-tooltip" title="Ubah data" href="<?php print_link("ruang/edit/$rec_id"); ?>">
                                            <i class="fa fa-pencil"></i><span class="btn-label"> Ubah</span>
                                        </a>
                                        <?php } ?>
                                        <?php if($can_delete){ ?>
                                        <a class="btn btn-sm btn-soft-danger has-tooltip record-delete-btn" title="Hapus data ini" href="<?php print_link("ruang/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Yakin ingin menghapus data ruang ini?" data-display-style="modal">
                                            <i class="fa fa-trash"></i><span class="btn-label"> Hapus</span>
                                        </a>
                                        <?php } ?>
                                    </td>
                                </tr>
                                <?php } ?>
                                <!--endrecord-->
                            </tbody>
                            <tbody class="search-data" id="search-data-<?php echo $page_element_id; ?>"></tbody>
                            <?php } ?>
                        </table>
                        <?php if(empty($records)){ ?>
                        <div class="empty-state animated bounce">
                            <i class="fa fa-inbox"></i>
                            <h5>Belum ada data ruang</h5>
                            <p>Data akan muncul di sini setelah ditambahkan.</p>
                        </div>
                        <?php } ?>
                    </div>
                    <?php if( $show_footer && !empty($records)){ ?>
                    <div class="data-card-footer">
                        <div class="footer-tools">
                            <?php if($can_delete){ ?>
                            <button data-prompt-msg="Yakin ingin menghapus data yang dipilih?" data-display-style="modal" data-url="<?php print_link("ruang/delete/{sel_ids}/?csrf_token=$csrf_token&redirect=$current_page"); ?>" class="btn btn-sm btn-danger btn-delete-selected d-none">
                                <i class="fa fa-trash"></i> Hapus Terpilih
                            </button>
                            <?php } ?>
                            <div class="dropup export-btn-holder">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-download"></i> Export
                                </button>
                                <div class="dropdown-menu">
                                    <?php $export_print_link = $this->set_current_page_link(array('format' => 'print')); ?>
                                    <a class="dropdown-item export-link-btn" data-format="print" href="<?php print_link($export_print_link); ?>" target="_blank">
                                        <img src="<?php print_link('assets/images/print.png') ?>" class="mr-2" /> PRINT
                                    </a>
                                    <?php $export_pdf_link = $this->set_current_page_link(array('format' => 'pdf')); ?>
                                    <a class="dropdown-item export-link-btn" data-format="pdf" href="<?php print_link($export_pdf_link); ?>" target="_blank">
                                        <img src="<?php print_link('assets/images/pdf.png') ?>" class="mr-2" /> PDF
                                    </a>
                                    <?php $export_word_link = $this->set_current_page_link(array('format' => 'word')); ?>
                                    <a class="dropdown-item export-link-btn" data-format="word" href="<?php print_link($export_word_link); ?>" target="_blank">
                                        <img src="<?php print_link('assets/images/doc.png') ?>" class="mr-2" /> WORD
                                    </a>
                                    <?php $export_csv_link = $this->set_current_page_link(array('format' => 'csv')); ?>
                                    <a class="dropdown-item export-link-btn" data-format="csv" href="<?php print_link($export_csv_link); ?>" target="_blank">
                                        <img src="<?php print_link('assets/images/csv.png') ?>" class="mr-2" /> CSV
                                    </a>
                                    <?php $export_excel_link = $this->set_current_page_link(array('format' => 'excel')); ?>
                                    <a class="dropdown-item export-link-btn" data-format="excel" href="<?php print_link($export_excel_link); ?>" target="_blank">
                                        <img src="<?php print_link('assets/images/xsl.png') ?>" class="mr-2" /> EXCEL
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="footer-pager">
                            <?php
                            if($show_pagination == true){
                                $pager = new Pagination($total_records, $record_count);
                                $pager->route = $this->route;
                                $pager->show_page_count = true;
                                $pager->show_record_count = true;
                                $pager->show_page_limit =true;
                                $pager->limit_count = $this->limit_count;
                                $pager->show_page_number_list = true;
                                $pager->pager_link_range=5;
                                $pager->render();
                            }
                            ?>
                        </div>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>
