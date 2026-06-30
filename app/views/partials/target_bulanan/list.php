<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("target_bulanan/add");
$can_edit = ACL::is_allowed("target_bulanan/edit");
$can_view = ACL::is_allowed("target_bulanan/view");
$can_delete = ACL::is_allowed("target_bulanan/delete");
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
                <div class="col-sm-8 d-flex align-items-center ">
                    <div class=""><?php $modal_id = "modal-" . random_str(); ?>
                        <button class="btn btn-tutorial btn-dark has-tooltip d-none" title="Panduan Tabel" data-toggle="modal" data-target="#<?php  echo $modal_id ?>">
                            <i class="fa fa-info-circle text-white"></i>
                        </button>
                        <div data-backdrop="true" id="<?php echo $modal_id ?>" class="modal fade" role="dialog" aria-labelledby="<?php echo $modal_id ?>" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-xl tutorial-modal" role="document">
                                <div class="modal-content">
                                    <div class="modal-body p-0 reset-grids">
                                        <div class="">
                                            <?php  
                                            $this->render_page("filling_kemas/tutorial"); 
                                            ?>
                                        </div>
                                    </div>
                                    <div style="top: 5px; right:5px; z-index: 999;" class="position-absolute">
                                        <button type="button" class="btn btn-sm btn-danger" data-dismiss="modal">&times;</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <style>
                            .tutorial-modal {
                            max-width: 100%; /* Set to your desired width */
                            width: 1300px; /* Optional: Specific width */
                            }
                            .tutorial-modal .modal-content {
                            border-radius: 10px;
                            }
                        </style></div><h3 class="record-title font-weight-bold text-uppercase ml-2">Tabel Target Bulanan</h3>
                    </div>
                    <div class="col-sm-4 ">
                        <form  class="search" action="<?php print_link('filling_kemas'); ?>" method="get">
                            <div class="input-group">
                                <input value="<?php echo get_value('search'); ?>" class="form-control" type="text" name="search"  placeholder="Search" />
                                    <div class="input-group-append">
                                        <button class="btn btn-primary"><i class="fa fa-search"></i></button>
                                    </div>
                                </div>
                            </form>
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
            <div  class="">
                <div class="container-fluid">
                    <div class="row ">
                        <div class="col-sm-1 d-none comp-grid">
                            <form method="get" action="<?php print_link($current_page) ?>" class="form filter-form">
                                <div class="dropdown">
                                    <button class="btn btn-dark btn-filling dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-moon-o "></i> Bulan
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <?php 
                                        $option_list = $comp_model->filling_kemas_target_bulananbulan_dimasukkan_option_list();
                                        if(!empty($option_list)){
                                        foreach($option_list as $option){
                                        $value = (!empty($option['value']) ? $option['value'] : null);
                                        $label = (!empty($option['label']) ? $option['label'] : $value);
                                        $nav_link = $this->set_current_page_link(array('target_bulanan_bulan_dimasukkan' => $value , 'target_bulanan_bulan_dimasukkanlabel' => $label) , false);
                                        ?>
                                        <a class="dropdown-item <?php echo is_active_link('target_bulanan_bulan_dimasukkan', $value); ?>" href="<?php print_link($nav_link) ?>">
                                            <i class="fa fa-angle-right "></i> <?php echo $label; ?>
                                        </a>
                                        <?php
                                        }
                                        }
                                        ?>
                                    </div>
                                </div>
                                <hr />
                                <div class="form-group text-center">
                                    <button class="btn btn-primary">Filter</button>
                                </div>
                            </form>
                        </div>
                        <div class="col-sm-2 comp-grid">
                            <div class=""><div class="dropdown">
                                <button class="btn btn-dark btn-filling dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-moon-o "></i> Bulan
                                </button>
                                <div class="dropdown-menu p-3" aria-labelledby="dropdownMenuButton">
                                    <form method="GET" action="<?php print_link($current_page) ?>">
                                        <div class="form-group">
                                            <label for="month" class="mb-2">Pilih Bulan</label>
                                            <input type="month" id="month" name="target_bulanan_bulan_dimasukkan" class="form-control">
                                            </div>
                                            <div class="form-group text-center">
                                                <button type="submit" class="btn btn-dark">Enter</button>
                                            </div>
                                        </form>
                                    </div>
                                    </div></div>
                            </div>
                            <div class="col-sm-10 text-right comp-grid">
                                <?php if($can_add){ ?>
                                <?php $modal_id = "modal-" . random_str(); ?>
                                <button data-toggle="modal" data-target="#<?php  echo $modal_id ?>"  class="btn btn-dark btn add-filling">
                                    <i class="fa fa-plus "></i>                                 
                                    Tambah Target Bulanan 
                                </button>
                                <div data-backdrop="true" id="<?php  echo $modal_id ?>" class="modal fade"  role="dialog" aria-labelledby="<?php  echo $modal_id ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-body p-0 reset-grids">
                                                <div class=" ">
                                                    <?php  
                                                    $this->render_page("target_bulanan/add"); 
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
                            </div>
                        </div>
                    </div>
                </div>
                <div  class="">
                    <div class="container-fluid">
                        <div class="row ">
                            <div class="col-md-12 comp-grid">
                                <?php $this :: display_page_errors(); ?>
                                <div class="filter-tags mb-2">
                                    <?php
                                    if(!empty(get_value('target_bulanan_bulan_dimasukkan'))){
                                    ?>
                                    <div class="filter-chip card bg-light">
                                        <b>Bulan :</b> 
                                        <?php 
                                        if(get_value('target_bulanan_bulan_dimasukkanlabel')){
                                        echo get_value('target_bulanan_bulan_dimasukkanlabel');
                                        }
                                        else{
                                        echo get_value('target_bulanan_bulan_dimasukkan');
                                        }
                                        $remove_link = unset_get_value('target_bulanan_bulan_dimasukkan', $this->route->page_url);
                                        ?>
                                        <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                            &times;
                                        </a>
                                    </div>
                                    <?php
                                    }
                                    ?>
                                </div>
                                <div  class=" animated fadeIn page-content">
                                    <div id="target_bulanan-list-records">
                                        <div id="page-report-body" class="table-responsive">
                                            <table class="table table-hover table-striped table-sm text-center">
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
                                                        <th  class="td-bulan_dimasukkan"> Bulan Dimasukkan</th>
                                                        <th  class="td-target_per_bulan"> Target Per Bulan</th>
                                                        <th  class="td-actual_batch_per_bulan"> Actual Batch Per Bulan</th>
                                                        <th  class="td-percentage_per_bulan"> Percentage Per Bulan</th>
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
                                                            <td class="td-bulan_dimasukkan"> <span><?php echo date('F Y', strtotime($data['bulan_dimasukkan'])); ?></span></td>
                                                            <td class="td-target_per_bulan">  <div class="pcs-wrap">
                                                                <span>
                                                                    <?php
                                                                    if ($data['target_per_bulan'] != 0) {
                                                                    if (floor($data['target_per_bulan']) == $data['target_per_bulan']) {
                                                                    echo (int)$data['target_per_bulan'];
                                                                    } else {
                                                                    echo $data['target_per_bulan'];
                                                                    }
                                                                    } else {
                                                                    echo '...';
                                                                    }
                                                                    ?>
                                                                </span>
                                                                <p class="teks-pcs">Batch</p>
                                                            </div></td>
                                                            <td class="td-actual_batch_per_bulan"> <div class="pcs-wrap">
                                                                <span><?php echo ($data['actual_batch_per_bulan'] != 0) ? $data['actual_batch_per_bulan'] : '...'; ?></span>
                                                                <p class="teks-pcs">Batch</p>
                                                            </div></td>
                                                            <td class="td-percentage_per_bulan"> <div class="center-div">
                                                                <div class="percent-wrap rounded">
                                                                    <span>
                                                                        <?php
                                                                        if ($data['percentage_per_bulan'] != 0) {
                                                                        if (floor($data['percentage_per_bulan']) == $data['percentage_per_bulan']) {
                                                                        echo (int)$data['percentage_per_bulan'];
                                                                        } else {
                                                                        echo $data['percentage_per_bulan'];
                                                                        }
                                                                        } else {
                                                                        echo '...';
                                                                        }
                                                                        ?>
                                                                    </span>
                                                                    <p class="teks-percent">%</p>
                                                                </div>
                                                            </div></td>
                                                            <th class="td-btn">
                                                                <?php if($can_view){ ?>
                                                                <a class="btn btn-sm btn-success has-tooltip page-modal" title="View Record" href="<?php print_link("target_bulanan/view/$rec_id"); ?>">
                                                                    <i class="fa fa-eye"></i> View
                                                                </a>
                                                                <?php } ?>
                                                                <?php if($can_edit){ ?>
                                                                <a class="btn btn-sm btn-info has-tooltip page-modal" title="Edit This Record" href="<?php print_link("target_bulanan/edit/$rec_id"); ?>">
                                                                    <i class="fa fa-edit"></i> Edit
                                                                </a>
                                                                <?php } ?>
                                                                <?php if($can_delete){ ?>
                                                                <a class="btn btn-sm btn-danger has-tooltip record-delete-btn" title="Delete this record" href="<?php print_link("target_bulanan/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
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
                                                            <button data-prompt-msg="Are you sure you want to delete these records?" data-display-style="modal" data-url="<?php print_link("target_bulanan/delete/{sel_ids}/?csrf_token=$csrf_token&redirect=$current_page"); ?>" class="btn btn-sm btn-danger btn-delete-selected d-none">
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
                                                </div>
                                            </div>
                                        </div>
                                    </section>
