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
<section class="page ajax-page" id="<?php echo $page_element_id; ?>" data-page-type="list"  data-display-type="table" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class="bg-light p-3 mb-3">
        <div class="container-fluid">
            <div class="row ">
                <div class="col ">
                    <h4 class="record-title">Serah Terima</h4>
                </div>
                <div class="col-sm-3 ">
                    <?php if($can_add){ ?>
                    <a  class="btn btn btn-primary my-1" href="<?php print_link("serah_terima/add") ?>">
                        <i class="fa fa-plus"></i>                              
                        Add New Serah Terima 
                    </a>
                    <?php } ?>
                </div>
                <div class="col-sm-4 ">
                    <form  class="search" action="<?php print_link('serah_terima/'); ?>" method="get">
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
                <div class="row px-3">
                    <div class="col-sm-12 px-4 pt-3 container-pending comp-grid">
                        <?php $this :: display_page_errors(); ?>
                        <div  class=" animated fadeIn page-content">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <label for="product-search">Search:</label>
                                    <input type="text" id="product-search" placeholder="Cari produk / batch..." oninput="searchProducts()" class="input-search"><i class="fa fa-search "></i>
                                    </div>
                                    <div>
                                        <h4 class="record-title font-weight-bold text-uppercase">Pending</h4>
                                    </div>
                                </div>
                                <div id="serah_terima-list_operator-records" class="mt-2">
                                    <div id="page-report-body" class="table-responsive">
                                        <table class="table table-hover table-sm text-center table-borderless">
                                            <thead class="table-header bg-white">
                                                <tr>
                                                    <?php if ($can_delete) { ?>
                                                    <th class="td-checkbox">
                                                        <label class="custom-control custom-checkbox custom-control-inline">
                                                            <input class="toggle-check-all custom-control-input" type="checkbox" />
                                                            <span class="custom-control-label"></span>
                                                        </label>
                                                    </th>
                                                    <?php } ?>
                                                    <th class="td-sno"></th>
                                                    <th class="td-kode_mesin"> Line</th>
                                                    <th class="td-kode_produk"> Produk</th>
                                                    <th class="td-no_batch"> Batch</th>
                                                    <th class="td-titik_sampling"> Titik Sampling</th>
                                                    <th class="td-operator"> Penyerah</th>
                                                    <th class="td-status"> Status</th>
                                                    <th class="td-btn"></th>
                                                </tr>
                                            </thead>
                                            <?php
                                            if (!empty($records)) {
                                            ?>
                                            <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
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
                                                        <th class="td-sno">
                                                            <?php if ($can_view) { ?>
                                                            <a class="btn btn-md btn-success has-tooltip page-modal" title="" href="<?php print_link("serah_terima/view_pending/$rec_id"); ?>">
                                                                <i class="fa fa-info-circle "></i>
                                                            </a>
                                                            <?php } ?>
                                                        </th>
                                                        <td class="td-kode_mesin">
                                                            <span><?php echo $data['line_line']; ?></span>
                                                        </td>
                                                        <td class="td-kode_produk">
                                                            <span><?php echo $data['produk_kode']; ?></span>
                                                        </td>
                                                        <td class="td-no_batch"> <?php echo $data['no_batch']; ?></td>
                                                        <td class="td-titik_sampling"> <?php echo $data['titik_sampling']; ?></td>
                                                        <td class="td-operator"> <?php echo $data['users_name']; ?></td>
                                                        <td class="td-status"> 
                                                            <div class="center-div">
                                                                <div class="status-st rounded">
                                                                    <span class="text-uppercase font-weight-bold"><?php echo $data['status']; ?></span>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <th class="td-btn">
                                                            <?php if ($can_delete) { ?>
                                                            <a class="btn btn-md btn-danger has-tooltip record-delete-btn" title="" href="<?php print_link("serah_terima/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
                                                                <i class="fa fa-trash-o "></i>
                                                            </a>
                                                            <?php } ?>
                                                            <?php if ($can_edit) { ?>
                                                            <a class="btn btn-md btn-info has-tooltip" title="" href="<?php print_link("serah_terima/edit/$rec_id"); ?>">
                                                                <i class="fa fa-pencil-square-o "></i>
                                                            </a>
                                                            <?php } ?>
                                                            <?php
                                                            // Check if current user role is allowed access to the page
                                                            $can_qc_edit = ACL::is_allowed("serah_terima/qc_edit");
                                                            ?>
                                                            <?php if ($can_qc_edit) { ?>
                                                            <a class="btn btn-md btn-warning has-tooltip" title="" href="<?php print_link("serah_terima/qc_edit/$rec_id"); ?>">
                                                                <i class="fa fa-paper-plane-o "></i>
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
                                                        <button data-prompt-msg="Are you sure you want to delete these records?" data-display-style="modal" data-url="<?php print_link("serah_terima/delete/{sel_ids}/?csrf_token=$csrf_token&redirect=$current_page"); ?>" class="btn btn-sm btn-danger btn-delete-selected d-none">
                                                            <i class="fa fa-times"></i> Delete Selected
                                                        </button>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <?php
                                                    if ($show_pagination == true) {
                                                    ?>
                                                    <div class="text-center py-3">
                                                        <button class="btn btn-light btn-load-more">
                                                            Load More...
                                                        </button>
                                                    </div>
                                                    <?php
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
