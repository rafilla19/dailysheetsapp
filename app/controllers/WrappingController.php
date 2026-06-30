<?php 
/**
 * Wrapping Page Controller
 * @category  Controller
 */
class WrappingController extends SecureController{
	function __construct(){
		parent::__construct();
		$this->tablename = "wrapping";
	}
}
