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
    <div  class="px-4 py-3 mb-3">
        <div class="container-fluid mt-3">
            <div class="row d-flex justify-content-around">
                <div class="col-sm-7 add-form ">
                    <div  class="">
                        <div class="container">
                            <div class="row d-flex justify-content-center">
                                <div class="col-sm-12 mb-3 mt-5 comp-grid">
                                    <h4 class="record-title font-weight-bold text-uppercase text-center">Tambah dan Perbarui Data Packing</h4>
                                </div>
                                <div class="col-sm-6 bg-dark custom-line mb-3 comp-grid">
                                </div>
                                <div class="col-sm-9 comp-grid">
                                    <?php $this :: display_page_errors(); ?>
                                    <div  class="p-3 animated fadeIn page-content">
                                        <form novalidate  id="" role="form" enctype="multipart/form-data"  class="form page-form form-horizontal needs-validation" action="<?php print_link("filling_kemas/kemas_edit/$page_id/?csrf_token=$csrf_token"); ?>" method="post">
                                            <div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="shift">Shift <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <select required=""  id="ctrl-shift" name="shift"  placeholder="Select a value ..."    class="custom-select" >
                                                                    <option value="">Select a value ...</option>
                                                                    <?php
                                                                    $rec = $data['shift'];
                                                                    $shift_options = $comp_model -> filling_kemas_shift_option_list();
                                                                    if(!empty($shift_options)){
                                                                    foreach($shift_options as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $selected = ( $value == $rec ? 'selected' : null );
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
                                                                    <span class="input-group-text"><i class="fa fa-clock-o "></i></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="line">Line <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <select required=""  id="ctrl-line" name="line"  placeholder="Select a value ..."    class="custom-select" >
                                                                    <option value="">Select a value ...</option>
                                                                    <?php
                                                                    $rec = $data['line'];
                                                                    $line_options = $comp_model -> filling_kemas_line_option_list();
                                                                    if(!empty($line_options)){
                                                                    foreach($line_options as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $selected = ( $value == $rec ? 'selected' : null );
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
                                                                    <span class="input-group-text"><i class="fa fa-clock-o "></i></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="produk">Produk <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <select required=""  id="ctrl-produk" name="produk"  placeholder="Select a value ..."    class="custom-select" >
                                                                    <option value="">Select a value ...</option>
                                                                    <?php
                                                                    $rec = $data['produk'];
                                                                    $produk_options = $comp_model -> filling_kemas_produk_option_list();
                                                                    if(!empty($produk_options)){
                                                                    foreach($produk_options as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $selected = ( $value == $rec ? 'selected' : null );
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
                                                            <label class="control-label" for="batch_kemas">Batch Kemas <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <input id="ctrl-batch_kemas"  value="<?php  echo $data['batch_kemas']; ?>" type="text" placeholder="Enter Batch Kemas" maxlength="5" minlength="5"  readonly required="" pattern="^[A-Za-z]{2}[0-9]{3}$" name="batch_kemas"  class="form-control " />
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
                                                                <label class="control-label" for="operator_cartoning">Operator Cartoning <span class="text-danger">*</span></label>
                                                            </div>
                                                            <div class="col-sm-8">
                                                                <div class="input-group">
                                                                    <select required=""  id="ctrl-operator_cartoning" name="operator_cartoning"  placeholder="Select a value ..."    class="custom-select" >
                                                                        <option value="">Select a value ...</option>
                                                                        <?php
                                                                        $rec = $data['operator_cartoning'];
                                                                        $operator_cartoning_options = $comp_model -> filling_kemas_operator_cartoning_option_list();
                                                                        if(!empty($operator_cartoning_options)){
                                                                        foreach($operator_cartoning_options as $option){
                                                                        $value = (!empty($option['value']) ? $option['value'] : null);
                                                                        $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                        $selected = ( $value == $rec ? 'selected' : null );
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
                                                                        <span class="input-group-text"><i class="fa fa-users "></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group ">
                                                        <div class="row">
                                                            <div class="col-sm-4">
                                                                <label class="control-label" for="operator_wrapping">Operator Wrapping <span class="text-danger">*</span></label>
                                                            </div>
                                                            <div class="col-sm-8">
                                                                <div class="input-group">
                                                                    <select required=""  id="ctrl-operator_wrapping" name="operator_wrapping"  placeholder="Select a value ..."    class="custom-select" >
                                                                        <option value="">Select a value ...</option>
                                                                        <?php
                                                                        $rec = $data['operator_wrapping'];
                                                                        $operator_wrapping_options = $comp_model -> filling_kemas_operator_wrapping_option_list();
                                                                        if(!empty($operator_wrapping_options)){
                                                                        foreach($operator_wrapping_options as $option){
                                                                        $value = (!empty($option['value']) ? $option['value'] : null);
                                                                        $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                        $selected = ( $value == $rec ? 'selected' : null );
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
                                                                        <span class="input-group-text"><i class="fa fa-users "></i></span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="form-group ">
                                                        <div class="row">
                                                            <div class="col-sm-4">
                                                                <label class="control-label" for="target_pack">Target Pack <span class="text-danger">*</span></label>
                                                            </div>
                                                            <div class="col-sm-8">
                                                                <div class="input-group">
                                                                    <input id="ctrl-target_pack"  value="<?php  echo $data['target_pack']; ?>" type="number" placeholder="Enter Target Pack" step="1"  readonly required="" name="target_pack"  class="form-control " />
                                                                        <div class="input-group-append">
                                                                            <span class="input-group-text">Pack</span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group ">
                                                            <div class="row">
                                                                <div class="col-sm-4">
                                                                    <label class="control-label" for="counter_pack">Counter Pack <span class="text-danger">*</span></label>
                                                                </div>
                                                                <div class="col-sm-8">
                                                                    <div class="input-group">
                                                                        <input id="ctrl-counter_pack"  value="<?php  echo $data['counter_pack']; ?>" type="number" placeholder="Enter Counter Pack" max="70000" step="1"  required="" name="counter_pack"  class="form-control " />
                                                                            <div class="input-group-append">
                                                                                <span class="input-group-text">Pack</span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-sm-4">
                                                                        <label class="control-label" for="proper_pack">Proper Pack <span class="text-danger">*</span></label>
                                                                    </div>
                                                                    <div class="col-sm-8">
                                                                        <div class="input-group">
                                                                            <input id="ctrl-proper_pack"  value="<?php  echo $data['proper_pack']; ?>" type="number" placeholder="Enter Proper Pack" step="1"  readonly required="" name="proper_pack"  class="form-control " />
                                                                                <div class="input-group-append">
                                                                                    <span class="input-group-text">Pack</span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group ">
                                                                    <div class="row">
                                                                        <div class="col-sm-4">
                                                                            <label class="control-label" for="under_pack">Under Pack <span class="text-danger">*</span></label>
                                                                        </div>
                                                                        <div class="col-sm-8">
                                                                            <div class="input-group">
                                                                                <input id="ctrl-under_pack"  value="<?php  echo $data['under_pack']; ?>" type="number" placeholder="Enter Under Pack" step="1"  required="" name="under_pack"  class="form-control " />
                                                                                    <div class="input-group-append">
                                                                                        <span class="input-group-text">Pack</span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="form-group ">
                                                                        <div class="row">
                                                                            <div class="col-sm-4">
                                                                                <label class="control-label" for="over_pack">Over Pack <span class="text-danger">*</span></label>
                                                                            </div>
                                                                            <div class="col-sm-8">
                                                                                <div class="input-group">
                                                                                    <input id="ctrl-over_pack"  value="<?php  echo $data['over_pack']; ?>" type="number" placeholder="Enter Over Pack" step="1"  required="" name="over_pack"  class="form-control " />
                                                                                        <div class="input-group-append">
                                                                                            <span class="input-group-text">Pack</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="form-group ">
                                                                            <div class="row">
                                                                                <div class="col-sm-4">
                                                                                    <label class="control-label" for="percentage_pack_final">Percentage Pack <span class="text-danger">*</span></label>
                                                                                </div>
                                                                                <div class="col-sm-8">
                                                                                    <div class="input-group">
                                                                                        <input id="ctrl-percentage_pack_final"  value="<?php  echo $data['percentage_pack_final']; ?>" type="text" placeholder="Enter Percentage Pack"  readonly required="" name="percentage_pack_final"  class="form-control " />
                                                                                            <div class="input-group-append">
                                                                                                <span class="input-group-text">%</span>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            <div class="form-group ">
                                                                                <div class="row">
                                                                                    <div class="col-sm-4">
                                                                                        <label class="control-label" for="nc_sachet_nabrak">Sachet Nabrak <span class="text-danger">*</span></label>
                                                                                    </div>
                                                                                    <div class="col-sm-8">
                                                                                        <div class="input-group">
                                                                                            <input id="ctrl-nc_sachet_nabrak"  value="<?php  echo $data['nc_sachet_nabrak']; ?>" type="text" placeholder="Enter Sachet Nabrak"  required="" name="nc_sachet_nabrak"  class="form-control " />
                                                                                                <div class="input-group-append">
                                                                                                    <span class="input-group-text">Kg</span>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="form-group ">
                                                                                    <div class="row">
                                                                                        <div class="col-sm-4">
                                                                                            <label class="control-label" for="nc_pack_kosng">Pack Kosong <span class="text-danger">*</span></label>
                                                                                        </div>
                                                                                        <div class="col-sm-8">
                                                                                            <div class="input-group">
                                                                                                <input id="ctrl-nc_pack_kosng"  value="<?php  echo $data['nc_pack_kosng']; ?>" type="text" placeholder="Enter Pack Kosong"  required="" name="nc_pack_kosng"  class="form-control " />
                                                                                                    <div class="input-group-append">
                                                                                                        <span class="input-group-text">Kg</span>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group ">
                                                                                        <div class="row">
                                                                                            <div class="col-sm-4">
                                                                                                <label class="control-label" for="nc_opp">NC Opp <span class="text-danger">*</span></label>
                                                                                            </div>
                                                                                            <div class="col-sm-8">
                                                                                                <div class="input-group">
                                                                                                    <input id="ctrl-nc_opp"  value="<?php  echo $data['nc_opp']; ?>" type="text" placeholder="Enter NC Opp"  required="" name="nc_opp"  class="form-control " />
                                                                                                        <div class="input-group-append">
                                                                                                            <span class="input-group-text">Kg</span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                        <input id="ctrl-tambahan_pack"  value="<?php  echo $data['tambahan_pack']; ?>" type="hidden" placeholder="Enter Repack"  readonly required="" name="tambahan_pack"  class="form-control " />
                                                                                        </div>
                                                                                        <div class="form-ajax-status"></div>
                                                                                        <div class="form-group text-center">
                                                                                            <button class="btn btn-primary" type="submit">
                                                                                                Update
                                                                                                <i class="fa fa-send"></i>
                                                                                            </button>
                                                                                        </div>
                                                                                    </form>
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
                                                            <div class="col-sm-4 add-form comp-grid">
                                                                <div class=""><!-- Slideshow container -->
                                                                    <div class="slideshow-container mt-4">
                                                                        <!-- Full-width images with number and caption text -->
                                                                        <div class="mySlides fade">
                                                                            <img src="http://10.127.17.10/dailysheetsappv3/assets/images/guidekemasv3.png" style="width:100%">
                                                                            </div>
                                                                            <div class="mySlides fade">
                                                                                <img src="http://10.127.17.10/dailysheetsappv3/assets/images/guideerror2v3.png" style="width:100%">
                                                                                </div>
                                                                                <!-- Next and previous buttons -->
                                                                                <a class="prev" onclick="plusSlides(-1)">&#10094;</a>
                                                                                <a class="next" onclick="plusSlides(1)">&#10095;</a>
                                                                            </div>
                                                                            <!-- The dots/circles -->
                                                                            <div style="text-align:center">
                                                                                <span class="dot" onclick="currentSlide(1)"></span>
                                                                                <span class="dot" onclick="currentSlide(2)"></span>
                                                                                </div></div><div class=""><style>
                                                                                * {box-sizing:border-box}
                                                                                /* Slideshow container */
                                                                                .slideshow-container {
                                                                                max-width: 1000px;
                                                                                position: relative;
                                                                                margin: auto;
                                                                                overflow: hidden;
                                                                                }
                                                                                /* Hide the images by default using opacity */
                                                                                .mySlides {
                                                                                opacity: 0;
                                                                                position: absolute;
                                                                                width: 100%;
                                                                                transition: opacity 0.7s;
                                                                                height: 100%;
                                                                                }
                                                                                .mySlides.active2 {
                                                                                opacity: 1;
                                                                                position: relative; /* Makes sure the active slide is in the correct position */
                                                                                transition: opacity 0.7s;
                                                                                height: 100%;
                                                                                }
                                                                                /* Next & previous buttons */
                                                                                .prev, .next {
                                                                                cursor: pointer;
                                                                                position: absolute;
                                                                                top: 50%;
                                                                                width: auto;
                                                                                margin-top: -22px;
                                                                                padding: 12px;
                                                                                font-weight: bold;
                                                                                font-size: 12px;
                                                                                transition: 0.6s ease;
                                                                                border-radius: 0 3px 3px 0;
                                                                                user-select: none;
                                                                                }
                                                                                /* Position the "next button" to the right */
                                                                                .next {
                                                                                right: 0;
                                                                                border-radius: 3px 0 0 3px;
                                                                                }
                                                                                /* On hover, add a black background color with a little bit see-through */
                                                                                .prev:hover, .next:hover {
                                                                                background-color: rgba(0,0,0,0.8);
                                                                                color: white !important;
                                                                                }
                                                                                /* The dots/bullets/indicators */
                                                                                .dot {
                                                                                cursor: pointer;
                                                                                height: 7px;
                                                                                width: 7px;
                                                                                margin: 0 2px;
                                                                                background-color: #bbb;
                                                                                border-radius: 50%;
                                                                                display: inline-block;
                                                                                transition: background-color 0.6s ease;
                                                                                }
                                                                                .active2, .dot:hover {
                                                                                background-color: #717171;
                                                                                }
                                                                                /* Fading animation */
                                                                                .fade {
                                                                                animation-name: fade;
                                                                                animation-duration: 0.7s;
                                                                                }
                                                                                @keyframes fade {
                                                                                from {opacity: .4}
                                                                                to {opacity: 1}
                                                                                }
                                                                                </style></div><div class=""><script>
                                                                                let slideIndex = 1;
                                                                                showSlides(slideIndex);
                                                                                function plusSlides(n) {
                                                                                showSlides(slideIndex += n);
                                                                                }
                                                                                function currentSlide(n) {
                                                                                showSlides(slideIndex = n);
                                                                                }
                                                                                function showSlides(n) {
                                                                                let i;
                                                                                let slides = document.getElementsByClassName("mySlides");
                                                                                let dots = document.getElementsByClassName("dot");
                                                                                if (n > slides.length) { slideIndex = 1 }
                                                                                if (n < 1) { slideIndex = slides.length }
                                                                                for (i = 0; i < slides.length; i++) {
                                                                                slides[i].classList.remove("active2"); // Hide all slides
                                                                                }
                                                                                for (i = 0; i < dots.length; i++) {
                                                                                dots[i].className = dots[i].className.replace(" active2", "");
                                                                                }
                                                                                slides[slideIndex - 1].classList.add("active2"); // Show current slide
                                                                                dots[slideIndex - 1].className += " active2";
                                                                                }
                                                                            </script></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php
                                                            }
                                                            ?>
                                                        </section>
