<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("filling_kemas/add");
$can_edit = ACL::is_allowed("filling_kemas/edit");
$can_view = ACL::is_allowed("filling_kemas/view");
$can_delete = ACL::is_allowed("filling_kemas/delete");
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
                        <button class="btn btn-tutorial btn-dark has-tooltip" title="Panduan Tabel" data-toggle="modal" data-target="#<?php  echo $modal_id ?>">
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
                            width: 1400px; /* Optional: Specific width */
                            }
                            .tutorial-modal .modal-content {
                            border-radius: 10px;
                            }
                            @media screen and (max-width: 1280px) {
                            .tutorial-modal {
                            max-width: 100%; /* Set to your desired width */
                            width: 1000px; /* Optional: Specific width */
                            }
                            }
                        </style></div><h3 class="record-title font-weight-bold text-uppercase ml-2">Tabel Kemas (Filling - Packing)</h3>
                    </div>
                    <div class="col-sm-4 ">
                        <form  class="search" action="<?php print_link('filling_kemas'); ?>" method="get">
                            <div class="input-group">
                                <input value="<?php echo get_value('search'); ?>" class="form-control" type="text" name="search"  placeholder="Cari ..." />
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
                        <div class="col-sm-1 comp-grid">
                            <div class="dropdown">
                                <button class="btn btn-dark btn-filling dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-sort-alpha-asc "></i> <span class="filter-resize">Line</span>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <?php 
                                    $option_list = $comp_model->filling_kemas_filling_kemasline_option_list();
                                    if(!empty($option_list)){
                                    foreach($option_list as $option){
                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                    $nav_link = $this->set_current_page_link(array('filling_kemas_line' => $value , 'filling_kemas_linelabel' => $label) , false);
                                    ?>
                                    <a class="dropdown-item <?php echo is_active_link('filling_kemas_line', $value); ?>" href="<?php print_link($nav_link) ?>">
                                        <i class="fa fa-angle-right "></i> <?php echo $label; ?>
                                    </a>
                                    <?php
                                    }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-1 comp-grid">
                            <div class="dropdown">
                                <button class="btn btn-dark btn-filling dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-clock-o "></i> <span class="filter-resize">Shift</span>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <?php 
                                    $option_list = $comp_model->filling_kemas_filling_kemasshift_option_list();
                                    if(!empty($option_list)){
                                    foreach($option_list as $option){
                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                    $nav_link = $this->set_current_page_link(array('filling_kemas_shift' => $value , 'filling_kemas_shiftlabel' => $label) , false);
                                    ?>
                                    <a class="dropdown-item <?php echo is_active_link('filling_kemas_shift', $value); ?>" href="<?php print_link($nav_link) ?>">
                                        <i class="fa fa-angle-right "></i> <?php echo $label; ?>
                                    </a>
                                    <?php
                                    }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-1 comp-grid">
                            <div class="dropdown">
                                <button class="btn btn-dark btn-filling dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-archive "></i> <span class="filter-resize">Produk</span>
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <?php 
                                    $option_list = $comp_model->filling_kemas_filling_kemasproduk_option_list();
                                    if(!empty($option_list)){
                                    foreach($option_list as $option){
                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                    $nav_link = $this->set_current_page_link(array('filling_kemas_produk' => $value , 'filling_kemas_produklabel' => $label) , false);
                                    ?>
                                    <a class="dropdown-item <?php echo is_active_link('filling_kemas_produk', $value); ?>" href="<?php print_link($nav_link) ?>">
                                        <i class="fa fa-angle-right "></i> <?php echo $label; ?>
                                    </a>
                                    <?php
                                    }
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-1 comp-grid">
                            <div class="dropdown">
                                <button class="btn btn-dark btn-filling d-none dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-newspaper-o "></i> Batch
                                </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                    <?php 
                                    $option_list = $comp_model->filling_kemas_filling_kemasbatch_kemas_option_list();
                                    if(!empty($option_list)){
                                    foreach($option_list as $option){
                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                    $nav_link = $this->set_current_page_link(array('filling_kemas_batch_kemas' => $value , 'filling_kemas_batch_kemaslabel' => $label) , false);
                                    ?>
                                    <a class="dropdown-item <?php echo is_active_link('filling_kemas_batch_kemas', $value); ?>" href="<?php print_link($nav_link) ?>">
                                        <i class="fa fa-angle-right "></i> <?php echo $label; ?>
                                    </a>
                                    <?php
                                    }
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class=""><div class="dropdown">
                                <button class="btn btn-dark btn-filling dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fa fa-newspaper-o "></i><span class="filter-resize"> Batch</span>
                                </button>
                                <!-- Dropdown Menu with Search -->
                                <div class="dropdown-menu batch-dropdown p-2" aria-labelledby="dropdownMenuButton">
                                    <!-- Search bar to filter options -->
                                    <input type="text" id="dropdownSearch" class="form-control mb-2" placeholder="Cari batch...">
                                        <!-- Option list -->
                                        <div class="option-list" style="max-height: 225px; overflow-y: auto;">
                                            <?php 
                                            $option_list = $comp_model->filling_kemas_filling_kemasbatch_kemas_option_list();
                                            if(!empty($option_list)){
                                            foreach($option_list as $option){
                                            $value = (!empty($option['value']) ? $option['value'] : null);
                                            $label = (!empty($option['label']) ? $option['label'] : $value);
                                            $nav_link = $this->set_current_page_link(array('filling_kemas_batch_kemas' => $value , 'filling_kemas_batch_kemaslabel' => $label) , false);
                                            ?>
                                            <a class="dropdown-item <?php echo is_active_link('filling_kemas_batch_kemas', $value); ?>" href="<?php print_link($nav_link) ?>" data-label="<?php echo strtolower($label); ?>">
                                                <i class="fa fa-angle-right "></i> <?php echo $label; ?>
                                            </a>
                                            <?php
                                            }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div></div>
                            </div>
                            <div class="col-sm-1 comp-grid">
                                <div class="dropdown">
                                    <button class="btn btn-dark btn-filling dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-hourglass-half "></i> <span class="filter-resize">Progres</span>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                        <?php
                                        $filling_kemas_status_options = Menu :: $status;
                                        if(!empty($filling_kemas_status_options)){
                                        foreach($filling_kemas_status_options as $option){
                                        $value = $option['value'];
                                        $label = $option['label'];
                                        $nav_link = $this->set_current_page_link(array('filling_kemas_status' => $value ) , false);
                                        $is_active = is_active_link('filling_kemas_status', $value);
                                        ?>
                                        <a class="dropdown-item <?php echo $is_active; ?>" href="<?php print_link($nav_link) ?>">
                                            <i class="fa fa-angle-right "></i><?php echo $label ?>
                                        </a>
                                        <?php
                                        }
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-1 d-none comp-grid">
                                <form method="get" action="<?php print_link($current_page) ?>" class="form filter-form">
                                    <div class="dropdown">
                                        <button class="btn btn-dark btn-filling dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa fa-calendar "></i> Tanggal
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <?php 
                                            $option_list = $comp_model->filling_kemas_filling_kemastanggal_option_list();
                                            if(!empty($option_list)){
                                            foreach($option_list as $option){
                                            $value = (!empty($option['value']) ? $option['value'] : null);
                                            $label = (!empty($option['label']) ? $option['label'] : $value);
                                            $nav_link = $this->set_current_page_link(array('filling_kemas_tanggal' => $value , 'filling_kemas_tanggallabel' => $label) , false);
                                            ?>
                                            <a class="dropdown-item <?php echo is_active_link('filling_kemas_tanggal', $value); ?>" href="<?php print_link($nav_link) ?>">
                                                <i class="fa fa-angle-right "></i> <?php echo $label; ?>
                                            </a>
                                            <?php
                                            }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-dark btn-filling dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa fa-moon-o "></i> Bulan
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <?php 
                                            $option_list = $comp_model->filling_kemas_filling_kemasbulan_option_list();
                                            if(!empty($option_list)){
                                            foreach($option_list as $option){
                                            $value = (!empty($option['value']) ? $option['value'] : null);
                                            $label = (!empty($option['label']) ? $option['label'] : $value);
                                            $nav_link = $this->set_current_page_link(array('filling_kemas_bulan' => $value , 'filling_kemas_bulanlabel' => $label) , false);
                                            ?>
                                            <a class="dropdown-item <?php echo is_active_link('filling_kemas_bulan', $value); ?>" href="<?php print_link($nav_link) ?>">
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
                            <div class="col-sm-1 comp-grid">
                                <div class=""><div class="dropdown">
                                    <button class="btn btn-dark btn-filling dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fa fa-calendar"></i> <span class="filter-resize">Tanggal</span>
                                    </button>
                                    <div class="dropdown-menu p-3" aria-labelledby="dropdownMenuButton">
                                        <form method="GET" action="<?php print_link($current_page) ?>">
                                            <div class="form-group">
                                                <label for="date" class="mb-2">Pilih Tanggal</label>
                                                <input type="date" id="date" name="filling_kemas_tanggal" class="form-control">
                                                </div>
                                                <div class="form-group text-center">
                                                    <button type="submit" class="btn btn-dark">Enter</button>
                                                </div>
                                            </form>
                                        </div>
                                        </div></div>
                                </div>
                                <div class="col-sm-1 comp-grid">
                                    <div class=""><div class="dropdown">
                                        <button class="btn btn-dark btn-filling dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fa fa-moon-o "></i> <span class="filter-resize">Bulan</span>
                                        </button>
                                        <div class="dropdown-menu p-3" aria-labelledby="dropdownMenuButton">
                                            <form method="GET" action="<?php print_link($current_page) ?>">
                                                <div class="form-group">
                                                    <label for="month" class="mb-2">Pilih Bulan</label>
                                                    <input type="month" id="month" name="filling_kemas_bulan" class="form-control">
                                                    </div>
                                                    <div class="form-group text-center">
                                                        <button type="submit" class="btn btn-dark">Enter</button>
                                                    </div>
                                                </form>
                                            </div>
                                            </div></div>
                                    </div>
                                    <div class="col-sm-1 comp-grid">
                                        <div class="dropdown">
                                            <button class="btn btn-dark btn-filling dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fa fa-calendar-o "></i> <span class="filter-resize">Tahun</span>
                                            </button>
                                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <?php 
                                                $option_list = $comp_model->filling_kemas_filling_kemastahun_option_list();
                                                if(!empty($option_list)){
                                                foreach($option_list as $option){
                                                $value = (!empty($option['value']) ? $option['value'] : null);
                                                $label = (!empty($option['label']) ? $option['label'] : $value);
                                                $nav_link = $this->set_current_page_link(array('filling_kemas_tahun' => $value , 'filling_kemas_tahunlabel' => $label) , false);
                                                ?>
                                                <a class="dropdown-item <?php echo is_active_link('filling_kemas_tahun', $value); ?>" href="<?php print_link($nav_link) ?>">
                                                    <i class="fa fa-angle-right "></i> <?php echo $label; ?>
                                                </a>
                                                <?php
                                                }
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-4 text-right comp-grid">
                                        <div class=""><?php 
                                            // Check if current user role is allowed access to the page
                                            $can_add = ACL::is_allowed("filling_kemas/add_filling");
                                            ?>
                                            <?php if ($can_add) { ?>
                                            <a  class="btn btn btn-dark add-filling" href="<?php print_link("filling_kemas/add_filling") ?>">
                                                <i class="fa fa-plus "></i>                             
                                                Tambah Data Filling 
                                            </a>
                                        <?php } ?></div>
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
                                            if(!empty(get_value('filling_kemas_line'))){
                                            ?>
                                            <div class="filter-chip card bg-light">
                                                <b>Line :</b> 
                                                <?php 
                                                if(get_value('filling_kemas_linelabel')){
                                                echo get_value('filling_kemas_linelabel');
                                                }
                                                else{
                                                echo get_value('filling_kemas_line');
                                                }
                                                $remove_link = unset_get_value('filling_kemas_line', $this->route->page_url);
                                                ?>
                                                <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                    &times;
                                                </a>
                                            </div>
                                            <?php
                                            }
                                            ?>
                                            <?php
                                            if(!empty(get_value('filling_kemas_shift'))){
                                            ?>
                                            <div class="filter-chip card bg-light">
                                                <b>Shift :</b> 
                                                <?php 
                                                if(get_value('filling_kemas_shiftlabel')){
                                                echo get_value('filling_kemas_shiftlabel');
                                                }
                                                else{
                                                echo get_value('filling_kemas_shift');
                                                }
                                                $remove_link = unset_get_value('filling_kemas_shift', $this->route->page_url);
                                                ?>
                                                <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                    &times;
                                                </a>
                                            </div>
                                            <?php
                                            }
                                            ?>
                                            <?php
                                            if(!empty(get_value('filling_kemas_produk'))){
                                            ?>
                                            <div class="filter-chip card bg-light">
                                                <b>Produk :</b> 
                                                <?php 
                                                if(get_value('filling_kemas_produklabel')){
                                                echo get_value('filling_kemas_produklabel');
                                                }
                                                else{
                                                echo get_value('filling_kemas_produk');
                                                }
                                                $remove_link = unset_get_value('filling_kemas_produk', $this->route->page_url);
                                                ?>
                                                <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                    &times;
                                                </a>
                                            </div>
                                            <?php
                                            }
                                            ?>
                                            <?php
                                            if(!empty(get_value('filling_kemas_batch_kemas'))){
                                            ?>
                                            <div class="filter-chip card bg-light">
                                                <b>Batch :</b> 
                                                <?php 
                                                if(get_value('filling_kemas_batch_kemaslabel')){
                                                echo get_value('filling_kemas_batch_kemaslabel');
                                                }
                                                else{
                                                echo get_value('filling_kemas_batch_kemas');
                                                }
                                                $remove_link = unset_get_value('filling_kemas_batch_kemas', $this->route->page_url);
                                                ?>
                                                <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                    &times;
                                                </a>
                                            </div>
                                            <?php
                                            }
                                            ?>
                                            <?php
                                            if(!empty(get_value('filling_kemas_status'))){
                                            ?>
                                            <div class="filter-chip card bg-light">
                                                <b>Status :</b> 
                                                <?php 
                                                if(get_value('filling_kemas_statuslabel')){
                                                echo get_value('filling_kemas_statuslabel');
                                                }
                                                else{
                                                echo get_value('filling_kemas_status');
                                                }
                                                $remove_link = unset_get_value('filling_kemas_status', $this->route->page_url);
                                                ?>
                                                <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                    &times;
                                                </a>
                                            </div>
                                            <?php
                                            }
                                            ?>
                                            <?php
                                            if(!empty(get_value('filling_kemas_tanggal'))){
                                            ?>
                                            <div class="filter-chip card bg-light">
                                                <b>Tanggal :</b> 
                                                <?php 
                                                if(get_value('filling_kemas_tanggallabel')){
                                                echo get_value('filling_kemas_tanggallabel');
                                                }
                                                else{
                                                echo get_value('filling_kemas_tanggal');
                                                }
                                                $remove_link = unset_get_value('filling_kemas_tanggal', $this->route->page_url);
                                                ?>
                                                <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                    &times;
                                                </a>
                                            </div>
                                            <?php
                                            }
                                            ?>
                                            <?php
                                            if(!empty(get_value('filling_kemas_bulan'))){
                                            ?>
                                            <div class="filter-chip card bg-light">
                                                <b>Bulan :</b> 
                                                <?php 
                                                if(get_value('filling_kemas_bulanlabel')){
                                                echo get_value('filling_kemas_bulanlabel');
                                                }
                                                else{
                                                echo get_value('filling_kemas_bulan');
                                                }
                                                $remove_link = unset_get_value('filling_kemas_bulan', $this->route->page_url);
                                                ?>
                                                <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                    &times;
                                                </a>
                                            </div>
                                            <?php
                                            }
                                            ?>
                                            <?php
                                            if(!empty(get_value('filling_kemas_tahun'))){
                                            ?>
                                            <div class="filter-chip card bg-light">
                                                <b>Tahun :</b> 
                                                <?php 
                                                if(get_value('filling_kemas_tahunlabel')){
                                                echo get_value('filling_kemas_tahunlabel');
                                                }
                                                else{
                                                echo get_value('filling_kemas_tahun');
                                                }
                                                $remove_link = unset_get_value('filling_kemas_tahun', $this->route->page_url);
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
                                            <div id="filling_kemas-list-records">
                                                <div id="page-report-body" class="table-responsive">
                                                    <table class="table table-hover table-striped table-sm text-center" id="data-tabel">
                                                        <thead class="table-header bg-light">
                                                            <tr>
                                                                <?php if ($can_delete) { ?>
                                                                <th class="td-checkbox">
                                                                    <label class="custom-control custom-checkbox custom-control-inline">
                                                                        <input class="toggle-check-all custom-control-input" type="checkbox" />
                                                                        <span class="custom-control-label"></span>
                                                                    </label>
                                                                </th>
                                                                <?php } ?>
                                                                <th class="td-sno">#</th>
                                                                <th class="td-tanggal_dibuat"> Tanggal Dibuat</th>
                                                                <th class="td-terakhir_diperbarui"> Tanggal Diperbarui</th>
                                                                <th class="td-shift"> Shift</th>
                                                                <th class="td-line"> Line</th>
                                                                <th class="td-produk"> Kode Produk</th>
                                                                <th class="td-batch_kemas"> Batch Kemas</th>
                                                                <th class="td-sachet_percentage_final"> Progres Filling</th>
                                                                <th class="td-percentage_pack_final"> Progres Packing</th>
                                                                <th class="td-status"> Status</th>
                                                                <th class="td-btn"></th>
                                                            </tr>
                                                        </thead>
                                                        <?php
                                                        if (!empty($records)) {
                                                        ?>
                                                        <tbody class="page-data data-tabel" id="page-data-<?php echo $page_element_id; ?>">
                                                            <!--record-->
                                                            <?php
                                                            $counter = 0;
                                                            foreach ($records as $data) {
                                                            $rec_id = (!empty($data['id']) ? urlencode($data['id']) : null);
                                                            $counter++;
                                                            ?>
                                                            <tr>
                                                                <?php if ($can_delete) { ?>
                                                                <th class=" td-checkbox">
                                                                    <label class="custom-control custom-checkbox custom-control-inline">
                                                                        <input class="optioncheck custom-control-input" name="optioncheck[]" value="<?php echo $data['id'] ?>" type="checkbox" />
                                                                            <span class="custom-control-label"></span>
                                                                        </label>
                                                                    </th>
                                                                    <?php } ?>
                                                                    <th class="td-sno"><?php echo $counter; ?></th>
                                                                    <td class="td-tanggal_dibuat"><span><?php echo date('d F Y | H:i', strtotime($data['tanggal_dibuat'])); ?></span></td>
                                                                    <td class="td-terakhir_diperbarui"> <span><?php echo date('d F Y | H:i', strtotime($data['terakhir_diperbarui'])); ?></span></td>
                                                                    <td class="td-shift"> <span><?php echo $data['shift_shift']; ?></span></td>
                                                                    <td class="td-line"> <span><?php echo $data['line_line']; ?></span></td>
                                                                    <td class="td-produk"> <span><?php echo $data['produk_kode']; ?></span></td>
                                                                    <td class="td-batch_kemas"> <?php echo $data['batch_kemas']; ?></td>
                                                                    <td class="td-sachet_percentage_final">
                                                                        <div class="center-div">
                                                                            <div class="percent-wrap rounded">
                                                                                <span>
                                                                                    <?php 
                                                                                    // Check if percentage_pack_final is not 0
                                                                                    if ($data['sachet_percentage_final'] != 0) {
                                                                                    // Check if the value is a whole number (integer)
                                                                                    if (floor($data['sachet_percentage_final']) == $data['sachet_percentage_final']) {
                                                                                    // If it's a whole number, display it without decimals
                                                                                    echo (int)$data['sachet_percentage_final'];
                                                                                    } else {
                                                                                    // If it's not a whole number, display it with decimals
                                                                                    echo $data['sachet_percentage_final'];
                                                                                    }
                                                                                    } else {
                                                                                    // If the value is 0, display '...'
                                                                                    echo '...';
                                                                                    }
                                                                                    ?><span class="teks-percent">%</span>
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td class="td-percentage_pack_final">
                                                                        <div class="center-div">
                                                                            <div class="percent-wrap rounded">
                                                                                <span><?php 
                                                                                    // Check if percentage_pack_final is not 0
                                                                                    if ($data['percentage_pack_final'] != 0) {
                                                                                    // Check if the value is a whole number (integer)
                                                                                    if (floor($data['percentage_pack_final']) == $data['percentage_pack_final']) {
                                                                                    // If it's a whole number, display it without decimals
                                                                                    echo (int)$data['percentage_pack_final'];
                                                                                    } else {
                                                                                    // If it's not a whole number, display it with decimals
                                                                                    echo $data['percentage_pack_final'];
                                                                                    }
                                                                                    } else {
                                                                                    // If the value is 0, display '...'
                                                                                    echo '...';
                                                                                    }
                                                                                ?><span class="teks-percent">%</span></span>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td class="td-status">
                                                                        <div class="center-div">
                                                                            <div class="status-fx rounded">
                                                                                <span <?php if($can_edit){ ?> data-source='<?php echo json_encode_quote(Menu :: $status); ?>' 
                                                                                    data-value="<?php echo $data['status']; ?>" 
                                                                                    data-pk="<?php echo $data['id'] ?>" 
                                                                                    data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                                                    data-name="status" 
                                                                                    data-title="Select a value ..." 
                                                                                    data-placement="left" 
                                                                                    data-toggle="click" 
                                                                                    data-type="select" 
                                                                                    data-mode="popover" 
                                                                                    data-showbuttons="left" 
                                                                                    class="is-editable text-uppercase font-weight-bold" <?php } ?>
                                                                                    id="text-status">
                                                                                    <?php echo $data['status']; ?>
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td class="td-status">
                                                                    </td>
                                                                    <th class="td-btn">
                                                                        <?php if ($can_view) { ?>
                                                                        <a class="btn btn-sm btn-success has-tooltip" title="" href="<?php print_link("filling_kemas/view/$rec_id"); ?>">
                                                                            <i class="fa fa-eye"></i> View
                                                                        </a>
                                                                        <?php } ?>
                                                                        <?php 
                                                                        // Check if current user role is allowed access to the page
                                                                        $can_view_filling = ACL::is_allowed("filling_kemas/filling_edit");
                                                                        ?>
                                                                        <?php if ($can_view_filling) { ?>
                                                                        <a class="btn btn-sm btn-warning has-tooltip" title="" href="<?php print_link("filling_kemas/filling_view/$rec_id"); ?>">
                                                                            <i class="fa fa-flask "></i> Filling
                                                                        </a>
                                                                        <?php } ?>
                                                                        <?php 
                                                                        // Check if current user role is allowed access to the page
                                                                        $can_view_kemas = ACL::is_allowed("filling_kemas/kemas_edit");
                                                                        ?>
                                                                        <?php if ($can_view_kemas) { ?>
                                                                        <a class="btn btn-sm btn-info has-tooltip" title="" href="<?php print_link("filling_kemas/kemas_view/$rec_id"); ?>">
                                                                            <i class="fa fa-dropbox "></i> Packing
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
                                                        if (empty($records)) {
                                                        ?>
                                                        <h4 class="bg-light text-center border-top text-muted animated bounce  p-3">
                                                            <i class="fa fa-ban"></i> No record found
                                                        </h4>
                                                        <?php
                                                        }
                                                        ?>
                                                    </div>
                                                    <?php
                                                    if ($show_footer && !empty($records)) {
                                                    ?>
                                                    <div class=" border-top mt-2">
                                                        <div class="row justify-content-center">
                                                            <div class="col-md-auto justify-content-center">
                                                                <div class="p-3 d-flex justify-content-between">
                                                                    <?php if ($can_delete) { ?>
                                                                    <button data-prompt-msg="Are you sure you want to delete these records?" data-display-style="modal" data-url="<?php print_link("filling_kemas/delete/{sel_ids}/?csrf_token=$csrf_token&redirect=$current_page"); ?>" class="btn btn-sm btn-danger btn-delete-selected d-none">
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
                                                                                    if ($show_pagination == true) {
                                                                                    $pager = new Pagination($total_records, $record_count);
                                                                                    $pager->route = $this->route;
                                                                                    $pager->show_page_count = true;
                                                                                    $pager->show_record_count = true;
                                                                                    $pager->show_page_limit = true;
                                                                                    $pager->limit_count = $this->limit_count;
                                                                                    $pager->show_page_number_list = true;
                                                                                    $pager->pager_link_range = 5;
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
