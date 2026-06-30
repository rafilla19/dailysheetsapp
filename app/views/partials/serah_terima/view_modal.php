<?php 
//check if current user role is allowed access to the pages
$can_add = ACL::is_allowed("serah_terima/add");
$can_edit = ACL::is_allowed("serah_terima/edit");
$can_view = ACL::is_allowed("serah_terima/view");
$can_delete = ACL::is_allowed("serah_terima/delete");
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
    <div  class="">
        <div class="container">
            <div class="row ">
                <div class="col-sm-12 comp-grid">
                    <?php $this :: display_page_errors(); ?>
                    <div  class=" animated fadeIn page-content">
                        <?php
                        $counter = 0;
                        if(!empty($data)){
                        $rec_id = (!empty($data['id']) ? urlencode($data['id']) : null);
                        $counter++;
                        ?>
                        <div id="page-report-body" class="">
                            <table id="table-qc" class="table table-hover ">
                                <!-- Table Body Start -->
                                <tbody class="page-data" id="page-data-<?php echo $page_element_id; ?>">
                                    <tr  class="td-kode_mesin">
                                        <th class="title"> Kode Mesin: </th>
                                        <td class="value"><?php echo $data['line_line']; ?></td>
                                    </tr>
                                    <tr  class="td-kode_produk">
                                        <th class="title"> Kode Produk: </th>
                                        <td class="value"><?php echo $data['produk_kode']; ?></td>
                                    </tr>
                                    <tr  class="td-no_batch">
                                        <th class="title"> No Batch: </th>
                                        <td class="value"> <?php echo $data['no_batch']; ?></td>
                                    </tr>
                                    <tr  class="td-titik_sampling">
                                        <th class="title"> Titik Sampling: </th>
                                        <td class="value"> <?php echo $data['titik_sampling']; ?></td>
                                    </tr>
                                    <tr  class="td-operator">
                                        <th class="title"> Operator: </th>
                                        <td class="value"><?php echo $data['users_name']; ?></td>
                                    </tr>
                                    <tr  class="td-tanggal_jam_penyerahan">
                                        <th class="title"> Tanggal Penyerahan: </th>
                                        <td class="value"> <?php echo $data['tanggal_jam_penyerahan']; ?></td>
                                    </tr>
                                    <tr  class="td-paraf_operator">
                                        <th class="title"> Paraf Operator: </th>
                                        <td class="value"><?php Html :: page_img($data['paraf_operator'],480,150,1); ?></td>
                                    </tr>
                                    <tr  class="td-catatan">
                                        <th class="title"> Catatan: </th>
                                        <td class="value"> <?php echo $data['catatan']; ?></td>
                                    </tr>
                                </tbody>
                                <!-- Table Body End -->
                            </table>
                        </div>
                        <div class="p-3 d-flex">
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
            </div>
        </div>
    </div>
</section>
