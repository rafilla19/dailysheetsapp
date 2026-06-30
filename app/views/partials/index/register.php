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
    <div  class="py-5">
        <div class="container py-5">
            <div class="row d-flex justify-content-center align-items-center py-2">
                <div class="col-md-12 comp-grid">
                    <div class=""><div class="background">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>
                    <style>
                        @keyframes move {
                        100% {
                        transform: translate3d(0, 0, 1px) rotate(360deg);
                        }
                        }
                        .background {
                        position: fixed;
                        width: 100vw;
                        height: 100vh;
                        top: 0;
                        left: 0;
                        background: #ffffff;
                        overflow: hidden;
                        }
                        .background span {
                        width: 25vmin;
                        height: 25vmin;
                        border-radius: 25vmin;
                        backface-visibility: hidden;
                        position: absolute;
                        animation: move;
                        animation-duration: 45;
                        animation-timing-function: linear;
                        animation-iteration-count: infinite;
                        }
                        .background span:nth-child(0) {
                        color: #00ff62;
                        top: 64%;
                        left: 74%;
                        animation-duration: 19s;
                        animation-delay: -49s;
                        transform-origin: -9vw -4vh;
                        box-shadow: 50vmin 0 6.933459949418126vmin currentColor;
                        }
                        .background span:nth-child(1) {
                        color: #ff004c;
                        top: 54%;
                        left: 81%;
                        animation-duration: 38s;
                        animation-delay: -10s;
                        transform-origin: -6vw -5vh;
                        box-shadow: -50vmin 0 6.5229547595886785vmin currentColor;
                        }
                        .background span:nth-child(2) {
                        color: #ff004c;
                        top: 49%;
                        left: 68%;
                        animation-duration: 36s;
                        animation-delay: -1s;
                        transform-origin: -17vw 11vh;
                        box-shadow: 50vmin 0 7.239676169391837vmin currentColor;
                        }
                        .background span:nth-child(3) {
                        color: #00ff62;
                        top: 9%;
                        left: 19%;
                        animation-duration: 48s;
                        animation-delay: -44s;
                        transform-origin: -12vw -3vh;
                        box-shadow: 50vmin 0 6.998434417597222vmin currentColor;
                        }
                        .background span:nth-child(4) {
                        color: #00ff62;
                        top: 24%;
                        left: 2%;
                        animation-duration: 46s;
                        animation-delay: -46s;
                        transform-origin: 18vw 4vh;
                        box-shadow: 50vmin 0 6.978491299364853vmin currentColor;
                        }
                        .background span:nth-child(5) {
                        color: #fff700;
                        top: 87%;
                        left: 53%;
                        animation-duration: 32s;
                        animation-delay: -42s;
                        transform-origin: 7vw -2vh;
                        box-shadow: -50vmin 0 6.677599041571589vmin currentColor;
                        }
                        .background span:nth-child(6) {
                        color: #00ff62;
                        top: 71%;
                        left: 41%;
                        animation-duration: 14s;
                        animation-delay: -22s;
                        transform-origin: 2vw 20vh;
                        box-shadow: 50vmin 0 6.805026639927489vmin currentColor;
                        }
                    </style></div>
                </div>
                <div class="col-sm-12 bg-white login-card-holder ">
                    <div  class="">
                        <div class="container">
                            <div class="row ">
                                <div class="col-sm-5 container-img text-center comp-grid">
                                    <div class=""><img src="http://10.127.17.10/dailysheetsapp/assets/images/B7Logo.png" alt="logo" class="login-image"></div>
                                    </div>
                                    <div class="col-sm-7 bg-light comp-grid">
                                        <h5 ><div class="pt-4 p-3">
                                            <h3 class="bold">Register</h3>
                                            <div class="">Daily Sheets App</div>
                                        </div></h5>
                                        <?php $this :: display_page_errors(); ?>
                                        <div  class="p-3 hide-line animated fadeIn page-content">
                                            <form id="users-userregister-form" role="form" novalidate enctype="multipart/form-data" class="form page-form form-horizontal needs-validation" action="<?php print_link("index/register?csrf_token=$csrf_token") ?>" method="post">
                                                <!--[main-form-start]-->
                                                <div>
                                                    <div class="form-group ">
                                                        <div class="row">
                                                            <div class="col-sm-4">
                                                                <label class="control-label" for="name">Name <span class="text-danger">*</span></label>
                                                            </div>
                                                            <div class="col-sm-8">
                                                                <div class="">
                                                                    <input id="ctrl-name"  value="<?php  echo $this->set_field_value('name',""); ?>" type="text" placeholder="Enter Name"  required="" name="name"  data-url="api/json/users_name_value_exist/" data-loading-msg="Checking availability ..." data-available-msg="Available" data-unavailable-msg="Not available" class="form-control  ctrl-check-duplicate" />
                                                                        <div class="check-status"></div> 
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group ">
                                                            <div class="row">
                                                                <div class="col-sm-4">
                                                                    <label class="control-label" for="username">Username <span class="text-danger">*</span></label>
                                                                </div>
                                                                <div class="col-sm-8">
                                                                    <div class="">
                                                                        <input id="ctrl-username"  value="<?php  echo $this->set_field_value('username',""); ?>" type="text" placeholder="Enter Username"  required="" name="username"  data-url="api/json/users_username_value_exist/" data-loading-msg="Checking availability ..." data-available-msg="Available" data-unavailable-msg="Not available" class="form-control  ctrl-check-duplicate" />
                                                                            <div class="check-status"></div> 
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="form-group ">
                                                                <div class="row">
                                                                    <div class="col-sm-4">
                                                                        <label class="control-label" for="password">Password <span class="text-danger">*</span></label>
                                                                    </div>
                                                                    <div class="col-sm-8">
                                                                        <div class="input-group">
                                                                            <input id="ctrl-password"  value="<?php  echo $this->set_field_value('password',""); ?>" type="password" placeholder="Enter Password"  required="" name="password"  class="form-control  password password-strength" />
                                                                                <div class="input-group-append cursor-pointer btn-toggle-password">
                                                                                    <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="password-strength-msg">
                                                                                <small class="font-weight-bold">Should contain</small>
                                                                                <small class="length chip">6 Characters minimum</small>
                                                                                <small class="caps chip">Capital Letter</small>
                                                                                <small class="number chip">Number</small>
                                                                                <small class="special chip">Symbol</small>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group ">
                                                                    <div class="row">
                                                                        <div class="col-sm-4">
                                                                            <label class="control-label" for="confirm_password">Confirm Password <span class="text-danger">*</span></label>
                                                                        </div>
                                                                        <div class="col-sm-8">
                                                                            <div class="input-group">
                                                                                <input id="ctrl-password-confirm" data-match="#ctrl-password"  class="form-control password-confirm " type="password" name="confirm_password" required placeholder="Confirm Password" />
                                                                                <div class="input-group-append cursor-pointer btn-toggle-password">
                                                                                    <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                                                                </div>
                                                                                <div class="invalid-feedback">
                                                                                    Password does not match
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group ">
                                                                    <div class="row">
                                                                        <div class="col-sm-4">
                                                                            <label class="control-label" for="user_role_id">User Role Id <span class="text-danger">*</span></label>
                                                                        </div>
                                                                        <div class="col-sm-8">
                                                                            <div class="">
                                                                                <select required=""  id="ctrl-user_role_id" name="user_role_id"  placeholder="Select a value ..."    class="custom-select" >
                                                                                    <option value="">Select a value ...</option>
                                                                                    <?php 
                                                                                    $user_role_id_options = $comp_model -> users_user_role_id_option_list();
                                                                                    if(!empty($user_role_id_options)){
                                                                                    foreach($user_role_id_options as $option){
                                                                                    $value = (!empty($option['value']) ? $option['value'] : null);
                                                                                    $label = (!empty($option['label']) ? $option['label'] : $value);
                                                                                    $selected = $this->set_field_selected('user_role_id',$value, "8");
                                                                                    ?>
                                                                                    <option <?php echo $selected; ?> value="<?php echo $value; ?>">
                                                                                        <?php echo $label; ?>
                                                                                    </option>
                                                                                    <?php
                                                                                    }
                                                                                    }
                                                                                    ?>
                                                                                </select>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <!--[main-form-end]-->
                                                            <div class="form-group form-submit-btn-holder text-center mt-3">
                                                                <button class="btn btn-primary" type="submit">
                                                                    Submit
                                                                    <i class="fa fa-send"></i>
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <div class="">
                                                        <div class="text-center pb-3">
                                                            Already have an account?  <a class="btn btn-primary" href="<?php print_link('') ?>"> Login <i class="fa fa-check "></i></a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12 text-center comp-grid">
                                    <h4 class="text-center p-3 small">A Bintang Toedjoe Management Application</h4>
                                    <div class="">
                                        <style>
                                            .login-card-holder{
                                            border-radius: 10px;
                                            box-shadow: 10px 9px 18px 5px rgba(0,0,0,0.29);
                                            overflow: hidden;
                                            }
                                            .button.btn{
                                            border-radius: 30px;
                                            }
                                            .hide-line h4 {
                                            display: none;
                                            }
                                            .input-group-append{
                                            display: none;
                                            }
                                        </style>
                                        <script>
                                            $("button.btn").removeClass("btn-block btn-md")
                                        </script></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                        }
                        ?>
                    </section>
                    