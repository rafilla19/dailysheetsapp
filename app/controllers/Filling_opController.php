<?php 
/**
 * Filling_op Page Controller
 * @category  Controller
 */
class Filling_opController extends SecureController{
	function __construct(){
		parent::__construct();
		$this->tablename = "filling_op";
	}
}
