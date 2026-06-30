<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("serah_terima/add");
$can_edit = ACL::is_allowed("serah_terima/edit");
$can_view = ACL::is_allowed("serah_terima/view");
$can_delete = ACL::is_allowed("serah_terima/delete");
?>
<?php
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
$field_name = $this->route->field_name;
$field_value = $this->route->field_value;
$view_data = $this->view_data;
$records = $view_data->records;
$record_count = $view_data->record_count;
$total_records = $view_data->total_records;
if (!empty($records)) {
?>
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
    <?php
    } else {
    ?>
    <td class="no-record-found col-12" colspan="100">
        <h4 class="text-muted text-center ">
            No Record Found
        </h4>
    </td>
    <?php
    }
    ?>
    