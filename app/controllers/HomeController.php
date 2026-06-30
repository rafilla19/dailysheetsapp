<?php 

/**
 * Home Page Controller
 * @category  Controller
 */
class HomeController extends SecureController{
	/**
     * Index Action
     * @return View
     */
	function index(){
		if(strtolower(USER_ROLE) == '2'){
			$this->render_view("home/filling.php" , null , "main_layout.php");
		}
		elseif (strtolower(USER_ROLE) == '3' || strtolower(USER_ROLE) == '5'){
			$this->render_view("home/packing.php" , null , "main_layout.php");
		}
		else{
			$this->render_view("home/index.php" , null , "main_layout.php");
		}
	}
}
