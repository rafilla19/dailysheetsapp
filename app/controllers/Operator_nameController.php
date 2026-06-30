<?php 
/**
 * Operator_name Page Controller
 * @category  Controller
 */
class Operator_nameController extends SecureController{
	function __construct(){
		parent::__construct();
		$this->tablename = "operator_name";
	}
}
