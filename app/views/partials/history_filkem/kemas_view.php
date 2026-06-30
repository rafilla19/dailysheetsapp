<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("history_filkem/add");
$can_edit = ACL::is_allowed("history_filkem/edit");
$can_view = ACL::is_allowed("history_filkem/view");
$can_delete = ACL::is_allowed("history_filkem/delete");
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
                                    <h4 class="record-title font-weight-bold text-uppercase text-center">Record Data Kemas</h4>
                                </div>
                                <div class="col-sm-9 mb-3 comp-grid">
                                    <?php $this :: display_page_errors(); ?>
                                    <div  class="card animated fadeIn page-content">
                                        <?php
                                        $counter = 0;
                                        if(!empty($data)){
                                        $rec_id = (!empty($data['id']) ? urlencode($data['id']) : null);
                                        $counter++;
                                        ?>
                                        <div id="page-report-body" class="">
                                            <table class="table table-hover table-borderless table-striped">
                                                <!-- Table Body Start -->
                                                <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                                    <tr  class="td-tanggal_dibuat">
                                                        <th class="title"> Tanggal Dibuat: </th>
                                                        <td class="value"> <?php echo $data['tanggal_dibuat']; ?></td>
                                                    </tr>
                                                    <tr  class="td-produk">
                                                        <th class="title"> Produk: </th>
                                                        <td class="value">
                                                            <span <?php if($can_edit){ ?> data-source='<?php print_link('api/json/history_filkem_produk_option_list'); ?>' 
                                                                data-value="<?php echo $data['produk']; ?>" 
                                                                data-pk="<?php echo $data['id'] ?>" 
                                                                data-url="<?php print_link("history_filkem/editfield/" . urlencode($data['id'])); ?>" 
                                                                data-name="produk" 
                                                                data-title="Select a value ..." 
                                                                data-placement="left" 
                                                                data-toggle="click" 
                                                                data-type="select" 
                                                                data-mode="popover" 
                                                                data-showbuttons="left" 
                                                                class="is-editable" <?php } ?>>
                                                                <?php echo $data['produk']; ?> 
                                                            </span>
                                                        </td>
                                                    </tr>
                                                    <tr  class="td-batch_ruah">
                                                        <th class="title"> Batch Ruah: </th>
                                                        <td class="value">
                                                            <span <?php if($can_edit){ ?> data-value="<?php echo $data['batch_ruah']; ?>" 
                                                                data-pk="<?php echo $data['id'] ?>" 
                                                                data-url="<?php print_link("history_filkem/editfield/" . urlencode($data['id'])); ?>" 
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
                                                    </tr>
                                                    <tr  class="td-batch_kemas">
                                                        <th class="title"> Batch Kemas: </th>
                                                        <td class="value">
                                                            <span <?php if($can_edit){ ?> data-value="<?php echo $data['batch_kemas']; ?>" 
                                                                data-pk="<?php echo $data['id'] ?>" 
                                                                data-url="<?php print_link("history_filkem/editfield/" . urlencode($data['id'])); ?>" 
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
                                                    </tr>
                                                    <tr  class="td-berat_bulk">
                                                        <th class="title"> Berat Bulk: </th>
                                                        <td class="value">
                                                            <span <?php if($can_edit){ ?> data-value="<?php echo $data['berat_bulk']; ?>" 
                                                                data-pk="<?php echo $data['id'] ?>" 
                                                                data-url="<?php print_link("history_filkem/editfield/" . urlencode($data['id'])); ?>" 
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
                                                    </tr>
                                                    <tr class="td-status">
                                                        <th class="title"> Status: </th>
                                                        <td class="value">
                                                            <div class="status-fx rounded">
                                                                <span class="text-uppercase font-weight-bold">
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
                                                                <?php if($can_delete){ ?>
                                                                <a class="btn btn-sm btn-danger record-delete-btn mx-1"  href="<?php print_link("history_filkem/delete/$rec_id/?csrf_token=$csrf_token"); ?>" data-prompt-msg="Are you sure you want to delete this record?" data-display-style="modal">
                                                                    <i class="fa fa-times"></i> Delete
                                                                </a>
                                                                <?php } ?>
                                                            </div>
                                                            <?php
                                                            }
                                                            else{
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
                                                    <div class="col-sm-9 bg-dark custom-line my-3 comp-grid">
                                                    </div>
                                                    <div class="col-sm-12 my-3 comp-grid">
                                                        <div class=" ">
                                                            <?php  
                                                            $this->render_page("history_filkem/kemas_list_view/history_filkem.batch_kemas/$data[batch_kemas]?limit_count=20" , array( 'show_header' => false,'show_footer' => false )); 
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
                    </section>
