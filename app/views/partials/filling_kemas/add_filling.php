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
    <div  class="px-4 py-3 mb-3">
        <div class="container-fluid mt-3">
            <div class="row d-flex justify-content-around">
                <div class="col-sm-7 add-form ">
                    <div  class="">
                        <div class="container">
                            <div class="row d-flex justify-content-center ">
                                <div class="col-sm-12 mb-3 mt-5 comp-grid">
                                    <h4 class="record-title font-weight-bold text-uppercase text-center">Tambah Data Filling</h4>
                                </div>
                                <div class="col-sm-4 bg-dark custom-line mb-3 comp-grid">
                                </div>
                                <div class="col-sm-9 comp-grid">
                                    <?php $this :: display_page_errors(); ?>
                                    <div  class="p-3 animated fadeIn page-content">
                                        <form id="filling_kemas-add_filling-form" role="form" novalidate enctype="multipart/form-data" class="form page-form form-horizontal needs-validation" action="<?php print_link("filling_kemas/add_filling?csrf_token=$csrf_token") ?>" method="post">
                                            <div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="operator_filling">Operator Filling <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <select required=""  id="ctrl-operator_filling" name="operator_filling"  placeholder="Operator Filling"    class="custom-select" >
                                                                    <option value="">Operator Filling</option>
                                                                    <?php 
                                                                    $operator_filling_options = $comp_model -> filling_kemas_operator_filling_option_list();
                                                                    if(!empty($operator_filling_options)){
                                                                    foreach($operator_filling_options as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $selected = $this->set_field_selected('operator_filling',$value, USER_ID);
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
                                                            <label class="control-label" for="shift">Shift <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <select required=""  id="ctrl-shift" name="shift"  placeholder="Pilih shift ..."    class="custom-select" >
                                                                    <option value="">Pilih shift ...</option>
                                                                    <?php 
                                                                    $shift_options = $comp_model -> filling_kemas_shift_option_list();
                                                                    if(!empty($shift_options)){
                                                                    foreach($shift_options as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $selected = $this->set_field_selected('shift',$value, "");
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
                                                                <select required=""  id="ctrl-line" name="line"  placeholder="Pilih line ..."    class="custom-select" >
                                                                    <option value="">Pilih line ...</option>
                                                                    <?php 
                                                                    $line_options = $comp_model -> filling_kemas_line_option_list();
                                                                    if(!empty($line_options)){
                                                                    foreach($line_options as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $selected = $this->set_field_selected('line',$value, "");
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
                                                            <label class="control-label" for="produk">Produk <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <select required=""  id="ctrl-produk" name="produk"  placeholder="Pilih produk ..."    class="custom-select" >
                                                                    <option value="">Pilih produk ...</option>
                                                                    <?php 
                                                                    $produk_options = $comp_model -> filling_kemas_produk_option_list();
                                                                    if(!empty($produk_options)){
                                                                    foreach($produk_options as $option){
                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                    $selected = $this->set_field_selected('produk',$value, "");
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
                                                                    <span class="input-group-text"><i class="fa fa-archive "></i></span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="batch_ruah">Batch Ruah <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <input id="ctrl-batch_ruah"  value="<?php  echo $this->set_field_value('batch_ruah',""); ?>" type="text" placeholder="Masukkan batch ruah" maxlength="5" minlength="5"  required="" pattern="^[A-Za-z]{2}[0-9]{3}$" name="batch_ruah"  class="form-control " />
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text"><i class="fa fa-filter "></i></span>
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
                                                                    <input id="ctrl-batch_kemas"  value="<?php  echo $this->set_field_value('batch_kemas',""); ?>" type="text" placeholder="Masukkan batch kemas" maxlength="5" minlength="5"  required="" pattern="^[A-Za-z]{2}[0-9]{3}$" name="batch_kemas"  class="form-control " />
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
                                                                    <label class="control-label" for="berat_bulk">Berat Bulk <span class="text-danger">*</span></label>
                                                                </div>
                                                                <div class="col-sm-8">
                                                                    <div class="input-group">
                                                                        <input id="ctrl-berat_bulk"  value="<?php  echo $this->set_field_value('berat_bulk',""); ?>" type="text" placeholder="Masukkan berat bulk" maxlength="7" minlength="6"  required="" pattern="^(9[0-9]{2}|1[0-9]{3}|2000)(\.\d{1,2})?$" name="berat_bulk"  class="form-control " />
                                                                            <div class="input-group-append">
                                                                                <span class="input-group-text">Kg </span>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-sm-4">
                                                                        <label class="control-label" for="target_sachet">Target Sachet <span class="text-danger">*</span></label>
                                                                    </div>
                                                                    <div class="col-sm-8">
                                                                        <div class="input-group">
                                                                            <input id="ctrl-target_sachet"  value="<?php  echo $this->set_field_value('target_sachet',""); ?>" type="number" placeholder="Target sachet akan automatis terisi" step="1"  readonly required="" name="target_sachet"  class="form-control " />
                                                                                <div class="input-group-append">
                                                                                    <span class="input-group-text">Sch</span>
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
                                                                                <input id="ctrl-target_pack"  value="<?php  echo $this->set_field_value('target_pack',""); ?>" type="number" placeholder="Target pack akan automatis terisi" step="1"  readonly required="" name="target_pack"  class="form-control " />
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
                                                                                <label class="control-label" for="counter_sachet">Counter Sachet <span class="text-danger">*</span></label>
                                                                            </div>
                                                                            <div class="col-sm-8">
                                                                                <div class="input-group">
                                                                                    <input id="ctrl-counter_sachet"  value="<?php  echo $this->set_field_value('counter_sachet',""); ?>" type="number" placeholder="Masukkan counter sachet" max="500000" step="1"  required="" name="counter_sachet"  class="form-control " />
                                                                                        <div class="input-group-append">
                                                                                            <span class="input-group-text">Sch</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="form-group ">
                                                                            <div class="row">
                                                                                <div class="col-sm-4">
                                                                                    <label class="control-label" for="sachet_percentage_final">Sachet Percentage <span class="text-danger">*</span></label>
                                                                                </div>
                                                                                <div class="col-sm-8">
                                                                                    <div class="input-group">
                                                                                        <input id="ctrl-sachet_percentage_final"  value="<?php  echo $this->set_field_value('sachet_percentage_final',""); ?>" type="text" placeholder="Persentase akan automatis terisi"  readonly required="" name="sachet_percentage_final"  class="form-control " />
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
                                                                                        <label class="control-label" for="nc_bulk">NC Bulk <span class="text-danger">*</span></label>
                                                                                    </div>
                                                                                    <div class="col-sm-8">
                                                                                        <div class="input-group">
                                                                                            <input id="ctrl-nc_bulk"  value="<?php  echo $this->set_field_value('nc_bulk',"0.00"); ?>" type="text" placeholder="Masukkan berat NC bulk"  required="" name="nc_bulk"  class="form-control " />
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
                                                                                            <label class="control-label" for="nc_sachet_kosong">Sachet Kosong <span class="text-danger">*</span></label>
                                                                                        </div>
                                                                                        <div class="col-sm-8">
                                                                                            <div class="input-group">
                                                                                                <input id="ctrl-nc_sachet_kosong"  value="<?php  echo $this->set_field_value('nc_sachet_kosong',"0.00"); ?>" type="text" placeholder="Masukkan berat sachet kosong"  required="" name="nc_sachet_kosong"  class="form-control " />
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
                                                                                                <label class="control-label" for="nc_sachet_isi">Sachet Isi <span class="text-danger">*</span></label>
                                                                                            </div>
                                                                                            <div class="col-sm-8">
                                                                                                <div class="input-group">
                                                                                                    <input id="ctrl-nc_sachet_isi"  value="<?php  echo $this->set_field_value('nc_sachet_isi',"0.00"); ?>" type="text" placeholder="Masukkan berat sachet isi"  required="" name="nc_sachet_isi"  class="form-control " />
                                                                                                        <div class="input-group-append">
                                                                                                            <span class="input-group-text">Kg</span>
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
                                                                        <img src="http://10.127.17.10/dailysheetsappv3/assets/images/guidefillingv3.png" style="width:100%">
                                                                        </div>
                                                                        <div class="mySlides fade">
                                                                            <img src="http://10.127.17.10/dailysheetsappv3/assets/images/guideerrorv3.png" style="width:100%">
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
                                                                            width: 100%;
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
                                                        <div  class="d-none">
                                                            <div class="container-fluid">
                                                                <div class="row ">
                                                                    <div class="col-sm-7 d-none comp-grid">
                                                                        <?php $this :: display_page_errors(); ?>
                                                                        <div  class="p-3 d-none animated fadeIn page-content">
                                                                            <form id="filling_kemas-add_filling-form" role="form" novalidate enctype="multipart/form-data" class="form page-form form-horizontal needs-validation" action="<?php print_link("filling_kemas/add_filling?csrf_token=$csrf_token") ?>" method="post">
                                                                                <div>
                                                                                    <div class="form-group ">
                                                                                        <div class="row">
                                                                                            <div class="col-sm-4">
                                                                                                <label class="control-label" for="operator_filling">Operator Filling <span class="text-danger">*</span></label>
                                                                                            </div>
                                                                                            <div class="col-sm-8">
                                                                                                <div class="input-group">
                                                                                                    <select required=""  id="ctrl-operator_filling" name="operator_filling"  placeholder="Operator Filling"    class="custom-select" >
                                                                                                        <option value="">Operator Filling</option>
                                                                                                        <?php 
                                                                                                        $operator_filling_options = $comp_model -> filling_kemas_operator_filling_option_list();
                                                                                                        if(!empty($operator_filling_options)){
                                                                                                        foreach($operator_filling_options as $option){
                                                                                                        $value = (!empty($option['value']) ? $option['value'] : null);
                                                                                                        $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                                                        $selected = $this->set_field_selected('operator_filling',$value, USER_ID);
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
                                                                                                <label class="control-label" for="shift">Shift <span class="text-danger">*</span></label>
                                                                                            </div>
                                                                                            <div class="col-sm-8">
                                                                                                <div class="input-group">
                                                                                                    <select required=""  id="ctrl-shift" name="shift"  placeholder="Pilih shift ..."    class="custom-select" >
                                                                                                        <option value="">Pilih shift ...</option>
                                                                                                        <?php 
                                                                                                        $shift_options = $comp_model -> filling_kemas_shift_option_list();
                                                                                                        if(!empty($shift_options)){
                                                                                                        foreach($shift_options as $option){
                                                                                                        $value = (!empty($option['value']) ? $option['value'] : null);
                                                                                                        $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                                                        $selected = $this->set_field_selected('shift',$value, "");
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
                                                                                                    <select required=""  id="ctrl-line" name="line"  placeholder="Pilih line ..."    class="custom-select" >
                                                                                                        <option value="">Pilih line ...</option>
                                                                                                        <?php 
                                                                                                        $line_options = $comp_model -> filling_kemas_line_option_list();
                                                                                                        if(!empty($line_options)){
                                                                                                        foreach($line_options as $option){
                                                                                                        $value = (!empty($option['value']) ? $option['value'] : null);
                                                                                                        $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                                                        $selected = $this->set_field_selected('line',$value, "");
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
                                                                                                <label class="control-label" for="produk">Produk <span class="text-danger">*</span></label>
                                                                                            </div>
                                                                                            <div class="col-sm-8">
                                                                                                <div class="input-group">
                                                                                                    <select required=""  id="ctrl-produk" name="produk"  placeholder="Pilih produk ..."    class="custom-select" >
                                                                                                        <option value="">Pilih produk ...</option>
                                                                                                        <?php 
                                                                                                        $produk_options = $comp_model -> filling_kemas_produk_option_list();
                                                                                                        if(!empty($produk_options)){
                                                                                                        foreach($produk_options as $option){
                                                                                                        $value = (!empty($option['value']) ? $option['value'] : null);
                                                                                                        $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                                                        $selected = $this->set_field_selected('produk',$value, "");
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
                                                                                                        <span class="input-group-text"><i class="fa fa-archive "></i></span>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                    <div class="form-group ">
                                                                                        <div class="row">
                                                                                            <div class="col-sm-4">
                                                                                                <label class="control-label" for="batch_ruah">Batch Ruah <span class="text-danger">*</span></label>
                                                                                            </div>
                                                                                            <div class="col-sm-8">
                                                                                                <div class="input-group">
                                                                                                    <input id="ctrl-batch_ruah"  value="<?php  echo $this->set_field_value('batch_ruah',""); ?>" type="text" placeholder="Masukkan batch ruah" maxlength="5" minlength="5"  required="" pattern="^[A-Za-z]{2}[0-9]{3}$" name="batch_ruah"  class="form-control " />
                                                                                                        <div class="input-group-append">
                                                                                                            <span class="input-group-text"><i class="fa fa-filter "></i></span>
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
                                                                                                        <input id="ctrl-batch_kemas"  value="<?php  echo $this->set_field_value('batch_kemas',""); ?>" type="text" placeholder="Masukkan batch kemas" maxlength="5" minlength="5"  required="" pattern="^[A-Za-z]{2}[0-9]{3}$" name="batch_kemas"  class="form-control " />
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
                                                                                                        <label class="control-label" for="berat_bulk">Berat Bulk <span class="text-danger">*</span></label>
                                                                                                    </div>
                                                                                                    <div class="col-sm-8">
                                                                                                        <div class="input-group">
                                                                                                            <input id="ctrl-berat_bulk"  value="<?php  echo $this->set_field_value('berat_bulk',""); ?>" type="text" placeholder="Masukkan berat bulk" maxlength="7" minlength="6"  required="" pattern="^(9[0-9]{2}|1[0-9]{3}|2000)(\.\d{1,2})?$" name="berat_bulk"  class="form-control " />
                                                                                                                <div class="input-group-append">
                                                                                                                    <span class="input-group-text">Kg </span>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="form-group ">
                                                                                                    <div class="row">
                                                                                                        <div class="col-sm-4">
                                                                                                            <label class="control-label" for="target_sachet">Target Sachet <span class="text-danger">*</span></label>
                                                                                                        </div>
                                                                                                        <div class="col-sm-8">
                                                                                                            <div class="input-group">
                                                                                                                <input id="ctrl-target_sachet"  value="<?php  echo $this->set_field_value('target_sachet',""); ?>" type="number" placeholder="Target sachet akan automatis terisi" step="1"  readonly required="" name="target_sachet"  class="form-control " />
                                                                                                                    <div class="input-group-append">
                                                                                                                        <span class="input-group-text">Sch</span>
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
                                                                                                                    <input id="ctrl-target_pack"  value="<?php  echo $this->set_field_value('target_pack',""); ?>" type="number" placeholder="Target pack akan automatis terisi" step="1"  readonly required="" name="target_pack"  class="form-control " />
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
                                                                                                                    <label class="control-label" for="counter_sachet">Counter Sachet <span class="text-danger">*</span></label>
                                                                                                                </div>
                                                                                                                <div class="col-sm-8">
                                                                                                                    <div class="input-group">
                                                                                                                        <input id="ctrl-counter_sachet"  value="<?php  echo $this->set_field_value('counter_sachet',""); ?>" type="number" placeholder="Masukkan counter sachet" max="500000" step="1"  required="" name="counter_sachet"  class="form-control " />
                                                                                                                            <div class="input-group-append">
                                                                                                                                <span class="input-group-text">Sch</span>
                                                                                                                            </div>
                                                                                                                        </div>
                                                                                                                    </div>
                                                                                                                </div>
                                                                                                            </div>
                                                                                                            <div class="form-group ">
                                                                                                                <div class="row">
                                                                                                                    <div class="col-sm-4">
                                                                                                                        <label class="control-label" for="sachet_percentage_final">Sachet Percentage <span class="text-danger">*</span></label>
                                                                                                                    </div>
                                                                                                                    <div class="col-sm-8">
                                                                                                                        <div class="input-group">
                                                                                                                            <input id="ctrl-sachet_percentage_final"  value="<?php  echo $this->set_field_value('sachet_percentage_final',""); ?>" type="text" placeholder="Persentase akan automatis terisi"  readonly required="" name="sachet_percentage_final"  class="form-control " />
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
                                                                                                                            <label class="control-label" for="nc_bulk">NC Bulk <span class="text-danger">*</span></label>
                                                                                                                        </div>
                                                                                                                        <div class="col-sm-8">
                                                                                                                            <div class="input-group">
                                                                                                                                <input id="ctrl-nc_bulk"  value="<?php  echo $this->set_field_value('nc_bulk',"0.00"); ?>" type="text" placeholder="Masukkan berat NC bulk"  required="" name="nc_bulk"  class="form-control " />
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
                                                                                                                                <label class="control-label" for="nc_sachet_kosong">Sachet Kosong <span class="text-danger">*</span></label>
                                                                                                                            </div>
                                                                                                                            <div class="col-sm-8">
                                                                                                                                <div class="input-group">
                                                                                                                                    <input id="ctrl-nc_sachet_kosong"  value="<?php  echo $this->set_field_value('nc_sachet_kosong',"0.00"); ?>" type="text" placeholder="Masukkan berat sachet kosong"  required="" name="nc_sachet_kosong"  class="form-control " />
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
                                                                                                                                    <label class="control-label" for="nc_sachet_isi">Sachet Isi <span class="text-danger">*</span></label>
                                                                                                                                </div>
                                                                                                                                <div class="col-sm-8">
                                                                                                                                    <div class="input-group">
                                                                                                                                        <input id="ctrl-nc_sachet_isi"  value="<?php  echo $this->set_field_value('nc_sachet_isi',"0.00"); ?>" type="text" placeholder="Masukkan berat sachet isi"  required="" name="nc_sachet_isi"  class="form-control " />
                                                                                                                                            <div class="input-group-append">
                                                                                                                                                <span class="input-group-text">Kg</span>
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
                                                                                                                </div>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </section>
