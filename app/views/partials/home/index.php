<?php 
$page_id = null;
$comp_model = new SharedController;
$current_page = $this->set_current_page_link();
?>
<div>
    <div  class="py-4 px-5">
        <div class="container-fluid">
            <div class="row ">
                <div class="col-sm-12 comp-grid">
                    <h2 class="text-uppercase font-weight-bold text-dark">Selamat Datang, <?php echo ucfirst(USER_NAME); ?>!</h2>
                </div>
            </div>
        </div>
    </div>
    <div  class="px-3">
        <div class="container-fluid">
            <div class="row d-flex justify-content-around ">
                <div class="col-sm-8 add-form-3 comp-grid">
                    <div class=""><!-- Slideshow container -->
                        <div class="slideshow-container mt-3">
                            <!-- Full-width images with number and caption text -->
                            <div class="mySlides fade">
                                <img src="http://10.127.17.10/dailysheetsappv3/assets/images/homev2.png" style="width:100%">
                                </div>
                                <div class="mySlides fade">
                                    <img src="http://10.127.17.10/dailysheetsappv3/assets/images/sidebarv2.png" style="width:100%">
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
                            <div class="col-sm-3 d-flex flex-column justify-content-between comp-grid">
                                <div class=""><a href="<?php print_link("filling_kemas") ?>" style="text-decoration: none;">
                                    <div class="">
                                        <div class="container">
                                            <div class="row ">
                                                <div class="col-sm-12 action-btn goto comp-grid">
                                                    <h3 class="font-weight-bold text-uppercase text-white">Filling - Kemas</h1>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </a></div><div class=""><a href="<?php print_link("filling_kemas/filling") ?>" style="text-decoration: none;">
                                    <div class="">
                                        <div class="container">
                                            <div class="row ">
                                                <div class="col-sm-12 action-btn goto-2 comp-grid">
                                                    <h3 class="font-weight-bold text-uppercase text-white">Filling</h1>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </a></div><div class=""><a href="<?php print_link("filling_kemas/kemas") ?>" style="text-decoration: none;">
                                    <div class="">
                                        <div class="container">
                                            <div class="row ">
                                                <div class="col-sm-12 action-btn goto comp-grid">
                                                    <h3 class="font-weight-bold text-uppercase text-white">Packing</h1>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    </a></div><div class=""><a href="<?php print_link("history_filkem") ?>" style="text-decoration: none;">
                                    <div class="">
                                        <div class="container">
                                            <div class="row ">
                                                <div class="col-sm-12 action-btn goto-2 comp-grid">
                                                    <h3 class="font-weight-bold text-uppercase text-white">Record</h1>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
