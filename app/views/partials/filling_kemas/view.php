<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("filling_kemas/add");
$can_edit = ACL::is_allowed("filling_kemas/edit");
$can_view = ACL::is_allowed("filling_kemas/view");
$can_delete = ACL::is_allowed("filling_kemas/delete");
?>
<?php
$comp_model = new SharedController;
$page_element_id = "view-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
//Page Data Information from Controller
$data = $this->view_data;
//$rec_id = $data['__tableprimarykey'];
$page_id = $this->route->page_id; //Page id from url
$view_title = $this->view_title;
$show_header = $this->show_header;
$show_edit_btn = $this->show_edit_btn;
$show_delete_btn = $this->show_delete_btn;
$show_export_btn = $this->show_export_btn;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="view"  data-display-type="table" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class="py-3 mb-3">
        <div class="container-fluid container-view mt-3">
            <div class="row d-flex justify-content-center">
                <div class="col-sm-12 add-form ">
                    <div  class="">
                        <div class="container-fluid">
                            <div class="row d-flex justify-content-center my-3">
                                <div class="col-sm-12 my-3 comp-grid">
                                    <h4 class="record-title font-weight-bold text-uppercase text-center">Data Filling - Packing</h4>
                                </div>
                                <div class="col-sm-9 comp-grid">
                                    <?php $this :: display_page_errors(); ?>
                                    <div  class="card my-3 animated fadeIn page-content">
                                        <?php
                                        $counter = 0;
                                        if (!empty($data)) {
                                        $rec_id = (!empty($data['id']) ? urlencode($data['id']) : null);
                                        $counter++;
                                        ?>
                                        <div id="page-report-body" class="">
                                            <table class="table table-hover table-borderless table-striped">
                                                <!-- Table Body Start -->
                                                <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                                    <tr class="td-tanggal_dibuat">
                                                        <th class="title"> Tanggal Dibuat: </th>
                                                        <td class="value">
                                                            <?php echo date('d F Y | H:i', strtotime($data['tanggal_dibuat'])); ?>
                                                        </td>
                                                    </tr>
                                                    <tr class="td-terakhir_diperbarui">
                                                        <th class="title"> Terakhir Diperbarui: </th>
                                                        <td class="value">
                                                            <?php echo date('d F Y | H:i', strtotime($data['terakhir_diperbarui'])); ?>
                                                        </td>
                                                    </tr>
                                                    <tr class="td-shift">
                                                        <th class="title"> Shift: </th>
                                                        <td class="value"><?php echo $data['shift_shift']; ?></td>
                                                    </tr>
                                                    <tr class="td-line">
                                                        <th class="title"> Line: </th>
                                                        <td class="value"><?php echo $data['line_line']; ?></td>
                                                    </tr>
                                                    <tr class="td-produk">
                                                        <th class="title"> Produk: </th>
                                                        <td class="value"><?php echo $data['produk_kode']; ?></td>
                                                    </tr>
                                                    <tr class="td-batch_ruah">
                                                        <th class="title"> Batch Ruah: </th>
                                                        <td class="value">
                                                            <?php echo $data['batch_ruah']; ?>
                                                        </td>
                                                    </tr>
                                                    <tr class="td-batch_kemas">
                                                        <th class="title"> Batch Kemas: </th>
                                                        <td class="value">
                                                            <?php echo $data['batch_kemas']; ?>
                                                        </td>
                                                    </tr>
                                                    <tr class="td-berat_bulk">
                                                        <th class="title"> Berat Bulk: </th>
                                                        <td class="value">
                                                            <?php echo $data['berat_bulk']; ?> Kg
                                                        </td>
                                                    </tr>
                                                    <tr class="td-status">
                                                        <th class="title"> Status: </th>
                                                        <td class="value">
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
                                                                    class="is-editable text-uppercase font-weight-bold" <?php } ?>>
                                                                    <?php echo $data['status']; ?>
                                                                </span>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                                <!-- Table Body End -->
                                            </table>
                                        </div>
                                        <div class="p-3 d-flex">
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
                                                                <?php if ($can_edit) { ?>
                                                                <a class="btn btn-sm btn-info" href="<?php print_link("filling_kemas/edit/$rec_id"); ?>">
                                                                    <i class="fa fa-edit"></i> Edit
                                                                </a>
                                                                <?php } ?>
                                                                <?php if ($can_delete) { ?>
                                                                <a class="btn btn-sm btn-danger record-delete-btn mx-1" href="<?php print_link("filling_kemas/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
                                                                    <i class="fa fa-times"></i> Delete
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                            <?php
                                                            } else {
                                                            ?>
                                                            <!-- Empty Record Message -->
                                                            <div class="text-muted p-3">
                                                                <i class="fa fa-ban"></i> No Record Found
                                                            </div>
                                                            <?php
                                                            }
                                                            ?>
                                                        </div>
                                                        <div class="d-none ">
                                                            <?php  
                                                            $this->render_page("total_counter/list_edit/total_counter.terakhir_diperbarui/$data[terakhir_diperbarui]?orderby=total_counter.filkem_id&ordertype=DESC&limit_count=20" , array( 'show_header' => false,'show_footer' => false,'show_pagination' => false )); 
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-9 bg-dark custom-line my-3 comp-grid">
                                                    </div>
                                                    <div class="col-sm-12 mb-3 comp-grid">
                                                        <h4 class="mb-3 record-title font-weight-bold text-uppercase">Data Filling</h4>
                                                        <div class=" ">
                                                            <?php  
                                                            $this->render_page("filling_kemas/filling_list_view/filling_kemas.id/$data[id]?limit_count=20" , array( 'show_header' => false,'show_footer' => false )); 
                                                            ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-12 my-3 comp-grid">
                                                        <h4 class="mb-3 record-title font-weight-bold text-uppercase">Data Packing</h4>
                                                        <div class=" ">
                                                            <?php  
                                                            $this->render_page("filling_kemas/kemas_list_view/filling_kemas.id/$data[id]?limit_count=20" , array( 'show_header' => false,'show_footer' => false )); 
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                        }
                        ?>
                        <?php
                        if( $show_header == true ){
                        ?>
                        <div  class="p-3 mb-3 d-none">
                            <div class="container d-none">
                                <div class="row d-none">
                                    <div class="col-sm-7 d-none comp-grid">
                                        <?php $this :: display_page_errors(); ?>
                                        <div  class="bg-light p-3 d-none animated fadeIn page-content">
                                            <?php
                                            $counter = 0;
                                            if (!empty($data)) {
                                            $rec_id = (!empty($data['id']) ? urlencode($data['id']) : null);
                                            $counter++;
                                            ?>
                                            <div id="page-report-body" class="">
                                                <table class="table table-hover table-borderless table-striped">
                                                    <!-- Table Body Start -->
                                                    <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                                        <tr class="td-tanggal_dibuat">
                                                            <th class="title"> Tanggal Dibuat: </th>
                                                            <td class="value">
                                                                <?php echo date('d F Y | H:i', strtotime($data['tanggal_dibuat'])); ?>
                                                            </td>
                                                        </tr>
                                                        <tr class="td-terakhir_diperbarui">
                                                            <th class="title"> Terakhir Diperbarui: </th>
                                                            <td class="value">
                                                                <?php echo date('d F Y | H:i', strtotime($data['terakhir_diperbarui'])); ?>
                                                            </td>
                                                        </tr>
                                                        <tr class="td-shift">
                                                            <th class="title"> Shift: </th>
                                                            <td class="value"><?php echo $data['shift_shift']; ?></td>
                                                        </tr>
                                                        <tr class="td-line">
                                                            <th class="title"> Line: </th>
                                                            <td class="value"><?php echo $data['line_line']; ?></td>
                                                        </tr>
                                                        <tr class="td-produk">
                                                            <th class="title"> Produk: </th>
                                                            <td class="value"><?php echo $data['produk_kode']; ?></td>
                                                        </tr>
                                                        <tr class="td-batch_ruah">
                                                            <th class="title"> Batch Ruah: </th>
                                                            <td class="value">
                                                                <?php echo $data['batch_ruah']; ?>
                                                            </td>
                                                        </tr>
                                                        <tr class="td-batch_kemas">
                                                            <th class="title"> Batch Kemas: </th>
                                                            <td class="value">
                                                                <?php echo $data['batch_kemas']; ?>
                                                            </td>
                                                        </tr>
                                                        <tr class="td-berat_bulk">
                                                            <th class="title"> Berat Bulk: </th>
                                                            <td class="value">
                                                                <?php echo $data['berat_bulk']; ?> Kg
                                                            </td>
                                                        </tr>
                                                        <tr class="td-status">
                                                            <th class="title"> Status: </th>
                                                            <td class="value">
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
                                                                        class="is-editable text-uppercase font-weight-bold" <?php } ?>>
                                                                        <?php echo $data['status']; ?>
                                                                    </span>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                    <!-- Table Body End -->
                                                </table>
                                            </div>
                                            <div class="p-3 d-flex">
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
                                                                    <?php if ($can_edit) { ?>
                                                                    <a class="btn btn-sm btn-info" href="<?php print_link("filling_kemas/edit/$rec_id"); ?>">
                                                                        <i class="fa fa-edit"></i> Edit
                                                                    </a>
                                                                    <?php } ?>
                                                                    <?php if ($can_delete) { ?>
                                                                    <a class="btn btn-sm btn-danger record-delete-btn mx-1" href="<?php print_link("filling_kemas/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
                                                                        <i class="fa fa-times"></i> Delete
                                                                    </a>
                                                                    <?php } ?>
                                                                </div>
                                                                <?php
                                                                } else {
                                                                ?>
                                                                <!-- Empty Record Message -->
                                                                <div class="text-muted p-3">
                                                                    <i class="fa fa-ban"></i> No Record Found
                                                                </div>
                                                                <?php
                                                                }
                                                                ?>
                                                            </div>
                                                            <?php $this :: display_page_errors(); ?>
                                                            <div  class="p-3 d-none animated fadeIn page-content">
                                                                <?php
                                                                $counter = 0;
                                                                if (!empty($data)) {
                                                                $rec_id = (!empty($data['id']) ? urlencode($data['id']) : null);
                                                                $counter++;
                                                                ?>
                                                                <div id="page-report-body" class="">
                                                                    <table class="table table-hover table-borderless table-striped">
                                                                        <!-- Table Body Start -->
                                                                        <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                                                            <tr class="td-tanggal_dibuat">
                                                                                <th class="title"> Tanggal Dibuat: </th>
                                                                                <td class="value">
                                                                                    <?php echo date('d F Y | H:i', strtotime($data['tanggal_dibuat'])); ?>
                                                                                </td>
                                                                            </tr>
                                                                            <tr class="td-terakhir_diperbarui">
                                                                                <th class="title"> Terakhir Diperbarui: </th>
                                                                                <td class="value">
                                                                                    <?php echo date('d F Y | H:i', strtotime($data['terakhir_diperbarui'])); ?>
                                                                                </td>
                                                                            </tr>
                                                                            <tr class="td-shift">
                                                                                <th class="title"> Shift: </th>
                                                                                <td class="value"><?php echo $data['shift_shift']; ?></td>
                                                                            </tr>
                                                                            <tr class="td-line">
                                                                                <th class="title"> Line: </th>
                                                                                <td class="value"><?php echo $data['line_line']; ?></td>
                                                                            </tr>
                                                                            <tr class="td-produk">
                                                                                <th class="title"> Produk: </th>
                                                                                <td class="value"><?php echo $data['produk_kode']; ?></td>
                                                                            </tr>
                                                                            <tr class="td-batch_ruah">
                                                                                <th class="title"> Batch Ruah: </th>
                                                                                <td class="value">
                                                                                    <?php echo $data['batch_ruah']; ?>
                                                                                </td>
                                                                            </tr>
                                                                            <tr class="td-batch_kemas">
                                                                                <th class="title"> Batch Kemas: </th>
                                                                                <td class="value">
                                                                                    <?php echo $data['batch_kemas']; ?>
                                                                                </td>
                                                                            </tr>
                                                                            <tr class="td-berat_bulk">
                                                                                <th class="title"> Berat Bulk: </th>
                                                                                <td class="value">
                                                                                    <?php echo $data['berat_bulk']; ?> Kg
                                                                                </td>
                                                                            </tr>
                                                                            <tr class="td-status">
                                                                                <th class="title"> Status: </th>
                                                                                <td class="value">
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
                                                                                            class="is-editable text-uppercase font-weight-bold" <?php } ?>>
                                                                                            <?php echo $data['status']; ?>
                                                                                        </span>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                        <!-- Table Body End -->
                                                                    </table>
                                                                </div>
                                                                <div class="p-3 d-flex">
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
                                                                                        <?php if ($can_edit) { ?>
                                                                                        <a class="btn btn-sm btn-info" href="<?php print_link("filling_kemas/edit/$rec_id"); ?>">
                                                                                            <i class="fa fa-edit"></i> Edit
                                                                                        </a>
                                                                                        <?php } ?>
                                                                                        <?php if ($can_delete) { ?>
                                                                                        <a class="btn btn-sm btn-danger record-delete-btn mx-1" href="<?php print_link("filling_kemas/delete/$rec_id/?csrf_token=$csrf_token&redirect=$current_page"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
                                                                                            <i class="fa fa-times"></i> Delete
                                                                                        </a>
                                                                                        <?php } ?>
                                                                                    </div>
                                                                                    <?php
                                                                                    } else {
                                                                                    ?>
                                                                                    <!-- Empty Record Message -->
                                                                                    <div class="text-muted p-3">
                                                                                        <i class="fa fa-ban"></i> No Record Found
                                                                                    </div>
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
                                                            </section>
