<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("target_harian/add");
$can_edit = ACL::is_allowed("target_harian/edit");
$can_view = ACL::is_allowed("target_harian/view");
$can_delete = ACL::is_allowed("target_harian/delete");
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
    <div  class="p-4 mb-3">
        <div class="container-fluid">
            <div class="row ">
                <div class="col ">
                    <h3 class="record-title font-weight-bold text-uppercase">Edit  Target Harian</h3>
                </div>
            </div>
        </div>
    </div>
    <?php
    }
    ?>
    <div  class="p-4">
        <div class="container-fluid">
            <div class="row ">
                <div class="col-md-12 comp-grid">
                    <?php $this :: display_page_errors(); ?>
                    <div  class="rounded animated fadeIn page-content">
                        <div id="target_harian-list_2-records">
                            <div id="page-report-body" class="">
                                <table class="table table-striped table-sm text-center">
                                    <thead class="table-header bg-light">
                                        <tr>
                                            <th class="td-tanggal col-sm-6"> Tanggal</th>
                                            <th class="td-target col-sm-6"> Target</th>
                                            <!--<th class="td-btn"></th>-->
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
                                            <td class="td-tanggal"> <span><?php echo date('d F Y', strtotime($data['tanggal'])); ?></span></td>
                                            <td class="td-target">
                                                <span <?php if ($can_edit) { ?> data-value="<?php echo $data['target']; ?>"
                                                    data-pk="<?php echo $data['id'] ?>"
                                                    data-url="<?php print_link("target_harian/editfield/" . urlencode($data['id'])); ?>"
                                                    data-name="target"
                                                    data-title="Enter Target Hari Ini"
                                                    data-placement="left"
                                                    data-toggle="click"
                                                    data-type="text"
                                                    data-mode="popover"
                                                    data-showbuttons="left"
                                                    class="is-editable" <?php } ?>>
                                                    <?php echo $data['target']; ?>
                                                </span>
                                            </td>
                                            <!--<th class="td-btn">-->
                                                <!--    <?php if ($can_view) { ?>-->
                                                <!--        <a class="btn btn-sm btn-success has-tooltip" title="View Record" href="<?php print_link("target_harian/view/$rec_id"); ?>">-->
                                                    <!--            <i class="fa fa-eye"></i> View-->
                                                <!--        </a>-->
                                                <!--    <?php } ?>-->
                                                <!--    <?php if ($can_edit) { ?>-->
                                                <!--        <a class="btn btn-sm btn-info has-tooltip" title="Edit This Record" href="<?php print_link("target_harian/edit/$rec_id"); ?>">-->
                                                    <!--            <i class="fa fa-edit"></i> Edit-->
                                                <!--        </a>-->
                                                <!--    <?php } ?>-->
                                                <!--    <?php if ($can_delete) { ?>-->
                                                <!--        <a class="btn btn-sm btn-danger has-tooltip record-delete-btn" title="Delete this record" href="<?php print_link("target_harian/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">-->
                                                    <!--            <i class="fa fa-times"></i>-->
                                                    <!--            Delete-->
                                                <!--        </a>-->
                                                <!--    <?php } ?>-->
                                            <!--</th>-->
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
                                            <button data-prompt-msg="Are you sure you want to delete these records?" data-display-style="modal" data-url="<?php print_link("target_harian/delete/{sel_ids}/?csrf_token=$csrf_token&redirect=$current_page"); ?>" class="btn btn-sm btn-danger btn-delete-selected d-none">
                                                <i class="fa fa-times"></i> Delete Selected
                                            </button>
                                            <?php } ?>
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
