<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("history_filkem/add");
$can_edit = ACL::is_allowed("history_filkem/edit");
$can_view = ACL::is_allowed("history_filkem/view");
$can_delete = ACL::is_allowed("history_filkem/delete");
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
foreach($records as $data){
$rec_id = (!empty($data['id']) ? urlencode($data['id']) : null);
$counter++;
?>
<tr>
    <th class="td-sno"><?php echo $counter; ?></th>
    <td class="td-tanggal_dibuat"><span><?php echo date('d F Y | H:i', strtotime($data['tanggal_dibuat'])); ?></span></td>
    <td class="td-terakhir_diperbarui"><span><?php echo date('d F Y | H:i', strtotime($data['terakhir_diperbarui'])); ?></span></td>
    <td class="td-batch_kemas"> <?php echo $data['batch_kemas']; ?></td>
    <td class="td-edit_by"> <?php echo $data['edit_by']; ?></td>
    <td class="td-status"><div class="center-div">
        <div class="status-fx rounded">
            <span class="text-uppercase font-weight-bold"><?php echo $data['status']; ?></span>
        </div>
        
    </div></td>
    <th class="td-btn">
        <?php if($can_view){ ?>
        <a class="btn btn-sm btn-success has-tooltip page-modal" title="View Record" href="<?php print_link("history_filkem/view/$rec_id"); ?>">
            <i class="fa fa-eye"></i> View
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
