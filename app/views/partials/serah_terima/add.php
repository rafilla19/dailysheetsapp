<?php
$comp_model = new SharedController;
$page_element_id = "add-page-" . random_str();
$current_page = $this->set_current_page_link();
$csrf_token = Csrf::$token;
$show_header = $this->show_header;
$view_title = $this->view_title;
$redirect_to = $this->redirect_to;
?>
<section class="page" id="<?php echo $page_element_id; ?>" data-page-type="add"  data-display-type="" data-page-url="<?php print_link($current_page); ?>">
    <?php
    if( $show_header == true ){
    ?>
    <div  class=" p-3">
        <div class="container-fluid">
            <div class="row ">
                <div class="col-sm-12 text-center ">
                    <h3 class="record-title font-weight-bold text-uppercase">Tambah Serah Terima</h3>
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
                <div class="col-sm-12 px-5 py-3 comp-grid">
                    <?php $this :: display_page_errors(); ?>
                    <div  class="px-3 py-2 bg-addform container-pending animated fadeIn page-content">
                        <form id="serah_terima-add-form" role="form" novalidate enctype="multipart/form-data" class="form page-form form-horizontal needs-validation" action="<?php print_link("serah_terima/add?csrf_token=$csrf_token") ?>" method="post">
                            <div>
                                <div class="form-group ">
                                    <div class="row">
                                        <div class="col-sm-4">
                                            <label class="control-label" for="kode_mesin">Kode Mesin <span class="text-danger">*</span></label>
                                        </div>
                                        <div class="col-sm-8">
                                            <div class="input-group">
                                                <select required="" id="ctrl-kode_mesin" name="kode_mesin" placeholder="Select a value ..." class="custom-select custom-operator">
                                                    <option value="">Pilih kode mesin ...</option>
                                                    <?php
                                                    $kode_mesin_options = $comp_model->serah_terima_kode_mesin_option_list();
                                                    if (!empty($kode_mesin_options)) {
                                                    foreach ($kode_mesin_options as $option) {
                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                    $selected = $this->set_field_selected('kode_mesin', $value, "");
                                                    ?>
                                                    <option <?php echo $selected; ?> value="<?php echo $value; ?>">
                                                        <?php echo $label; ?>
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
                                                    <option value="">Pilih produk ...</option>
                                                    <?php
                                                    $kode_produk_options = $comp_model->serah_terima_kode_produk_option_list();
                                                    if (!empty($kode_produk_options)) {
                                                    foreach ($kode_produk_options as $option) {
                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                    $selected = $this->set_field_selected('kode_produk', $value, "");
                                                    ?>
                                                    <option <?php echo $selected; ?> value="<?php echo $value; ?>">
                                                        <?php echo $label; ?>
                                                    </option>
                                                    <?php
                                                    }
                                                    }
                                                    ?>
                                                </select>
                                                <div class="input-group-append">
                                                    <span class="input-group-text"><i class="fa fa-archive "></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group ">
                                        <div class="row">
                                            <div class="col-sm-4">
                                                <label class="control-label" for="no_batch">No. Batch <span class="text-danger">*</span></label>
                                            </div>
                                            <div class="col-sm-8">
                                                <div class="input-group">
                                                    <input id="ctrl-no_batch" value="<?php echo $this->set_field_value('no_batch', ""); ?>" type="text" placeholder="Masukkan nomor batch" maxlength="5" minlength="5" required="" pattern="^[A-Za-z]{2}[0-9]{3}$" name="no_batch" class="form-control " />
                                                        <div class="input-group-append">
                                                            <span class="input-group-text"><i class="fa fa-newspaper-o "></i></span>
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
                                                        if (!empty($titik_sampling_options)) {
                                                        foreach ($titik_sampling_options as $option) {
                                                        $value = $option['value'];
                                                        $label = $option['label'];
                                                        //check if current option is checked option
                                                        $checked = $this->set_field_checked('titik_sampling', $value, "");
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
                                                            <select required="" id="ctrl-operator" name="operator" placeholder="Select a value ..." class="custom-select custom-operator">
                                                                <option value="">Masukkan nama operator ...</option>
                                                                <?php
                                                                $operator_options = $comp_model->serah_terima_operator_option_list();
                                                                if (!empty($operator_options)) {
                                                                foreach ($operator_options as $option) {
                                                                $value = (!empty($option['value']) ? $option['value'] : null);
                                                                $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                $selected = $this->set_field_selected('operator', $value, USER_ID);
                                                                ?>
                                                                <option <?php echo $selected; ?> value="<?php echo $value; ?>">
                                                                    <?php echo $label; ?>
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
                                                        <div class="">
                                                            <!-- Signature Pad -->
                                                            <div id="signature-container" style="border: 1px solid #ccc; padding: 15px;" class="bg-light rounded col-sm-12 text-center">
                                                                <div class="col-sm-12 text-center">
                                                                    <canvas id="signature-pad" width="480" height="150" class="bg-white" style="border: 1px solid #ccc; cursor: crosshair;"></canvas>
                                                                </div>
                                                                <div class="col-sm-12">
                                                                    <button type="button" id="clear-signature" class="btn text-white" style="margin-top: 10px;">Hapus</button>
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
                                                            <input id="ctrl-catatan" value="<?php echo $this->set_field_value('catatan', ""); ?>" type="text" placeholder="Beri catatan" name="catatan" class="form-control " />
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text"><i class="fa fa-sticky-note "></i></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group form-submit-btn-holder text-center mt-3">
                                                <div class="form-ajax-status"></div>
                                                <button class="btn btn-primary" type="submit">
                                                    Submit
                                                    <i class="fa fa-send"></i>
                                                </button>
                                            </div>
                                        </form>
                                        <script>
                                            document.addEventListener("DOMContentLoaded", function () {
                                            const signaturePad = document.getElementById('signature-pad');
                                            const clearSignatureBtn = document.getElementById('clear-signature');
                                            const visitorSignatureInput = document.getElementById('ctrl-paraf_operator');
                                            const context = signaturePad.getContext('2d');
                                            let drawing = false;
                                            // Mouse Events
                                            signaturePad.addEventListener('mousedown', startDrawing);
                                            signaturePad.addEventListener('mousemove', draw);
                                            signaturePad.addEventListener('mouseup', stopDrawing);
                                            signaturePad.addEventListener('mouseleave', stopDrawing);
                                            // Touch Events for Mobile Devices
                                            signaturePad.addEventListener('touchstart', (e) => startDrawing(e.touches[0]));
                                            signaturePad.addEventListener('touchmove', (e) => {
                                            draw(e.touches[0]);
                                            e.preventDefault(); // Prevent scrolling while drawing
                                            });
                                            signaturePad.addEventListener('touchend', stopDrawing);
                                            // Start Drawing
                                            function startDrawing(e) {
                                            drawing = true;
                                            const { x, y } = getPosition(e);
                                            context.beginPath();
                                            context.moveTo(x, y);
                                            }
                                            // Draw on Canvas
                                            function draw(e) {
                                            if (!drawing) return;
                                            const { x, y } = getPosition(e);
                                            context.lineTo(x, y);
                                            context.stroke();
                                            }
                                            // Stop Drawing and Update Hidden Input
                                            function stopDrawing() {
                                            if (drawing) {
                                            drawing = false;
                                            updateSignatureInput();
                                            }
                                            }
                                            // Get Mouse or Touch Position Relative to Canvas
                                            function getPosition(e) {
                                            const rect = signaturePad.getBoundingClientRect();
                                            return {
                                            x: e.clientX - rect.left,
                                            y: e.clientY - rect.top
                                            };
                                            }
                                            // Clear Signature Button
                                            clearSignatureBtn.addEventListener('click', () => {
                                            context.clearRect(0, 0, signaturePad.width, signaturePad.height);
                                            visitorSignatureInput.value = '';
                                            });
                                            // Update Hidden Input with Base64 Signature
                                            function updateSignatureInput() {
                                            const signatureData = signaturePad.toDataURL('image/png');
                                            visitorSignatureInput.value = signatureData;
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
                </section>
