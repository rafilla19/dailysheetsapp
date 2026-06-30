        <?php 
        $page_id = null;
        $comp_model = new SharedController;
        ?>
        <div  class="container-padding">
            <div class="container container-padding">
                <div class="row d-flex justify-content-center align-items-center container-padding">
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
                    <div class="col-md-10 bg-white login-card-holder comp-grid">
                        <div  class="">
                            <div class="container">
                                <div class="row ">
                                    <div class="col-sm-8 container-img text-center comp-grid">
                                        <div class=""><img src="assets/images/B7Logo.png" alt="logo" class="login-image"></div>
                                        </div>
                                        <div class="col-sm-4 bg-light comp-grid">
                                            <h5 class="mb-1"><div class="pt-4 p-3">
                                                <h3 class="bold">Login</h3>
                                                <div class="">Daily Sheets App</div>
                                            </div></h5>
                                            <?php $this :: display_page_errors(); ?>
                                            
                                            <div  class="p-3 hide-line d-none animated fadeIn page-content">
                                                <div>
                                                    <h4><i class="fa fa-key"></i> User Login</h4>
                                                    <hr />
                                                    <?php 
                                                    $this :: display_page_errors(); 
                                                    ?>
                                                    <form name="loginForm" action="<?php print_link('index/login/?csrf_token=' . Csrf::$token); ?>" class="needs-validation form page-form" method="post">
                                                        <div class="input-group form-group">
                                                            <input placeholder="Username" name="username"  required="required" class="form-control" type="text"  />
                                                            <div class="input-group-append">
                                                                <span class="input-group-text"><i class="form-control-feedback fa fa-user"></i></span>
                                                            </div>
                                                        </div>
                                                        <div class="input-group form-group">
                                                            <input  placeholder="Password" required="required" v-model="user.password" name="password" class="form-control " type="password" />
                                                            <div class="input-group-append">
                                                                <span class="input-group-text"><i class="form-control-feedback fa fa-key"></i></span>
                                                            </div>
                                                        </div>
                                                        <div class="row clearfix mt-3 mb-3">
                                                            <div class="col-6">
                                                                <label class="">
                                                                    <input value="true" type="checkbox" name="rememberme" />
                                                                    Remember Me
                                                                </label>
                                                            </div>
                                                            <div class="col-6">
                                                                <a href="<?php print_link('passwordmanager') ?>" class="text-danger"> Reset Password?</a>
                                                            </div>
                                                        </div>
                                                        <div class="form-group text-center">
                                                            <button class="btn btn-primary btn-block btn-md" type="submit"> 
                                                                <i class="load-indicator">
                                                                    <clip-loader :loading="loading" color="#fff" size="20px"></clip-loader> 
                                                                </i>
                                                                Login <i class="fa fa-key"></i>
                                                            </button>
                                                        </div>
                                                        <hr />
                                                        <div class="text-center">
                                                            Don't Have an Account? <a href="<?php print_link("index/register") ?>" class="btn btn-success">Register
                                                            <i class="fa fa-user"></i></a>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                            <?php $this :: display_page_errors(); ?>
                                            
                                            <div  class="p-3 hide-line animated fadeIn page-content">
                                                <div>
                                                    <h4><i class="fa fa-key"></i> User Login</h4>
                                                    <hr />
                                                    <?php 
                                                    $this :: display_page_errors(); 
                                                    ?>
                                                    <form name="loginForm" action="<?php print_link('index/login/?csrf_token=' . Csrf::$token); ?>" class="needs-validation form page-form" method="post">
                                                        <div class="input-group form-group">
                                                            <input placeholder="Username" name="username"  required="required" class="form-control" type="text"  />
                                                            <div class="input-group-append">
                                                                <span class="input-group-text"><i class="form-control-feedback fa fa-user"></i></span>
                                                            </div>
                                                        </div>
                                                        <div class="input-group form-group">
                                                            <input  placeholder="Password" required="required" v-model="user.password" name="password" class="form-control " type="password" />
                                                            <div class="input-group-append">
                                                                <span class="input-group-text"><i class="form-control-feedback fa fa-key"></i></span>
                                                            </div>
                                                        </div>
                                                        <div class="row clearfix mt-3 mb-3">
                                                            <div class="col-6">
                                                                <label class="">
                                                                    <input value="true" type="checkbox" name="rememberme" />
                                                                    Remember Me
                                                                </label>
                                                            </div>
                                                            <div class="col-6">
                                                                <a href="<?php print_link('passwordmanager') ?>" class="text-danger"> Reset Password?</a>
                                                            </div>
                                                        </div>
                                                        <div class="form-group text-center">
                                                            <button class="btn btn-primary btn-block btn-md" type="submit"> 
                                                                <i class="load-indicator">
                                                                    <clip-loader :loading="loading" color="#fff" size="20px"></clip-loader> 
                                                                </i>
                                                                Login <i class="fa fa-key"></i>
                                                            </button>
                                                        </div>
                                                        <hr />
                                                        <div class="text-center">
                                                            Don't Have an Account? <a href="<?php print_link("index/register") ?>" class="btn btn-success">Register
                                                            <i class="fa fa-user"></i></a>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 comp-grid">
                            <h4 class="text-center p-3 small">A Bintang Toedjoe Management Application</h4>
                            <div class="">
                                <style>
                                    .login-card-holder{
                                    border-radius: 7px;
                                    box-shadow: 10px 9px 18px 5px rgba(0,0,0,0.29);
                                    overflow: hidden;
                                    max-width: auto;
                                    width: 100%;
                                    margin-top: 150px;
                                    }
                                    @media screen and (max-width: 1280px) {
                                    .container-padding {
                                    padding-top: 16px !important;
                                    }   
                                    .login-card-holder{
                                    margin-top: 0px;
                                    }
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
                                    .form-control{
                                    padding: 10px;
                                    }
                                </style>
                                <script>
                                    $("button.btn").removeClass("btn-block btn-md")
                                </script></div>
                            </div>
                        </div>
                    </div>
                </div>
                