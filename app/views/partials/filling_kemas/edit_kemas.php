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
    <div  class="my-5">
        <div class="container">
            <div class="row d-flex justify-content-center">
                <div class="col-sm-10 add-form ">
                    <div  class="">
                        <div class="container">
                            <div class="row d-flex justify-content-center my-3">
                                <div class="col-sm-12 my-3 comp-grid">
                                    <h4 class="record-title font-weight-bold text-uppercase text-center">Tambah dan Perbarui Data Packing</h4>
                                </div>
                                <div class="col-sm-6 bg-dark custom-line mb-3 comp-grid">
                                </div>
                                <div class="col-sm-9 comp-grid">
                                    <?php $this :: display_page_errors(); ?>
                                    <div  class="p-3 animated fadeIn page-content">
                                        <form novalidate  id="" role="form" enctype="multipart/form-data"  class="form page-form form-horizontal needs-validation" action="<?php print_link("filling_kemas/edit_kemas/$page_id/?csrf_token=$csrf_token"); ?>" method="post">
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
                                                                <input id="ctrl-batch_kemas"  value="<?php  echo $data['batch_kemas']; ?>" type="text" placeholder="Enter Batch Kemas"  required="" name="batch_kemas"  class="form-control " />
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
                                                                        $operator_wrapping_options = $comp_model -> filling_kemas_operator_wrapping_option_list_2();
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
                                                                            <span class="input-group-text">Pcs</span>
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
                                                                        <input id="ctrl-counter_pack"  value="<?php  echo $data['counter_pack']; ?>" type="number" placeholder="Enter Counter Pack" step="1"  required="" name="counter_pack"  class="form-control " />
                                                                            <div class="input-group-append">
                                                                                <span class="input-group-text">Pcs</span>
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
                                                                                    <span class="input-group-text">Pcs</span>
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
                                                                                        <span class="input-group-text">Pcs</span>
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
                                                                                            <span class="input-group-text">Pcs</span>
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
                                                                                        <div class="form-group ">
                                                                                            <div class="row">
                                                                                                <div class="col-sm-4">
                                                                                                    <label class="control-label" for="tambahan_pack">Repack <span class="text-danger">*</span></label>
                                                                                                </div>
                                                                                                <div class="col-sm-8">
                                                                                                    <div class="input-group">
                                                                                                        <input id="ctrl-tambahan_pack"  value="<?php  echo $data['tambahan_pack']; ?>" type="number" placeholder="Enter Repack" step="1"  readonly required="" name="tambahan_pack"  class="form-control " />
                                                                                                            <div class="input-group-append">
                                                                                                                <span class="input-group-text">Pcs</span>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                            <div class="form-group ">
                                                                                                <div class="row">
                                                                                                    <div class="col-sm-4">
                                                                                                        <label class="control-label" for="total_batch">Total Batch <span class="text-danger">*</span></label>
                                                                                                    </div>
                                                                                                    <div class="col-sm-8">
                                                                                                        <div class="">
                                                                                                            <input id="ctrl-total_batch"  value="<?php  echo $data['total_batch']; ?>" type="text" placeholder="Enter Total Batch"  required="" name="total_batch"  class="form-control " />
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
