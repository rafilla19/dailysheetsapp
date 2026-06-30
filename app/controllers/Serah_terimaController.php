<?php 
/**
 * Serah_terima Page Controller
 * @category  Controller
 */
class Serah_terimaController extends SecureController{
	function __construct(){
		parent::__construct();
		$this->tablename = "serah_terima";
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function index($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("serah_terima.id", 
			"serah_terima.kode_mesin", 
			"line.line AS line_line", 
			"serah_terima.kode_produk", 
			"produk.kode AS produk_kode", 
			"serah_terima.no_batch", 
			"serah_terima.titik_sampling", 
			"serah_terima.operator", 
			"users.name AS users_name", 
			"serah_terima.tanggal_jam_penyerahan", 
			"serah_terima.paraf_operator", 
			"serah_terima.inspektor_qc", 
			"serah_terima.tanggal_jam_penerimaan", 
			"serah_terima.paraf_inspektor_qc", 
			"serah_terima.catatan", 
			"serah_terima.status", 
			"serah_terima.catatan_qc");
		$pagination = $this->get_pagination(10); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				serah_terima.id LIKE ? OR 
				serah_terima.kode_mesin LIKE ? OR 
				serah_terima.kode_produk LIKE ? OR 
				serah_terima.no_batch LIKE ? OR 
				serah_terima.titik_sampling LIKE ? OR 
				serah_terima.operator LIKE ? OR 
				serah_terima.tanggal_jam_penyerahan LIKE ? OR 
				serah_terima.paraf_operator LIKE ? OR 
				serah_terima.inspektor_qc LIKE ? OR 
				serah_terima.tanggal_jam_penerimaan LIKE ? OR 
				serah_terima.paraf_inspektor_qc LIKE ? OR 
				serah_terima.catatan LIKE ? OR 
				serah_terima.status LIKE ? OR 
				serah_terima.catatan_qc LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "serah_terima/search.php";
		}
		$db->join("line", "serah_terima.kode_mesin = line.id", "INNER");
		$db->join("produk", "serah_terima.kode_produk = produk.id", "INNER");
		$db->join("users", "serah_terima.operator = users.id", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("serah_terima.id", ORDER_TYPE);
		}
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		$tc = $db->withTotalCount();
		$records = $db->get($tablename, $pagination, $fields);
		$records_count = count($records);
		$total_records = intval($tc->totalCount);
		$page_limit = $pagination[1];
		$total_pages = ceil($total_records / $page_limit);
		$data = new stdClass;
		$data->records = $records;
		$data->record_count = $records_count;
		$data->total_records = $total_records;
		$data->total_page = $total_pages;
		if($db->getLastError()){
			$this->set_page_error();
		}
		$page_title = $this->view->page_title = "Serah Terima";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("serah_terima/list.php", $data); //render the full page
	}
	/**
     * View record detail 
	 * @param $rec_id (select record by table primary key) 
     * @param $value value (select record by value of field name(rec_id))
     * @return BaseView
     */
	function view($rec_id = null, $value = null){
		$request = $this->request;
		$db = $this->GetModel();
		$rec_id = $this->rec_id = urldecode($rec_id);
		$tablename = $this->tablename;
		$fields = array("serah_terima.id", 
			"serah_terima.kode_mesin", 
			"line.line AS line_line", 
			"serah_terima.kode_produk", 
			"produk.kode AS produk_kode", 
			"serah_terima.no_batch", 
			"serah_terima.titik_sampling", 
			"op.name AS op_name", 
			"serah_terima.tanggal_jam_penyerahan", 
			"serah_terima.paraf_operator", 
			"serah_terima.catatan", 
			"qc.name AS qc_name", 
			"serah_terima.tanggal_jam_penerimaan", 
			"serah_terima.paraf_inspektor_qc", 
			"serah_terima.status", 
			"serah_terima.catatan_qc");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("serah_terima.id", $rec_id);; //select record based on primary key
		}
		$db->join("line", "serah_terima.kode_mesin = line.id", "INNER");
		$db->join("produk", "serah_terima.kode_produk = produk.id", "INNER");
		$db->join("users AS op", "serah_terima.operator = op.id", "INNER ");
		$db->join("users AS qc", "serah_terima.inspektor_qc = qc.id", "INNER ");  
		$record = $db->getOne($tablename, $fields );
		if($record){
			$this->write_to_log("view", "true");
			$page_title = $this->view->page_title = "View  Serah Terima";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		}
		else{
			if($db->getLastError()){
				$this->set_page_error();
			}
			else{
				$this->set_page_error("No record found");
			}
		}
		return $this->render_view("serah_terima/view.php", $record);
	}
	/**
     * Insert new record to the database table
	 * @param $formdata array() from $_POST
     * @return BaseView
     */
	function add($formdata = null){
		if($formdata){
			$db = $this->GetModel();
			$tablename = $this->tablename;
			$request = $this->request;
			//fillable fields
			$fields = $this->fields = array("kode_mesin","kode_produk","no_batch","titik_sampling","operator","paraf_operator","catatan");
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'kode_mesin' => 'required',
				'kode_produk' => 'required',
				'no_batch' => 'required|max_len,5|min_len,5',
				'titik_sampling' => 'required',
				'operator' => 'required',
				'paraf_operator' => 'required',
			);
			$this->sanitize_array = array(
				'kode_mesin' => 'sanitize_string',
				'kode_produk' => 'sanitize_string',
				'no_batch' => 'sanitize_string',
				'titik_sampling' => 'sanitize_string',
				'operator' => 'sanitize_string',
				'paraf_operator' => 'sanitize_string',
				'catatan' => 'sanitize_string',
			);
			$this->filter_vals = true; //set whether to remove empty fields
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['tanggal_jam_penyerahan'] = datetime_now();
			if($this->validated()){
				$rec_id = $this->rec_id = $db->insert($tablename, $modeldata);
				if($rec_id){
					$this->write_to_log("add", "true");
		# Statement to execute after adding record
		// Fetch the record first
$row = $db->rawQueryOne("SELECT id, paraf_operator FROM serah_terima WHERE id = ?", [$rec_id]);
// Check if there is a visitor image in the database
if (!empty($row['paraf_operator'])) {
    // Get the Base64 string (remove the "data:image/png;base64," part)
    $base64_image = $row['paraf_operator'];
    $image_data   = explode(',', $base64_image)[1]; // Get the part after the comma
    // Decode the Base64 string into binary data
    $image_data_decoded = base64_decode($image_data);
    // Generate a unique file name for the PNG image
    $unique_file_name = 'paraf_' . uniqid() . '.png';
    // Define the directory and path where the image will be saved
    $tempDir    = "image/paraf";
    $image_path = $tempDir . $unique_file_name;
    // Ensure the directory exists
    if (!is_dir($tempDir)) {
        mkdir($tempDir, 0755, true); // Create the directory if it doesn't exist
    }
    // Save the binary data as a PNG file
    file_put_contents($image_path, $image_data_decoded);
    // Update the database with the generated PNG file path
    $db->rawQuery(
    "UPDATE serah_terima SET paraf_operator = ? WHERE id = ?", 
    [$image_path, $row['id']]
);
}
		# End of after add statement
					$this->set_flash_msg("Record added successfully", "success");
					return	$this->redirect("serah_terima");
				}
				else{
					$this->set_page_error();
				}
			}
		}
		$page_title = $this->view->page_title = "Add New Serah Terima";
		$this->render_view("serah_terima/add.php");
	}
	/**
     * Update table record with formdata
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
     * @return array
     */
	function edit($rec_id = null, $formdata = null){
		$request = $this->request;
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		 //editable fields
		$fields = $this->fields = array("id","kode_mesin","kode_produk","no_batch","titik_sampling","operator","paraf_operator","catatan");
		if($formdata){
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'kode_mesin' => 'required',
				'kode_produk' => 'required',
				'no_batch' => 'required|max_len,5|min_len,5',
				'titik_sampling' => 'required',
				'operator' => 'required',
				'paraf_operator' => 'required',
			);
			$this->sanitize_array = array(
				'kode_mesin' => 'sanitize_string',
				'kode_produk' => 'sanitize_string',
				'no_batch' => 'sanitize_string',
				'titik_sampling' => 'sanitize_string',
				'operator' => 'sanitize_string',
				'paraf_operator' => 'sanitize_string',
				'catatan' => 'sanitize_string',
			);
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['tanggal_jam_penerimaan'] = datetime_now();
			if($this->validated()){
				$db->where("serah_terima.id", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				if($bool && $numRows){
					$this->write_to_log("edit", "true");
		# Statement to execute after adding record
			// Fetch the record first
$row = $db->rawQueryOne("SELECT id, paraf_operator FROM serah_terima WHERE id = ?", [$rec_id]);
// Check if there is a visitor image in the database (paraf_operator is the signature)
if (!empty($row['paraf_operator'])) {
    // Get the Base64 string (remove the "data:image/png;base64," part)
    $base64_image = $row['paraf_operator'];
    $image_data   = explode(',', $base64_image)[1]; // Get the part after the comma
    // Decode the Base64 string into binary data
    $image_data_decoded = base64_decode($image_data);
    // Generate a unique file name for the PNG image
    $unique_file_name = 'paraf_' . uniqid() . '.png';
    // Define the directory and path where the image will be saved
    $tempDir    = "image/paraf";
    $image_path = $tempDir . '/' . $unique_file_name;
    // Ensure the directory exists
    if (!is_dir($tempDir)) {
        mkdir($tempDir, 0755, true); // Create the directory if it doesn't exist
    }
    // Save the binary data as a PNG file
    file_put_contents($image_path, $image_data_decoded);
    // Update the database with the generated PNG file path
    $db->rawQuery(
        "UPDATE serah_terima SET paraf_operator = ? WHERE id = ?", 
        [$image_path, $row['id']]
    );
    // Optionally, you can output a success message or redirect
    echo "Signature updated successfully!";
} else {
    // Handle case if no signature exists in the database
    echo "No signature found in the database.";
}
		# End of after update statement
					$this->set_flash_msg("Record updated successfully", "success");
					return $this->redirect("serah_terima");
				}
				else{
					if($db->getLastError()){
						$this->set_page_error();
					}
					elseif(!$numRows){
						//not an error, but no record was updated
						$page_error = "No record updated";
						$this->set_page_error($page_error);
						$this->set_flash_msg($page_error, "warning");
						return	$this->redirect("serah_terima");
					}
				}
			}
		}
		$db->where("serah_terima.id", $rec_id);;
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = "Edit  Serah Terima";
		if(!$data){
			$this->set_page_error();
		}
		return $this->render_view("serah_terima/edit.php", $data);
	}
	/**
     * Update single field
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
     * @return array
     */
	function editfield($rec_id = null, $formdata = null){
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		//editable fields
		$fields = $this->fields = array("id","kode_mesin","kode_produk","no_batch","titik_sampling","operator","paraf_operator","catatan");
		$page_error = null;
		if($formdata){
			$postdata = array();
			$fieldname = $formdata['name'];
			$fieldvalue = $formdata['value'];
			$postdata[$fieldname] = $fieldvalue;
			$postdata = $this->format_request_data($postdata);
			$this->rules_array = array(
				'kode_mesin' => 'required',
				'kode_produk' => 'required',
				'no_batch' => 'required|max_len,5|min_len,5',
				'titik_sampling' => 'required',
				'operator' => 'required',
				'paraf_operator' => 'required',
			);
			$this->sanitize_array = array(
				'kode_mesin' => 'sanitize_string',
				'kode_produk' => 'sanitize_string',
				'no_batch' => 'sanitize_string',
				'titik_sampling' => 'sanitize_string',
				'operator' => 'sanitize_string',
				'paraf_operator' => 'sanitize_string',
				'catatan' => 'sanitize_string',
			);
			$this->filter_rules = true; //filter validation rules by excluding fields not in the formdata
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['tanggal_jam_penerimaan'] = datetime_now();
			if($this->validated()){
				$db->where("serah_terima.id", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount();
				if($bool && $numRows){
					$this->write_to_log("edit", "true");
					return render_json(
						array(
							'num_rows' =>$numRows,
							'rec_id' =>$rec_id,
						)
					);
				}
				else{
					if($db->getLastError()){
						$page_error = $db->getLastError();
					}
					elseif(!$numRows){
						$page_error = "No record updated";
					}
					render_error($page_error);
				}
			}
			else{
				render_error($this->view->page_error);
			}
		}
		return null;
	}
	/**
     * Delete record from the database
	 * Support multi delete by separating record id by comma.
     * @return BaseView
     */
	function delete($rec_id = null){
		Csrf::cross_check();
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$this->rec_id = $rec_id;
		//form multiple delete, split record id separated by comma into array
		$arr_rec_id = array_map('trim', explode(",", $rec_id));
		$db->where("serah_terima.id", $arr_rec_id, "in");
		$bool = $db->delete($tablename);
		if($bool){
			$this->write_to_log("delete", "true");
			$this->set_flash_msg("Record deleted successfully", "success");
		}
		elseif($db->getLastError()){
			$page_error = $db->getLastError();
			$this->set_flash_msg($page_error, "danger");
		}
		return	$this->redirect("serah_terima");
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function list_operator($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("serah_terima.id", 
			"serah_terima.kode_mesin", 
			"line.line AS line_line", 
			"serah_terima.kode_produk", 
			"produk.kode AS produk_kode", 
			"serah_terima.no_batch", 
			"serah_terima.titik_sampling", 
			"serah_terima.operator", 
			"users.name AS users_name", 
			"serah_terima.status");
		$pagination = $this->get_pagination(13); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				serah_terima.id LIKE ? OR 
				serah_terima.kode_mesin LIKE ? OR 
				serah_terima.kode_produk LIKE ? OR 
				serah_terima.no_batch LIKE ? OR 
				serah_terima.titik_sampling LIKE ? OR 
				serah_terima.operator LIKE ? OR 
				serah_terima.tanggal_jam_penyerahan LIKE ? OR 
				serah_terima.paraf_operator LIKE ? OR 
				serah_terima.inspektor_qc LIKE ? OR 
				serah_terima.tanggal_jam_penerimaan LIKE ? OR 
				serah_terima.paraf_inspektor_qc LIKE ? OR 
				serah_terima.catatan LIKE ? OR 
				serah_terima.status LIKE ? OR 
				serah_terima.catatan_qc LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "serah_terima/search.php";
		}
		$db->join("line", "serah_terima.kode_mesin = line.id", "INNER");
		$db->join("produk", "serah_terima.kode_produk = produk.id", "INNER");
		$db->join("users", "serah_terima.operator = users.id", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("serah_terima.id", ORDER_TYPE);
		}
		$db->where("status='Pending'");
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		$tc = $db->withTotalCount();
		$records = $db->get($tablename, $pagination, $fields);
		$records_count = count($records);
		$total_records = intval($tc->totalCount);
		$page_limit = $pagination[1];
		$total_pages = ceil($total_records / $page_limit);
		$data = new stdClass;
		$data->records = $records;
		$data->record_count = $records_count;
		$data->total_records = $total_records;
		$data->total_page = $total_pages;
		if($db->getLastError()){
			$this->set_page_error();
		}
		$page_title = $this->view->page_title = "Serah Terima";
		$view_name = (is_ajax() ? "serah_terima/ajax-list_operator.php" : "serah_terima/list_operator.php");
		$this->render_view($view_name, $data);
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function list_qc($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("serah_terima.id", 
			"serah_terima.kode_mesin", 
			"line.line AS line_line", 
			"serah_terima.kode_produk", 
			"produk.kode AS produk_kode", 
			"serah_terima.no_batch", 
			"serah_terima.titik_sampling", 
			"serah_terima.inspektor_qc", 
			"users.name AS users_name", 
			"serah_terima.status");
		$pagination = $this->get_pagination(13); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				serah_terima.id LIKE ? OR 
				serah_terima.kode_mesin LIKE ? OR 
				serah_terima.kode_produk LIKE ? OR 
				serah_terima.no_batch LIKE ? OR 
				serah_terima.titik_sampling LIKE ? OR 
				serah_terima.operator LIKE ? OR 
				serah_terima.tanggal_jam_penyerahan LIKE ? OR 
				serah_terima.paraf_operator LIKE ? OR 
				serah_terima.inspektor_qc LIKE ? OR 
				serah_terima.tanggal_jam_penerimaan LIKE ? OR 
				serah_terima.paraf_inspektor_qc LIKE ? OR 
				serah_terima.catatan LIKE ? OR 
				serah_terima.status LIKE ? OR 
				serah_terima.catatan_qc LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "serah_terima/search.php";
		}
		$db->join("line", "serah_terima.kode_mesin = line.id", "INNER");
		$db->join("produk", "serah_terima.kode_produk = produk.id", "INNER");
		$db->join("users", "serah_terima.inspektor_qc = users.id", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("serah_terima.id", ORDER_TYPE);
		}
		$db->where("status='Done'");
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		$tc = $db->withTotalCount();
		$records = $db->get($tablename, $pagination, $fields);
		$records_count = count($records);
		$total_records = intval($tc->totalCount);
		$page_limit = $pagination[1];
		$total_pages = ceil($total_records / $page_limit);
		$data = new stdClass;
		$data->records = $records;
		$data->record_count = $records_count;
		$data->total_records = $total_records;
		$data->total_page = $total_pages;
		if($db->getLastError()){
			$this->set_page_error();
		}
		$page_title = $this->view->page_title = "Serah Terima";
		$view_name = (is_ajax() ? "serah_terima/ajax-list_qc.php" : "serah_terima/list_qc.php");
		$this->render_view($view_name, $data);
	}
	/**
     * View record detail 
	 * @param $rec_id (select record by table primary key) 
     * @param $value value (select record by value of field name(rec_id))
     * @return BaseView
     */
	function view_pending($rec_id = null, $value = null){
		$request = $this->request;
		$db = $this->GetModel();
		$rec_id = $this->rec_id = urldecode($rec_id);
		$tablename = $this->tablename;
		$fields = array("serah_terima.id", 
			"serah_terima.kode_mesin", 
			"line.line AS line_line", 
			"serah_terima.kode_produk", 
			"produk.kode AS produk_kode", 
			"serah_terima.no_batch", 
			"serah_terima.titik_sampling", 
			"serah_terima.operator", 
			"users.name AS users_name", 
			"serah_terima.tanggal_jam_penyerahan", 
			"serah_terima.paraf_operator", 
			"serah_terima.catatan", 
			"serah_terima.status");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("serah_terima.id", $rec_id);; //select record based on primary key
		}
		$db->join("line", "serah_terima.kode_mesin = line.id", "INNER");
		$db->join("produk", "serah_terima.kode_produk = produk.id", "INNER");
		$db->join("users", "serah_terima.operator = users.id", "INNER");  
		$record = $db->getOne($tablename, $fields );
		if($record){
			$this->write_to_log("view", "true");
			$page_title = $this->view->page_title = "View  Serah Terima";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		}
		else{
			if($db->getLastError()){
				$this->set_page_error();
			}
			else{
				$this->set_page_error("No record found");
			}
		}
		return $this->render_view("serah_terima/view_pending.php", $record);
	}
	/**
     * Update table record with formdata
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
     * @return array
     */
	function qc_edit($rec_id = null, $formdata = null){
		$request = $this->request;
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		 //editable fields
		$fields = $this->fields = array("id","inspektor_qc","paraf_inspektor_qc","status","catatan_qc");
		if($formdata){
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'inspektor_qc' => 'required',
				'paraf_inspektor_qc' => 'required',
			);
			$this->sanitize_array = array(
				'inspektor_qc' => 'sanitize_string',
				'paraf_inspektor_qc' => 'sanitize_string',
				'status' => 'sanitize_string',
				'catatan_qc' => 'sanitize_string',
			);
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['tanggal_jam_penerimaan'] = datetime_now();
			if($this->validated()){
				$db->where("serah_terima.id", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				if($bool && $numRows){
					$this->write_to_log("edit", "true");
		# Statement to execute after adding record
			$row = $db->rawQueryOne("SELECT id, paraf_inspektor_qc, status FROM serah_terima WHERE id = ?", [$rec_id]);
// Check if there is a visitor image in the database
if (!empty($row['paraf_inspektor_qc'])) {
    // Get the Base64 string (remove the "data:image/png;base64," part)
    $base64_image = $row['paraf_inspektor_qc'];
    $image_data   = explode(',', $base64_image)[1]; // Get the part after the comma
    // Decode the Base64 string into binary data
    $image_data_decoded = base64_decode($image_data);
    // Generate a unique file name for the PNG image
    $unique_file_name = 'paraf_' . uniqid() . '.png';
    // Define the directory and path where the image will be saved
    $tempDir    = "image/paraf";
    $image_path = $tempDir . $unique_file_name;
    // Ensure the directory exists
    if (!is_dir($tempDir)) {
        mkdir($tempDir, 0755, true); // Create the directory if it doesn't exist
    }
    // Save the binary data as a PNG file
    file_put_contents($image_path, $image_data_decoded);
    // Update the database with the generated PNG file path
    $db->rawQuery(
        "UPDATE serah_terima SET paraf_inspektor_qc = ? WHERE id = ?", 
        [$image_path, $row['id']]
    );
    // After updating, check if paraf_inspektor_qc is not null and update the status to 'Done'
    if (!empty($row['paraf_inspektor_qc'])) {
        $db->rawQuery(
            "UPDATE serah_terima SET status = 'Done' WHERE id = ?", 
            [$row['id']]
        );
    }
}
		# End of after update statement
					$this->set_flash_msg("Record updated successfully", "success");
					return $this->redirect("serah_terima");
				}
				else{
					if($db->getLastError()){
						$this->set_page_error();
					}
					elseif(!$numRows){
						//not an error, but no record was updated
						$page_error = "No record updated";
						$this->set_page_error($page_error);
						$this->set_flash_msg($page_error, "warning");
						return	$this->redirect("serah_terima");
					}
				}
			}
		}
		$db->where("serah_terima.id", $rec_id);;
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = "Edit  Serah Terima";
		if(!$data){
			$this->set_page_error();
		}
		return $this->render_view("serah_terima/qc_edit.php", $data);
	}
	/**
     * View record detail 
	 * @param $rec_id (select record by table primary key) 
     * @param $value value (select record by value of field name(rec_id))
     * @return BaseView
     */
	function view_modal($rec_id = null, $value = null){
		$request = $this->request;
		$db = $this->GetModel();
		$rec_id = $this->rec_id = urldecode($rec_id);
		$tablename = $this->tablename;
		$fields = array("serah_terima.id", 
			"serah_terima.kode_mesin", 
			"line.line AS line_line", 
			"serah_terima.kode_produk", 
			"produk.kode AS produk_kode", 
			"serah_terima.no_batch", 
			"serah_terima.titik_sampling", 
			"serah_terima.operator", 
			"users.name AS users_name", 
			"serah_terima.tanggal_jam_penyerahan", 
			"serah_terima.paraf_operator", 
			"serah_terima.catatan");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("serah_terima.id", $rec_id);; //select record based on primary key
		}
		$db->join("line", "serah_terima.kode_mesin = line.id", "INNER");
		$db->join("produk", "serah_terima.kode_produk = produk.id", "INNER");
		$db->join("users", "serah_terima.operator = users.id", "INNER");  
		$record = $db->getOne($tablename, $fields );
		if($record){
			$this->write_to_log("view", "true");
			$page_title = $this->view->page_title = "View  Serah Terima";
		}
		else{
			if($db->getLastError()){
				$this->set_page_error();
			}
			else{
				$this->set_page_error("No record found");
			}
		}
		return $this->render_view("serah_terima/view_modal.php", $record);
	}
	/**
     * Update table record with formdata
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
     * @return array
     */
	function qc_edit_2($rec_id = null, $formdata = null){
		$request = $this->request;
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		 //editable fields
		$fields = $this->fields = array("id","inspektor_qc","paraf_inspektor_qc","catatan_qc");
		if($formdata){
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'inspektor_qc' => 'required',
				'paraf_inspektor_qc' => 'required',
				'catatan_qc' => 'required',
			);
			$this->sanitize_array = array(
				'inspektor_qc' => 'sanitize_string',
				'paraf_inspektor_qc' => 'sanitize_string',
				'catatan_qc' => 'sanitize_string',
			);
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['tanggal_jam_penerimaan'] = datetime_now();
			if($this->validated()){
				$db->where("serah_terima.id", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				if($bool && $numRows){
					$this->write_to_log("edit", "true");
		# Statement to execute after adding record
			$row = $db->rawQueryOne("SELECT id, paraf_inspektor_qc, status FROM serah_terima WHERE id = ?", [$rec_id]);
// Check if there is a visitor image in the database (paraf_operator is the signature)
if (!empty($row['paraf_inspektor_qc'])) {
    // Get the Base64 string (remove the "data:image/png;base64," part)
    $base64_image = $row['paraf_inspektor_qc'];
    $image_data   = explode(',', $base64_image)[1]; // Get the part after the comma
    // Decode the Base64 string into binary data
    $image_data_decoded = base64_decode($image_data);
    // Generate a unique file name for the PNG image
    $unique_file_name = 'paraf_' . uniqid() . '.png';
    // Define the directory and path where the image will be saved
    $tempDir    = "image/paraf";
    $image_path = $tempDir . '/' . $unique_file_name;
    // Ensure the directory exists
    if (!is_dir($tempDir)) {
        mkdir($tempDir, 0755, true); // Create the directory if it doesn't exist
    }
    // Save the binary data as a PNG file
    file_put_contents($image_path, $image_data_decoded);
    // Update the database with the generated PNG file path
    $db->rawQuery(
        "UPDATE serah_terima SET paraf_inspektor_qc = ? WHERE id = ?", 
        [$image_path, $row['id']]
    );
    if (!empty($row['paraf_inspektor_qc'])) {
        $db->rawQuery(
            "UPDATE serah_terima SET status = 'Done' WHERE id = ?", 
            [$row['id']]
        );
    }
    // Optionally, you can output a success message or redirect
    echo "Signature updated successfully!";
} else {
    // Handle case if no signature exists in the database
    echo "No signature found in the database.";
}
		# End of after update statement
					$this->set_flash_msg("Record updated successfully", "success");
					return $this->redirect("serah_terima");
				}
				else{
					if($db->getLastError()){
						$this->set_page_error();
					}
					elseif(!$numRows){
						//not an error, but no record was updated
						$page_error = "No record updated";
						$this->set_page_error($page_error);
						$this->set_flash_msg($page_error, "warning");
						return	$this->redirect("serah_terima");
					}
				}
			}
		}
		$db->where("serah_terima.id", $rec_id);;
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = "Edit  Serah Terima";
		if(!$data){
			$this->set_page_error();
		}
		return $this->render_view("serah_terima/qc_edit_2.php", $data);
	}
}
