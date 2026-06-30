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
    <div  class="pt-4">
        <div class="container-fluid">
            <div class="row d-flex justify-content-around">
                <div class="col-md-5 container-pending p-5 comp-grid">
                    <div  class="">
                        <div class="container">
                            <div class="row ">
                                <div class="col-sm-12 mb-4 comp-grid">
                                    <h4 class="record-title font-weight-bold text-uppercase">Data Operator</h4>
                                </div>
                                <div class="col-sm-12 comp-grid">
                                    <div class="rounded card ">
                                        <?php  
                                        $this->render_page("serah_terima/view_modal/$page_id" , array( 'show_footer' => false )); 
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 container-pending p-5 comp-grid">
                    <div  class="">
                        <div class="container">
                            <div class="row ">
                                <div class="col-sm-12 mb-4 comp-grid">
                                    <h3 class="record-title font-weight-bold text-uppercase">Persetujuan Serah Terima</h3>
                                </div>
                                <div class="col-sm-12 comp-grid">
                                    <?php $this :: display_page_errors(); ?>
                                    <div  class="rounded card py-4 px-4 animated fadeIn page-content">
                                        <form novalidate id="" role="form" enctype="multipart/form-data" class="form page-form form-horizontal needs-validation" action="<?php print_link("serah_terima/qc_edit/$page_id/?csrf_token=$csrf_token"); ?>" method="post">
                                            <div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="inspektor_qc">Inspektor Qc <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <select required="" id="ctrl-inspektor_qc" name="inspektor_qc" placeholder="Select a value ..." class="custom-select">
                                                                    <option value="">Select a value ...</option>
                                                                    <?php
                                                                    $rec = $data['inspektor_qc'];
                                                                    $inspektor_qc_options = $comp_model->serah_terima_inspektor_qc_option_list();
                                                                    if (!empty($inspektor_qc_options)) {
                                                                    foreach ($inspektor_qc_options as $option) {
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
                                                                <span class="input-group-text"><i class="fa fa-user-secret "></i></i></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group ">
                                                <div class="row">
                                                    <div class="col-sm-4">
                                                        <label class="control-label" for="paraf_inspektor_qc">Paraf Inspektor Qc <span class="text-danger">*</span></label>
                                                    </div>
                                                    <div class="col-sm-8">
                                                        <div class="">
                                                            <!-- Signature Pad -->
                                                            <div id="signature-container2" style="border: 1px solid #ccc; padding: 15px;" class="bg-light rounded col-sm-12 text-center">
                                                                <div class="col-sm-12 text-center">
                                                                    <canvas id="signature-pad-2" width="480" height="150" class="bg-white" style="border: 1px solid #ccc; cursor: crosshair;"></canvas>
                                                                </div>
                                                                <div class="col-sm-12">
                                                                    <button type="button" id="clear-signature-2" class="btn text-white" style="margin-top: 10px;">Hapus</button>
                                                                </div>
                                                            </div>
                                                            <!-- Hidden Input to Store Captured Image -->
                                                            <input type="hidden" name="paraf_inspektor_qc" id="ctrl-paraf_inspektor_qc" required="" class="form-control" />
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <!--<div class="form-group ">-->
                                                <!--    <div class="row">-->
                                                    <!--        <div class="col-sm-4">-->
                                                        <!--            <label class="control-label" for="status">Status <span class="text-danger">*</span></label>-->
                                                    <!--        </div>-->
                                                    <!--        <div class="col-sm-8">-->
                                                        <!--            <div class="">-->
                                                            <!--                <?php-->
                                                            <!--                $status_options = Menu::$status2;-->
                                                            <!--                $field_value = $data['status'];-->
                                                            <!--                if (!empty($status_options)) {-->
                                                            <!--                    foreach ($status_options as $option) {-->
                                                            <!--                        $value = $option['value'];-->
                                                            <!--                        $label = $option['label'];-->
                                                            <!--                        $checked = $this->check_form_field_checked($field_value, $value);-->
                                                            <!--                ?>-->
                                                            <!--                        <label class="custom-control custom-checkbox custom-control-inline option-btn">-->
                                                                <!--                            <input id="ctrl-status" class="custom-control-input" value="<?php echo $value ?>" <?php echo $checked ?> type="checkbox" required="" name="status[]" />-->
                                                                    <!--                            <span class="custom-control-label"><?php echo $label ?></span>-->
                                                                <!--                        </label>-->
                                                                <!--                <?php-->
                                                                <!--                    }-->
                                                                <!--                }-->
                                                                <!--                ?>-->
                                                            <!--            </div>-->
                                                        <!--        </div>-->
                                                    <!--    </div>-->
                                                <!--</div>-->
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="catatan_qc">Catatan Qc </label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <input id="ctrl-catatan_qc" value="<?php echo $data['catatan_qc']; ?>" type="text" placeholder="Enter Catatan Qc" name="catatan_qc" class="form-control " />
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text"><i class="fa fa-sticky-note-o "></i></span>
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
                                                const signaturePad2 = document.getElementById('signature-pad-2');
                                                const clearSignatureBtn2 = document.getElementById('clear-signature-2');
                                                const visitorSignatureInput2 = document.getElementById('ctrl-paraf_inspektor_qc');
                                                const context2 = signaturePad2.getContext('2d');
                                                let drawing2 = false;
                                                // Mouse Events
                                                signaturePad2.addEventListener('mousedown', startDrawing);
                                                signaturePad2.addEventListener('mousemove', draw);
                                                signaturePad2.addEventListener('mouseup', stopDrawing);
                                                signaturePad2.addEventListener('mouseleave', stopDrawing);
                                                // Touch Events for Mobile Devices
                                                signaturePad2.addEventListener('touchstart', (e) => startDrawing(e.touches[0]));
                                                signaturePad2.addEventListener('touchmove', (e) => {
                                                draw(e.touches[0]);
                                                e.preventDefault(); // Prevent scrolling while drawing
                                                });
                                                signaturePad2.addEventListener('touchend', stopDrawing);
                                                // Start Drawing
                                                function startDrawing(e) {
                                                drawing2 = true;
                                                const { x, y } = getPosition(e);
                                                context2.beginPath();
                                                context2.moveTo(x, y);
                                                }
                                                // Draw on Canvas
                                                function draw(e) {
                                                if (!drawing2) return;
                                                const { x, y } = getPosition(e);
                                                context2.lineTo(x, y);
                                                context2.stroke();
                                                }
                                                // Stop Drawing and Update Hidden Input
                                                function stopDrawing() {
                                                if (drawing2) {
                                                drawing2 = false;
                                                updateSignatureInput();
                                                }
                                                }
                                                // Get Mouse or Touch Position Relative to Canvas
                                                function getPosition(e) {
                                                const rect = signaturePad2.getBoundingClientRect();
                                                return {
                                                x: e.clientX - rect.left,
                                                y: e.clientY - rect.top
                                                };
                                                }
                                                // Clear Signature Button
                                                clearSignatureBtn2.addEventListener('click', () => {
                                                context2.clearRect(0, 0, signaturePad2.width, signaturePad2.height);
                                                visitorSignatureInput2.value = '';
                                                });
                                                // Update Hidden Input with Base64 Signature
                                                function updateSignatureInput() {
                                                const signatureData2 = signaturePad2.toDataURL('image/png');
                                                visitorSignatureInput2.value = signatureData2;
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
                        <div class=""><script>
                            $(document).ready(function () {
                            function adjustCanvasWidth() {
                            // Check the screen width
                            if (window.matchMedia("(max-width: 1280px)").matches) {
                            $("#signature-pad-2").attr("width", "260");
                            $("#table-qc").removeClass("table-hover").addClass("table-borderless");
                            } else {
                            $("#signature-pad-2").attr("width", "480"); // Reset to default if larger
                            $("#table-qc").removeClass("table-borderless").addClass("table-hover");
                            }
                            }
                            // Call the function on page load
                            adjustCanvasWidth();
                            // Call the function on window resize
                            $(window).resize(function () {
                            adjustCanvasWidth();
                            });
                            });
                        </script></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
