<?php
$comp_model = new SharedController;
$page_element_id = "edit-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
$data = $this->view_data;
//$rec_id = $data['__tableprimarykey'];
$page_id = $this->route->page_id;
$show_header = $this->show_header;
$view_title = $this->view_title;
$redirect_to = $this->redirect_to;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="edit"  data-display-type="" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class="pt-4">
        <div class="container">
            <div class="row ">
                <div class="col-sm-12 add-form px-4 ">
                    <div  class="">
                        <div class="container">
                            <div class="row d-flex justify-content-center ">
                                <div class="col-sm-12 text-center p-4 comp-grid">
                                    <h3 class="record-title font-weight-bold text-uppercase">Edit Data Serah Terima</h3>
                                </div>
                                <div class="col-sm-4 bg-dark custom-line mb-3 comp-grid">
                                </div>
                                <div class="col-sm-10 pt-2 comp-grid">
                                    <?php $this :: display_page_errors(); ?>
                                    <div  class="p-3 bg-addform animated fadeIn page-content">
                                        <form novalidate id="" role="form" enctype="multipart/form-data" class="form page-form form-horizontal needs-validation" action="<?php print_link("serah_terima/edit/$page_id/?csrf_token=$csrf_token"); ?>" method="post">
                                            <div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="kode_mesin">Kode Mesin <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <select required="" id="ctrl-kode_mesin" name="kode_mesin" placeholder="Select a value ..." class="custom-select">
                                                                    <option value="">Select a value ...</option>
                                                                    <?php
                                                                    $rec = $data['kode_mesin'];
                                                                    $kode_mesin_options = $comp_model->serah_terima_kode_mesin_option_list();
                                                                    if (!empty($kode_mesin_options)) {
                                                                    foreach ($kode_mesin_options as $option) {
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $selected = ($value == $rec ? 'selected' : null);
                                                                    ?>
                                                                    <option
                                                                        <?php echo $selected; ?> value="<?php echo $value; ?>"><?php echo $label; ?>
                                                                    </option>
                                                                    <?php
                                                                    }
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text"><i class="fa fa-sort-alpha-asc "></i></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="kode_produk">Kode Produk <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <select required="" id="ctrl-kode_produk" name="kode_produk" placeholder="Select a value ..." class="custom-select">
                                                                    <option value="">Select a value ...</option>
                                                                    <?php
                                                                    $rec = $data['kode_produk'];
                                                                    $kode_produk_options = $comp_model->serah_terima_kode_produk_option_list();
                                                                    if (!empty($kode_produk_options)) {
                                                                    foreach ($kode_produk_options as $option) {
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $selected = ($value == $rec ? 'selected' : null);
                                                                    ?>
                                                                    <option
                                                                        <?php echo $selected; ?> value="<?php echo $value; ?>"><?php echo $label; ?>
                                                                    </option>
                                                                    <?php
                                                                    }
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text"><i class="fa fa-archive "></i></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="no_batch">No Batch <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <input id="ctrl-no_batch" value="<?php echo $data['no_batch']; ?>" type="text" placeholder="Enter No Batch" required="" name="no_batch" class="form-control " />
                                                                    <div class="input-group-append">
                                                                    <span class="input-group-text"><i class="fa fa-newspaper-o "></i></i></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="titik_sampling">Titik Sampling <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="d-flex justify-content-around">
                                                                <?php
                                                                $titik_sampling_options = Menu::$titik_sampling;
                                                                $field_value = $data['titik_sampling'];
                                                                if (!empty($titik_sampling_options)) {
                                                                foreach ($titik_sampling_options as $option) {
                                                                $value = $option['value'];
                                                                $label = $option['label'];
                                                                //check if value is among checked options
                                                                $checked = $this->check_form_field_checked($field_value, $value);
                                                                ?>
                                                                <label class="custom-control custom-radio custom-control-inline">
                                                                    <input id="ctrl-titik_sampling" class="custom-control-input" <?php echo $checked ?> value="<?php echo $value ?>" type="radio" required="" name="titik_sampling" />
                                                                        <span class="custom-control-label"><?php echo $label ?></span>
                                                                    </label>
                                                                    <?php
                                                                    }
                                                                    }
                                                                    ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group ">
                                                        <div class="row">
                                                            <div class="col-sm-4">
                                                                <label class="control-label" for="operator">Operator <span class="text-danger">*</span></label>
                                                            </div>
                                                            <div class="col-sm-8">
                                                                <div class="input-group">
                                                                    <select required="" id="ctrl-operator" name="operator" placeholder="Select a value ..." class="custom-select">
                                                                        <option value="">Select a value ...</option>
                                                                        <?php
                                                                        $rec = $data['operator'];
                                                                        $operator_options = $comp_model->serah_terima_operator_option_list();
                                                                        if (!empty($operator_options)) {
                                                                        foreach ($operator_options as $option) {
                                                                        $value = (!empty($option['value']) ? $option['value'] : null);
                                                                        $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                        $selected = ($value == $rec ? 'selected' : null);
                                                                        ?>
                                                                        <option
                                                                            <?php echo $selected; ?> value="<?php echo $value; ?>"><?php echo $label; ?>
                                                                        </option>
                                                                        <?php
                                                                        }
                                                                        }
                                                                        ?>
                                                                    </select>
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text"><i class="fa fa-user "></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group ">
                                                        <div class="row">
                                                            <div class="col-sm-4">
                                                                <label class="control-label" for="paraf_operator">Paraf Operator <span class="text-danger">*</span></label>
                                                            </div>
                                                            <div class="col-sm-8">
                                                                <div class="input-group">
                                                                    <!-- Signature Pad -->
                                                                    <div id="signature-container-3" style="border: 1px solid #ccc; padding: 15px;" class="bg-light rounded col-sm-12 text-center">
                                                                        <div class="col-sm-12 text-center">
                                                                            <canvas id="signature-pad-3" width="480" height="150" class="bg-white" style="border: 1px solid #ccc; cursor: crosshair; max-width: 100%;"></canvas>
                                                                        </div>
                                                                        <div class="col-sm-12">
                                                                            <button type="button" id="clear-signature-3" class="btn text-white" style="margin-top: 10px;">Hapus</button>
                                                                        </div>
                                                                    </div>
                                                                    <!-- Hidden Input to Store Captured Image -->
                                                                    <input type="hidden" name="paraf_operator" id="ctrl-paraf_operator" required="" class="form-control" />
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group ">
                                                        <div class="row">
                                                            <div class="col-sm-4">
                                                                <label class="control-label" for="catatan">Catatan </label>
                                                            </div>
                                                            <div class="col-sm-8">
                                                                <div class="input-group">
                                                                    <input id="ctrl-catatan" value="<?php echo $data['catatan']; ?>" type="text" placeholder="Enter Catatan" name="catatan" class="form-control " />
                                                                        <div class="input-group-append">
                                                                            <span class="input-group-text"><i class="fa fa-sticky-note "></i></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-ajax-status"></div>
                                                    <div class="form-group text-center">
                                                        <button class="btn btn-primary" type="submit">
                                                            Update
                                                            <i class="fa fa-send"></i>
                                                        </button>
                                                    </div>
                                                </form>
                                                <script>
                                                    document.addEventListener("DOMContentLoaded", function () {
                                                    let signaturePad3 = document.getElementById('signature-pad-3');
                                                    const clearSignatureBtn3 = document.getElementById('clear-signature-3');
                                                    const visitorSignatureInput3 = document.getElementById('ctrl-paraf_operator');
                                                    const context3 = signaturePad3.getContext('2d');
                                                    let drawing3 = false;
                                                    // Mouse Events
                                                    signaturePad3.addEventListener('mousedown', startDrawing3);
                                                    signaturePad3.addEventListener('mousemove', draw3);
                                                    signaturePad3.addEventListener('mouseup', stopDrawing3);
                                                    signaturePad3.addEventListener('mouseleave', stopDrawing3);
                                                    // Touch Events for Mobile Devices
                                                    signaturePad3.addEventListener('touchstart', (e) => startDrawing3(e.touches[0]));
                                                    signaturePad3.addEventListener('touchmove', (e) => {
                                                    draw3(e.touches[0]);
                                                    e.preventDefault(); // Prevent scrolling while drawing
                                                    });
                                                    signaturePad3.addEventListener('touchend', stopDrawing3);
                                                    // Start Drawing
                                                    function startDrawing3(e) {
                                                    drawing3 = true;
                                                    const { x, y } = getPosition3(e);
                                                    context3.beginPath();
                                                    context3.moveTo(x, y);
                                                    }
                                                    // Draw on Canvas
                                                    function draw3(e) {
                                                    if (!drawing3) return;
                                                    const { x, y } = getPosition3(e);
                                                    context3.lineTo(x, y);
                                                    context3.stroke();
                                                    }
                                                    // Stop Drawing and Update Hidden Input
                                                    function stopDrawing3() {
                                                    if (drawing3) {
                                                    drawing3 = false;
                                                    updateSignatureInput3();
                                                    }
                                                    }
                                                    // Get Mouse or Touch Position Relative to Canvas
                                                    function getPosition3(e) {
                                                    const rect = signaturePad3.getBoundingClientRect();
                                                    return {
                                                    x: e.clientX - rect.left,
                                                    y: e.clientY - rect.top
                                                    };
                                                    }
                                                    // Clear Signature Button
                                                    clearSignatureBtn3.addEventListener('click', () => {
                                                    context3.clearRect(0, 0, signaturePad3.width, signaturePad3.height);
                                                    visitorSignatureInput3.value = '';
                                                    });
                                                    // Update Hidden Input with Base64 Signature
                                                    function updateSignatureInput3() {
                                                    const signatureData3 = signaturePad3.toDataURL('image/png');
                                                    visitorSignatureInput3.value = signatureData3;
                                                    }
                                                    });
                                                </script>
                                            </div>
                                            <div class=""><!-- Include Select2 CSS -->
                                                <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
                                                <!-- Include Select2 JS -->
                                            <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script></div>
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
