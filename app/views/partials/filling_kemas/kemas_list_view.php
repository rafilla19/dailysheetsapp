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
                            <div id="filling_kemas-kemas_list_view-records">
                                <div id="page-report-body" class="table-responsive">
                                    <table class="table  table-striped table-sm text-center">
                                        <thead class="table-header bg-light">
                                            <tr>
                                                <th class="td-sno">No</th>
                                                <th class="td-cartoning_name"> Cartoning</th>
                                                <th class="td-wrapping_name"> Wrapping</th>
                                                <th class="td-target_pack"> Target</th>
                                                <th class="td-counter_pack"> Counter</th>
                                                <th class="td-proper_pack"> Proper</th>
                                                <th class="td-under_pack"> Under</th>
                                                <th class="td-over_pack"> Over</th>
                                                <th class="td-actual_pack"> Actual</th>
                                                <th class="td-percentage_pack_final"> Progres</th>
                                                <th class="td-nc_sachet_nabrak"> Sachet Nabrak</th>
                                                <th class="td-waste_sachet_packing"> Jumlah Sachet</th>
                                                <th class="td-nc_pack_kosng"> Pack Kosong</th>
                                                <th class="td-waste_pack"> Jumlah Pack</th>
                                                <th class="td-nc_opp"> NC Opp</th>
                                                <!--<th  class="td-tambahan_pack"> Repack</th>-->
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
                                                <th class="td-sno"><?php echo $counter; ?></th>
                                                <td class="td-cartoning_name"> <?php echo $data['cartoning_name']; ?></td>
                                                <td class="td-wrapping_name"> <?php echo $data['wrapping_name']; ?></td>
                                                <td class="td-target_pack">
                                                    <div class="pcs-wrap">
                                                        <span><?php echo $data['target_pack']; ?><span class="teks-pcs">Pack</span></span>
                                                    </div>
                                                </td>
                                                <td class="td-counter_pack">
                                                    <div class="pcs-wrap">
                                                        <span><?php echo ($data['counter_pack'] != 0) ? $data['counter_pack'] : '...'; ?><span class="teks-pcs">Pack</span></span>
                                                    </div>
                                                </td>
                                                <td class="td-proper_pack">
                                                    <div class="pcs-wrap">
                                                        <span><?php echo ($data['proper_pack'] != 0) ? $data['proper_pack'] : '...'; ?><span class="teks-pcs">Pack</span></span>
                                                    </div>
                                                </td>
                                                <td class="td-under_pack">
                                                    <div class="pcs-wrap">
                                                        <span><?php echo ($data['under_pack'] != 0) ? $data['under_pack'] : '...'; ?><span class="teks-pcs">Pack</span></span>
                                                    </div>
                                                </td>
                                                <td class="td-over_pack">
                                                    <div class="pcs-wrap">
                                                        <span><?php echo ($data['over_pack'] != 0) ? $data['over_pack'] : '...'; ?><span class="teks-pcs">Pack</span></span>
                                                    </div>
                                                </td>
                                                <td class="td-actual_pack">
                                                    <div class="pcs-wrap">
                                                        <span><?php echo ($data['actual_pack'] != 0) ? $data['actual_pack'] : '...'; ?><span class="teks-pcs">Pack</span></span>
                                                    </div>
                                                </td>
                                                <td class="td-percentage_pack_final">
                                                    <div class="center-div">
                                                        <div class="percent-wrap rounded">
                                                            <span>
                                                                <?php 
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
                                                                ?><span class="teks-percent">%</span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="td-nc_sachet_nabrak">
                                                    <div class="kg-wrap">
                                                        <span><?php echo ($data['nc_sachet_nabrak'] != 0) ? $data['nc_sachet_nabrak'] : '0'; ?><span class="teks-kg">Kg</span></span>
                                                    </div>
                                                </td>
                                                <td class="td-waste_sachet_packing">
                                                    <div class="kg-wrap">
                                                        <span><?php echo ($data['waste_sachet_packing'] != 0) ? $data['waste_sachet_packing'] : '0'; ?><span class="teks-pcs">Sch</span></span>
                                                    </div>
                                                </td>
                                                <td class="td-nc_pack_kosng">
                                                    <div class="kg-wrap">
                                                        <span><?php echo ($data['nc_pack_kosng'] != 0) ? $data['nc_pack_kosng'] : '0'; ?><span class="teks-kg">Kg</span></span>
                                                    </div>
                                                </td>
                                                <td class="td-waste_pack">
                                                    <div class="kg-wrap">
                                                        <span><?php echo ($data['waste_pack'] != 0) ? $data['waste_pack'] : '0'; ?><span class="teks-pcs">Pack</span></span>
                                                    </div>
                                                </td>
                                                <td class="td-nc_opp">
                                                    <div class="kg-wrap">
                                                        <span><?php echo ($data['nc_opp'] != 0) ? $data['nc_opp'] : '0'; ?><span class="teks-kg">Kg</span></span>
                                                    </div>
                                                </td>
                                                <!--<td class="td-tambahan_pack">-->
                                                    <!--    <div class="pcs-wrap">-->
                                                        <!--        <span><?php echo ($data['tambahan_pack'] != 0) ? $data['tambahan_pack'] : '...'; ?></span>-->
                                                        <!--        <p class="teks-pcs">Pack</p>-->
                                                    <!--     </div>-->
                                                <!--</td>-->
                                                <th class="td-btn">
                                                    <?php 
                                                    // Check if current user role is allowed access to the page
                                                    $can_accept = ACL::is_allowed("filling_kemas/kemas_edit");
                                                    ?>
                                                    <?php if($can_accept) { ?>
                                                    <a class="btn btn-sm btn-info has-tooltip" href="<?php print_link("filling_kemas/kemas_edit/$rec_id"); ?>">
                                                        <i class="fa fa-edit"></i> Edit Kemas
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
