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
    <div  class="py-3 mb-3">
        <div class="container mt-3">
            <div class="row d-flex justify-content-center">
                <div class="col-sm-10 add-form ">
                    <div  class="">
                        <div class="container">
                            <div class="row d-flex justify-content-center my-3">
                                <div class="col-sm-12 my-3 comp-grid">
                                    <h4 class="record-title font-weight-bold text-uppercase text-center">Edit  Status</h4>
                                </div>
                                <div class="col-sm-4 bg-dark custom-line mb-3 comp-grid">
                                </div>
                                <div class="col-sm-9 comp-grid">
                                    <?php $this :: display_page_errors(); ?>
                                    <div  class="p-3 animated fadeIn page-content">
                                        <form novalidate  id="" role="form" enctype="multipart/form-data"  class="form page-form form-horizontal needs-validation" action="<?php print_link("total_counter/edit/$page_id/?csrf_token=$csrf_token"); ?>" method="post">
                                            <div>
                                                <div class="form-group ">
                                                    <div class="row">
                                                        <div class="col-sm-4">
                                                            <label class="control-label" for="status">Status <span class="text-danger">*</span></label>
                                                        </div>
                                                        <div class="col-sm-8">
                                                            <div class="input-group">
                                                                <select required=""  id="ctrl-status" name="status"  placeholder="Select a value ..."    class="custom-select" >
                                                                    <option value="">Select a value ...</option>
                                                                    <?php
                                                                    $status_options = Menu :: $status;
                                                                    $field_value = $data['status'];
                                                                    if(!empty($status_options)){
                                                                    foreach($status_options as $option){
                                                                    $value = $option['value'];
                                                                    $label = $option['label'];
                                                                    $selected = ( $value == $field_value ? 'selected' : null );
                                                                    ?>
                                                                    <option <?php echo $selected ?> value="<?php echo $value ?>">
                                                                        <?php echo $label ?>
                                                                    </option>                                   
                                                                    <?php
                                                                    }
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <div class="input-group-append">
                                                                    <span class="input-group-text"><i class="fa fa-info-circle "></i></span>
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
