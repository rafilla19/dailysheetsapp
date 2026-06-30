<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("total_waste/add");
$can_edit = ACL::is_allowed("total_waste/edit");
$can_view = ACL::is_allowed("total_waste/view");
$can_delete = ACL::is_allowed("total_waste/delete");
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
                <div class="col ">
                    <h3 class="record-title font-weight-bold text-uppercase mt-2">Tabel Waste Filling - Packaging</h3>
                </div>
                <div class="col-sm-4 ">
                    <form  class="search" action="<?php print_link('total_waste'); ?>" method="get">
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
                                        <a class="text-decoration-none" href="<?php print_link('total_waste'); ?>">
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
                                        <a class="text-decoration-none" href="<?php print_link('total_waste'); ?>">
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
        <div  class="mb-3">
            <div class="container-fluid">
                <div class="row ">
                    <div class="col-sm-1 comp-grid">
                        <div class="dropdown">
                            <button class="btn btn-dark btn-filling dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fa fa-sort-alpha-asc "></i> <span class="filter-resize">Line</span>
                            </button>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                <?php 
                                $option_list = $comp_model->filling_kemas_total_wasteline_option_list();
                                if(!empty($option_list)){
                                foreach($option_list as $option){
                                $value = (!empty($option['value']) ? $option['value'] : null);
                                $label = (!empty($option['label']) ? $option['label'] : $value);
                                $nav_link = $this->set_current_page_link(array('total_waste_line' => $value , 'total_waste_linelabel' => $label) , false);
                                ?>
                                <a class="dropdown-item <?php echo is_active_link('total_waste_line', $value); ?>" href="<?php print_link($nav_link) ?>">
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
                                $option_list = $comp_model->filling_kemas_total_wasteproduk_option_list();
                                if(!empty($option_list)){
                                foreach($option_list as $option){
                                $value = (!empty($option['value']) ? $option['value'] : null);
                                $label = (!empty($option['label']) ? $option['label'] : $value);
                                $nav_link = $this->set_current_page_link(array('total_waste_produk' => $value , 'total_waste_produklabel' => $label) , false);
                                ?>
                                <a class="dropdown-item <?php echo is_active_link('total_waste_produk', $value); ?>" href="<?php print_link($nav_link) ?>">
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
                                $option_list = $comp_model->filling_kemas_total_wastebatch_kemas_option_list();
                                if(!empty($option_list)){
                                foreach($option_list as $option){
                                $value = (!empty($option['value']) ? $option['value'] : null);
                                $label = (!empty($option['label']) ? $option['label'] : $value);
                                $nav_link = $this->set_current_page_link(array('total_waste_batch_kemas' => $value , 'total_waste_batch_kemaslabel' => $label) , false);
                                ?>
                                <a class="dropdown-item <?php echo is_active_link('total_waste_batch_kemas', $value); ?>" href="<?php print_link($nav_link) ?>">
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
                                <i class="fa fa-newspaper-o "></i> <span class="filter-resize">Batch</span>
                            </button>
                            <!-- Dropdown Menu with Search -->
                            <div class="dropdown-menu batch-dropdown p-2" aria-labelledby="dropdownMenuButton">
                                <!-- Search bar to filter options -->
                                <input type="text" id="dropdownSearch" class="form-control mb-2" placeholder="Cari batch...">
                                    <!-- Option list -->
                                    <div class="option-list" style="max-height: 225px; overflow-y: auto;">
                                        <?php 
                                        $option_list = $comp_model->filling_kemas_total_wastebatch_kemas_option_list();
                                        if(!empty($option_list)){
                                        foreach($option_list as $option){
                                        $value = (!empty($option['value']) ? $option['value'] : null);
                                        $label = (!empty($option['label']) ? $option['label'] : $value);
                                        $nav_link = $this->set_current_page_link(array('total_waste_batch_kemas' => $value , 'total_waste_batch_kemaslabel' => $label) , false);
                                        ?>
                                        <a class="dropdown-item <?php echo is_active_link('total_waste_batch_kemas', $value); ?>" href="<?php print_link($nav_link) ?>" data-label="<?php echo strtolower($label); ?>">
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
                        
<!-- Filter: Tanggal Dibuat (Range) -->
<div class="col-sm-1 comp-grid">
    <div class="dropdown">
        <button class="btn btn-dark btn-filling dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fa fa-calendar"></i> <span class="filter-resize">Tanggal</span>
        </button>
        <div class="dropdown-menu p-3" style="min-width: 260px; left: 0; right: auto;" aria-labelledby="dropdownMenuButton">
            <form method="GET" action="<?php print_link($current_page) ?>" id="form-date-range">
                <?php if(get_value('total_waste_line')): ?>
                <input type="hidden" name="total_waste_line" value="<?php echo htmlspecialchars(get_value('total_waste_line')); ?>">
                <input type="hidden" name="total_waste_linelabel" value="<?php echo htmlspecialchars(get_value('total_waste_linelabel')); ?>">
                <?php endif; ?>
                <?php if(get_value('total_waste_produk')): ?>
                <input type="hidden" name="total_waste_produk" value="<?php echo htmlspecialchars(get_value('total_waste_produk')); ?>">
                <input type="hidden" name="total_waste_produklabel" value="<?php echo htmlspecialchars(get_value('total_waste_produklabel')); ?>">
                <?php endif; ?>
                <?php if(get_value('total_waste_batch_kemas')): ?>
                <input type="hidden" name="total_waste_batch_kemas" value="<?php echo htmlspecialchars(get_value('total_waste_batch_kemas')); ?>">
                <input type="hidden" name="total_waste_batch_kemaslabel" value="<?php echo htmlspecialchars(get_value('total_waste_batch_kemaslabel')); ?>">
                <?php endif; ?>
                <?php if(get_value('total_waste_tahun_dibuat')): ?>
                <input type="hidden" name="total_waste_tahun_dibuat" value="<?php echo htmlspecialchars(get_value('total_waste_tahun_dibuat')); ?>">
                <input type="hidden" name="total_waste_tahun_dibuatlabel" value="<?php echo htmlspecialchars(get_value('total_waste_tahun_dibuatlabel')); ?>">
                <?php endif; ?>
                <?php if(get_value('total_waste_bulan_dibuat')): ?>
                <input type="hidden" name="total_waste_bulan_dibuat" value="<?php echo htmlspecialchars(get_value('total_waste_bulan_dibuat')); ?>">
                <?php endif; ?>
                <?php if(get_value('search')): ?>
                <input type="hidden" name="search" value="<?php echo htmlspecialchars(get_value('search')); ?>">
                <?php endif; ?>
                <?php if(get_value('limit_count')): ?>
                <input type="hidden" name="limit_count" value="<?php echo htmlspecialchars(get_value('limit_count')); ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label class="mb-1"><small>Dari Tanggal</small></label>
                    <input type="date" name="total_waste_tanggal_dari" id="tanggal_dari" class="form-control form-control-sm"
                           value="<?php echo get_value('total_waste_tanggal_dari'); ?>">
                </div>
                <div class="form-group">
                    <label class="mb-1"><small>Sampai Tanggal</small></label>
                    <input type="date" name="total_waste_tanggal_sampai" id="tanggal_sampai" class="form-control form-control-sm"
                           value="<?php echo get_value('total_waste_tanggal_sampai'); ?>">
                </div>
                <small id="date-range-error" class="text-danger d-none">Maksimal rentang 7 hari.</small>
                <div class="form-group text-center mt-2">
                    <button type="submit" class="btn btn-dark btn-sm btn-block" id="btn-apply-range">Terapkan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Filter: Bulan Dibuat -->
<div class="col-sm-1 comp-grid">
    <div class="dropdown">
        <button class="btn btn-dark btn-filling dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fa fa-moon-o"></i> <span class="filter-resize">Bulan</span>
        </button>
        <div class="dropdown-menu p-3" aria-labelledby="dropdownMenuButton">
            <form method="GET" action="<?php print_link($current_page) ?>">
                <?php if(get_value('total_waste_line')): ?>
                <input type="hidden" name="total_waste_line" value="<?php echo htmlspecialchars(get_value('total_waste_line')); ?>">
                <input type="hidden" name="total_waste_linelabel" value="<?php echo htmlspecialchars(get_value('total_waste_linelabel')); ?>">
                <?php endif; ?>
                <?php if(get_value('total_waste_produk')): ?>
                <input type="hidden" name="total_waste_produk" value="<?php echo htmlspecialchars(get_value('total_waste_produk')); ?>">
                <input type="hidden" name="total_waste_produklabel" value="<?php echo htmlspecialchars(get_value('total_waste_produklabel')); ?>">
                <?php endif; ?>
                <?php if(get_value('total_waste_batch_kemas')): ?>
                <input type="hidden" name="total_waste_batch_kemas" value="<?php echo htmlspecialchars(get_value('total_waste_batch_kemas')); ?>">
                <input type="hidden" name="total_waste_batch_kemaslabel" value="<?php echo htmlspecialchars(get_value('total_waste_batch_kemaslabel')); ?>">
                <?php endif; ?>
                <?php if(get_value('total_waste_tahun_dibuat')): ?>
                <input type="hidden" name="total_waste_tahun_dibuat" value="<?php echo htmlspecialchars(get_value('total_waste_tahun_dibuat')); ?>">
                <input type="hidden" name="total_waste_tahun_dibuatlabel" value="<?php echo htmlspecialchars(get_value('total_waste_tahun_dibuatlabel')); ?>">
                <?php endif; ?>
                <?php if(get_value('total_waste_tanggal_dari')): ?>
                <input type="hidden" name="total_waste_tanggal_dari" value="<?php echo htmlspecialchars(get_value('total_waste_tanggal_dari')); ?>">
                <?php endif; ?>
                <?php if(get_value('total_waste_tanggal_sampai')): ?>
                <input type="hidden" name="total_waste_tanggal_sampai" value="<?php echo htmlspecialchars(get_value('total_waste_tanggal_sampai')); ?>">
                <?php endif; ?>
                <?php if(get_value('search')): ?>
                <input type="hidden" name="search" value="<?php echo htmlspecialchars(get_value('search')); ?>">
                <?php endif; ?>
                <?php if(get_value('limit_count')): ?>
                <input type="hidden" name="limit_count" value="<?php echo htmlspecialchars(get_value('limit_count')); ?>">
                <?php endif; ?>
                <div class="form-group">
                    <label class="mb-2">Bulan Dibuat</label>
                    <input type="month" name="total_waste_bulan_dibuat" class="form-control"
                           value="<?php echo get_value('total_waste_bulan_dibuat'); ?>">
                </div>
                <div class="form-group text-center">
                    <button type="submit" class="btn btn-dark">Enter</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Filter: Tahun Dibuat -->
<div class="col-sm-1 comp-grid">
    <div class="dropdown">
        <button class="btn btn-dark btn-filling dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fa fa-calendar-o"></i> <span class="filter-resize">Tahun</span>
        </button>
        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
            <?php 
            $option_list = $comp_model->filling_kemas_filling_kemastahun_option_list();
            if(!empty($option_list)){
                foreach($option_list as $option){
                    $value    = (!empty($option['value']) ? $option['value'] : null);
                    $label    = (!empty($option['label']) ? $option['label'] : $value);
                    $nav_link = $this->set_current_page_link(array('total_waste_tahun_dibuat' => $value, 'total_waste_tahun_dibuatlabel' => $label), false);
                    ?>
                    <a class="dropdown-item <?php echo is_active_link('total_waste_tahun_dibuat', $value); ?>" href="<?php print_link($nav_link) ?>">
                        <i class="fa fa-angle-right"></i> <?php echo $label; ?>
                    </a>
                    <?php
                }
            }
            ?>
        </div>
    </div>
</div>
                    </div>
                </div>
            </div>
            <div  class="">
                <div class="container-fluid">
                    <div class="row d-flex justify-content-center">
                        <div class="col-md-12 comp-grid">
                            <?php $this :: display_page_errors(); ?>
                            <div class="filter-tags mb-2">
                                <?php
                                if(!empty(get_value('total_waste_line'))){
                                ?>
                                <div class="filter-chip card bg-light">
                                    <b>Line :</b> 
                                    <?php 
                                    if(get_value('total_waste_linelabel')){
                                    echo get_value('total_waste_linelabel');
                                    }
                                    else{
                                    echo get_value('total_waste_line');
                                    }
                                    $remove_link = unset_get_value('total_waste_line', $this->route->page_url);
                                    ?>
                                    <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                        &times;
                                    </a>
                                </div>
                                <?php
                                }
                                ?>
                                <?php
                                if(!empty(get_value('total_waste_produk'))){
                                ?>
                                <div class="filter-chip card bg-light">
                                    <b>Produk :</b> 
                                    <?php 
                                    if(get_value('total_waste_produklabel')){
                                    echo get_value('total_waste_produklabel');
                                    }
                                    else{
                                    echo get_value('total_waste_produk');
                                    }
                                    $remove_link = unset_get_value('total_waste_produk', $this->route->page_url);
                                    ?>
                                    <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                        &times;
                                    </a>
                                </div>
                                <?php
                                }
                                ?>
                                <?php
                                if(!empty(get_value('total_waste_batch_kemas'))){
                                ?>
                                <div class="filter-chip card bg-light">
                                    <b>Batch Kemas :</b> 
                                    <?php 
                                    if(get_value('total_waste_batch_kemaslabel')){
                                    echo get_value('total_waste_batch_kemaslabel');
                                    }
                                    else{
                                    echo get_value('total_waste_batch_kemas');
                                    }
                                    $remove_link = unset_get_value('total_waste_batch_kemas', $this->route->page_url);
                                    ?>
                                    <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                        &times;
                                    </a>
                                </div>
                                <?php
                                }
                                ?>
                               <?php if(!empty(get_value('total_waste_tanggal_dari')) || !empty(get_value('total_waste_tanggal_sampai'))){ ?>
                                <div class="filter-chip card bg-light">
                                    <b>Tanggal :</b>
                                    <?php 
                                        echo get_value('total_waste_tanggal_dari');
                                        if(get_value('total_waste_tanggal_sampai') && get_value('total_waste_tanggal_sampai') != get_value('total_waste_tanggal_dari')){
                                            echo ' s/d ' . get_value('total_waste_tanggal_sampai');
                                        }
                                    ?>
                                    <a href="<?php print_link('total_waste'); ?>" class="close-btn">&times;</a>
                                </div>
                                <?php } ?>

                                <?php if(!empty(get_value('total_waste_bulan_dibuat'))){ ?>
                                <div class="filter-chip card bg-light">
                                    <b>Bulan :</b> <?php echo get_value('total_waste_bulan_dibuat'); ?>
                                    <a href="<?php print_link(unset_get_value('total_waste_bulan_dibuat', $this->route->page_url)); ?>" class="close-btn">&times;</a>
                                </div>
                                <?php } ?>

                                <?php if(!empty(get_value('total_waste_tahun_dibuat'))){ ?>
                                <div class="filter-chip card bg-light">
                                    <b>Tahun :</b> <?php echo get_value('total_waste_tahun_dibuatlabel') ?: get_value('total_waste_tahun_dibuat'); ?>
                                    <a href="<?php print_link(unset_get_value('total_waste_tahun_dibuat', $this->route->page_url)); ?>" class="close-btn">&times;</a>
                                </div>
                                <?php } ?>
                            </div>
                            <div  class=" animated fadeIn page-content">
                                <div id="total_waste-list-records">
                                    <div id="page-report-body" class="table-responsive">
                                        <table class="table  table-striped table-sm text-center">
                                            <thead class="table-header bg-light">
                                                <tr>
                                                    <th class="td-sno">#</th>
                                                    <th  class="td-line"> Line</th>
                                                    <th  class="td-produk"> Produk</th>
                                                    <th  class="td-batch_kemas"> Batch Kemas</th>
                                                    <th  class="td-waste_foil"> Jumlah Foil</th>
                                                    <th  class="td-waste_sachet"> Jumlah Sachet</th>
                                                    <th  class="td-waste_pack"> Jumlah Pack</th>
                                                    <th  class="td-percentage_waste_foil"> Persentase Waste Foil</th>
                                                    <th  class="td-percentage_waste_sachet"> Persentase Waste Sachet</th>
                                                    <th  class="td-percentage_waste_pack"> Persentase Waste Pack</th>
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
                                                    <th class="td-sno"><?php echo $counter; ?></th>
                                                    <td class="td-line"> <span><?php echo $data['line_line']; ?></span></td>
                                                    <td class="td-produk"> <span><?php echo $data['produk_kode']; ?></span></td>
                                                    <td class="td-batch_kemas"> <?php echo $data['batch_kemas']; ?></td>
                                                    <td class="td-waste_foil"><div class="kg-wrap">
                                                        <span><?php echo ($data['waste_foil'] != 0) ? $data['waste_foil'] : '0'; ?><span class="teks-kg">Sch</span></span>
                                                    </div></td>
                                                    <td class="td-waste_sachet"><div class="kg-wrap">
                                                        <span><?php echo ($data['waste_sachet'] != 0) ? $data['waste_sachet'] : '0'; ?><span class="teks-kg">Sch</span></span>
                                                    </div></td>
                                                    <td class="td-waste_pack"><div class="kg-wrap">
                                                        <span><?php echo ($data['waste_pack'] != 0) ? $data['waste_pack'] : '0'; ?><span class="teks-kg">Pack</span></span>
                                                    </div></td>
                                                    <td class="td-percentage_waste_foil"> <div class="center-div">
                                                        <div class="percent_waste rounded">
                                                            <span><?php
                                                                // Check if percentage_pack_final is not 0
                                                                if ($data['percentage_waste_foil'] != 0) {
                                                                // Check if the value is a whole number (integer)
                                                                if (floor($data['percentage_waste_foil']) == $data['percentage_waste_foil']) {
                                                                // If it's a whole number, display it without decimals
                                                                echo (int)$data['percentage_waste_foil'];
                                                                } else {
                                                                // If it's not a whole number, display it with decimals
                                                                echo $data['percentage_waste_foil'];
                                                                }
                                                                } else {
                                                                // If the value is 0, display '...'
                                                                echo '...';
                                                                }
                                                            ?><span class="teks-percent">%</span></span>
                                                        </div>
                                                    </div></td>
                                                    <td class="td-percentage_waste_sachet">  <div class="center-div">
                                                        <div class="percent_waste rounded">
                                                            <span><?php
                                                                // Check if percentage_pack_final is not 0
                                                                if ($data['percentage_waste_sachet'] != 0) {
                                                                // Check if the value is a whole number (integer)
                                                                if (floor($data['percentage_waste_sachet']) == $data['percentage_waste_sachet']) {
                                                                // If it's a whole number, display it without decimals
                                                                echo (int)$data['percentage_waste_sachet'];
                                                                } else {
                                                                // If it's not a whole number, display it with decimals
                                                                echo $data['percentage_waste_sachet'];
                                                                }
                                                                } else {
                                                                // If the value is 0, display '...'
                                                                echo '...';
                                                                }
                                                            ?><span class="teks-percent">%</span></span>
                                                        </div>
                                                    </div></td>
                                                    <td class="td-percentage_waste_pack"> <div class="center-div">
                                                        <div class="percent_waste rounded">
                                                            <span><?php
                                                                // Check if percentage_pack_final is not 0
                                                                if ($data['percentage_waste_pack'] != 0) {
                                                                // Check if the value is a whole number (integer)
                                                                if (floor($data['percentage_waste_pack']) == $data['percentage_waste_pack']) {
                                                                // If it's a whole number, display it without decimals
                                                                echo (int)$data['percentage_waste_pack'];
                                                                } else {
                                                                // If it's not a whole number, display it with decimals
                                                                echo $data['percentage_waste_pack'];
                                                                }
                                                                } else {
                                                                // If the value is 0, display '...'
                                                                echo '...';
                                                                }
                                                            ?><span class="teks-percent">%</span></span>
                                                        </div>
                                                    </div></td>
                                                    <th class="td-btn">
                                                        <?php if($can_view){ ?>
                                                        <a class="btn btn-sm btn-success has-tooltip" title="" href="<?php print_link("total_waste/view/$rec_id"); ?>">
                                                            <i class="fa fa-eye"></i> View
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
                                                                    $pager->show_page_limit = true;
                                                                    $pager->limit_options = [10, 50, 100, 500, 1000];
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
                                <script>
document.addEventListener('DOMContentLoaded', function () {
    var formRange  = document.getElementById('form-date-range');
    var inputDari  = document.getElementById('tanggal_dari');
    var inputSampai = document.getElementById('tanggal_sampai');
    var errMsg     = document.getElementById('date-range-error');

    // Saat dari berubah, set max pada sampai = dari + 6 hari
    inputDari.addEventListener('change', function () {
        if (this.value) {
            var dari = new Date(this.value);
            var maxSampai = new Date(dari);
            maxSampai.setDate(dari.getDate() + 6);
            inputSampai.min = this.value;
            inputSampai.max = maxSampai.toISOString().split('T')[0];
            // reset sampai jika di luar range baru
            if (inputSampai.value && inputSampai.value > inputSampai.max) {
                inputSampai.value = inputSampai.max;
            }
        }
    });

    formRange.addEventListener('submit', function (e) {
        var dari    = inputDari.value;
        var sampai  = inputSampai.value;
        errMsg.classList.add('d-none');

        if (dari && sampai) {
            var d1 = new Date(dari);
            var d2 = new Date(sampai);
            var diff = (d2 - d1) / (1000 * 60 * 60 * 24);
            if (diff < 0) {
                e.preventDefault();
                errMsg.textContent = 'Tanggal akhir tidak boleh sebelum tanggal awal.';
                errMsg.classList.remove('d-none');
                return;
            }
            if (diff > 6) {
                e.preventDefault();
                errMsg.textContent = 'Maksimal rentang 7 hari.';
                errMsg.classList.remove('d-none');
                return;
            }
        }
    });
});
</script>
</section>