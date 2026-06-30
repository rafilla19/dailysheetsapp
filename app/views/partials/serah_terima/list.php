<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("serah_terima/add");
$can_edit = ACL::is_allowed("serah_terima/edit");
$can_view = ACL::is_allowed("serah_terima/view");
$can_delete = ACL::is_allowed("serah_terima/delete");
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
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="list"  data-display-type="table" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class="py-3 mb-3">
        <div class="container-fluid mt-2">
            <div class="row ">
                <div class="col-sm-10 d-flex align-items-center ">
                    <h3 class="record-title font-weight-bold text-uppercase">Serah Terima Sample</h3>
                </div>
                <div class="col-sm-2 d-flex justify-content-end ">
                    <div class=""><?php if ($can_add) { ?>
                        <?php $modal_id = "modal-" . random_str(); ?>
                        <button data-toggle="modal" data-target="#<?php echo $modal_id ?>" class="btn btn btn btn-dark add-filling">
                            <i class="fa fa-plus"></i>
                            Tambah Serah Terima
                        </button>
                        <div data-backdrop="true" id="<?php echo $modal_id ?>" class="modal fade" role="dialog" aria-labelledby="<?php echo $modal_id ?>" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg tutorial-modal-2" role="document">
                                <div class="modal-content">
                                    <div class="modal-body p-0 reset-grids">
                                        <div class=" ">
                                            <?php
                                            $this->render_page("serah_terima/add");
                                            ?>
                                        </div>
                                    </div>
                                    <div style="top: 5px; right:5px; z-index: 999;" class="position-absolute">
                                        <button type="button" class="btn btn-sm btn-danger" data-dismiss="modal">&times;</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        <style>
                            .tutorial-modal-2 {
                            max-width: 100%; /* Set to your desired width */
                            width: 950px; /* Optional: Specific width */
                            }
                            .tutorial-modal-2 .modal-content {
                            border-radius: 10px;
                            }
                        </style></div>
                    </div>
                    <div class="col-md-12 comp-grid">
                        <div class="">
                            <!-- Page bread crumbs components-->
                            <?php
                            if(!empty($field_name) || !empty($_GET['search'])){
                            ?>
                            <hr class="sm d-block d-sm-none" />
                            <nav class="page-header-breadcrumbs mt-2" aria-label="breadcrumb">
                                <ul class="breadcrumb m-0 p-1">
                                    <?php
                                    if(!empty($field_name)){
                                    ?>
                                    <li class="breadcrumb-item">
                                        <a class="text-decoration-none" href="<?php print_link('filling_kemas'); ?>">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <?php echo (get_value("tag") ? get_value("tag")  :  make_readable($field_name)); ?>
                                    </li>
                                    <li  class="breadcrumb-item active text-capitalize font-weight-bold">
                                        <?php echo (get_value("label") ? get_value("label")  :  make_readable(urldecode($field_value))); ?>
                                    </li>
                                    <?php 
                                    }   
                                    ?>
                                    <?php
                                    if(get_value("search")){
                                    ?>
                                    <li class="breadcrumb-item">
                                        <a class="text-decoration-none" href="<?php print_link('filling_kemas'); ?>">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item text-capitalize">
                                        Search
                                    </li>
                                    <li  class="breadcrumb-item active text-capitalize font-weight-bold"><?php echo get_value("search"); ?></li>
                                    <?php
                                    }
                                    ?>
                                </ul>
                            </nav>
                            <!--End of Page bread crumbs components-->
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        }
        ?>
        <?php
        if( $show_header == true ){
        ?>
        <div  class="bg-light p-3 mb-3 d-none">
            <div class="container-fluid d-none">
                <div class="row d-none">
                    <div class="col-sm-9 ">
                        <h4 class="record-title">Serah Terima</h4>
                    </div>
                    <div class="col-sm-3 ">
                    </div>
                    <div class="col-md-12 comp-grid">
                        <div class="">
                            <!-- Page bread crumbs components-->
                            <?php
                            if(!empty($field_name) || !empty($_GET['search'])){
                            ?>
                            <hr class="sm d-block d-sm-none" />
                            <nav class="page-header-breadcrumbs mt-2" aria-label="breadcrumb">
                                <ul class="breadcrumb m-0 p-1">
                                    <?php
                                    if(!empty($field_name)){
                                    ?>
                                    <li class="breadcrumb-item">
                                        <a class="text-decoration-none" href="<?php print_link('serah_terima'); ?>">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item">
                                        <?php echo (get_value("tag") ? get_value("tag")  :  make_readable($field_name)); ?>
                                    </li>
                                    <li  class="breadcrumb-item active text-capitalize font-weight-bold">
                                        <?php echo (get_value("label") ? get_value("label")  :  make_readable(urldecode($field_value))); ?>
                                    </li>
                                    <?php 
                                    }   
                                    ?>
                                    <?php
                                    if(get_value("search")){
                                    ?>
                                    <li class="breadcrumb-item">
                                        <a class="text-decoration-none" href="<?php print_link('serah_terima'); ?>">
                                            <i class="fa fa-angle-left"></i>
                                        </a>
                                    </li>
                                    <li class="breadcrumb-item text-capitalize">
                                        Search
                                    </li>
                                    <li  class="breadcrumb-item active text-capitalize font-weight-bold"><?php echo get_value("search"); ?></li>
                                    <?php
                                    }
                                    ?>
                                </ul>
                            </nav>
                            <!--End of Page bread crumbs components-->
                            <?php
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
        }
        ?>
        <div  class="">
            <div class="container-fluid">
                <div class="row ">
                    <div class="d-none comp-grid">
                        <?php $this :: display_page_errors(); ?>
                        <div  class="d-none animated fadeIn page-content">
                            <div id="serah_terima-list-records">
                                <div id="page-report-body" class="table-responsive">
                                    <table class="table  table-striped table-sm text-left">
                                        <thead class="table-header bg-light">
                                            <tr>
                                                <?php if($can_delete){ ?>
                                                <th class="td-checkbox">
                                                    <label class="custom-control custom-checkbox custom-control-inline">
                                                        <input class="toggle-check-all custom-control-input" type="checkbox" />
                                                        <span class="custom-control-label"></span>
                                                    </label>
                                                </th>
                                                <?php } ?>
                                                <th class="td-sno">#</th>
                                                <th  class="td-kode_mesin"> Kode Mesin</th>
                                                <th  class="td-kode_produk"> Kode Produk</th>
                                                <th  class="td-no_batch"> No Batch</th>
                                                <th  class="td-titik_sampling"> Titik Sampling</th>
                                                <th  class="td-operator"> Operator</th>
                                                <th  class="td-tanggal_jam_penyerahan"> Tanggal Jam Penyerahan</th>
                                                <th  class="td-paraf_operator"> Paraf Operator</th>
                                                <th  class="td-inspektor_qc"> Inspektor Qc</th>
                                                <th  class="td-tanggal_jam_penerimaan"> Tanggal Jam Penerimaan</th>
                                                <th  class="td-paraf_inspektor_qc"> Paraf Inspektor Qc</th>
                                                <th  class="td-catatan"> Catatan</th>
                                                <th  class="td-status"> Status</th>
                                                <th  class="td-catatan_qc"> Catatan Qc</th>
                                                <th class="td-btn"></th>
                                            </tr>
                                        </thead>
                                        <?php
                                        if(!empty($records)){
                                        ?>
                                        <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                            <!--record-->
                                            <?php
                                            $counter = 0;
                                            foreach($records as $data){
                                            $rec_id = (!empty($data['id']) ? urlencode($data['id']) : null);
                                            $counter++;
                                            ?>
                                            <tr>
                                                <?php if($can_delete){ ?>
                                                <th class=" td-checkbox">
                                                    <label class="custom-control custom-checkbox custom-control-inline">
                                                        <input class="optioncheck custom-control-input" name="optioncheck[]" value="<?php echo $data['id'] ?>" type="checkbox" />
                                                            <span class="custom-control-label"></span>
                                                        </label>
                                                    </th>
                                                    <?php } ?>
                                                    <th class="td-sno"><?php echo $counter; ?></th>
                                                    <td class="td-kode_mesin">
                                                        <a size="sm" class="btn btn-sm btn-primary page-modal" href="<?php print_link("line/view/" . urlencode($data['kode_mesin'])) ?>">
                                                            <i class="fa fa-eye"></i> <?php echo $data['line_line'] ?>
                                                        </a>
                                                    </td>
                                                    <td class="td-kode_produk">
                                                        <a size="sm" class="btn btn-sm btn-primary page-modal" href="<?php print_link("produk/view/" . urlencode($data['kode_produk'])) ?>">
                                                            <i class="fa fa-eye"></i> <?php echo $data['produk_kode'] ?>
                                                        </a>
                                                    </td>
                                                    <td class="td-no_batch">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['no_batch']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("serah_terima/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="no_batch" 
                                                            data-title="Enter No Batch" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['no_batch']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-titik_sampling"> <span class="text-uppercase"><?php echo $data['titik_sampling']; ?></span></td>
                                                    <td class="td-operator">
                                                        <a size="sm" class="btn btn-sm btn-primary page-modal" href="<?php print_link("users/view/" . urlencode($data['operator'])) ?>">
                                                            <i class="fa fa-eye"></i> <?php echo $data['users_name'] ?>
                                                        </a>
                                                    </td>
                                                    <td class="td-tanggal_jam_penyerahan"> <?php echo $data['tanggal_jam_penyerahan']; ?></td>
                                                    <td class="td-paraf_operator"><?php Html :: page_img($data['paraf_operator'],75,75,1); ?></td>
                                                    <td class="td-inspektor_qc"> <?php echo $data['inspektor_qc']; ?></td>
                                                    <td class="td-tanggal_jam_penerimaan"> <?php echo $data['tanggal_jam_penerimaan']; ?></td>
                                                    <td class="td-paraf_inspektor_qc"> <?php echo $data['paraf_inspektor_qc']; ?></td>
                                                    <td class="td-catatan">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['catatan']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("serah_terima/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="catatan" 
                                                            data-title="Enter Catatan" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['catatan']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-status"> <?php echo $data['status']; ?></td>
                                                    <td class="td-catatan_qc"> <?php echo $data['catatan_qc']; ?></td>
                                                    <th class="td-btn">
                                                        <?php if($can_view){ ?>
                                                        <a class="btn btn-sm btn-success has-tooltip" title="View Record" href="<?php print_link("serah_terima/view/$rec_id"); ?>">
                                                            <i class="fa fa-eye"></i> View
                                                        </a>
                                                        <?php } ?>
                                                        <?php if($can_edit){ ?>
                                                        <a class="btn btn-sm btn-info has-tooltip" title="Edit This Record" href="<?php print_link("serah_terima/edit/$rec_id"); ?>">
                                                            <i class="fa fa-edit"></i> Edit
                                                        </a>
                                                        <?php } ?>
                                                        <?php if($can_delete){ ?>
                                                        <a class="btn btn-sm btn-danger has-tooltip record-delete-btn" title="Delete this record" href="<?php print_link("serah_terima/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
                                                            <i class="fa fa-times"></i>
                                                            Delete
                                                        </a>
                                                        <?php } ?>
                                                    </th>
                                                </tr>
                                                <?php 
                                                }
                                                ?>
                                                <!--endrecord-->
                                            </tbody>
                                            <tbody class="search-data" id="search-data-<?php echo $page_element_id; ?>"></tbody>
                                            <?php
                                            }
                                            ?>
                                        </table>
                                        <?php 
                                        if(empty($records)){
                                        ?>
                                        <h4 class="bg-light text-center border-top text-muted animated bounce  p-3">
                                            <i class="fa fa-ban"></i> No record found
                                        </h4>
                                        <?php
                                        }
                                        ?>
                                    </div>
                                    <?php
                                    if( $show_footer && !empty($records)){
                                    ?>
                                    <div class=" border-top mt-2">
                                        <div class="row justify-content-center">    
                                            <div class="col-md-auto justify-content-center">    
                                                <div class="p-3 d-flex justify-content-between">    
                                                    <?php if($can_delete){ ?>
                                                    <button data-prompt-msg="Are you sure you want to delete these records?" data-display-style="modal" data-url="<?php print_link("serah_terima/delete/{sel_ids}/?csrf_token=$csrf_token&redirect=$current_page"); ?>" class="btn btn-sm btn-danger btn-delete-selected d-none">
                                                        <i class="fa fa-times"></i> Delete Selected
                                                    </button>
                                                    <?php } ?>
                                                    <div class="dropup export-btn-holder mx-1">
                                                        <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-save"></i> Export
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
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
                                                                </div>
                                                                <div class="col">   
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
                                                        </div>
                                                        <?php
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 comp-grid">
                                                <div class=" ">
                                                    <?php  
                                                    $this->render_page("serah_terima/list_operator?limit_count=13" , array( 'show_header' => false )); 
                                                    ?>
                                                </div>
                                            </div>
                                            <div class="col-sm-6 comp-grid">
                                                <div class=" ">
                                                    <?php  
                                                    $this->render_page("serah_terima/list_qc?limit_count=13" , array( 'show_header' => false )); 
                                                    ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </section>
