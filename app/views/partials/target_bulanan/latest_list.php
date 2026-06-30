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
    <div  class="p-3 mb-3">
        <div class="container-fluid">
            <div class="row ">
                <div class="col-sm-12 comp-grid">
                    <h3 class="record-title font-weight-bold text-uppercase">Target Bulan Ini</h3>
                </div>
            </div>
        </div>
    </div>
    <div  class="">
        <div class="container-fluid">
            <div class="row ">
                <div class="col-sm-12 comp-grid">
                    <?php $this :: display_page_errors(); ?>
                    <div  class="p-4 animated fadeIn page-content">
                        <div id="target_bulanan-latest_list-records">
                            <div id="page-report-body" class="table-fixed rounded">
                                <table class="table  table-striped table-dark table-sm text-center table-borderless rounded">
                                    <thead class="table-header bg-dark rounded">
                                        <tr>
                                            <th class="td-sno rounded">#</th>
                                            <th class="td-bulan_dimasukkan rounded"> Bulan Dimasukkan</th>
                                            <th class="td-target_per_bulan"> Target Per Bulan</th>
                                            <th class="td-btn rounded"></th>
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
                                            <td class="td-bulan_dimasukkan"> <?php echo date('F Y', strtotime($data['bulan_dimasukkan'])); ?></td>
                                            <td class="td-target_per_bulan"> 
                                                <div class="pcs-wrap">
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
                                                </div>
                                            </td>
                                            <th class="td-btn">
                                                <?php if ($can_edit) { ?>
                                                <a class="btn btn-sm btn-light has-tooltip text-dark page-modal" title="Edit" href="<?php print_link("target_bulanan/edit/$rec_id"); ?>">
                                                    <i class="fa fa-edit text-dark"></i> Edit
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
                                        </div>
                                    </div>
                                    <div class="col">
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
