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
    <div  class="py-3 px-3 mb-2">
        <div class="container-fluid mt-2 px-3">
            <div class="row px-3">
                <div class="col ">
                    <h2 class="record-title font-weight-bold text-uppercase">Data Waste</h2>
                </div>
            </div>
        </div>
    </div>
    <?php
    }
    ?>
    <div  class="px-3">
        <div class="container-fluid px-3">
            <div class="row px-3">
                <div class="col-sm-3 comp-grid">
                    <div  class="">
                        <div class="card rounded">
                            <div class="row py-3 px-4">
                                <div class="col-sm-12 comp-grid">
                                    <div  class="">
                                        <div class="container mt-2">
                                            <div class="row ">
                                                <div class="col-sm-12 comp-grid">
                                                    <div class="dropdown">
                                                        <button class="btn btn-dark col-sm-12 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-sort-alpha-asc "></i> Line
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
                                            </div>
                                        </div>
                                    </div>
                                    <div  class="">
                                        <div class="container mt-2">
                                            <div class="row ">
                                                <div class="col-sm-6 comp-grid">
                                                    <div class="dropdown">
                                                        <button class="btn btn-dark btn-waste-2 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-archive "></i> Produk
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
                                                <div class="col-sm-6 comp-grid">
                                                    <div class="dropdown">
                                                        <button class="btn btn-dark btn-waste d-none dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-newspaper-o "></i> Batch
                                                        </button>
                                                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                            <?php 
                                                            $option_list = $comp_model->filling_kemas_filling_kemasbatch_kemas_option_list_2();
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
                                                        <button class="btn btn-dark btn-waste-2 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="fa fa-newspaper-o "></i> Batch
                                                        </button>
                                                        <!-- Dropdown Menu with Search -->
                                                        <div class="dropdown-menu batch-dropdown p-2" aria-labelledby="dropdownMenuButton">
                                                            <!-- Search bar to filter options -->
                                                            <input type="text" id="dropdownSearch" class="form-control mb-2" placeholder="Search batch...">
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
                                                </div>
                                            </div>
                                        </div>
                                        <div class=""><hr></div>
                                            <div  class="">
                                                <div class="container">
                                                    <div class="row ">
                                                        <div class="col-sm-6 comp-grid">
                                                            <div class="dropdown">
                                                                <button class="btn btn-foil col-sm-12 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    <i class="fa fa-long-arrow-up "></i><i class="fa fa-long-arrow-down "></i> Foil
                                                                </button>
                                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                    <?php 
                                                                    $option_list = $comp_model->filling_kemas_filling_kemasnc_sachet_kosong_option_list();
                                                                    if(!empty($option_list)){
                                                                    foreach($option_list as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $nav_link = $this->set_current_page_link(array('filling_kemas_nc_sachet_kosong' => $value , 'filling_kemas_nc_sachet_kosonglabel' => $label) , false);
                                                                    ?>
                                                                    <a class="dropdown-item <?php echo is_active_link('filling_kemas_nc_sachet_kosong', $value); ?>" href="<?php print_link($nav_link) ?>">
                                                                        <?php echo $label; ?>
                                                                    </a>
                                                                    <?php
                                                                    }
                                                                    }
                                                                    ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 comp-grid">
                                                            <div class="dropdown">
                                                                <button class="btn btn-sch col-sm-12 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    <i class="fa fa-long-arrow-up "></i><i class="fa fa-long-arrow-down "></i> Sachet Isi
                                                                </button>
                                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                    <?php 
                                                                    $option_list = $comp_model->filling_kemas_filling_kemasnc_sachet_isi_option_list();
                                                                    if(!empty($option_list)){
                                                                    foreach($option_list as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $nav_link = $this->set_current_page_link(array('filling_kemas_nc_sachet_isi' => $value , 'filling_kemas_nc_sachet_isilabel' => $label) , false);
                                                                    ?>
                                                                    <a class="dropdown-item <?php echo is_active_link('filling_kemas_nc_sachet_isi', $value); ?>" href="<?php print_link($nav_link) ?>">
                                                                        <?php echo $label; ?>
                                                                    </a>
                                                                    <?php
                                                                    }
                                                                    }
                                                                    ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 comp-grid">
                                                            <div class="dropdown">
                                                                <button class="btn btn-sch col-sm-12 mt-2 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    <i class="fa fa-long-arrow-up "></i><i class="fa fa-long-arrow-down "></i> Sachet Nabrak
                                                                </button>
                                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                    <?php 
                                                                    $option_list = $comp_model->filling_kemas_filling_kemasnc_sachet_nabrak_option_list();
                                                                    if(!empty($option_list)){
                                                                    foreach($option_list as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $nav_link = $this->set_current_page_link(array('filling_kemas_nc_sachet_nabrak' => $value , 'filling_kemas_nc_sachet_nabraklabel' => $label) , false);
                                                                    ?>
                                                                    <a class="dropdown-item <?php echo is_active_link('filling_kemas_nc_sachet_nabrak', $value); ?>" href="<?php print_link($nav_link) ?>">
                                                                        <?php echo $label; ?>
                                                                    </a>
                                                                    <?php
                                                                    }
                                                                    }
                                                                    ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-sm-6 mt-2 comp-grid">
                                                            <div class="dropdown">
                                                                <button class="btn btn-pack col-sm-12 dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                    <i class="fa fa-long-arrow-up "></i><i class="fa fa-long-arrow-down "></i> Pack
                                                                </button>
                                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                                    <?php 
                                                                    $option_list = $comp_model->filling_kemas_filling_kemasnc_pack_kosng_option_list();
                                                                    if(!empty($option_list)){
                                                                    foreach($option_list as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $nav_link = $this->set_current_page_link(array('filling_kemas_nc_pack_kosng' => $value , 'filling_kemas_nc_pack_kosnglabel' => $label) , false);
                                                                    ?>
                                                                    <a class="dropdown-item <?php echo is_active_link('filling_kemas_nc_pack_kosng', $value); ?>" href="<?php print_link($nav_link) ?>">
                                                                        <?php echo $label; ?>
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
                                            <div class=""><hr></div>
                                                <div  class="">
                                                    <div class="container">
                                                        <div class="row ">
                                                            <div class="col-sm-12 comp-grid">
                                                                <div class="card mb-3 rounded d-none ">
                                                                    <?php $menu_id = "menu-" . random_str(); ?>
                                                                    <nav class="navbar navbar-expand-lg navbar-light">
                                                                        <div class="h4">Bulan</div>
                                                                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#<?php echo $menu_id ?>" aria-expanded="false">
                                                                            <span class="navbar-toggler-icon"></span>
                                                                        </button>
                                                                    </nav>
                                                                    <div class="collapse collapse-lg " id="<?php echo $menu_id ?>">
                                                                        <ul class="nav nav-pills">
                                                                            <?php 
                                                                            $option_list = $comp_model->filling_kemas_filling_kemasbulan_option_list();
                                                                            if(!empty($option_list)){
                                                                            foreach($option_list as $option){
                                                                            $value = (!empty($option['value']) ? $option['value'] : null);
                                                                            $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                            $nav_link = $this->set_current_page_link(array('filling_kemas_bulan' => $value , 'filling_kemas_bulanlabel' => $label) , false);
                                                                            ?>
                                                                            <li class="nav-item">
                                                                                <a class="nav-link <?php echo is_active_link('filling_kemas_bulan', $value); ?>" href="<?php print_link($nav_link) ?>">
                                                                                    <?php echo $label; ?>
                                                                                </a>
                                                                            </li>
                                                                            <?php
                                                                            }
                                                                            }
                                                                            ?>
                                                                        </ul>
                                                                    </div>
                                                                </div>
                                                                <div class=""><div class="card mb-3 rounded ">
                                                                    <?php $menu_id = "menu-" . random_str(); ?>
                                                                    <nav class="navbar navbar-expand-lg navbar-light">
                                                                        <div class="h4">Waste per Bulan</div>
                                                                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#<?php echo $menu_id ?>" aria-expanded="false">
                                                                            <span class="navbar-toggler-icon"></span>
                                                                        </button>
                                                                    </nav>
                                                                    <div class="collapse collapse-lg p-3" id="<?php echo $menu_id ?>">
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
                                                                <div class="col-sm-12 comp-grid">
                                                                    <div class="card rounded mb-2 ">
                                                                        <?php $menu_id = "menu-" . random_str(); ?>
                                                                        <nav class="navbar navbar-expand-lg navbar-light">
                                                                            <div class="h4">Waste per Tahun</div>
                                                                            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#<?php echo $menu_id ?>" aria-expanded="false">
                                                                                <span class="navbar-toggler-icon"></span>
                                                                            </button>
                                                                        </nav>
                                                                        <div class="collapse collapse-lg " id="<?php echo $menu_id ?>">
                                                                            <ul class="nav nav-pills">
                                                                                <?php 
                                                                                $option_list = $comp_model->filling_kemas_filling_kemastahun_option_list();
                                                                                if(!empty($option_list)){
                                                                                foreach($option_list as $option){
                                                                                $value = (!empty($option['value']) ? $option['value'] : null);
                                                                                $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                                $nav_link = $this->set_current_page_link(array('filling_kemas_tahun' => $value , 'filling_kemas_tahunlabel' => $label) , false);
                                                                                ?>
                                                                                <li class="nav-item">
                                                                                    <a class="nav-link <?php echo is_active_link('filling_kemas_tahun', $value); ?>" href="<?php print_link($nav_link) ?>">
                                                                                        <?php echo $label; ?>
                                                                                    </a>
                                                                                </li>
                                                                                <?php
                                                                                }
                                                                                }
                                                                                ?>
                                                                            </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-9 comp-grid">
                                    <div  class="">
                                        <div class="card rounded">
                                            <div class="row py-3 px-4">
                                                <div class="col-sm-12 comp-grid">
                                                    <div class="card card-body d-none">
                                                        <?php 
                                                        $chartdata = $comp_model->barchart_wasteall();
                                                        ?>
                                                        <div>
                                                            <h4>Waste All</h4>
                                                            <small class="text-muted"></small>
                                                        </div>
                                                        <hr />
                                                        <canvas id="barchart_wasteall"></canvas>
                                                        <script>
                                                            $(function (){
                                                            var chartData = {
                                                            labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                            datasets : [
                                                            {
                                                            label: 'Waste Foil',
                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                            type:'bar',
                                                            borderWidth:3,
                                                            data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                            },{
                                                            label: 'Waste Sachet',
                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                            type:'bar',
                                                            borderWidth:3,
                                                            data : <?php echo json_encode($chartdata['datasets'][1]); ?>,
                                                            },{
                                                            label: 'Waste Pack',
                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                            type:'bar',
                                                            borderWidth:3,
                                                            data : <?php echo json_encode($chartdata['datasets'][2]); ?>,
                                                            }
                                                            ]
                                                            }
                                                            var ctx = document.getElementById('barchart_wasteall');
                                                            var chart = new Chart(ctx, {
                                                            type:'bar',
                                                            data: chartData,
                                                            options: {
                                                            scaleStartValue: 0,
                                                            responsive: true,
                                                            scales: {
                                                            xAxes: [{
                                                            ticks:{display: true},
                                                            gridLines:{display: true},
                                                            categoryPercentage: 1.0,
                                                            barPercentage: 0.8,
                                                            scaleLabel: {
                                                            display: true,
                                                            labelString: ""
                                                            },
                                                            }],
                                                            yAxes: [{
                                                            ticks: {
                                                            beginAtZero: true,
                                                            display: true
                                                            },
                                                            scaleLabel: {
                                                            display: true,
                                                            labelString: ""
                                                            }
                                                            }]
                                                            },
                                                            }
                                                            ,
                                                            })});
                                                        </script>
                                                    </div>
                                                    <div class="card card-body d-none">
                                                        <?php 
                                                        $chartdata = $comp_model->barchart_wasteallpcs();
                                                        ?>
                                                        <div>
                                                            <h4>Waste All Pcs</h4>
                                                            <small class="text-muted"></small>
                                                        </div>
                                                        <hr />
                                                        <canvas id="barchart_wasteallpcs"></canvas>
                                                        <script>
                                                            $(function (){
                                                            var chartData = {
                                                            labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                            datasets : [
                                                            {
                                                            label: 'Waste Foil',
                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                            type:'bar',
                                                            borderWidth:3,
                                                            data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                            },{
                                                            label: 'Waste Sachet',
                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                            type:'bar',
                                                            borderWidth:3,
                                                            data : <?php echo json_encode($chartdata['datasets'][1]); ?>,
                                                            },{
                                                            label: 'Waste Pack',
                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                            type:'bar',
                                                            borderWidth:3,
                                                            data : <?php echo json_encode($chartdata['datasets'][2]); ?>,
                                                            }
                                                            ]
                                                            }
                                                            var ctx = document.getElementById('barchart_wasteallpcs');
                                                            var chart = new Chart(ctx, {
                                                            type:'bar',
                                                            data: chartData,
                                                            options: {
                                                            scaleStartValue: 0,
                                                            responsive: true,
                                                            scales: {
                                                            xAxes: [{
                                                            ticks:{display: true},
                                                            gridLines:{display: true},
                                                            categoryPercentage: 1.0,
                                                            barPercentage: 0.8,
                                                            scaleLabel: {
                                                            display: true,
                                                            labelString: ""
                                                            },
                                                            }],
                                                            yAxes: [{
                                                            ticks: {
                                                            beginAtZero: true,
                                                            display: true
                                                            },
                                                            scaleLabel: {
                                                            display: true,
                                                            labelString: ""
                                                            }
                                                            }]
                                                            },
                                                            }
                                                            ,
                                                            })});
                                                        </script>
                                                    </div>
                                                    <div class=""><div class="filter-tags mb-1">
                                                        <?php
                                                        if (!empty(get_value('filling_kemas_line'))) {
                                                        ?>
                                                        <div class="filter-chip card bg-light">
                                                            <b>Line :</b>
                                                            <?php
                                                            if (get_value('filling_kemas_linelabel')) {
                                                            echo get_value('filling_kemas_linelabel');
                                                            } else {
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
                                                        if (!empty(get_value('filling_kemas_shift'))) {
                                                        ?>
                                                        <div class="filter-chip card bg-light">
                                                            <b>Shift :</b>
                                                            <?php
                                                            if (get_value('filling_kemas_shiftlabel')) {
                                                            echo get_value('filling_kemas_shiftlabel');
                                                            } else {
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
                                                        if (!empty(get_value('filling_kemas_produk'))) {
                                                        ?>
                                                        <div class="filter-chip card bg-light">
                                                            <b>Produk :</b>
                                                            <?php
                                                            if (get_value('filling_kemas_produklabel')) {
                                                            echo get_value('filling_kemas_produklabel');
                                                            } else {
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
                                                        if (!empty(get_value('filling_kemas_batch_kemas'))) {
                                                        ?>
                                                        <div class="filter-chip card bg-light">
                                                            <b>Batch :</b>
                                                            <?php
                                                            if (get_value('filling_kemas_batch_kemaslabel')) {
                                                            echo get_value('filling_kemas_batch_kemaslabel');
                                                            } else {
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
                                                        if (!empty(get_value('filling_kemas_tanggal'))) {
                                                        ?>
                                                        <div class="filter-chip card bg-light">
                                                            <b>Tanggal :</b>
                                                            <?php
                                                            if (get_value('filling_kemas_tanggallabel')) {
                                                            echo get_value('filling_kemas_tanggallabel');
                                                            } else {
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
                                                        if (!empty(get_value('filling_kemas_bulan'))) {
                                                        ?>
                                                        <div class="filter-chip card bg-light">
                                                            <b>Bulan :</b>
                                                            <?php
                                                            if (get_value('filling_kemas_bulanlabel')) {
                                                            echo get_value('filling_kemas_bulanlabel');
                                                            } else {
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
                                                        if (!empty(get_value('filling_kemas_tahun'))) {
                                                        ?>
                                                        <div class="filter-chip card bg-light">
                                                            <b>Tahun :</b>
                                                            <?php
                                                            if (get_value('filling_kemas_tahunlabel')) {
                                                            echo get_value('filling_kemas_tahunlabel');
                                                            } else {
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
                                                        <?php
                                                        if (!empty(get_value('filling_kemas_nc_sachet_kosong'))) {
                                                        ?>
                                                        <div class="filter-chip card bg-light">
                                                            <b>Min/Max Foil :</b>
                                                            <?php
                                                            if (get_value('filling_kemas_nc_sachet_kosonglabel')) {
                                                            echo get_value('filling_kemas_nc_sachet_kosonglabel');
                                                            } else {
                                                            echo get_value('filling_kemas_nc_sachet_kosong');
                                                            }
                                                            $remove_link = unset_get_value('filling_kemas_nc_sachet_kosong', $this->route->page_url);
                                                            ?>
                                                            <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                                &times;
                                                            </a>
                                                        </div>
                                                        <?php
                                                        }
                                                        ?>
                                                        <?php
                                                        if (!empty(get_value('filling_kemas_nc_sachet_isi'))) {
                                                        ?>
                                                        <div class="filter-chip card bg-light">
                                                            <b>Min/Max Sachet Isi :</b>
                                                            <?php
                                                            if (get_value('filling_kemas_nc_sachet_isilabel')) {
                                                            echo get_value('filling_kemas_nc_sachet_isilabel');
                                                            } else {
                                                            echo get_value('filling_kemas_nc_sachet_isi');
                                                            }
                                                            $remove_link = unset_get_value('filling_kemas_nc_sachet_isi', $this->route->page_url);
                                                            ?>
                                                            <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                                &times;
                                                            </a>
                                                        </div>
                                                        <?php
                                                        }
                                                        ?>
                                                        <?php
                                                        if (!empty(get_value('filling_kemas_nc_sachet_nabrak'))) {
                                                        ?>
                                                        <div class="filter-chip card bg-light">
                                                            <b>Min/Max Sachet Nabrak :</b>
                                                            <?php
                                                            if (get_value('filling_kemas_nc_sachet_nabraklabel')) {
                                                            echo get_value('filling_kemas_nc_sachet_nabraklabel');
                                                            } else {
                                                            echo get_value('filling_kemas_nc_sachet_nabrak');
                                                            }
                                                            $remove_link = unset_get_value('filling_kemas_nc_sachet_nabrak', $this->route->page_url);
                                                            ?>
                                                            <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                                &times;
                                                            </a>
                                                        </div>
                                                        <?php
                                                        }
                                                        ?>
                                                        <?php
                                                        if (!empty(get_value('filling_kemas_nc_pack_kosng'))) {
                                                        ?>
                                                        <div class="filter-chip card bg-light">
                                                            <b>Min/Max Pack Kosong :</b>
                                                            <?php
                                                            if (get_value('filling_kemas_nc_pack_kosnglabel')) {
                                                            echo get_value('filling_kemas_nc_pack_kosnglabel');
                                                            } else {
                                                            echo get_value('filling_kemas_nc_pack_kosng');
                                                            }
                                                            $remove_link = unset_get_value('filling_kemas_nc_pack_kosng', $this->route->page_url);
                                                            ?>
                                                            <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                                &times;
                                                            </a>
                                                        </div>
                                                        <?php
                                                        }
                                                        ?>
                                                    </div></div>
                                                    <div class="card card-body d-none">
                                                        <?php 
                                                        $chartdata = $comp_model->barchart_wasteallthn();
                                                        ?>
                                                        <div>
                                                            <h4>Waste All Thn</h4>
                                                            <small class="text-muted"></small>
                                                        </div>
                                                        <hr />
                                                        <canvas id="barchart_wasteallthn"></canvas>
                                                        <script>
                                                            $(function (){
                                                            var chartData = {
                                                            labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                            datasets : [
                                                            {
                                                            label: 'Waste Foil',
                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                            type:'bar',
                                                            borderWidth:3,
                                                            data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                            },{
                                                            label: 'Waste Sachet',
                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                            type:'bar',
                                                            borderWidth:3,
                                                            data : <?php echo json_encode($chartdata['datasets'][1]); ?>,
                                                            },{
                                                            label: 'Waste Pack',
                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                            type:'bar',
                                                            borderWidth:3,
                                                            data : <?php echo json_encode($chartdata['datasets'][2]); ?>,
                                                            }
                                                            ]
                                                            }
                                                            var ctx = document.getElementById('barchart_wasteallthn');
                                                            var chart = new Chart(ctx, {
                                                            type:'bar',
                                                            data: chartData,
                                                            options: {
                                                            scaleStartValue: 0,
                                                            responsive: true,
                                                            scales: {
                                                            xAxes: [{
                                                            ticks:{display: true},
                                                            gridLines:{display: true},
                                                            categoryPercentage: 1.0,
                                                            barPercentage: 0.8,
                                                            scaleLabel: {
                                                            display: true,
                                                            labelString: ""
                                                            },
                                                            }],
                                                            yAxes: [{
                                                            ticks: {
                                                            beginAtZero: true,
                                                            display: true
                                                            },
                                                            scaleLabel: {
                                                            display: true,
                                                            labelString: ""
                                                            }
                                                            }]
                                                            },
                                                            }
                                                            ,
                                                            })});
                                                        </script>
                                                    </div>
                                                    <div class="card card-body d-none">
                                                        <?php 
                                                        $chartdata = $comp_model->barchart_wasteallpcsthn();
                                                        ?>
                                                        <div>
                                                            <h4>Waste All Pcs Thn</h4>
                                                            <small class="text-muted"></small>
                                                        </div>
                                                        <hr />
                                                        <canvas id="barchart_wasteallpcsthn"></canvas>
                                                        <script>
                                                            $(function (){
                                                            var chartData = {
                                                            labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                            datasets : [
                                                            {
                                                            label: 'Waste Foil',
                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                            type:'bar',
                                                            borderWidth:3,
                                                            data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                            },{
                                                            label: 'Waste Sachet',
                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                            type:'bar',
                                                            borderWidth:3,
                                                            data : <?php echo json_encode($chartdata['datasets'][1]); ?>,
                                                            },{
                                                            label: 'Waste Pack',
                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                            type:'bar',
                                                            borderWidth:3,
                                                            data : <?php echo json_encode($chartdata['datasets'][2]); ?>,
                                                            }
                                                            ]
                                                            }
                                                            var ctx = document.getElementById('barchart_wasteallpcsthn');
                                                            var chart = new Chart(ctx, {
                                                            type:'bar',
                                                            data: chartData,
                                                            options: {
                                                            scaleStartValue: 0,
                                                            responsive: true,
                                                            scales: {
                                                            xAxes: [{
                                                            ticks:{display: true},
                                                            gridLines:{display: true},
                                                            categoryPercentage: 1.0,
                                                            barPercentage: 0.8,
                                                            scaleLabel: {
                                                            display: true,
                                                            labelString: ""
                                                            },
                                                            }],
                                                            yAxes: [{
                                                            ticks: {
                                                            beginAtZero: true,
                                                            display: true
                                                            },
                                                            scaleLabel: {
                                                            display: true,
                                                            labelString: ""
                                                            }
                                                            }]
                                                            },
                                                            }
                                                            ,
                                                            })});
                                                        </script>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12 mb-2 comp-grid">
                                                    <h4 class="record-title font-weight-bold text-uppercase">Waste Tahun Ini</h4>
                                                </div>
                                                <div class="col-sm-4 comp-grid">
                                                    <div class=""><?php
                                                        $chartdata = $comp_model->barchart_wasteallthn();
                                                        ?>
                                                        <div class="card counter-card">
                                                            <div class="counter-title col-sm-12 text-white font-weight-bold text-uppercase text-center">Waste Foil (%)</div>
                                                            <div class="counter-value col-sm-12 text-center">
                                                                <h1 class="font-weight-bold">
                                                                    <?php 
                                                                    echo $chartdata['datasets'][0][0];
                                                                    ?>%
                                                                </h1>
                                                            </div>
                                                            </div></div><div class=""><?php
                                                            $chartdata = $comp_model->barchart_wasteallpcsthn();
                                                            ?>
                                                            <div class="card counterpcs-card text-center mt-2">
                                                                <div class="title-pcs font-weight-bold text-uppercase text-center bg-dark text-white p-2">
                                                                    <h5>Jumlah : </h5>
                                                                </div>
                                                                <div class="p-2 value-pcs col">
                                                                    <h5 class="font-weight-bold text-uppercase text-center">
                                                                        <?php 
                                                                        echo $chartdata['datasets'][0][0]; 
                                                                        ?> Sachet
                                                                    </h5>
                                                                </div>
                                                            </div></div>
                                                        </div>
                                                        <div class="col-sm-4 comp-grid">
                                                            <div class=""><?php 
                                                                $chartdata = $comp_model->barchart_wasteallthn();
                                                                ?>
                                                                <div class="card counter-card">
                                                                    <div class="counter-title-2 col-sm-12 text-white font-weight-bold text-uppercase text-center">Waste Sachet (%)</div>
                                                                    <div class="counter-value col-sm-12 text-center">
                                                                        <h1 class="font-weight-bold">
                                                                            <?php 
                                                                            echo $chartdata['datasets'][1][0]; 
                                                                            ?>%
                                                                        </h1>
                                                                    </div>
                                                                    </div></div><div class=""><?php
                                                                    $chartdata = $comp_model->barchart_wasteallpcsthn();
                                                                    ?>
                                                                    <div class="card counterpcs-card text-center mt-2">
                                                                        <div class="title-pcs font-weight-bold text-uppercase text-center bg-dark text-white p-2">
                                                                            <h5>Jumlah : </h5>
                                                                        </div>
                                                                        <div class="p-2 value-pcs col">
                                                                            <h5 class="font-weight-bold text-uppercase text-center">
                                                                                <?php 
                                                                                echo $chartdata['datasets'][1][0]; 
                                                                                ?> Sachet
                                                                            </h5>
                                                                        </div>
                                                                    </div></div>
                                                                </div>
                                                                <div class="col-sm-4 mb-1 comp-grid">
                                                                    <div class=""><?php 
                                                                        $chartdata = $comp_model->barchart_wasteallthn();
                                                                        ?>
                                                                        <div class="card counter-card">
                                                                            <div class="counter-title-3 col-sm-12 text-white font-weight-bold text-uppercase text-center">Waste Pack (%)</div>
                                                                            <div class="counter-value col-sm-12 text-center">
                                                                                <h1 class="font-weight-bold">
                                                                                    <?php 
                                                                                    echo $chartdata['datasets'][2][0]; 
                                                                                    ?>%
                                                                                </h1>
                                                                            </div>
                                                                        </div>
                                                                        </div><div class=""><?php
                                                                        $chartdata = $comp_model->barchart_wasteallpcsthn();
                                                                        ?>
                                                                        <div class="card counterpcs-card text-center mt-2">
                                                                            <div class="title-pcs font-weight-bold text-uppercase text-center bg-dark text-white p-2">
                                                                                <h5>Jumlah : </h5>
                                                                            </div>
                                                                            <div class="p-2 value-pcs col">
                                                                                <h5 class="font-weight-bold text-uppercase text-center">
                                                                                    <?php 
                                                                                    echo $chartdata['datasets'][2][0]; 
                                                                                    ?> Pack
                                                                                </h5>
                                                                            </div>
                                                                        </div></div>
                                                                    </div>
                                                                    <div class="col-md-12 comp-grid">
                                                                        <div class=""><hr></div>
                                                                        </div>
                                                                        <div class="col-sm-12 mb-2 comp-grid">
                                                                            <h4 class="record-title font-weight-bold text-uppercase">Waste Bulan Ini</h4>
                                                                        </div>
                                                                        <div class="col-sm-4 comp-grid">
                                                                            <div class=""><?php
                                                                                $chartdata = $comp_model->barchart_wasteall();
                                                                                ?>
                                                                                <div class="card counter-card">
                                                                                    <div class="counter-title col-sm-12 text-white font-weight-bold text-uppercase text-center">Waste Foil (%)</div>
                                                                                    <div class="counter-value col-sm-12 text-center">
                                                                                        <h1 class="font-weight-bold">
                                                                                            <?php 
                                                                                            echo $chartdata['datasets'][0][0];
                                                                                            ?>%
                                                                                        </h1>
                                                                                    </div>
                                                                                    </div></div><div class=""><?php
                                                                                    $chartdata = $comp_model->barchart_wasteallpcs();
                                                                                    ?>
                                                                                    <div class="card counterpcs-card text-center mt-2">
                                                                                        <div class="title-pcs font-weight-bold text-uppercase text-center bg-dark text-white p-2">
                                                                                            <h5>Jumlah : </h5>
                                                                                        </div>
                                                                                        <div class="p-2 value-pcs col">
                                                                                            <h5 class="font-weight-bold text-uppercase text-center">
                                                                                                <?php 
                                                                                                echo $chartdata['datasets'][0][0]; 
                                                                                                ?> Sachet
                                                                                            </h5>
                                                                                        </div>
                                                                                    </div></div>
                                                                                </div>
                                                                                <div class="col-sm-4 comp-grid">
                                                                                    <div class=""><?php 
                                                                                        $chartdata = $comp_model->barchart_wasteall();
                                                                                        ?>
                                                                                        <div class="card counter-card">
                                                                                            <div class="counter-title-2 col-sm-12 text-white font-weight-bold text-uppercase text-center">Waste Sachet (%)</div>
                                                                                            <div class="counter-value col-sm-12 text-center">
                                                                                                <h1 class="font-weight-bold">
                                                                                                    <?php 
                                                                                                    echo $chartdata['datasets'][1][0]; 
                                                                                                    ?>%
                                                                                                </h1>
                                                                                            </div>
                                                                                            </div></div><div class=""><?php
                                                                                            $chartdata = $comp_model->barchart_wasteallpcs();
                                                                                            ?>
                                                                                            <div class="card counterpcs-card text-center mt-2">
                                                                                                <div class="title-pcs font-weight-bold text-uppercase text-center bg-dark text-white p-2">
                                                                                                    <h5>Jumlah : </h5>
                                                                                                </div>
                                                                                                <div class="p-2 value-pcs col">
                                                                                                    <h5 class="font-weight-bold text-uppercase text-center">
                                                                                                        <?php 
                                                                                                        echo $chartdata['datasets'][1][0]; 
                                                                                                        ?> Sachet
                                                                                                    </h5>
                                                                                                </div>
                                                                                            </div></div>
                                                                                        </div>
                                                                                        <div class="col-sm-4 comp-grid">
                                                                                            <div class=""><?php 
                                                                                                $chartdata = $comp_model->barchart_wasteall();
                                                                                                ?>
                                                                                                <div class="card counter-card">
                                                                                                    <div class="counter-title-3 col-sm-12 text-white font-weight-bold text-uppercase text-center">Waste Pack (%)</div>
                                                                                                    <div class="counter-value col-sm-12 text-center">
                                                                                                        <h1 class="font-weight-bold">
                                                                                                            <?php 
                                                                                                            echo $chartdata['datasets'][2][0]; 
                                                                                                            ?>%
                                                                                                        </h1>
                                                                                                    </div>
                                                                                                </div>
                                                                                                </div><div class=""><?php
                                                                                                $chartdata = $comp_model->barchart_wasteallpcs();
                                                                                                ?>
                                                                                                <div class="card counterpcs-card text-center mt-2">
                                                                                                    <div class="title-pcs font-weight-bold text-uppercase text-center bg-dark text-white p-2">
                                                                                                        <h5>Jumlah : </h5>
                                                                                                    </div>
                                                                                                    <div class="p-2 value-pcs col">
                                                                                                        <h5 class="font-weight-bold text-uppercase text-center">
                                                                                                            <?php 
                                                                                                            echo $chartdata['datasets'][2][0]; 
                                                                                                            ?> Pack
                                                                                                        </h5>
                                                                                                    </div>
                                                                                                </div></div>
                                                                                            </div>
                                                                                            <div class="col-md-12 comp-grid">
                                                                                                <div class=""><hr></div>
                                                                                                </div>
                                                                                                <div class="col-sm-12 mt-1 comp-grid">
                                                                                                    <div class="card card-body d-none">
                                                                                                        <?php 
                                                                                                        $chartdata = $comp_model->barchart_persentasewasteperbulan();
                                                                                                        ?>
                                                                                                        <div>
                                                                                                            <h4>Persentase Waste Per Bulan</h4>
                                                                                                            <small class="text-muted"></small>
                                                                                                        </div>
                                                                                                        <hr />
                                                                                                        <canvas id="barchart_persentasewasteperbulan"></canvas>
                                                                                                        <script>
                                                                                                            $(function (){
                                                                                                            var chartData = {
                                                                                                            labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                                                                            datasets : [
                                                                                                            {
                                                                                                            label: 'Waste Foil',
                                                                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                                                                            type:'bar',
                                                                                                            borderWidth:3,
                                                                                                            data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                                                                            },{
                                                                                                            label: 'Waste Sachet',
                                                                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                                                                            type:'bar',
                                                                                                            borderWidth:3,
                                                                                                            data : <?php echo json_encode($chartdata['datasets'][1]); ?>,
                                                                                                            },{
                                                                                                            label: 'Waste Pack',
                                                                                                            backgroundColor:'<?php echo random_color(0,9); ?>',
                                                                                                            type:'bar',
                                                                                                            borderWidth:3,
                                                                                                            data : <?php echo json_encode($chartdata['datasets'][2]); ?>,
                                                                                                            }
                                                                                                            ]
                                                                                                            }
                                                                                                            var ctx = document.getElementById('barchart_persentasewasteperbulan');
                                                                                                            var chart = new Chart(ctx, {
                                                                                                            type:'bar',
                                                                                                            data: chartData,
                                                                                                            options: {
                                                                                                            scaleStartValue: 0,
                                                                                                            responsive: true,
                                                                                                            scales: {
                                                                                                            xAxes: [{
                                                                                                            ticks:{display: true},
                                                                                                            gridLines:{display: true},
                                                                                                            categoryPercentage: 1.0,
                                                                                                            barPercentage: 0.8,
                                                                                                            scaleLabel: {
                                                                                                            display: true,
                                                                                                            labelString: "Tahun"
                                                                                                            },
                                                                                                            }],
                                                                                                            yAxes: [{
                                                                                                            ticks: {
                                                                                                            beginAtZero: true,
                                                                                                            display: true
                                                                                                            },
                                                                                                            scaleLabel: {
                                                                                                            display: true,
                                                                                                            labelString: "Nilai (%)"
                                                                                                            }
                                                                                                            }]
                                                                                                            },
                                                                                                            }
                                                                                                            ,
                                                                                                            })});
                                                                                                        </script>
                                                                                                    </div>
                                                                                                    <div class=""><div class="card card-body rounded">
                                                                                                        <?php 
                                                                                                        $chartdata = $comp_model->barchart_persentasewasteperbulan();
                                                                                                        ?>
                                                                                                        <div>
                                                                                                            <h4>Persentase Waste Per Bulan</h4>
                                                                                                            <small class="text-muted">Chart ini menampilkan persentase waste pada proses produksi, dengan visualisasi tiap kategori waste seperti foil, sachet, dan pack berdasarkan bulan.</small>
                                                                                                        </div>
                                                                                                        <hr />
                                                                                                        <canvas id="linechart_persentasewasteperbulan"></canvas>
                                                                                                        <script>
                                                                                                            $(function (){
                                                                                                            var chartData = {
                                                                                                            labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                                                                            datasets : [
                                                                                                            {
                                                                                                            label: 'Waste Foil',
                                                                                                            borderColor: 'rgba(255, 0, 0, 0.7)', // Color of the line
                                                                                                            backgroundColor: 'rgba(255, 0, 0, 0.1)', // Fill color under the line
                                                                                                            fill: true, // Fill the area under the line
                                                                                                            borderWidth: 1, // Width of the line
                                                                                                            data : <?php echo json_encode($chartdata['datasets'][0]); ?>
                                                                                                            },
                                                                                                            {
                                                                                                            label: 'Waste Sachet',
                                                                                                            borderColor: 'rgba(0, 255, 0, 0.7)',
                                                                                                            backgroundColor: 'rgba(0, 255, 0, 0.1)',
                                                                                                            fill: true,
                                                                                                            borderWidth: 1,
                                                                                                            data : <?php echo json_encode($chartdata['datasets'][1]); ?>
                                                                                                            },
                                                                                                            {
                                                                                                            label: 'Waste Pack',
                                                                                                            borderColor: 'rgba(0, 128, 255, 0.7)',
                                                                                                            backgroundColor: 'rgba(0, 128, 255, 0.1)',
                                                                                                            fill: true,
                                                                                                            borderWidth: 1,
                                                                                                            data : <?php echo json_encode($chartdata['datasets'][2]); ?>
                                                                                                            }
                                                                                                            ]
                                                                                                            };
                                                                                                            var ctx = document.getElementById('linechart_persentasewasteperbulan');
                                                                                                            var chart = new Chart(ctx, {
                                                                                                            type: 'line',
                                                                                                            data: chartData,
                                                                                                            options: {
                                                                                                            responsive: true,
                                                                                                            scales: {
                                                                                                            xAxes: [{
                                                                                                            ticks: {
                                                                                                            display: true,
                                                                                                            callback: function(value) {
                                                                                                            // Assuming 'value' is in 'YYYY-MM' format, split and reformat to 'MMM YY'
                                                                                                            const [year, month] = value.split('-');
                                                                                                            const date = new Date(year, month - 1);
                                                                                                            return date.toLocaleString('en-US', { month: 'short', year: '2-digit' });
                                                                                                            }
                                                                                                            },
                                                                                                            gridLines: { display: true },
                                                                                                            scaleLabel: {
                                                                                                            display: true,
                                                                                                            labelString: "Bulan"
                                                                                                            }
                                                                                                            }],
                                                                                                            yAxes: [{
                                                                                                            ticks: { beginAtZero: true, display: true },
                                                                                                            scaleLabel: {
                                                                                                            display: true,
                                                                                                            labelString: "Nilai (%)"
                                                                                                            }
                                                                                                            }]
                                                                                                            },
                                                                                                            }
                                                                                                            });
                                                                                                            });
                                                                                                        </script>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-12 mt-4 comp-grid">
                                                                                                <div class="card ">
                                                                                                    <div class="card-header p-0 pt-2 px-2">
                                                                                                        <ul class="nav  nav-tabs   ">
                                                                                                            <li class="nav-item">
                                                                                                                <a class="nav-link active" data-toggle="tab" href="#TabPage-1-Page1" role="tab" aria-selected="true">
                                                                                                                    <i class="fa fa-newspaper-o "></i> Persentase Waste Batch
                                                                                                                </a>
                                                                                                            </li>
                                                                                                            <li class="nav-item">
                                                                                                                <a class="nav-link " data-toggle="tab" href="#TabPage-1-Page2" role="tab" aria-selected="true">
                                                                                                                    <i class="fa fa-sort-alpha-asc "></i> Persentase Waste Line
                                                                                                                </a>
                                                                                                            </li>
                                                                                                            <li class="nav-item">
                                                                                                                <a class="nav-link " data-toggle="tab" href="#TabPage-1-Page3" role="tab" aria-selected="true">
                                                                                                                    <i class="fa fa-archive "></i> Persentase Waste Produk
                                                                                                                </a>
                                                                                                            </li>
                                                                                                        </ul>
                                                                                                    </div>
                                                                                                    <div class="card-body">
                                                                                                        <div class="tab-content">
                                                                                                            <div class="tab-pane show active fade" id="TabPage-1-Page1" role="tabpanel">
                                                                                                                <div class="card card-body rounded">
                                                                                                                    <?php 
                                                                                                                    $chartdata = $comp_model->barchart_persentasewasteperbatch();
                                                                                                                    ?>
                                                                                                                    <div>
                                                                                                                        <h4>Persentase Waste Per Batch</h4>
                                                                                                                        <small class="text-muted">Chart ini menampilkan persentase waste pada proses produksi, dengan visualisasi tiap kategori waste seperti foil, sachet, dan pack berdasarkan batch kemas dalam 1 bulan.</small>
                                                                                                                    </div>
                                                                                                                    <hr />
                                                                                                                    <canvas id="barchart_persentasewasteperbatch"></canvas>
                                                                                                                    <script>
                                                                                                                        $(function (){
                                                                                                                        var chartData = {
                                                                                                                        labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                                                                                        datasets : [
                                                                                                                        {
                                                                                                                        label: 'Waste Foil',
                                                                                                                        backgroundColor:'#FB773C',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                                                                                        },{
                                                                                                                        label: 'Waste Sachet',
                                                                                                                        backgroundColor:'#3887BE',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][1]); ?>,
                                                                                                                        },{
                                                                                                                        label: 'Waste Pack',
                                                                                                                        backgroundColor:'#7A1CAC',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][2]); ?>,
                                                                                                                        }
                                                                                                                        ]
                                                                                                                        }
                                                                                                                        var ctx = document.getElementById('barchart_persentasewasteperbatch');
                                                                                                                        var chart = new Chart(ctx, {
                                                                                                                        type:'bar',
                                                                                                                        data: chartData,
                                                                                                                        options: {
                                                                                                                        scaleStartValue: 0,
                                                                                                                        responsive: true,
                                                                                                                        scales: {
                                                                                                                        xAxes: [{
                                                                                                                        ticks:{display: true},
                                                                                                                        gridLines:{display: true},
                                                                                                                        categoryPercentage: 1.0,
                                                                                                                        barPercentage: 0.8,
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Batch Kemas"
                                                                                                                        },
                                                                                                                        }],
                                                                                                                        yAxes: [{
                                                                                                                        ticks: {
                                                                                                                        beginAtZero: true,
                                                                                                                        display: true
                                                                                                                        },
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Nilai (%)"
                                                                                                                        }
                                                                                                                        }]
                                                                                                                        },
                                                                                                                        }
                                                                                                                        ,
                                                                                                                        })});
                                                                                                                    </script>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="tab-pane  fade" id="TabPage-1-Page2" role="tabpanel">
                                                                                                                <div class="card card-body">
                                                                                                                    <?php 
                                                                                                                    $chartdata = $comp_model->barchart_persentasewasteperline();
                                                                                                                    ?>
                                                                                                                    <div>
                                                                                                                        <h4>Persentase Waste Per Line</h4>
                                                                                                                        <small class="text-muted">Chart ini menampilkan persentase waste pada proses produksi, dengan visualisasi tiap kategori waste seperti foil, sachet, dan pack berdasarkan line dalam 1 bulan.</small>
                                                                                                                    </div>
                                                                                                                    <hr />
                                                                                                                    <canvas id="barchart_persentasewasteperline"></canvas>
                                                                                                                    <script>
                                                                                                                        $(function (){
                                                                                                                        var chartData = {
                                                                                                                        labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                                                                                        datasets : [
                                                                                                                        {
                                                                                                                        label: 'Waste Foil',
                                                                                                                        backgroundColor:'#FB773C',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                                                                                        },{
                                                                                                                        label: 'Waste Sachet',
                                                                                                                        backgroundColor:'#3887BE',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][1]); ?>,
                                                                                                                        },{
                                                                                                                        label: 'Waste Pack',
                                                                                                                        backgroundColor:'#7A1CAC',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][2]); ?>,
                                                                                                                        }
                                                                                                                        ]
                                                                                                                        }
                                                                                                                        var ctx = document.getElementById('barchart_persentasewasteperline');
                                                                                                                        var chart = new Chart(ctx, {
                                                                                                                        type:'bar',
                                                                                                                        data: chartData,
                                                                                                                        options: {
                                                                                                                        scaleStartValue: 0,
                                                                                                                        responsive: true,
                                                                                                                        scales: {
                                                                                                                        xAxes: [{
                                                                                                                        ticks:{display: true},
                                                                                                                        gridLines:{display: true},
                                                                                                                        categoryPercentage: 1.0,
                                                                                                                        barPercentage: 0.8,
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Line"
                                                                                                                        },
                                                                                                                        }],
                                                                                                                        yAxes: [{
                                                                                                                        ticks: {
                                                                                                                        beginAtZero: true,
                                                                                                                        display: true
                                                                                                                        },
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Nilai (%)"
                                                                                                                        }
                                                                                                                        }]
                                                                                                                        },
                                                                                                                        }
                                                                                                                        ,
                                                                                                                        })});
                                                                                                                    </script>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="tab-pane  fade" id="TabPage-1-Page3" role="tabpanel">
                                                                                                                <div class="card card-body">
                                                                                                                    <?php 
                                                                                                                    $chartdata = $comp_model->barchart_persentasewasteperproduk();
                                                                                                                    ?>
                                                                                                                    <div>
                                                                                                                        <h4>Persentase Waste Per Produk</h4>
                                                                                                                        <small class="text-muted">Chart ini menampilkan persentase waste pada proses produksi, dengan visualisasi tiap kategori waste seperti foil, sachet, dan pack berdasarkan produk dalam 1 bulan.</small>
                                                                                                                    </div>
                                                                                                                    <hr />
                                                                                                                    <canvas id="barchart_persentasewasteperproduk"></canvas>
                                                                                                                    <script>
                                                                                                                        $(function (){
                                                                                                                        var chartData = {
                                                                                                                        labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                                                                                        datasets : [
                                                                                                                        {
                                                                                                                        label: 'Waste Foil',
                                                                                                                        backgroundColor:'#FB773C',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                                                                                        },{
                                                                                                                        label: 'Waste Sachet',
                                                                                                                        backgroundColor:'#3887BE',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][1]); ?>,
                                                                                                                        },{
                                                                                                                        label: 'Waste Pack',
                                                                                                                        backgroundColor:'#7A1CAC',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][2]); ?>,
                                                                                                                        }
                                                                                                                        ]
                                                                                                                        }
                                                                                                                        var ctx = document.getElementById('barchart_persentasewasteperproduk');
                                                                                                                        var chart = new Chart(ctx, {
                                                                                                                        type:'bar',
                                                                                                                        data: chartData,
                                                                                                                        options: {
                                                                                                                        scaleStartValue: 0,
                                                                                                                        responsive: true,
                                                                                                                        scales: {
                                                                                                                        xAxes: [{
                                                                                                                        ticks:{display: true},
                                                                                                                        gridLines:{display: true},
                                                                                                                        categoryPercentage: 1.0,
                                                                                                                        barPercentage: 0.8,
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Produk"
                                                                                                                        },
                                                                                                                        }],
                                                                                                                        yAxes: [{
                                                                                                                        ticks: {
                                                                                                                        beginAtZero: true,
                                                                                                                        display: true
                                                                                                                        },
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Nilai (%)"
                                                                                                                        }
                                                                                                                        }]
                                                                                                                        },
                                                                                                                        }
                                                                                                                        ,
                                                                                                                        })});
                                                                                                                    </script>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-12 mt-4 hide-tab comp-grid">
                                                                                                <div class=""><script>
                                                                                                    $(document).ready(function () {
                                                                                                    // Select all .nav-tabs within the .hide-tab div
                                                                                                    $('.hide-tab .nav-tabs').each(function (tabGroupIndex) {
                                                                                                    // Loop through each nav-link in this tab group
                                                                                                    $(this).find('.nav-link').each(function (index) {
                                                                                                    // Get the current href value
                                                                                                    const currentHref = $(this).attr('href');
                                                                                                    // Generate the new unique ID and href
                                                                                                    const newId = `TabPage-3-Group${tabGroupIndex + 1}-Page${index + 1}`;
                                                                                                    const newHref = `#${newId}`;
                                                                                                    // Update the href attribute in the nav-link
                                                                                                    $(this).attr('href', newHref);
                                                                                                    // Update the id of the corresponding tab-pane
                                                                                                    $(`.hide-tab .tab-content ${currentHref}`).attr('id', newId);
                                                                                                    });
                                                                                                    });
                                                                                                    });
                                                                                                    </script></div><div class="card ">
                                                                                                    <div class="card-header p-0 pt-2 px-2">
                                                                                                        <ul class="nav  nav-tabs   ">
                                                                                                            <li class="nav-item">
                                                                                                                <a class="nav-link active" data-toggle="tab" href="#TabPage-2-Page1" role="tab" aria-selected="true">
                                                                                                                    <i class="fa fa-shopping-basket "></i> Berat Waste Per Batch
                                                                                                                </a>
                                                                                                            </li>
                                                                                                            <li class="nav-item">
                                                                                                                <a class="nav-link " data-toggle="tab" href="#TabPage-2-Page2" role="tab" aria-selected="true">
                                                                                                                    <i class="fa fa-recycle "></i> Jumlah Waste Per Batch
                                                                                                                </a>
                                                                                                            </li>
                                                                                                        </ul>
                                                                                                    </div>
                                                                                                    <div class="card-body">
                                                                                                        <div class="tab-content">
                                                                                                            <div class="tab-pane show active fade" id="TabPage-2-Page1" role="tabpanel">
                                                                                                                <div class="card card-body rounded">
                                                                                                                    <?php 
                                                                                                                    $chartdata = $comp_model->barchart_beratwasteperbatch();
                                                                                                                    ?>
                                                                                                                    <div>
                                                                                                                        <h4>Berat Waste Per Batch</h4>
                                                                                                                        <small class="text-muted">Chart ini menampilkan berat waste pada proses produksi, dengan visualisasi tiap kategori waste seperti foil, sachet, dan pack berdasarkan batch kemas dalam 1 bulan.</small>
                                                                                                                    </div>
                                                                                                                    <hr />
                                                                                                                    <canvas id="barchart_beratwasteperbatch"></canvas>
                                                                                                                    <script>
                                                                                                                        $(function (){
                                                                                                                        var chartData = {
                                                                                                                        labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                                                                                        datasets : [
                                                                                                                        {
                                                                                                                        label: 'Waste Foil',
                                                                                                                        backgroundColor:'#FB773C',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                                                                                        },{
                                                                                                                        label: 'Waste Sachet Filling',
                                                                                                                        backgroundColor:'#3887BE',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][1]); ?>,
                                                                                                                        },{
                                                                                                                        label: 'Waste Sachet Packing',
                                                                                                                        backgroundColor:'#3887BE',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][2]); ?>,
                                                                                                                        },{
                                                                                                                        label: 'Waste Pack',
                                                                                                                        backgroundColor:'#7A1CAC',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][3]); ?>,
                                                                                                                        }
                                                                                                                        ]
                                                                                                                        }
                                                                                                                        var ctx = document.getElementById('barchart_beratwasteperbatch');
                                                                                                                        var chart = new Chart(ctx, {
                                                                                                                        type:'bar',
                                                                                                                        data: chartData,
                                                                                                                        options: {
                                                                                                                        scaleStartValue: 0,
                                                                                                                        responsive: true,
                                                                                                                        scales: {
                                                                                                                        xAxes: [{
                                                                                                                        ticks:{display: true},
                                                                                                                        gridLines:{display: true},
                                                                                                                        categoryPercentage: 1.0,
                                                                                                                        barPercentage: 0.8,
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Batch Kemas"
                                                                                                                        },
                                                                                                                        }],
                                                                                                                        yAxes: [{
                                                                                                                        ticks: {
                                                                                                                        beginAtZero: true,
                                                                                                                        display: true
                                                                                                                        },
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Berat (Kg)"
                                                                                                                        }
                                                                                                                        }]
                                                                                                                        },
                                                                                                                        }
                                                                                                                        ,
                                                                                                                        })});
                                                                                                                    </script>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="tab-pane  fade" id="TabPage-2-Page2" role="tabpanel">
                                                                                                                <div class="card card-body rounded">
                                                                                                                    <?php 
                                                                                                                    $chartdata = $comp_model->barchart_jumlahwasteperbatch();
                                                                                                                    ?>
                                                                                                                    <div>
                                                                                                                        <h4>Jumlah Waste Per Batch</h4>
                                                                                                                        <small class="text-muted">Chart ini menampilkan Jumlah waste pada proses produksi, dengan visualisasi tiap kategori waste seperti foil, sachet, dan pack berdasarkan batch kemas dalam 1 bulan.</small>
                                                                                                                    </div>
                                                                                                                    <hr />
                                                                                                                    <canvas id="barchart_jumlahwasteperbatch"></canvas>
                                                                                                                    <script>
                                                                                                                        $(function (){
                                                                                                                        var chartData = {
                                                                                                                        labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                                                                                        datasets : [
                                                                                                                        {
                                                                                                                        label: 'Waste Foil',
                                                                                                                        backgroundColor:'#FB773C',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                                                                                        },{
                                                                                                                        label: 'Waste Sachet Filling',
                                                                                                                        backgroundColor:'#3887BE',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][1]); ?>,
                                                                                                                        },{
                                                                                                                        label: 'Waste Sachet Packing',
                                                                                                                        backgroundColor:'#3887BE',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][2]); ?>,
                                                                                                                        },{
                                                                                                                        label: 'Waste Pack',
                                                                                                                        backgroundColor:'#7A1CAC',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][3]); ?>,
                                                                                                                        }
                                                                                                                        ]
                                                                                                                        }
                                                                                                                        var ctx = document.getElementById('barchart_jumlahwasteperbatch');
                                                                                                                        var chart = new Chart(ctx, {
                                                                                                                        type:'bar',
                                                                                                                        data: chartData,
                                                                                                                        options: {
                                                                                                                        scaleStartValue: 0,
                                                                                                                        responsive: true,
                                                                                                                        scales: {
                                                                                                                        xAxes: [{
                                                                                                                        ticks:{display: true},
                                                                                                                        gridLines:{display: true},
                                                                                                                        categoryPercentage: 1.0,
                                                                                                                        barPercentage: 0.8,
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Batch Kemas"
                                                                                                                        },
                                                                                                                        }],
                                                                                                                        yAxes: [{
                                                                                                                        ticks: {
                                                                                                                        beginAtZero: true,
                                                                                                                        display: true
                                                                                                                        },
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Jumlah (Sch & Pack)"
                                                                                                                        }
                                                                                                                        }]
                                                                                                                        },
                                                                                                                        }
                                                                                                                        ,
                                                                                                                        })});
                                                                                                                    </script>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="col-sm-12 mt-4 hide-tab-2 comp-grid">
                                                                                                <div class=""><script>
                                                                                                    $(document).ready(function () {
                                                                                                    // Select all .nav-tabs within the .hide-tab div
                                                                                                    $('.hide-tab-2 .nav-tabs').each(function (tabGroupIndex) {
                                                                                                    // Loop through each nav-link in this tab group
                                                                                                    $(this).find('.nav-link').each(function (index) {
                                                                                                    // Get the current href value
                                                                                                    const currentHref = $(this).attr('href');
                                                                                                    // Generate the new unique ID and href
                                                                                                    const newId = `TabPage-4-Group${tabGroupIndex + 1}-Page${index + 1}`;
                                                                                                    const newHref = `#${newId}`;
                                                                                                    // Update the href attribute in the nav-link
                                                                                                    $(this).attr('href', newHref);
                                                                                                    // Update the id of the corresponding tab-pane
                                                                                                    $(`.hide-tab-2 .tab-content ${currentHref}`).attr('id', newId);
                                                                                                    });
                                                                                                    });
                                                                                                    });
                                                                                                    </script></div><div class="card ">
                                                                                                    <div class="card-header p-0 pt-2 px-2">
                                                                                                        <ul class="nav  nav-tabs   ">
                                                                                                            <li class="nav-item">
                                                                                                                <a class="nav-link active" data-toggle="tab" href="#TabPage-2-Page1" role="tab" aria-selected="true">
                                                                                                                    <i class="fa fa-battery-0 "></i> Waste Foil Terbanyak
                                                                                                                </a>
                                                                                                            </li>
                                                                                                            <li class="nav-item">
                                                                                                                <a class="nav-link " data-toggle="tab" href="#TabPage-2-Page2" role="tab" aria-selected="true">
                                                                                                                    <i class="fa fa-battery-1 "></i> Waste Sachet Isi Terbanyak
                                                                                                                </a>
                                                                                                            </li>
                                                                                                            <li class="nav-item">
                                                                                                                <a class="nav-link " data-toggle="tab" href="#TabPage-2-Page3" role="tab" aria-selected="true">
                                                                                                                    <i class="fa fa-battery-2 "></i> Waste Sachet Nabrak Terbanyak
                                                                                                                </a>
                                                                                                            </li>
                                                                                                            <li class="nav-item">
                                                                                                                <a class="nav-link " data-toggle="tab" href="#TabPage-2-Page4" role="tab" aria-selected="true">
                                                                                                                    <i class="fa fa-battery-4 "></i> Waste Pack Terbanyak
                                                                                                                </a>
                                                                                                            </li>
                                                                                                        </ul>
                                                                                                    </div>
                                                                                                    <div class="card-body">
                                                                                                        <div class="tab-content">
                                                                                                            <div class="tab-pane show active fade" id="TabPage-2-Page1" role="tabpanel">
                                                                                                                <div class="card card-body">
                                                                                                                    <?php 
                                                                                                                    $chartdata = $comp_model->barchart_wastefoilterbanyak();
                                                                                                                    ?>
                                                                                                                    <div>
                                                                                                                        <h4>Waste Foil Terbanyak</h4>
                                                                                                                        <small class="text-muted">Chart ini menampilkan berat waste foil pada proses produksi dengan nilai terbesar berdasarkan batch kemas.</small>
                                                                                                                    </div>
                                                                                                                    <hr />
                                                                                                                    <canvas id="barchart_wastefoilterbanyak"></canvas>
                                                                                                                    <script>
                                                                                                                        $(function (){
                                                                                                                        var chartData = {
                                                                                                                        labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                                                                                        datasets : [
                                                                                                                        {
                                                                                                                        label: 'Sachet Kosong',
                                                                                                                        backgroundColor:'#FB773C',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                                                                                        }
                                                                                                                        ]
                                                                                                                        }
                                                                                                                        var ctx = document.getElementById('barchart_wastefoilterbanyak');
                                                                                                                        var chart = new Chart(ctx, {
                                                                                                                        type:'bar',
                                                                                                                        data: chartData,
                                                                                                                        options: {
                                                                                                                        scaleStartValue: 0,
                                                                                                                        responsive: true,
                                                                                                                        scales: {
                                                                                                                        xAxes: [{
                                                                                                                        ticks:{display: true},
                                                                                                                        gridLines:{display: true},
                                                                                                                        categoryPercentage: 1.0,
                                                                                                                        barPercentage: 0.8,
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Batch Kemas"
                                                                                                                        },
                                                                                                                        }],
                                                                                                                        yAxes: [{
                                                                                                                        ticks: {
                                                                                                                        beginAtZero: true,
                                                                                                                        display: true
                                                                                                                        },
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Berat (Kg)"
                                                                                                                        }
                                                                                                                        }]
                                                                                                                        },
                                                                                                                        }
                                                                                                                        ,
                                                                                                                        })});
                                                                                                                    </script>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="tab-pane  fade" id="TabPage-2-Page2" role="tabpanel">
                                                                                                                <div class="card card-body">
                                                                                                                    <?php 
                                                                                                                    $chartdata = $comp_model->barchart_wastesachetisiterbanyak();
                                                                                                                    ?>
                                                                                                                    <div>
                                                                                                                        <h4>Waste Sachet Isi Terbanyak</h4>
                                                                                                                        <small class="text-muted">Chart ini menampilkan berat waste sachet isi pada proses produksi dengan nilai terbesar berdasarkan batch kemas.</small>
                                                                                                                    </div>
                                                                                                                    <hr />
                                                                                                                    <canvas id="barchart_wastesachetisiterbanyak"></canvas>
                                                                                                                    <script>
                                                                                                                        $(function (){
                                                                                                                        var chartData = {
                                                                                                                        labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                                                                                        datasets : [
                                                                                                                        {
                                                                                                                        label: 'Sachet Isi',
                                                                                                                        backgroundColor:'#3887BE',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                                                                                        }
                                                                                                                        ]
                                                                                                                        }
                                                                                                                        var ctx = document.getElementById('barchart_wastesachetisiterbanyak');
                                                                                                                        var chart = new Chart(ctx, {
                                                                                                                        type:'bar',
                                                                                                                        data: chartData,
                                                                                                                        options: {
                                                                                                                        scaleStartValue: 0,
                                                                                                                        responsive: true,
                                                                                                                        scales: {
                                                                                                                        xAxes: [{
                                                                                                                        ticks:{display: true},
                                                                                                                        gridLines:{display: true},
                                                                                                                        categoryPercentage: 1.0,
                                                                                                                        barPercentage: 0.8,
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Batch Kemas"
                                                                                                                        },
                                                                                                                        }],
                                                                                                                        yAxes: [{
                                                                                                                        ticks: {
                                                                                                                        beginAtZero: true,
                                                                                                                        display: true
                                                                                                                        },
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Berat (Kg)"
                                                                                                                        }
                                                                                                                        }]
                                                                                                                        },
                                                                                                                        }
                                                                                                                        ,
                                                                                                                        })});
                                                                                                                    </script>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="tab-pane  fade" id="TabPage-2-Page3" role="tabpanel">
                                                                                                                <div class="card card-body">
                                                                                                                    <?php 
                                                                                                                    $chartdata = $comp_model->barchart_wastesachetnabrakterbanyak();
                                                                                                                    ?>
                                                                                                                    <div>
                                                                                                                        <h4>Waste Sachet Nabrak Terbanyak</h4>
                                                                                                                        <small class="text-muted">Chart ini menampilkan berat waste sachet nabrak pada proses produksi dengan nilai terbesar berdasarkan batch kemas.</small>
                                                                                                                    </div>
                                                                                                                    <hr />
                                                                                                                    <canvas id="barchart_wastesachetnabrakterbanyak"></canvas>
                                                                                                                    <script>
                                                                                                                        $(function (){
                                                                                                                        var chartData = {
                                                                                                                        labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                                                                                        datasets : [
                                                                                                                        {
                                                                                                                        label: 'Sachet Nabrak',
                                                                                                                        backgroundColor:'#3887BE',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                                                                                        }
                                                                                                                        ]
                                                                                                                        }
                                                                                                                        var ctx = document.getElementById('barchart_wastesachetnabrakterbanyak');
                                                                                                                        var chart = new Chart(ctx, {
                                                                                                                        type:'bar',
                                                                                                                        data: chartData,
                                                                                                                        options: {
                                                                                                                        scaleStartValue: 0,
                                                                                                                        responsive: true,
                                                                                                                        scales: {
                                                                                                                        xAxes: [{
                                                                                                                        ticks:{display: true},
                                                                                                                        gridLines:{display: true},
                                                                                                                        categoryPercentage: 1.0,
                                                                                                                        barPercentage: 0.8,
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Batch Kemas"
                                                                                                                        },
                                                                                                                        }],
                                                                                                                        yAxes: [{
                                                                                                                        ticks: {
                                                                                                                        beginAtZero: true,
                                                                                                                        display: true
                                                                                                                        },
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Berat (Kg)"
                                                                                                                        }
                                                                                                                        }]
                                                                                                                        },
                                                                                                                        }
                                                                                                                        ,
                                                                                                                        })});
                                                                                                                    </script>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="tab-pane  fade" id="TabPage-2-Page4" role="tabpanel">
                                                                                                                <div class="card card-body">
                                                                                                                    <?php 
                                                                                                                    $chartdata = $comp_model->barchart_wastepackterbanyak();
                                                                                                                    ?>
                                                                                                                    <div>
                                                                                                                        <h4>Waste Pack Terbanyak</h4>
                                                                                                                        <small class="text-muted">Chart ini menampilkan berat waste pack pada proses produksi dengan nilai terbesar berdasarkan batch kemas.</small>
                                                                                                                    </div>
                                                                                                                    <hr />
                                                                                                                    <canvas id="barchart_wastepackterbanyak"></canvas>
                                                                                                                    <script>
                                                                                                                        $(function (){
                                                                                                                        var chartData = {
                                                                                                                        labels : <?php echo json_encode($chartdata['labels']); ?>,
                                                                                                                        datasets : [
                                                                                                                        {
                                                                                                                        label: 'Pack Kosong',
                                                                                                                        backgroundColor:'#7A1CAC',
                                                                                                                        type:'bar',
                                                                                                                        borderWidth:1,
                                                                                                                        data : <?php echo json_encode($chartdata['datasets'][0]); ?>,
                                                                                                                        }
                                                                                                                        ]
                                                                                                                        }
                                                                                                                        var ctx = document.getElementById('barchart_wastepackterbanyak');
                                                                                                                        var chart = new Chart(ctx, {
                                                                                                                        type:'bar',
                                                                                                                        data: chartData,
                                                                                                                        options: {
                                                                                                                        scaleStartValue: 0,
                                                                                                                        responsive: true,
                                                                                                                        scales: {
                                                                                                                        xAxes: [{
                                                                                                                        ticks:{display: true},
                                                                                                                        gridLines:{display: true},
                                                                                                                        categoryPercentage: 1.0,
                                                                                                                        barPercentage: 0.8,
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Batch Kemas"
                                                                                                                        },
                                                                                                                        }],
                                                                                                                        yAxes: [{
                                                                                                                        ticks: {
                                                                                                                        beginAtZero: true,
                                                                                                                        display: true
                                                                                                                        },
                                                                                                                        scaleLabel: {
                                                                                                                        display: true,
                                                                                                                        labelString: "Berat (Kg)"
                                                                                                                        }
                                                                                                                        }]
                                                                                                                        },
                                                                                                                        }
                                                                                                                        ,
                                                                                                                        })});
                                                                                                                    </script>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div  class="">
                                                                    <div class="container-fluid d-none">
                                                                        <div class="row ">
                                                                            <div class="d-none comp-grid">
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
                                                                                    if(!empty(get_value('filling_kemas_nc_sachet_kosong'))){
                                                                                    ?>
                                                                                    <div class="filter-chip card bg-light">
                                                                                        <b>MaxMin :</b> 
                                                                                        <?php 
                                                                                        if(get_value('filling_kemas_nc_sachet_kosonglabel')){
                                                                                        echo get_value('filling_kemas_nc_sachet_kosonglabel');
                                                                                        }
                                                                                        else{
                                                                                        echo get_value('filling_kemas_nc_sachet_kosong');
                                                                                        }
                                                                                        $remove_link = unset_get_value('filling_kemas_nc_sachet_kosong', $this->route->page_url);
                                                                                        ?>
                                                                                        <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                                                            &times;
                                                                                        </a>
                                                                                    </div>
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                    <?php
                                                                                    if(!empty(get_value('filling_kemas_nc_sachet_isi'))){
                                                                                    ?>
                                                                                    <div class="filter-chip card bg-light">
                                                                                        <b>Filling Kemas Nc Sachet Isi :</b> 
                                                                                        <?php 
                                                                                        if(get_value('filling_kemas_nc_sachet_isilabel')){
                                                                                        echo get_value('filling_kemas_nc_sachet_isilabel');
                                                                                        }
                                                                                        else{
                                                                                        echo get_value('filling_kemas_nc_sachet_isi');
                                                                                        }
                                                                                        $remove_link = unset_get_value('filling_kemas_nc_sachet_isi', $this->route->page_url);
                                                                                        ?>
                                                                                        <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                                                            &times;
                                                                                        </a>
                                                                                    </div>
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                    <?php
                                                                                    if(!empty(get_value('filling_kemas_nc_sachet_nabrak'))){
                                                                                    ?>
                                                                                    <div class="filter-chip card bg-light">
                                                                                        <b>Filling Kemas Nc Sachet Nabrak :</b> 
                                                                                        <?php 
                                                                                        if(get_value('filling_kemas_nc_sachet_nabraklabel')){
                                                                                        echo get_value('filling_kemas_nc_sachet_nabraklabel');
                                                                                        }
                                                                                        else{
                                                                                        echo get_value('filling_kemas_nc_sachet_nabrak');
                                                                                        }
                                                                                        $remove_link = unset_get_value('filling_kemas_nc_sachet_nabrak', $this->route->page_url);
                                                                                        ?>
                                                                                        <a href="<?php print_link($remove_link); ?>" class="close-btn">
                                                                                            &times;
                                                                                        </a>
                                                                                    </div>
                                                                                    <?php
                                                                                    }
                                                                                    ?>
                                                                                    <?php
                                                                                    if(!empty(get_value('filling_kemas_nc_pack_kosng'))){
                                                                                    ?>
                                                                                    <div class="filter-chip card bg-light">
                                                                                        <b>Filling Kemas Nc Pack Kosng :</b> 
                                                                                        <?php 
                                                                                        if(get_value('filling_kemas_nc_pack_kosnglabel')){
                                                                                        echo get_value('filling_kemas_nc_pack_kosnglabel');
                                                                                        }
                                                                                        else{
                                                                                        echo get_value('filling_kemas_nc_pack_kosng');
                                                                                        }
                                                                                        $remove_link = unset_get_value('filling_kemas_nc_pack_kosng', $this->route->page_url);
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
                                                                                </div>
                                                                                <div  class="d-none animated fadeIn page-content">
                                                                                    <div id="filling_kemas-waste-records">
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
                                                                                                        <th  class="td-status"> Status</th>
                                                                                                        <th  class="td-actual_pack"> Actual Pack</th>
                                                                                                        <th  class="td-waste_pack_lain"> Waste Pack Lain</th>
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
                                                                                                            <td class="td-status">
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
                                                                                                                    class="is-editable" <?php } ?>>
                                                                                                                    <?php echo $data['status']; ?> 
                                                                                                                </span>
                                                                                                            </td>
                                                                                                            <td class="td-actual_pack"> <?php echo $data['actual_pack']; ?></td>
                                                                                                            <td class="td-waste_pack_lain"> <?php echo $data['waste_pack_lain']; ?></td>
                                                                                                            <th class="td-btn">
                                                                                                                <?php if($can_view){ ?>
                                                                                                                <a class="btn btn-sm btn-success has-tooltip" title="View Record" href="<?php print_link("filling_kemas/view/$rec_id"); ?>">
                                                                                                                    <i class="fa fa-eye"></i> View
                                                                                                                </a>
                                                                                                                <?php } ?>
                                                                                                                <?php if($can_edit){ ?>
                                                                                                                <a class="btn btn-sm btn-info has-tooltip" title="Edit This Record" href="<?php print_link("filling_kemas/edit/$rec_id"); ?>">
                                                                                                                    <i class="fa fa-edit"></i> Edit
                                                                                                                </a>
                                                                                                                <?php } ?>
                                                                                                                <?php if($can_delete){ ?>
                                                                                                                <a class="btn btn-sm btn-danger has-tooltip record-delete-btn" title="Delete this record" href="<?php print_link("filling_kemas/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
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
                                                                                                    <div class="col-sm-12 mt-3 comp-grid">
                                                                                                        <div class="card mb-3 d-none ">
                                                                                                            <?php $menu_id = "menu-" . random_str(); ?>
                                                                                                            <nav class="navbar navbar-expand-lg navbar-light">
                                                                                                                <div class="h4">Tanggal</div>
                                                                                                                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#<?php echo $menu_id ?>" aria-expanded="false">
                                                                                                                    <span class="navbar-toggler-icon"></span>
                                                                                                                </button>
                                                                                                            </nav>
                                                                                                            <div class="collapse collapse-lg " id="<?php echo $menu_id ?>">
                                                                                                                <ul class="nav nav-pills">
                                                                                                                    <?php 
                                                                                                                    $option_list = $comp_model->filling_kemas_filling_kemastanggal_option_list();
                                                                                                                    if(!empty($option_list)){
                                                                                                                    foreach($option_list as $option){
                                                                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                                                                    $nav_link = $this->set_current_page_link(array('filling_kemas_tanggal' => $value , 'filling_kemas_tanggallabel' => $label) , false);
                                                                                                                    ?>
                                                                                                                    <li class="nav-item">
                                                                                                                        <a class="nav-link <?php echo is_active_link('filling_kemas_tanggal', $value); ?>" href="<?php print_link($nav_link) ?>">
                                                                                                                            <?php echo $label; ?>
                                                                                                                        </a>
                                                                                                                    </li>
                                                                                                                    <?php
                                                                                                                    }
                                                                                                                    }
                                                                                                                    ?>
                                                                                                                </ul>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                        <div class=""><div class="card mb-3 rounded ">
                                                                                                            <?php $menu_id = "menu-" . random_str(); ?>
                                                                                                            <nav class="navbar navbar-expand-lg navbar-light">
                                                                                                                <div class="h4">Waste per Bulan</div>
                                                                                                                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#<?php echo $menu_id ?>" aria-expanded="false">
                                                                                                                    <span class="navbar-toggler-icon"></span>
                                                                                                                </button>
                                                                                                            </nav>
                                                                                                            <div class="collapse collapse-lg p-3" id="<?php echo $menu_id ?>">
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
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </section>
