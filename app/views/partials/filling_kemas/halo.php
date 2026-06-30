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
    <div  class="bg-light p-3 mb-3">
        <div class="container-fluid">
            <div class="row ">
                <div class="col ">
                    <h4 class="record-title">Filling Kemas</h4>
                </div>
                <div class="col-sm-3 ">
                    <?php if($can_add){ ?>
                    <a  class="btn btn btn-primary my-1" href="<?php print_link("filling_kemas/add") ?>">
                        <i class="fa fa-plus"></i>                              
                        Add New Filling Kemas 
                    </a>
                    <?php } ?>
                </div>
                <div class="col-sm-4 ">
                    <form  class="search" action="<?php print_link('filling_kemas/'); ?>" method="get">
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
                    <div class="col-md-12 comp-grid">
                        <?php $this :: display_page_errors(); ?>
                        <div  class=" animated fadeIn page-content">
                            <div id="filling_kemas-halo-records">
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
                                                <th  class="td-id"> Id</th>
                                                <th  class="td-operator_filling"> Operator Filling</th>
                                                <th  class="td-tanggal_dibuat"> Tanggal Dibuat</th>
                                                <th  class="td-shift"> Shift</th>
                                                <th  class="td-line"> Line</th>
                                                <th  class="td-produk"> Produk</th>
                                                <th  class="td-batch_ruah"> Batch Ruah</th>
                                                <th  class="td-batch_kemas"> Batch Kemas</th>
                                                <th  class="td-berat_bulk"> Berat Bulk</th>
                                                <th  class="td-target_sachet"> Target Sachet</th>
                                                <th  class="td-counter_sachet"> Counter Sachet</th>
                                                <th  class="td-sachet_percentage_per_operator"> Sachet Percentage Per Operator</th>
                                                <th  class="td-sachet_percentage_final"> Sachet Percentage Final</th>
                                                <th  class="td-nc_bulk"> Nc Bulk</th>
                                                <th  class="td-nc_sachet_kosong"> Nc Sachet Kosong</th>
                                                <th  class="td-nc_sachet_isi"> Nc Sachet Isi</th>
                                                <th  class="td-operator_cartoning"> Operator Cartoning</th>
                                                <th  class="td-operator_wrapping"> Operator Wrapping</th>
                                                <th  class="td-target_pack"> Target Pack</th>
                                                <th  class="td-counter_pack"> Counter Pack</th>
                                                <th  class="td-proper_pack"> Proper Pack</th>
                                                <th  class="td-under_pack"> Under Pack</th>
                                                <th  class="td-over_pack"> Over Pack</th>
                                                <th  class="td-percentage_pack_per_operator"> Percentage Pack Per Operator</th>
                                                <th  class="td-percentage_pack_final"> Percentage Pack Final</th>
                                                <th  class="td-nc_sachet_nabrak"> Nc Sachet Nabrak</th>
                                                <th  class="td-nc_pack_kosng"> Nc Pack Kosng</th>
                                                <th  class="td-nc_opp"> Nc Opp</th>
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
                                                    <td class="td-id"><a href="<?php print_link("filling_kemas/view/$data[id]") ?>"><?php echo $data['id']; ?></a></td>
                                                    <td class="td-operator_filling">
                                                        <span <?php if($can_edit){ ?> data-source='<?php print_link('api/json/filling_kemas_operator_filling_option_list'); ?>' 
                                                            data-value="<?php echo $data['operator_filling']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="operator_filling" 
                                                            data-title="Select a value ..." 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="select" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['operator_filling']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-tanggal_dibuat"> <?php echo $data['tanggal_dibuat']; ?></td>
                                                    <td class="td-shift">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['shift']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="shift" 
                                                            data-title="Enter Shift" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="number" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['shift']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-line">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['line']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="line" 
                                                            data-title="Enter Line" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="number" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['line']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-produk">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['produk']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="produk" 
                                                            data-title="Enter Produk" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="number" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['produk']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-batch_ruah">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['batch_ruah']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="batch_ruah" 
                                                            data-title="Enter Batch Ruah" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['batch_ruah']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-batch_kemas">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['batch_kemas']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="batch_kemas" 
                                                            data-title="Enter Batch Kemas" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['batch_kemas']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-berat_bulk">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['berat_bulk']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="berat_bulk" 
                                                            data-title="Enter Berat Bulk" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['berat_bulk']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-target_sachet">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['target_sachet']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="target_sachet" 
                                                            data-title="Enter Target Sachet" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="number" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['target_sachet']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-counter_sachet">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['counter_sachet']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="counter_sachet" 
                                                            data-title="Enter Counter Sachet" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="number" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['counter_sachet']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-sachet_percentage_per_operator">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['sachet_percentage_per_operator']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="sachet_percentage_per_operator" 
                                                            data-title="Enter Sachet Percentage Per Operator" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['sachet_percentage_per_operator']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-sachet_percentage_final">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['sachet_percentage_final']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="sachet_percentage_final" 
                                                            data-title="Enter Sachet Percentage Final" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['sachet_percentage_final']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-nc_bulk">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['nc_bulk']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="nc_bulk" 
                                                            data-title="Enter Nc Bulk" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['nc_bulk']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-nc_sachet_kosong">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['nc_sachet_kosong']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="nc_sachet_kosong" 
                                                            data-title="Enter Nc Sachet Kosong" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['nc_sachet_kosong']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-nc_sachet_isi">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['nc_sachet_isi']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="nc_sachet_isi" 
                                                            data-title="Enter Nc Sachet Isi" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['nc_sachet_isi']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-operator_cartoning">
                                                        <span <?php if($can_edit){ ?> data-source='<?php print_link('api/json/filling_kemas_operator_cartoning_option_list'); ?>' 
                                                            data-value="<?php echo $data['operator_cartoning']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="operator_cartoning" 
                                                            data-title="Select a value ..." 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="select" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['operator_cartoning']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-operator_wrapping">
                                                        <span <?php if($can_edit){ ?> data-source='<?php print_link('api/json/filling_kemas_operator_wrapping_option_list'); ?>' 
                                                            data-value="<?php echo $data['operator_wrapping']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="operator_wrapping" 
                                                            data-title="Select a value ..." 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="select" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['operator_wrapping']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-target_pack">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['target_pack']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="target_pack" 
                                                            data-title="Enter Target Pack" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="number" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['target_pack']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-counter_pack">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['counter_pack']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="counter_pack" 
                                                            data-title="Enter Counter Pack" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="number" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['counter_pack']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-proper_pack">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['proper_pack']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="proper_pack" 
                                                            data-title="Enter Proper Pack" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="number" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['proper_pack']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-under_pack">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['under_pack']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="under_pack" 
                                                            data-title="Enter Under Pack" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="number" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['under_pack']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-over_pack">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['over_pack']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="over_pack" 
                                                            data-title="Enter Over Pack" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="number" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['over_pack']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-percentage_pack_per_operator">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['percentage_pack_per_operator']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="percentage_pack_per_operator" 
                                                            data-title="Enter Percentage Pack Per Operator" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['percentage_pack_per_operator']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-percentage_pack_final">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['percentage_pack_final']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="percentage_pack_final" 
                                                            data-title="Enter Percentage Pack Final" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['percentage_pack_final']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-nc_sachet_nabrak">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['nc_sachet_nabrak']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="nc_sachet_nabrak" 
                                                            data-title="Enter Nc Sachet Nabrak" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['nc_sachet_nabrak']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-nc_pack_kosng">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['nc_pack_kosng']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="nc_pack_kosng" 
                                                            data-title="Enter Nc Pack Kosng" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['nc_pack_kosng']; ?> 
                                                        </span>
                                                    </td>
                                                    <td class="td-nc_opp">
                                                        <span <?php if($can_edit){ ?> data-value="<?php echo $data['nc_opp']; ?>" 
                                                            data-pk="<?php echo $data['id'] ?>" 
                                                            data-url="<?php print_link("filling_kemas/editfield/" . urlencode($data['id'])); ?>" 
                                                            data-name="nc_opp" 
                                                            data-title="Enter Nc Opp" 
                                                            data-placement="left" 
                                                            data-toggle="click" 
                                                            data-type="text" 
                                                            data-mode="popover" 
                                                            data-showbuttons="left" 
                                                            class="is-editable" <?php } ?>>
                                                            <?php echo $data['nc_opp']; ?> 
                                                        </span>
                                                    </td>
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
                                        </div>
                                    </div>
                                </div>
                            </section>
