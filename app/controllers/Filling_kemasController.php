<?php 
/**
 * Filling_kemas Page Controller
 * @category  Controller
 */
class Filling_kemasController extends SecureController{
	function __construct(){
		parent::__construct();
		$this->tablename = "filling_kemas";

		// AJAX-only endpoints yang hanya butuh login (tidak cek role_permissions)
		if(is_ajax() && user_login_status()){
			$url_segment = explode("/", rtrim(Router::$page_url, "/"));
			$action      = strtolower($url_segment[1] ?? '');
			$ajax_only   = [
					'save_mesin_off_harian', 'delete_mesin_off_harian',
					'save_target_produk', 'save_target_capaian', 'save_target_bulanan_input', 'delete_target_bulanan_input',
					'save_monitoring_batching', 'save_monitoring_br', 'save_monitoring_tipping',
					'save_monitoring_rm_tipping', 'save_monitoring_rm_timbang', 'save_monitoring_spare',
					'update_monitoring_entry', 'delete_monitoring_entry',
					'pencapaian_opc_json', 'pencapaian_discharge_json',
				];
			if(in_array($action, $ajax_only)){
				$this->status = AUTHORIZED;
			}
		}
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
		$fields = array("filling_kemas.id", 
			"filling_kemas.tanggal_dibuat", 
			"filling_kemas.terakhir_diperbarui", 
			"filling_kemas.shift", 
			"shift.shift AS shift_shift", 
			"filling_kemas.line", 
			"line.line AS line_line", 
			"filling_kemas.produk", 
			"produk.kode AS produk_kode", 
			"filling_kemas.batch_kemas", 
			"filling_kemas.sachet_percentage_final", 
			"filling_kemas.percentage_pack_final", 
			"filling_kemas.edit_by", 
			"filling_kemas.status", 
			"filling_kemas.actual_pack", 
			"filling_kemas.waste_pack_lain");
		$pagination = $this->get_pagination(15); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				filling_kemas.tanggal_dibuat LIKE ? OR 
				filling_kemas.terakhir_diperbarui LIKE ? OR 
				filling_kemas.shift LIKE ? OR 
				filling_kemas.line LIKE ? OR 
				filling_kemas.produk LIKE ? OR 
				filling_kemas.batch_kemas LIKE ? OR 
				filling_kemas.sachet_percentage_final LIKE ? OR 
				filling_kemas.percentage_pack_final LIKE ? OR 
				filling_kemas.edit_by LIKE ? OR 
				filling_kemas.status LIKE ? OR 
				filling_kemas.actual_pack LIKE ? OR 
				filling_kemas.waste_pack_lain LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "filling_kemas/search.php";
		}
		$db->join("shift", "filling_kemas.shift = shift.id", "INNER");
		$db->join("line", "filling_kemas.line = line.id", "INNER");
		$db->join("produk", "filling_kemas.produk = produk.id", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("filling_kemas.id", ORDER_TYPE);
		}
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->filling_kemas_line)){
			$val = $request->filling_kemas_line;
			$db->where("filling_kemas.line", $val , "=");
		}
		if(!empty($request->filling_kemas_shift)){
			$val = $request->filling_kemas_shift;
			$db->where("filling_kemas.shift", $val , "=");
		}
		if(!empty($request->filling_kemas_produk)){
			$val = $request->filling_kemas_produk;
			$db->where("filling_kemas.produk", $val , "=");
		}
		if(!empty($request->filling_kemas_batch_kemas)){
			$val = $request->filling_kemas_batch_kemas;
			$db->where("filling_kemas.batch_kemas", $val , "=");
		}
		if(!empty($request->filling_kemas_status)){
			$val = $request->filling_kemas_status;
			$db->where("filling_kemas.status", $val , "=");
		}
		if(!empty($request->filling_kemas_tanggal)){
			$val = $request->filling_kemas_tanggal;
			$db->where("filling_kemas.tanggal", $val , "=");
		}
		if(!empty($request->filling_kemas_bulan)){
			$val = $request->filling_kemas_bulan;
			$db->where("filling_kemas.bulan", $val , "=");
		}
		if(!empty($request->filling_kemas_tahun)){
			$val = $request->filling_kemas_tahun;
			$db->where("filling_kemas.tahun", $val , "=");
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
		$page_title = $this->view->page_title = "Filling Kemas";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("filling_kemas/list.php", $data); //render the full page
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
		$fields = array("filling_kemas.id", 
			"filling_kemas.tanggal_dibuat", 
			"filling_kemas.terakhir_diperbarui", 
			"filling_kemas.shift", 
			"shift.shift AS shift_shift", 
			"filling_kemas.line", 
			"line.line AS line_line", 
			"filling_kemas.produk", 
			"produk.kode AS produk_kode", 
			"filling_kemas.batch_ruah", 
			"filling_kemas.batch_kemas", 
			"filling_kemas.berat_bulk", 
			"filling_kemas.status", 
			"filling_kemas.actual_pack", 
			"filling_kemas.waste_pack_lain");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("filling_kemas.id", $rec_id);; //select record based on primary key
		}
		$db->join("shift", "filling_kemas.shift = shift.id", "INNER");
		$db->join("line", "filling_kemas.line = line.id", "INNER");
		$db->join("produk", "filling_kemas.produk = produk.id", "INNER");
		$db->join("users AS cartoning", "filling_kemas.operator_cartoning = cartoning.id", "INNER ");
		$db->join("users AS wrapping", "filling_kemas.operator_wrapping = wrapping.id", "INNER ");  
		$record = $db->getOne($tablename, $fields );
		if($record){
			$this->write_to_log("view", "true");
			$page_title = $this->view->page_title = "View  Filling Kemas";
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
		return $this->render_view("filling_kemas/view.php", $record);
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
		$fields = $this->fields = array("id","status");
		if($formdata){
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
			);
			$this->sanitize_array = array(
				'status' => 'sanitize_string',
			);
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['terakhir_diperbarui'] = datetime_now();
			if($this->validated()){
		# Statement to execute after adding record
		$db->rawQueryOne("UPDATE filling_kemas SET edit_by = ? WHERE id = ?", ['Lainnya', $rec_id]);
		# End of before update statement
				$db->where("filling_kemas.id", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				if($bool && $numRows){
					$this->write_to_log("edit", "true");
		# Statement to execute after adding record
			$db->rawQuery("
    UPDATE history_filkem hf
    JOIN (
        SELECT filkem_id, MAX(terakhir_diperbarui) AS latest_update 
        FROM history_filkem 
        GROUP BY filkem_id
    ) latest ON hf.filkem_id = latest.filkem_id 
    AND hf.terakhir_diperbarui = latest.latest_update
    JOIN filling_kemas fk ON hf.filkem_id = fk.id
    SET hf.status = fk.status
    WHERE hf.filkem_id = '$rec_id';
    UPDATE filling_kemas fk
    JOIN (
        SELECT filkem_id, MAX(terakhir_diperbarui) AS latest_update 
        FROM history_filkem 
        GROUP BY filkem_id
    ) latest ON fk.id = latest.filkem_id
    SET fk.terakhir_diperbarui = latest.latest_update
    WHERE fk.id = '$rec_id';
");
		# End of after update statement
					$this->set_flash_msg("Record updated successfully", "success");
					return $this->redirect("filling_kemas/view/$rec_id");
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
						return	$this->redirect("filling_kemas/view/$rec_id");
					}
				}
			}
		}
		$db->where("filling_kemas.id", $rec_id);;
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = "Edit  Filling Kemas";
		if(!$data){
			$this->set_page_error();
		}
		return $this->render_view("filling_kemas/edit.php", $data);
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
		$fields = $this->fields = array("id","status");
		$page_error = null;
		if($formdata){
			$postdata = array();
			$fieldname = $formdata['name'];
			$fieldvalue = $formdata['value'];
			$postdata[$fieldname] = $fieldvalue;
			$postdata = $this->format_request_data($postdata);
			$this->rules_array = array(
			);
			$this->sanitize_array = array(
				'status' => 'sanitize_string',
			);
			$this->filter_rules = true; //filter validation rules by excluding fields not in the formdata
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['terakhir_diperbarui'] = datetime_now();
			if($this->validated()){
			    # Statement to execute after adding record
		$db->rawQueryOne("UPDATE filling_kemas SET edit_by = ? WHERE id = ?", ['Lainnya', $rec_id]);
		# End of before update statement
				$db->where("filling_kemas.id", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount();
				if($bool && $numRows){
					$this->write_to_log("edit", "true");
					# Statement to execute after adding record
			$db->rawQuery("
    UPDATE history_filkem hf
    JOIN (
        SELECT filkem_id, MAX(terakhir_diperbarui) AS latest_update 
        FROM history_filkem 
        GROUP BY filkem_id
    ) latest ON hf.filkem_id = latest.filkem_id 
    AND hf.terakhir_diperbarui = latest.latest_update
    JOIN filling_kemas fk ON hf.filkem_id = fk.id
    SET hf.status = fk.status
    WHERE hf.filkem_id = '$rec_id';
    UPDATE filling_kemas fk
    JOIN (
        SELECT filkem_id, MAX(terakhir_diperbarui) AS latest_update 
        FROM history_filkem 
        GROUP BY filkem_id
    ) latest ON fk.id = latest.filkem_id
    SET fk.terakhir_diperbarui = latest.latest_update
    WHERE fk.id = '$rec_id';
");
		# End of after update statement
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
		$db->where("filling_kemas.id", $arr_rec_id, "in");
		$bool = $db->delete($tablename);
		if($bool){
			$this->write_to_log("delete", "true");
			$this->set_flash_msg("Record deleted successfully", "success");
		}
		elseif($db->getLastError()){
			$page_error = $db->getLastError();
			$this->set_flash_msg($page_error, "danger");
		}
		return	$this->redirect("filling_kemas");
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function filling($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("filling_kemas.id", 
			"filling_kemas.operator_filling", 
			"users.name AS users_name", 
			"filling_kemas.tanggal_dibuat", 
			"filling_kemas.terakhir_diperbarui", 
			"filling_kemas.shift", 
			"shift.shift AS shift_shift", 
			"filling_kemas.line", 
			"line.line AS line_line", 
			"filling_kemas.produk", 
			"produk.kode AS produk_kode", 
			"filling_kemas.batch_ruah", 
			"filling_kemas.batch_kemas", 
			"filling_kemas.berat_bulk", 
			"filling_kemas.target_sachet", 
			"filling_kemas.counter_sachet", 
			"filling_kemas.sachet_percentage_final", 
			"filling_kemas.nc_bulk", 
			"filling_kemas.nc_sachet_kosong", 
			"filling_kemas.nc_sachet_isi", 
			"filling_kemas.waste_foil", 
			"filling_kemas.waste_sachet_filling", 
			"filling_kemas.edit_by", 
			"filling_kemas.status", 
			"filling_kemas.actual_pack", 
			"filling_kemas.waste_pack_lain");
		$pagination = $this->get_pagination(15); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				filling_kemas.operator_filling LIKE ? OR 
				filling_kemas.tanggal_dibuat LIKE ? OR 
				filling_kemas.terakhir_diperbarui LIKE ? OR 
				filling_kemas.shift LIKE ? OR 
				filling_kemas.line LIKE ? OR 
				filling_kemas.produk LIKE ? OR 
				filling_kemas.batch_ruah LIKE ? OR 
				filling_kemas.batch_kemas LIKE ? OR 
				filling_kemas.berat_bulk LIKE ? OR 
				filling_kemas.target_sachet LIKE ? OR 
				filling_kemas.counter_sachet LIKE ? OR 
				filling_kemas.sachet_percentage_final LIKE ? OR 
				filling_kemas.edit_by LIKE ? OR 
				filling_kemas.status LIKE ? OR 
				filling_kemas.actual_pack LIKE ? OR 
				filling_kemas.waste_pack_lain LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "filling_kemas/search.php";
		}
		$db->join("users", "filling_kemas.operator_filling = users.id", "INNER");
		$db->join("shift", "filling_kemas.shift = shift.id", "INNER");
		$db->join("line", "filling_kemas.line = line.id", "INNER");
		$db->join("produk", "filling_kemas.produk = produk.id", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("filling_kemas.id", ORDER_TYPE);
		}
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->filling_kemas_line)){
			$val = $request->filling_kemas_line;
			$db->where("filling_kemas.line", $val , "=");
		}
		if(!empty($request->filling_kemas_shift)){
			$val = $request->filling_kemas_shift;
			$db->where("filling_kemas.shift", $val , "=");
		}
		if(!empty($request->filling_kemas_produk)){
			$val = $request->filling_kemas_produk;
			$db->where("filling_kemas.produk", $val , "=");
		}
		if(!empty($request->filling_kemas_batch_kemas)){
			$val = $request->filling_kemas_batch_kemas;
			$db->where("filling_kemas.batch_kemas", $val , "=");
		}
		if(!empty($request->filling_kemas_status)){
			$val = $request->filling_kemas_status;
			$db->where("filling_kemas.status", $val , "=");
		}
		if(!empty($request->filling_kemas_tanggal)){
			$val = $request->filling_kemas_tanggal;
			$db->where("filling_kemas.tanggal", $val , "=");
		}
		if(!empty($request->filling_kemas_bulan)){
			$val = $request->filling_kemas_bulan;
			$db->where("filling_kemas.bulan", $val , "=");
		}
		if(!empty($request->filling_kemas_tahun)){
			$val = $request->filling_kemas_tahun;
			$db->where("filling_kemas.tahun", $val , "=");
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
		$page_title = $this->view->page_title = "Filling Kemas";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("filling_kemas/filling.php", $data); //render the full page
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function kemas($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("filling_kemas.id", 
			"cartoning.name AS cartoning_name", 
			"wrapping.name AS wrapping_name", 
			"filling_kemas.tanggal_dibuat", 
			"filling_kemas.terakhir_diperbarui", 
			"filling_kemas.shift", 
			"shift.shift AS shift_shift", 
			"filling_kemas.line", 
			"line.line AS line_line", 
			"filling_kemas.produk", 
			"produk.kode AS produk_kode", 
			"filling_kemas.batch_kemas", 
			"filling_kemas.target_pack", 
			"filling_kemas.counter_pack", 
			"filling_kemas.proper_pack", 
			"filling_kemas.under_pack", 
			"filling_kemas.over_pack", 
			"filling_kemas.percentage_pack_final", 
			"filling_kemas.nc_sachet_nabrak", 
			"filling_kemas.nc_pack_kosng", 
			"filling_kemas.nc_opp", 
			"filling_kemas.tambahan_pack", 
			"filling_kemas.tanggal", 
			"filling_kemas.bulan", 
			"filling_kemas.tahun", 
			"filling_kemas.waste_foil", 
			"filling_kemas.waste_sachet", 
			"filling_kemas.waste_pack", 
			"filling_kemas.waste_sachet_filling", 
			"filling_kemas.waste_sachet_packing", 
			"filling_kemas.edit_by", 
			"filling_kemas.status", 
			"filling_kemas.actual_pack", 
			"filling_kemas.waste_pack_lain");
		$pagination = $this->get_pagination(15); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				filling_kemas.operator_filling LIKE ? OR 
				cartoning.name LIKE ? OR 
				wrapping.name LIKE ? OR 
				filling_kemas.tanggal_dibuat LIKE ? OR 
				filling_kemas.terakhir_diperbarui LIKE ? OR 
				filling_kemas.shift LIKE ? OR 
				filling_kemas.line LIKE ? OR 
				filling_kemas.produk LIKE ? OR 
				filling_kemas.batch_ruah LIKE ? OR 
				filling_kemas.batch_kemas LIKE ? OR 
				filling_kemas.berat_bulk LIKE ? OR 
				filling_kemas.target_pack LIKE ? OR 
				filling_kemas.counter_pack LIKE ? OR 
				filling_kemas.proper_pack LIKE ? OR 
				filling_kemas.under_pack LIKE ? OR 
				filling_kemas.over_pack LIKE ? OR 
				filling_kemas.percentage_pack_final LIKE ? OR 
				filling_kemas.nc_sachet_nabrak LIKE ? OR 
				filling_kemas.nc_pack_kosng LIKE ? OR 
				filling_kemas.nc_opp LIKE ? OR 
				filling_kemas.tambahan_pack LIKE ? OR 
				filling_kemas.tanggal LIKE ? OR 
				filling_kemas.bulan LIKE ? OR 
				filling_kemas.tahun LIKE ? OR 
				filling_kemas.waste_foil LIKE ? OR 
				filling_kemas.waste_sachet LIKE ? OR 
				filling_kemas.waste_pack LIKE ? OR 
				filling_kemas.waste_sachet_filling LIKE ? OR 
				filling_kemas.waste_sachet_packing LIKE ? OR 
				filling_kemas.edit_by LIKE ? OR 
				filling_kemas.status LIKE ? OR 
				filling_kemas.actual_pack LIKE ? OR 
				filling_kemas.waste_pack_lain LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "filling_kemas/search.php";
		}
		$db->join("shift", "filling_kemas.shift = shift.id", "INNER");
		$db->join("line", "filling_kemas.line = line.id", "INNER");
		$db->join("produk", "filling_kemas.produk = produk.id", "INNER");
		$db->join("users AS cartoning", "filling_kemas.operator_cartoning = cartoning.id", "INNER");
		$db->join("users AS wrapping", "filling_kemas.operator_wrapping = wrapping.id", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("filling_kemas.id", ORDER_TYPE);
		}
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->filling_kemas_line)){
			$val = $request->filling_kemas_line;
			$db->where("filling_kemas.line", $val , "=");
		}
		if(!empty($request->filling_kemas_shift)){
			$val = $request->filling_kemas_shift;
			$db->where("filling_kemas.shift", $val , "=");
		}
		if(!empty($request->filling_kemas_produk)){
			$val = $request->filling_kemas_produk;
			$db->where("filling_kemas.produk", $val , "=");
		}
		if(!empty($request->filling_kemas_batch_kemas)){
			$val = $request->filling_kemas_batch_kemas;
			$db->where("filling_kemas.batch_kemas", $val , "=");
		}
		if(!empty($request->filling_kemas_status)){
			$val = $request->filling_kemas_status;
			$db->where("filling_kemas.status", $val , "=");
		}
		if(!empty($request->filling_kemas_tanggal)){
			$val = $request->filling_kemas_tanggal;
			$db->where("filling_kemas.tanggal", $val , "=");
		}
		if(!empty($request->filling_kemas_bulan)){
			$val = $request->filling_kemas_bulan;
			$db->where("filling_kemas.bulan", $val , "=");
		}
		if(!empty($request->filling_kemas_tahun)){
			$val = $request->filling_kemas_tahun;
			$db->where("filling_kemas.tahun", $val , "=");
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
		$page_title = $this->view->page_title = "Filling Kemas";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("filling_kemas/kemas.php", $data); //render the full page
	}
	/**
     * Insert new record to the database table
	 * @param $formdata array() from $_POST
     * @return BaseView
     */
	function add_filling($formdata = null){
		if($formdata){
			$db = $this->GetModel();
			$tablename = $this->tablename;
			$request = $this->request;
			//fillable fields
			$fields = $this->fields = array("operator_filling","shift","line","produk","batch_ruah","batch_kemas","berat_bulk","target_sachet","target_pack","counter_sachet","sachet_percentage_final","nc_bulk","nc_sachet_kosong","nc_sachet_isi","operator_cartoning","operator_wrapping","percentage_pack_final","edit_by");
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'operator_filling' => 'required',
				'shift' => 'required',
				'line' => 'required',
				'produk' => 'required',
				'batch_ruah' => 'required|max_len,5|min_len,5',
				'batch_kemas' => 'required|max_len,5|min_len,5',
				'berat_bulk' => 'required|max_len,7|min_len,6',
				'target_sachet' => 'required|numeric',
				'target_pack' => 'required|numeric',
				'counter_sachet' => 'required|numeric|max_numeric,500000',
				'sachet_percentage_final' => 'required',
				'nc_bulk' => 'required',
				'nc_sachet_kosong' => 'required',
				'nc_sachet_isi' => 'required',
			);
			$this->sanitize_array = array(
				'operator_filling' => 'sanitize_string',
				'shift' => 'sanitize_string',
				'line' => 'sanitize_string',
				'produk' => 'sanitize_string',
				'batch_ruah' => 'sanitize_string',
				'batch_kemas' => 'sanitize_string',
				'berat_bulk' => 'sanitize_string',
				'target_sachet' => 'sanitize_string',
				'target_pack' => 'sanitize_string',
				'counter_sachet' => 'sanitize_string',
				'sachet_percentage_final' => 'sanitize_string',
				'nc_bulk' => 'sanitize_string',
				'nc_sachet_kosong' => 'sanitize_string',
				'nc_sachet_isi' => 'sanitize_string',
			);
			$this->filter_vals = true; //set whether to remove empty fields
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['operator_cartoning'] = "273";
$modeldata['operator_wrapping'] = "273";
$modeldata['edit_by'] = "Filling";
			$modeldata['tanggal_dibuat'] = datetime_now();
			if($this->validated()){
				$rec_id = $this->rec_id = $db->insert($tablename, $modeldata);
				if($rec_id){
					$this->write_to_log("add", "true");
		# Statement to execute after adding record
		$db->rawQuery("INSERT INTO history_filkem (operator_filling, tanggal_dibuat, terakhir_diperbarui, shift, line, produk, batch_ruah, batch_kemas, berat_bulk, target_sachet, counter_sachet, sachet_percentage_final, nc_bulk, nc_sachet_kosong, nc_sachet_isi, operator_cartoning, operator_wrapping, target_pack, edit_by, tanggal, bulan, tahun, waste_foil, waste_sachet, waste_sachet_filling, waste_sachet_packing, waste_pack, waste_pack_lain, status, filkem_id) 
               SELECT operator_filling, tanggal_dibuat, terakhir_diperbarui, shift, line, produk, batch_ruah, batch_kemas, berat_bulk, target_sachet, counter_sachet, sachet_percentage_final, nc_bulk, nc_sachet_kosong, nc_sachet_isi, operator_cartoning, operator_wrapping, target_pack, edit_by, tanggal, bulan, tahun, waste_foil, waste_sachet, waste_sachet_filling, waste_sachet_packing, waste_pack, waste_pack_lain, status, id AS filkem_id
               FROM filling_kemas 
               WHERE id = ?", [$rec_id]);
		# End of after add statement
					$this->set_flash_msg("Record added successfully", "success");
					return	$this->redirect("filling_kemas/filling_view/$rec_id");
				}
				else{
					$this->set_page_error();
				}
			}
		}
		$page_title = $this->view->page_title = "Add New Filling Kemas";
		$this->render_view("filling_kemas/add_filling.php");
	}
	/**
     * View record detail 
	 * @param $rec_id (select record by table primary key) 
     * @param $value value (select record by value of field name(rec_id))
     * @return BaseView
     */
	function filling_view($rec_id = null, $value = null){
		$request = $this->request;
		$db = $this->GetModel();
		$rec_id = $this->rec_id = urldecode($rec_id);
		$tablename = $this->tablename;
		$fields = array("filling_kemas.id", 
			"filling_kemas.operator_filling", 
			"users.name AS users_name", 
			"filling_kemas.tanggal_dibuat", 
			"filling_kemas.terakhir_diperbarui", 
			"filling_kemas.shift", 
			"shift.shift AS shift_shift", 
			"filling_kemas.line", 
			"line.line AS line_line", 
			"filling_kemas.produk", 
			"produk.kode AS produk_kode", 
			"filling_kemas.batch_ruah", 
			"filling_kemas.batch_kemas", 
			"filling_kemas.berat_bulk", 
			"filling_kemas.status");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("filling_kemas.id", $rec_id);; //select record based on primary key
		}
		$db->join("users", "filling_kemas.operator_filling = users.id", "INNER");
		$db->join("shift", "filling_kemas.shift = shift.id", "INNER");
		$db->join("line", "filling_kemas.line = line.id", "INNER");
		$db->join("produk", "filling_kemas.produk = produk.id", "INNER");  
		$record = $db->getOne($tablename, $fields );
		if($record){
			$this->write_to_log("view", "true");
			$page_title = $this->view->page_title = "View  Filling Kemas";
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
		return $this->render_view("filling_kemas/filling_view.php", $record);
	}
	/**
     * View record detail 
	 * @param $rec_id (select record by table primary key) 
     * @param $value value (select record by value of field name(rec_id))
     * @return BaseView
     */
	function kemas_view($rec_id = null, $value = null){
		$request = $this->request;
		$db = $this->GetModel();
		$rec_id = $this->rec_id = urldecode($rec_id);
		$tablename = $this->tablename;
		$fields = array("filling_kemas.id", 
			"filling_kemas.tanggal_dibuat", 
			"filling_kemas.terakhir_diperbarui", 
			"filling_kemas.shift", 
			"shift.shift AS shift_shift", 
			"filling_kemas.line", 
			"line.line AS line_line", 
			"filling_kemas.produk", 
			"produk.kode AS produk_kode", 
			"filling_kemas.batch_kemas", 
			"filling_kemas.status");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("filling_kemas.id", $rec_id);; //select record based on primary key
		}
		$db->join("shift", "filling_kemas.shift = shift.id", "INNER");
		$db->join("line", "filling_kemas.line = line.id", "INNER");
		$db->join("produk", "filling_kemas.produk = produk.id", "INNER");  
		$record = $db->getOne($tablename, $fields );
		if($record){
			$this->write_to_log("view", "true");
			$page_title = $this->view->page_title = "View  Filling Kemas";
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
		return $this->render_view("filling_kemas/kemas_view.php", $record);
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function filling_list_view($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("filling_kemas.id", 
			"filling.name AS filling_name", 
			"filling_kemas.target_sachet", 
			"filling_kemas.counter_sachet", 
			"filling_kemas.sachet_percentage_final", 
			"filling_kemas.nc_bulk", 
			"filling_kemas.nc_sachet_kosong", 
			"filling_kemas.nc_sachet_isi", 
			"filling_kemas.tanggal", 
			"filling_kemas.bulan", 
			"filling_kemas.tahun", 
			"filling_kemas.waste_foil", 
			"filling_kemas.waste_sachet", 
			"filling_kemas.waste_pack", 
			"filling_kemas.waste_sachet_filling", 
			"filling_kemas.waste_sachet_packing", 
			"filling_kemas.edit_by", 
			"filling_kemas.status", 
			"filling_kemas.actual_pack", 
			"filling_kemas.waste_pack_lain");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				filling.name LIKE ? OR 
				filling_kemas.target_sachet LIKE ? OR 
				filling_kemas.counter_sachet LIKE ? OR 
				filling_kemas.sachet_percentage_final LIKE ? OR 
				filling_kemas.nc_bulk LIKE ? OR 
				filling_kemas.nc_sachet_kosong LIKE ? OR 
				filling_kemas.nc_sachet_isi LIKE ? OR 
				filling_kemas.tanggal LIKE ? OR 
				filling_kemas.bulan LIKE ? OR 
				filling_kemas.tahun LIKE ? OR 
				filling_kemas.waste_foil LIKE ? OR 
				filling_kemas.waste_sachet LIKE ? OR 
				filling_kemas.waste_pack LIKE ? OR 
				filling_kemas.waste_sachet_filling LIKE ? OR 
				filling_kemas.waste_sachet_packing LIKE ? OR 
				filling_kemas.edit_by LIKE ? OR 
				filling_kemas.status LIKE ? OR 
				filling_kemas.actual_pack LIKE ? OR 
				filling_kemas.waste_pack_lain LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "filling_kemas/search.php";
		}
		$db->join("users AS filling", "filling_kemas.operator_filling = filling.id", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("filling_kemas.id", ORDER_TYPE);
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
		$page_title = $this->view->page_title = "Filling Kemas";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("filling_kemas/filling_list_view.php", $data); //render the full page
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function kemas_list_view($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("filling_kemas.id", 
			"cartoning.name AS cartoning_name", 
			"wrapping.name AS wrapping_name", 
			"filling_kemas.target_pack", 
			"filling_kemas.counter_pack", 
			"filling_kemas.proper_pack", 
			"filling_kemas.under_pack", 
			"filling_kemas.over_pack", 
			"filling_kemas.percentage_pack_final", 
			"filling_kemas.nc_sachet_nabrak", 
			"filling_kemas.nc_pack_kosng", 
			"filling_kemas.nc_opp", 
			"filling_kemas.tambahan_pack", 
			"filling_kemas.tahun", 
			"filling_kemas.waste_foil", 
			"filling_kemas.waste_sachet", 
			"filling_kemas.waste_pack", 
			"filling_kemas.waste_sachet_filling", 
			"filling_kemas.waste_sachet_packing", 
			"filling_kemas.edit_by", 
			"filling_kemas.status", 
			"filling_kemas.actual_pack", 
			"filling_kemas.waste_pack_lain");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				cartoning.name LIKE ? OR 
				wrapping.name LIKE ? OR 
				filling_kemas.target_pack LIKE ? OR 
				filling_kemas.counter_pack LIKE ? OR 
				filling_kemas.proper_pack LIKE ? OR 
				filling_kemas.under_pack LIKE ? OR 
				filling_kemas.over_pack LIKE ? OR 
				filling_kemas.percentage_pack_final LIKE ? OR 
				filling_kemas.nc_sachet_nabrak LIKE ? OR 
				filling_kemas.nc_pack_kosng LIKE ? OR 
				filling_kemas.nc_opp LIKE ? OR 
				filling_kemas.tambahan_pack LIKE ? OR 
				filling_kemas.tahun LIKE ? OR 
				filling_kemas.waste_foil LIKE ? OR 
				filling_kemas.waste_sachet LIKE ? OR 
				filling_kemas.waste_pack LIKE ? OR 
				filling_kemas.waste_sachet_filling LIKE ? OR 
				filling_kemas.waste_sachet_packing LIKE ? OR 
				filling_kemas.edit_by LIKE ? OR 
				filling_kemas.status LIKE ? OR 
				filling_kemas.actual_pack LIKE ? OR 
				filling_kemas.waste_pack_lain LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "filling_kemas/search.php";
		}
		$db->join("users AS cartoning", "filling_kemas.operator_cartoning = cartoning.id", "INNER");
		$db->join("users AS wrapping", "filling_kemas.operator_wrapping = wrapping.id", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("filling_kemas.id", ORDER_TYPE);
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
		$page_title = $this->view->page_title = "Filling Kemas";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("filling_kemas/kemas_list_view.php", $data); //render the full page
	}
	/**
     * Update table record with formdata
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
     * @return array
     */
	function filling_edit($rec_id = null, $formdata = null){
		$request = $this->request;
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		 //editable fields
		$fields = $this->fields = array("id","operator_filling","shift","line","produk","batch_ruah","batch_kemas","berat_bulk","target_sachet","counter_sachet","sachet_percentage_final","nc_bulk","nc_sachet_kosong","nc_sachet_isi","target_pack","percentage_pack_final");
		if($formdata){
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'operator_filling' => 'required',
				'shift' => 'required',
				'line' => 'required',
				'produk' => 'required',
				'batch_ruah' => 'required|max_len,5|min_len,5',
				'batch_kemas' => 'required|max_len,5|min_len,5',
				'berat_bulk' => 'required|max_len,7|min_len,6',
				'target_sachet' => 'required|numeric',
				'counter_sachet' => 'required|numeric|max_numeric,500000',
				'sachet_percentage_final' => 'required',
				'nc_bulk' => 'required',
				'nc_sachet_kosong' => 'required',
				'nc_sachet_isi' => 'required',
				'target_pack' => 'required',
			);
			$this->sanitize_array = array(
				'operator_filling' => 'sanitize_string',
				'shift' => 'sanitize_string',
				'line' => 'sanitize_string',
				'produk' => 'sanitize_string',
				'batch_ruah' => 'sanitize_string',
				'batch_kemas' => 'sanitize_string',
				'berat_bulk' => 'sanitize_string',
				'target_sachet' => 'sanitize_string',
				'counter_sachet' => 'sanitize_string',
				'sachet_percentage_final' => 'sanitize_string',
				'nc_bulk' => 'sanitize_string',
				'nc_sachet_kosong' => 'sanitize_string',
				'nc_sachet_isi' => 'sanitize_string',
				'target_pack' => 'sanitize_string',
			);
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['terakhir_diperbarui'] = datetime_now();
			if($this->validated()){
		# Statement to execute after adding record
		$db->rawQueryOne("UPDATE filling_kemas SET edit_by = ? WHERE id = ?", ['Filling', $rec_id]);
		# End of before update statement
				$db->where("filling_kemas.id", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				if($bool && $numRows){
					$this->write_to_log("edit", "true");
		# Statement to execute after adding record
			$db->rawQuery("
    UPDATE filling_kemas 
    SET status = 
        CASE 
        WHEN percentage_pack_final >= 99 THEN 'Done'
        WHEN sachet_percentage_final >= 90 AND percentage_pack_final < 99 THEN 'Halfway'
        ELSE 'Ongoing'
        END
    WHERE id = '$rec_id'
");
$db->rawQuery("INSERT INTO history_filkem (operator_filling, tanggal_dibuat, terakhir_diperbarui, shift, line, produk, batch_ruah, batch_kemas, berat_bulk, target_sachet, counter_sachet, sachet_percentage_final, nc_bulk, nc_sachet_kosong, nc_sachet_isi, operator_cartoning, operator_wrapping, target_pack, counter_pack, proper_pack, under_pack, over_pack, percentage_pack_final, nc_sachet_nabrak, nc_pack_kosng, nc_opp, tambahan_pack, edit_by, tanggal, bulan, tahun, waste_foil, waste_sachet, waste_sachet_filling, waste_sachet_packing, waste_pack, waste_pack_lain, status, filkem_id) 
               SELECT operator_filling, tanggal_dibuat, terakhir_diperbarui, shift, line, produk, batch_ruah, batch_kemas, berat_bulk, target_sachet, counter_sachet, sachet_percentage_final, nc_bulk, nc_sachet_kosong, nc_sachet_isi, operator_cartoning, operator_wrapping, target_pack, counter_pack, proper_pack, under_pack, over_pack, percentage_pack_final, nc_sachet_nabrak, nc_pack_kosng, nc_opp, tambahan_pack, edit_by, tanggal, bulan, tahun, waste_foil, waste_sachet, waste_sachet_filling, waste_sachet_packing, waste_pack, waste_pack_lain, status, id AS filkem_id
               FROM filling_kemas 
               WHERE id = ?", [$rec_id]);
		# End of after update statement
					$this->set_flash_msg("Record updated successfully", "success");
					return $this->redirect("filling_kemas/filling_view/$rec_id");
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
						return	$this->redirect("filling_kemas/filling_view/$rec_id");
					}
				}
			}
		}
		$db->where("filling_kemas.id", $rec_id);;
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = "Edit  Filling Kemas";
		if(!$data){
			$this->set_page_error();
		}
		return $this->render_view("filling_kemas/filling_edit.php", $data);
	}
	/**
     * Update table record with formdata
	 * @param $rec_id (select record by table primary key)
	 * @param $formdata array() from $_POST
     * @return array
     */
	function kemas_edit($rec_id = null, $formdata = null){
		$request = $this->request;
		$db = $this->GetModel();
		$this->rec_id = $rec_id;
		$tablename = $this->tablename;
		 //editable fields
		$fields = $this->fields = array("id","shift","line","produk","batch_kemas","sachet_percentage_final","operator_cartoning","operator_wrapping","target_pack","counter_pack","proper_pack","under_pack","over_pack","percentage_pack_final","nc_sachet_nabrak","nc_pack_kosng","nc_opp","tambahan_pack");
		if($formdata){
			$postdata = $this->format_request_data($formdata);
			$this->rules_array = array(
				'shift' => 'required',
				'line' => 'required',
				'produk' => 'required',
				'batch_kemas' => 'required|max_len,5|min_len,5',
				'operator_cartoning' => 'required',
				'operator_wrapping' => 'required',
				'target_pack' => 'required|numeric',
				'counter_pack' => 'required|numeric|max_numeric,70000',
				'proper_pack' => 'required|numeric',
				'under_pack' => 'required|numeric',
				'over_pack' => 'required|numeric',
				'percentage_pack_final' => 'required',
				'nc_sachet_nabrak' => 'required',
				'nc_pack_kosng' => 'required',
				'nc_opp' => 'required',
				'tambahan_pack' => 'required',
			);
			$this->sanitize_array = array(
				'shift' => 'sanitize_string',
				'line' => 'sanitize_string',
				'produk' => 'sanitize_string',
				'batch_kemas' => 'sanitize_string',
				'operator_cartoning' => 'sanitize_string',
				'operator_wrapping' => 'sanitize_string',
				'target_pack' => 'sanitize_string',
				'counter_pack' => 'sanitize_string',
				'proper_pack' => 'sanitize_string',
				'under_pack' => 'sanitize_string',
				'over_pack' => 'sanitize_string',
				'percentage_pack_final' => 'sanitize_string',
				'nc_sachet_nabrak' => 'sanitize_string',
				'nc_pack_kosng' => 'sanitize_string',
				'nc_opp' => 'sanitize_string',
				'tambahan_pack' => 'sanitize_string',
			);
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			$modeldata['terakhir_diperbarui'] = datetime_now();
			if($this->validated()){
		# Statement to execute after adding record
		$db->rawQueryOne("UPDATE filling_kemas SET edit_by = ? WHERE id = ?", ['Packing', $rec_id]);
		# End of before update statement
				$db->where("filling_kemas.id", $rec_id);;
				$bool = $db->update($tablename, $modeldata);
				$numRows = $db->getRowCount(); //number of affected rows. 0 = no record field updated
				if($bool && $numRows){
					$this->write_to_log("edit", "true");
		# Statement to execute after adding record
			$db->rawQuery("
    UPDATE filling_kemas 
    SET status = 
        CASE 
        WHEN percentage_pack_final >= 99 THEN 'Done'
        WHEN sachet_percentage_final >= 90 AND percentage_pack_final < 99 THEN 'Halfway'
        ELSE 'Ongoing'
        END
    WHERE id = '$rec_id'
");
$db->rawQuery("INSERT INTO history_filkem (operator_filling, tanggal_dibuat, terakhir_diperbarui, shift, line, produk, batch_ruah, batch_kemas, berat_bulk, target_sachet, counter_sachet, sachet_percentage_final, nc_bulk, nc_sachet_kosong, nc_sachet_isi, operator_cartoning, operator_wrapping, target_pack, counter_pack, proper_pack, under_pack, over_pack, percentage_pack_final, nc_sachet_nabrak, nc_pack_kosng, nc_opp, tambahan_pack, edit_by, tanggal, bulan, tahun, waste_foil, waste_sachet, waste_sachet_filling, waste_sachet_packing, waste_pack, waste_pack_lain, status, filkem_id) 
               SELECT operator_filling, tanggal_dibuat, terakhir_diperbarui, shift, line, produk, batch_ruah, batch_kemas, berat_bulk, target_sachet, counter_sachet, sachet_percentage_final, nc_bulk, nc_sachet_kosong, nc_sachet_isi, operator_cartoning, operator_wrapping, target_pack, counter_pack, proper_pack, under_pack, over_pack, percentage_pack_final, nc_sachet_nabrak, nc_pack_kosng, nc_opp, tambahan_pack, edit_by, tanggal, bulan, tahun, waste_foil, waste_sachet, waste_sachet_filling, waste_sachet_packing, waste_pack, waste_pack_lain, status, id AS filkem_id
               FROM filling_kemas 
               WHERE id = ?", [$rec_id]);
		# End of after update statement
					$this->set_flash_msg("Record updated successfully", "success");
					return $this->redirect("filling_kemas/kemas_view/$rec_id");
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
						return	$this->redirect("filling_kemas/kemas_view/$rec_id");
					}
				}
			}
		}
		$db->where("filling_kemas.id", $rec_id);;
		$data = $db->getOne($tablename, $fields);
		$page_title = $this->view->page_title = "Edit  Filling Kemas";
		if(!$data){
			$this->set_page_error();
		}
		return $this->render_view("filling_kemas/kemas_edit.php", $data);
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function waste($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("id", 
			"status", 
			"actual_pack", 
			"waste_pack_lain");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				filling_kemas.id LIKE ? OR 
				filling_kemas.operator_filling LIKE ? OR 
				filling_kemas.tanggal_dibuat LIKE ? OR 
				filling_kemas.shift LIKE ? OR 
				filling_kemas.line LIKE ? OR 
				filling_kemas.produk LIKE ? OR 
				filling_kemas.batch_ruah LIKE ? OR 
				filling_kemas.batch_kemas LIKE ? OR 
				filling_kemas.berat_bulk LIKE ? OR 
				filling_kemas.target_sachet LIKE ? OR 
				filling_kemas.counter_sachet LIKE ? OR 
				filling_kemas.sachet_percentage_final LIKE ? OR 
				filling_kemas.nc_bulk LIKE ? OR 
				filling_kemas.nc_sachet_kosong LIKE ? OR 
				filling_kemas.nc_sachet_isi LIKE ? OR 
				filling_kemas.operator_cartoning LIKE ? OR 
				filling_kemas.operator_wrapping LIKE ? OR 
				filling_kemas.target_pack LIKE ? OR 
				filling_kemas.counter_pack LIKE ? OR 
				filling_kemas.proper_pack LIKE ? OR 
				filling_kemas.under_pack LIKE ? OR 
				filling_kemas.over_pack LIKE ? OR 
				filling_kemas.percentage_pack_final LIKE ? OR 
				filling_kemas.nc_sachet_nabrak LIKE ? OR 
				filling_kemas.nc_pack_kosng LIKE ? OR 
				filling_kemas.nc_opp LIKE ? OR 
				filling_kemas.tambahan_pack LIKE ? OR 
				filling_kemas.terakhir_diperbarui LIKE ? OR 
				filling_kemas.tanggal LIKE ? OR 
				filling_kemas.bulan LIKE ? OR 
				filling_kemas.tahun LIKE ? OR 
				filling_kemas.waste_foil LIKE ? OR 
				filling_kemas.waste_sachet LIKE ? OR 
				filling_kemas.waste_pack LIKE ? OR 
				filling_kemas.waste_sachet_filling LIKE ? OR 
				filling_kemas.waste_sachet_packing LIKE ? OR 
				filling_kemas.edit_by LIKE ? OR 
				filling_kemas.status LIKE ? OR 
				filling_kemas.actual_pack LIKE ? OR 
				filling_kemas.waste_pack_lain LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "filling_kemas/search.php";
		}
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("filling_kemas.id", ORDER_TYPE);
		}
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->filling_kemas_line)){
			$val = $request->filling_kemas_line;
			$db->where("filling_kemas.line", $val , "=");
		}
		if(!empty($request->filling_kemas_produk)){
			$val = $request->filling_kemas_produk;
			$db->where("filling_kemas.produk", $val , "=");
		}
		if(!empty($request->filling_kemas_batch_kemas)){
			$val = $request->filling_kemas_batch_kemas;
			$db->where("filling_kemas.batch_kemas", $val , "=");
		}
		if(!empty($request->filling_kemas_nc_sachet_kosong)){
			$val = $request->filling_kemas_nc_sachet_kosong;
			$db->where("filling_kemas.nc_sachet_kosong", $val , "=");
		}
		if(!empty($request->filling_kemas_nc_sachet_isi)){
			$val = $request->filling_kemas_nc_sachet_isi;
			$db->where("filling_kemas.nc_sachet_isi", $val , "=");
		}
		if(!empty($request->filling_kemas_nc_sachet_nabrak)){
			$val = $request->filling_kemas_nc_sachet_nabrak;
			$db->where("filling_kemas.nc_sachet_nabrak", $val , "=");
		}
		if(!empty($request->filling_kemas_nc_pack_kosng)){
			$val = $request->filling_kemas_nc_pack_kosng;
			$db->where("filling_kemas.nc_pack_kosng", $val , "=");
		}
		if(!empty($request->filling_kemas_bulan)){
			$val = $request->filling_kemas_bulan;
			$db->where("filling_kemas.bulan", $val , "=");
		}
		if(!empty($request->filling_kemas_tahun)){
			$val = $request->filling_kemas_tahun;
			$db->where("filling_kemas.tahun", $val , "=");
		}
		if(!empty($request->filling_kemas_tanggal)){
			$val = $request->filling_kemas_tanggal;
			$db->where("filling_kemas.tanggal", $val , "=");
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
		$page_title = $this->view->page_title = "Waste";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("filling_kemas/waste.php", $data); //render the full page
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	/**
 */
function pencapaian($fieldname = null, $fieldvalue = null){
    $request   = $this->request;
    $db        = $this->GetModel();
    $tablename = $this->tablename;

    // ── Tangkap tanggal ──────────────────────────────────────────────────────
    if(!empty($_GET['tanggal'])){
        $_SESSION['pencapaian_date'] = $_GET['tanggal'];
    }
    if(empty($_SESSION['pencapaian_date'])){
        $_SESSION['pencapaian_date'] = date('Y-m-d');
    }
    $tanggal_laporan = $_SESSION['pencapaian_date'];

    // ── Ambil semua filkem_id yang punya aktivitas di hari T ─────────────────
    // Trigger: DATE(history_filkem.terakhir_diperbarui) = tanggal_laporan
    $db_ids = $this->GetModel();
    $id_rows = $db_ids->rawQuery("
        SELECT DISTINCT filkem_id
        FROM   history_filkem
        WHERE  DATE(terakhir_diperbarui) = ?
    ", [$tanggal_laporan]);
    $active_ids = array_column($id_rows, 'filkem_id');

    // ── Carry-over: batch terakhir per line sebelum hari ini ─────────────────
    // Tiap line selalu tampil batch terakhirnya (apapun status) agar tidak kosong.
    // Tidak mengubah KPI / output / history — semua itu tetap pakai $active_ids.
    $exclude_ids_sql = empty($active_ids)
        ? '(0)'
        : '(' . implode(',', array_map('intval', $active_ids)) . ')';
    $carry_over_ids  = [];
    $carry_over_recs = [];
    try {
        $co_rows = $this->GetModel()->rawQuery("
            SELECT DISTINCT hf.filkem_id
            FROM   history_filkem hf
            JOIN   filling_kemas  fk ON hf.filkem_id = fk.id
            WHERE  hf.filkem_id NOT IN $exclude_ids_sql
            AND    DATE(hf.terakhir_diperbarui) < ?
            AND    hf.terakhir_diperbarui = (
                SELECT MAX(hf2.terakhir_diperbarui)
                FROM   history_filkem hf2
                JOIN   filling_kemas  fk2 ON hf2.filkem_id = fk2.id
                WHERE  fk2.line = fk.line
                AND    hf2.filkem_id NOT IN $exclude_ids_sql
                AND    DATE(hf2.terakhir_diperbarui) < ?
            )
        ", [$tanggal_laporan, $tanggal_laporan]);
        $carry_over_ids = array_column($co_rows ?: [], 'filkem_id');
    } catch(Exception $e) {}

    // ── Query records filling_kemas berdasarkan filkem_id aktif ──────────────
    $records = [];
    if(!empty($active_ids)){
        $db_rec = $this->GetModel();
        $db_rec->join("line",   "filling_kemas.line = line.id",     "INNER");
        $db_rec->join("produk", "filling_kemas.produk = produk.id", "INNER");
        $db_rec->join("shift",  "filling_kemas.shift = shift.id",   "INNER");
        $db_rec->where("filling_kemas.id", $active_ids, "IN");
        $db_rec->orderBy("line.line", "ASC");
        $records = $db_rec->get($tablename, null, array(
            "filling_kemas.id",
            "filling_kemas.tanggal_dibuat",
            "filling_kemas.line",
            "line.line AS line_line",
            "filling_kemas.produk",
            "produk.kode AS produk_kode",
            "filling_kemas.batch_ruah",
            "filling_kemas.batch_kemas",
            "filling_kemas.target_sachet",
            "filling_kemas.counter_sachet",
            "filling_kemas.target_pack",
            "filling_kemas.counter_pack",
            "filling_kemas.sachet_percentage_final",
            "filling_kemas.percentage_pack_final",
            "filling_kemas.waste_foil",
            "filling_kemas.waste_sachet",
            "filling_kemas.waste_pack",
            "filling_kemas.waste_sachet_filling",
            "filling_kemas.waste_sachet_packing",
            "filling_kemas.status",
            "filling_kemas.shift",
            "shift.shift AS shift_shift",
            "filling_kemas.tanggal",
        ));
    }

    // ── Fetch detail records carry-over ───────────────────────────────────────
    if (!empty($carry_over_ids)) {
        try {
            $db_co = $this->GetModel();
            $db_co->join("line",   "filling_kemas.line = line.id",     "INNER");
            $db_co->join("produk", "filling_kemas.produk = produk.id", "INNER");
            $db_co->join("shift",  "filling_kemas.shift = shift.id",   "INNER");
            $db_co->where("filling_kemas.id", $carry_over_ids, "IN");
            $db_co->orderBy("line.line", "ASC");
            $carry_over_recs = $db_co->get($tablename, null, [
                "filling_kemas.id",        "filling_kemas.tanggal_dibuat",
                "filling_kemas.line",      "line.line AS line_line",
                "filling_kemas.produk",    "produk.kode AS produk_kode",
                "filling_kemas.batch_ruah","filling_kemas.batch_kemas",
                "filling_kemas.target_sachet",        "filling_kemas.counter_sachet",
                "filling_kemas.target_pack",          "filling_kemas.counter_pack",
                "filling_kemas.sachet_percentage_final",
                "filling_kemas.percentage_pack_final",
                "filling_kemas.waste_foil",           "filling_kemas.waste_sachet",
                "filling_kemas.waste_pack",           "filling_kemas.waste_sachet_filling",
                "filling_kemas.waste_sachet_packing", "filling_kemas.status",
                "filling_kemas.shift",     "shift.shift AS shift_shift",
                "filling_kemas.tanggal",
            ]) ?: [];
        } catch(Exception $e) {}
    }

    // ── Kelompokkan per line (ambil record paling prioritas statusnya) ────────
    $lines_data      = [];
    $status_priority = ['Ongoing' => 3, 'Halfway' => 2, 'Done' => 1];
    foreach($records as $r){
        $ln = $r['line_line'];
        if(!isset($lines_data[$ln])){
            $lines_data[$ln] = $r;
        } else {
            $existing_prio = $status_priority[$lines_data[$ln]['status']] ?? 0;
            $new_prio      = $status_priority[$r['status']] ?? 0;
            if($new_prio > $existing_prio){
                $lines_data[$ln] = $r;
            }
        }
    }

    // ── Sisipkan carry-over untuk line yang tidak punya data hari ini ─────────
    // SQL menjamin 1 batch per line (paling terakhir aktif). KPI tidak berubah.
    foreach ($carry_over_recs as $co) {
        $ln = $co['line_line'];
        if (!isset($lines_data[$ln])) {
            $lines_data[$ln] = $co;
        }
    }

    // ── Semua line aktif saja ─────────────────────────────────────────────────
    $all_lines_raw = $this->GetModel()->rawQuery("SELECT line FROM line WHERE is_active = 1 ORDER BY line ASC");
    $all_lines     = array_column($all_lines_raw ?: [], 'line');

    // ── OUTPUT PER LINE — dari history_filkem.terakhir_diperbarui ────────────
    $output_per_line = [];
    if(!empty($active_ids)){
        $db_out = $this->GetModel();
        $output_rows = $db_out->rawQuery("
            SELECT
                l.line                                          AS line_line,
                hf.filkem_id,
                hf.batch_kemas,

                MAX(CASE
                    WHEN DATE(hf.terakhir_diperbarui) = ?
                    THEN hf.counter_pack
                    ELSE NULL
                END)                                           AS counter_hari_ini,

                COALESCE(MAX(CASE
                    WHEN DATE(hf.terakhir_diperbarui) < ?
                    THEN hf.counter_pack
                    ELSE NULL
                END), 0)                                       AS counter_sebelumnya

            FROM history_filkem hf
            JOIN filling_kemas  fk ON hf.filkem_id = fk.id
            JOIN line            l  ON fk.line      = l.id

            WHERE hf.filkem_id IN (
                SELECT DISTINCT filkem_id
                FROM   history_filkem
                WHERE  DATE(terakhir_diperbarui) = ?
            )

            GROUP BY l.line, hf.filkem_id, hf.batch_kemas
        ", [$tanggal_laporan, $tanggal_laporan, $tanggal_laporan]);

        foreach($output_rows as $row){
            $ln         = $row['line_line'];
            $kontribusi = max(0, (int)$row['counter_hari_ini'] - (int)$row['counter_sebelumnya']);
            $output_per_line[$ln] = ($output_per_line[$ln] ?? 0) + $kontribusi;
        }
    }

    // ── TARGET PACK PER LINE — SUM dari semua batch aktif di hari T ──────────
    $target_pack_per_line = [];
    foreach($records as $r){
        $ln = $r['line_line'];
        $target_pack_per_line[$ln] = ($target_pack_per_line[$ln] ?? 0) + (int)$r['target_pack'];
    }

    // ── KPI ─────────────────────────────────────────────────────────────────
    $total_produksi = array_sum($output_per_line); // output real dari history_filkem
    $target_kpi     = array_sum($target_pack_per_line);
    $batch_selesai  = 0;
    $lines_aktif    = [];
    foreach($records as $r){
        if($r['status'] === 'Done') $batch_selesai++;
        $lines_aktif[$r['line_line']] = true;
    }
    $line_stopped = 0;
    foreach($all_lines as $ln){
        if(!isset($lines_aktif[$ln])) $line_stopped++;
    }

    $next_batch_per_line      = [];
    $next_batch_db2           = [];
    $next_batch_manual        = [];
    $next_batch_source        = [];
    $next_batch_item_per_line = [];
    $db2_debug_info           = [];

    $running_batches = [];
    foreach ($lines_data as $ld) {
        $bk = $ld['batch_kemas'] ?? null;
        if ($bk && $bk !== '') {
            $running_batches[$bk] = true;
        }
    }

    // Nilai default agar tetap berfungsi meski DB2 tidak tersedia
    $line_group_map = [
        'A' => 'PEBJF-Chimei', 'B' => 'PEBJF-Chimei', 'K' => 'PEBJF-Chimei', 'L' => 'PEBJF-Chimei',
        'C' => 'PEBJF-Toyo',
        'D' => 'PEBJF-STV', 'E' => 'PEBJF-STV', 'F' => 'PEBJF-STV',
        'G' => 'PEBJF-STV', 'H' => 'PEBJF-STV', 'J' => 'PEBJF-STV',
        'M' => 'Varian', 'N' => 'Varian', 'S' => 'Varian',
        'T' => 'Varian', 'P' => 'Varian', 'MF1' => 'Varian', 'MF2' => 'Varian',
        'R' => 'W-items',
    ];
    $queues        = ['PEBJF-Chimei' => [], 'PEBJF-Toyo' => [], 'PEBJF-STV' => [], 'Varian' => [], 'W-items' => []];
    $ptr           = ['PEBJF-Chimei' => 0,  'PEBJF-Toyo' => 0,  'PEBJF-STV' => 0,  'Varian' => 0,  'W-items' => 0];
    $item_code_map = [];

    try {
        $db_bt = $this->GetModelDB2();
        $warehouse_table = 'warehouse_data';
        $warehouse_batch_column = 'batch_number';
        $warehouse_sub_department_filter = "AND sub_department = 'warehouse'";

        $detect_warehouse_column = function($db, $table, array $columns) {
            foreach ($columns as $col) {
                $check = $db->rawQuery("SHOW COLUMNS FROM {$table} LIKE ?", [$col]);
                if (!empty($check)) {
                    return $col;
                }
            }
            return null;
        };

        $detected_batch_column = $detect_warehouse_column($db_bt, $warehouse_table, ['batch_number', 'batch']);
        if ($detected_batch_column) {
            $warehouse_batch_column = $detected_batch_column;
        }
        $warehouse_batch_field = "`{$warehouse_batch_column}`";

        // ── Debug: ambil 5 baris sample dari warehouse_data ──────────────────
        $sample_columns = ["product_type", "item_code", "{$warehouse_batch_field} AS batch_number", "sub_department"];
        $wh_sample = $db_bt->rawQuery(
            "SELECT " . implode(', ', $sample_columns) . " FROM {$warehouse_table} LIMIT 5"
        );
        $db2_debug_info['sample'] = $wh_sample ?: [];

        // ── Debug: cek nilai item_code yang ada untuk product_type = kemas ────
        $item_code_check = $db_bt->rawQuery(
            "SELECT DISTINCT item_code, COUNT(*) as cnt
             FROM   {$warehouse_table}
             WHERE  product_type = 'kemas'
             {$warehouse_sub_department_filter}
             GROUP  BY item_code
             LIMIT  20"
        );
        $db2_debug_info['item_codes_staging'] = $item_code_check ?: [];

        // ── Exclude: semua batch_kemas yang sudah ada di filling_kemas (DB1) ─────
        // Exclude Done maupun yang masih running — Done tidak boleh muncul lagi
        $db1_rows    = $this->GetModel()->rawQuery(
    		"SELECT DISTINCT batch_kemas FROM filling_kemas
     		WHERE  batch_kemas IS NOT NULL
     		AND    batch_kemas != ''"
		);
		$db1_batches = array_column($db1_rows ?: [], 'batch_kemas');

        $ex_clause = '';
        $ex_params = [];
        if (!empty($db1_batches)) {
            $ph        = implode(',', array_fill(0, count($db1_batches), '?'));
            $ex_clause = "AND {$warehouse_batch_field} NOT IN ($ph)";
            $ex_params = $db1_batches;
        }

        // ── Helper: ambil antrian FIFO dari warehouse_data ───────────────────
        $fetch_queue = function(string $item_filter) use ($db_bt, $ex_clause, $ex_params, $warehouse_table, $warehouse_batch_field, $warehouse_sub_department_filter) : array {
            $sql = "SELECT {$warehouse_batch_field} AS batch_number, item_code, step_1
                    FROM   {$warehouse_table}
                    WHERE  product_type = 'kemas'
                    {$warehouse_sub_department_filter}
                    AND    {$item_filter}
                    {$ex_clause}
                    ORDER  BY {$warehouse_batch_field} ASC";
            $rows = $db_bt->rawQuery($sql, !empty($ex_params) ? $ex_params : null);
            return $rows ?: [];
        };

        // ── Ambil antrian FIFO per grup ──────────────────────────────────────
        // item_code di DB: 'PEBJF - Chimei', 'PEBJF - STV', 'PEBJF - Toyo', dsb.
        // REPLACE spasi supaya 'PEBJF - CHIMEI' → 'PEBJF-CHIMEI' lalu cocokkan
        $q_chimei_rows = $fetch_queue("REPLACE(UPPER(item_code),' ','') LIKE '%PEBJF%CHIMEI%'");
        $q_toyo_rows   = $fetch_queue("REPLACE(UPPER(item_code),' ','') LIKE '%PEBJF%TOYO%'");
        $q_stv_rows    = $fetch_queue("REPLACE(UPPER(item_code),' ','') LIKE '%PEBJF%STV%'");
        $q_varian_rows = $fetch_queue("UPPER(item_code) NOT LIKE 'PEBJF%' AND UPPER(item_code) NOT LIKE 'W%'");
        $q_w_rows      = $fetch_queue("UPPER(item_code) LIKE 'W%'");

        // Buat map batch_number → item_code dari semua antrian DB2
        $item_code_map = [];
        $all_queue_rows = array_merge($q_chimei_rows, $q_toyo_rows, $q_stv_rows, $q_varian_rows, $q_w_rows);
        foreach ($all_queue_rows as $row) {
            $item_code_map[$row['batch_number']] = $row['item_code'] ?? null;
        }

        // ── Simpan histori ke daily_sheets_app_blank.next_batch (DB1) ─────────
        // Sekali tersimpan, data tetap ada walau baris di warehouse_data hilang
        try {
            if (!empty($all_queue_rows)) {
                $db1 = $this->GetModel();
                $db1->rawQuery(
                    "CREATE TABLE IF NOT EXISTS next_batch (
                        id         INT(11) NOT NULL AUTO_INCREMENT,
                        batch_code VARCHAR(50) NOT NULL,
                        produk     VARCHAR(100) NOT NULL,
                        tanggal    VARCHAR(20) NOT NULL,
                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        PRIMARY KEY (id),
                        UNIQUE KEY uq_batch_code (batch_code)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8",
                    []
                );
                $existing_rows = $db1->rawQuery("SELECT batch_code FROM next_batch");
                $existing_set  = array_flip(array_column($existing_rows ?: [], 'batch_code'));

                foreach ($all_queue_rows as $row) {
                    $batch_code = $row['batch_number'] ?? null;
                    $produk     = $row['item_code'] ?? null;
                    $tanggal    = $row['step_1'] ?? null;
                    if (!$batch_code || $produk === null || $tanggal === null) { continue; }
                    if (isset($existing_set[$batch_code])) { continue; }

                    $db1->rawQuery(
                        "INSERT INTO next_batch (batch_code, produk, tanggal, created_at, updated_at)
                         VALUES (?, ?, ?, NOW(), NOW())",
                        [$batch_code, $produk, $tanggal]
                    );
                    $existing_set[$batch_code] = true;
                }
            }
        } catch (Exception $e) {
            $db2_debug_info['next_batch_history_error'] = $e->getMessage();
        }

        // Konversi ke array batch_number saja
        $q_chimei = array_column($q_chimei_rows, 'batch_number');
        $q_toyo   = array_column($q_toyo_rows,   'batch_number');
        $q_stv    = array_column($q_stv_rows,    'batch_number');
        $q_varian = array_column($q_varian_rows, 'batch_number');
        $q_w      = array_column($q_w_rows,      'batch_number');

        $db2_debug_info['excluded_count']  = count($db1_batches);
        $db2_debug_info['q_chimei_count']  = count($q_chimei);
        $db2_debug_info['q_toyo_count']    = count($q_toyo);
        $db2_debug_info['q_stv_count']     = count($q_stv);
        $db2_debug_info['q_varian_count']  = count($q_varian);
        $db2_debug_info['q_w_count']       = count($q_w);
        $db2_debug_info['q_chimei']        = array_slice($q_chimei, 0, 8);
        $db2_debug_info['q_toyo']          = array_slice($q_toyo,   0, 8);
        $db2_debug_info['q_stv']           = array_slice($q_stv,    0, 8);
        $db2_debug_info['q_varian']        = array_slice($q_varian, 0, 8);
        $db2_debug_info['q_w']             = array_slice($q_w,      0, 8);

        // ── Mapping line → key queue ─────
        // A,B,K,L → Chimei | C → Toyo | D,E,F,G,H,J → STV
        // M,N,S,T,P → Varian (non-PEBJF) | R → W-items
        $line_group_map = [
            'A' => 'PEBJF-Chimei', 'B' => 'PEBJF-Chimei',
            'K' => 'PEBJF-Chimei', 'L' => 'PEBJF-Chimei',
            'C' => 'PEBJF-Toyo',
            'D' => 'PEBJF-STV', 'E' => 'PEBJF-STV', 'F' => 'PEBJF-STV',
            'G' => 'PEBJF-STV', 'H' => 'PEBJF-STV', 'J' => 'PEBJF-STV',
            'M' => 'Varian', 'N' => 'Varian', 'S' => 'Varian',
            'T' => 'Varian', 'P' => 'Varian', 'MF1' => 'Varian', 'MF2' => 'Varian',
            'R' => 'W-items',
        ];
        $db2_debug_info['line_group_map'] = $line_group_map;

        // ── Gabungkan antrian ke dalam array berindeks key ────────────────────
        $queues = [
            'PEBJF-Chimei' => $q_chimei,
            'PEBJF-Toyo'   => $q_toyo,
            'PEBJF-STV'    => $q_stv,
            'Varian'       => $q_varian,
            'W-items'      => $q_w,
        ];

        // Pointer FIFO per grup (maju per line agar tiap line dapat batch unik)
        $ptr = [
            'PEBJF-Chimei' => 0,
            'PEBJF-Toyo'   => 0,
            'PEBJF-STV'    => 0,
            'Varian'       => 0,
            'W-items'      => 0,
        ];

    } catch (Exception $e) {
        $db2_debug_info['exception'] = $e->getMessage();
    }

    // ── Override manual dari next_batch_manual (DB1, di luar try DB2) ────────
    $manual_overrides = [];
    try {
        $mo_rows = $this->GetModel()->rawQuery(
            "SELECT line, batch_kode, produk_id FROM next_batch_manual WHERE tanggal = ?",
            [$tanggal_laporan]
        );
        foreach (($mo_rows ?: []) as $mo) {
            $manual_overrides[$mo['line']] = [
                'batch_kode' => $mo['batch_kode'],
                'produk_id'  => $mo['produk_id'] ?? null,
            ];
        }
    } catch (Exception $e) {
        $db2_debug_info['manual_override_error'] = $e->getMessage();
    }

    // ── Kumpulkan batch yang sudah Done di filling_kemas (untuk hapus override) ─
    $done_batches_set = [];
    try {
        $done_rows = $this->GetModel()->rawQuery(
            "SELECT DISTINCT batch_kemas FROM filling_kemas
             WHERE batch_kemas IS NOT NULL AND batch_kemas != '' AND status = 'Done'"
        );
        $done_batches_set = array_flip(array_column($done_rows ?: [], 'batch_kemas'));
    } catch(Exception $e) {}

    // ── Hapus override yang batch-nya sudah running atau sudah Done ───────────
    foreach ($manual_overrides as $ln => $entry) {
        $bk = $entry['batch_kode'];
        if (isset($running_batches[$bk]) || isset($done_batches_set[$bk])) {
            try {
                $this->GetModel()->rawQuery(
                    "DELETE FROM next_batch_manual WHERE tanggal = ? AND line = ?",
                    [$tanggal_laporan, $ln]
                );
            } catch (Exception $e) {}
            unset($manual_overrides[$ln]);
        }
    }

    // ── Gabungkan auto (DB2) + manual per line ────────────────────────────────
    foreach ($all_lines as $ln) {
        $group      = $line_group_map[$ln] ?? 'Varian';
        $auto_batch = null;
        while (isset($queues[$group][$ptr[$group]])) {
            $candidate = $queues[$group][$ptr[$group]];
            $ptr[$group]++;
            if (!isset($running_batches[$candidate])) { $auto_batch = $candidate; break; }
        }
        $next_batch_db2[$ln] = $auto_batch;

        if (isset($manual_overrides[$ln])) {
            $next_batch_per_line[$ln] = $manual_overrides[$ln]['batch_kode'];
            $next_batch_manual[$ln]   = $manual_overrides[$ln];
            $next_batch_source[$ln]   = 'manual';
        } else {
            $next_batch_per_line[$ln] = $auto_batch;
            $next_batch_source[$ln]   = 'auto';
        }

        $nb_kode = $next_batch_per_line[$ln] ?? null;
        $next_batch_item_per_line[$ln] = $nb_kode ? ($item_code_map[$nb_kode] ?? null) : null;
    }

    $db2_debug_info['next_batch_per_line'] = $next_batch_per_line;
    $db2_debug_info['next_batch_source']   = $next_batch_source;

    $data = new stdClass;
    $data->records              = $records;
    $data->lines_data           = $lines_data;
    $data->tanggal              = $tanggal_laporan;
    $data->all_lines            = $all_lines;
    $data->output_per_line      = $output_per_line;
    $data->target_pack_per_line = $target_pack_per_line;
    $data->total_produksi       = $total_produksi;
    $data->target_kpi           = $target_kpi;
    $data->batch_selesai        = $batch_selesai;
    $data->line_stopped         = $line_stopped;
    $data->next_batch_per_line      = $next_batch_per_line;
    $data->next_batch_item_per_line = $next_batch_item_per_line;
    $data->db2_debug_info           = $db2_debug_info;
    $data->next_batch_db2           = $next_batch_db2;
    $data->next_batch_manual        = $next_batch_manual;
    $data->next_batch_source        = $next_batch_source;
    $data->running_batches          = array_keys($running_batches);

    if($db->getLastError()){
        $this->set_page_error();
    }

    // Query DB3: breakdown data per line untuk tanggal ini
    $breakdown_by_line = [];
    try {
        $db3     = $this->GetModelDB3();

        $bd_rows = $db3->rawQuery(
            "SELECT REPLACE(l.line_name, 'Line_', '') AS line_key,
                    f.laporan_masuk, f.laporan_tutup, f.catatan_op, f.durasi_breakdown
             FROM tabel_breakdown_fillkem f
             JOIN line l ON f.line_id = l.id
             WHERE DATE(f.laporan_masuk) = ?
             ORDER BY f.line_id, f.laporan_masuk ASC",
            [$tanggal_laporan]
        );
        foreach(($bd_rows ?: []) as $bd){
            $ln  = $bd['line_key'];
            $ts   = $bd['laporan_masuk'];
            $te   = $bd['laporan_tutup'];
            $dur  = $bd['durasi_breakdown'] ?? null;
            if($dur && $dur !== '0' && $dur !== '00:00:00'){
                $lost = $dur;
            } else {
                $sec  = ($ts && $te) ? max(0, strtotime($te) - strtotime($ts)) : 0;
                $h    = floor($sec / 3600);
                $m    = floor(($sec % 3600) / 60);
                $lost = $sec > 0 ? ($h > 0 ? "{$h}j " : '') . "{$m} mnt" : '—';
            }
            $breakdown_by_line[$ln][] = [
                'jam_start' => $ts ? date('H:i', strtotime($ts)) : '—',
                'jam_end'   => $te ? date('H:i', strtotime($te)) : '—',
                'breakdown' => $bd['catatan_op'] ?? '—',
                'lost_time' => $lost,
            ];
        }
    } catch(Exception $e) {
    }
    $data->breakdown_by_line = $breakdown_by_line;

    // ── Ambil manual mesin off dari mesin_off_harian ─────────────────────────
    $mesin_off_db = [];
    try {
        $mo_rows = $db->rawQuery(
            "SELECT id, line, jam_start, jam_end, keterangan, dibuat_oleh
             FROM mesin_off_harian
             WHERE tanggal = ?
             ORDER BY line, jam_start ASC",
            [$tanggal_laporan]
        );
        foreach(($mo_rows ?: []) as $mo){
            $mesin_off_db[$mo['line']][] = [
                'id'     => (int)$mo['id'],
                'start'  => $mo['jam_start'],
                'end'    => $mo['jam_end'],
                'alasan' => $mo['keterangan'],
            ];
        }
    } catch(Exception $e) {}
    $data->mesin_off_db = $mesin_off_db;

    // ── Ambil target_produk & target_capaian dari tabel produk ───────────────
    $produk_targets_db = [];
    try {
        $pt_rows = $db->rawQuery(
            "SELECT kode, target_produk, target_capaian FROM produk WHERE kode IS NOT NULL AND kode != ''"
        );
        foreach(($pt_rows ?: []) as $pt){
            $produk_targets_db[$pt['kode']] = [
                'target_produk'  => (float)($pt['target_produk']  ?? 1.2),
                'target_capaian' => (float)($pt['target_capaian'] ?? 31250),
            ];
        }
    } catch(Exception $e) {}
    $data->produk_targets_db = $produk_targets_db;

    // ── Load data monitoring manual: produk, shift, batching, BR ─────────────
    $mon_all_produk  = [];
    $mon_all_shift   = [];
    $mon_batching_db = [];
    $mon_br_db       = [];
    try {
        $mon_all_produk  = $db->rawQuery("SELECT id, kode FROM produk ORDER BY kode") ?: [];
        $mon_all_shift   = $db->rawQuery("SELECT id, shift FROM shift ORDER BY id")   ?: [];
        $mon_batching_db = $db->rawQuery(
            "SELECT id, produk, produk_id, shift_id, aktual FROM monitoring
             WHERE tanggal=? AND jenis='batching' ORDER BY id ASC",
            [$tanggal_laporan]
        ) ?: [];
        $mon_br_db = $db->rawQuery(
            "SELECT id, produk, produk_id, aktual FROM monitoring
             WHERE tanggal=? AND jenis='br_setor_qa' ORDER BY id ASC",
            [$tanggal_laporan]
        ) ?: [];
    } catch(Exception $e) {}
    $data->mon_all_produk  = $mon_all_produk;
    $data->mon_all_shift   = $mon_all_shift;
    $data->mon_batching_db = $mon_batching_db;
    $data->mon_br_db       = $mon_br_db;

    // ── Load data monitoring manual: sections 1-4 ─────────────────────────────
    $mon_tipping_db     = [];
    $mon_tipping_api_db = [];
    $mon_spare_api_db   = [];
    $mon_rm_tip_db      = [];
    $mon_rm_tim_db      = [];
    $mon_spare_db       = [];
    try {
        $mon_tipping_db = $db->rawQuery(
            "SELECT m.id, m.produk, s.shift AS shift_name, m.shift_id, m.aktual, m.total, m.note
             FROM monitoring m LEFT JOIN shift s ON m.shift_id = s.id
             WHERE m.tanggal=? AND m.jenis='tipping' ORDER BY m.id ASC",
            [$tanggal_laporan]
        ) ?: [];
        // Auto-sync Tipping + Spare Bulk dari Batch Reporter API / IBC Center (1x fetch)
        $this->sync_monitoring_from_batch_reporter($db, $tanggal_laporan);
        $mon_tipping_api_db = $db->rawQuery(
            "SELECT m.id, m.produk, m.aktual, m.note, m.shift_id, s.shift AS shift_name
             FROM monitoring m LEFT JOIN shift s ON m.shift_id = s.id
             WHERE m.tanggal=? AND m.jenis='tipping_api' ORDER BY m.id ASC",
            [$tanggal_laporan]
        ) ?: [];
        $mon_rm_tip_db = $db->rawQuery(
            "SELECT m.id, m.produk, s.shift AS shift_name, m.shift_id, m.aktual, m.total, m.note
             FROM monitoring m LEFT JOIN shift s ON m.shift_id = s.id
             WHERE m.tanggal=? AND m.jenis='rm_siap_tipping' ORDER BY m.id ASC",
            [$tanggal_laporan]
        ) ?: [];
        $mon_rm_tim_db = $db->rawQuery(
            "SELECT m.id, m.produk, s.shift AS shift_name, m.shift_id, m.aktual, m.total, m.note
             FROM monitoring m LEFT JOIN shift s ON m.shift_id = s.id
             WHERE m.tanggal=? AND m.jenis='rm_siap_timbang' ORDER BY m.id ASC",
            [$tanggal_laporan]
        ) ?: [];
        $mon_spare_api_db = $db->rawQuery(
            "SELECT id, produk, aktual, note
             FROM monitoring WHERE tanggal=? AND jenis='spare_bulk_api' ORDER BY id ASC",
            [$tanggal_laporan]
        ) ?: [];
        $mon_spare_db = $db->rawQuery(
            "SELECT id, produk, aktual, total, note
             FROM monitoring WHERE tanggal=? AND jenis='spare_bulk' ORDER BY id ASC",
            [$tanggal_laporan]
        ) ?: [];
    } catch(Exception $e) {}

    // Auto-import dari batch_tracker (DB2): insert atau update RM siap tipping
    try {
        $db_bt2 = $this->GetModelDB2();
        $db2_rm_tip = $db_bt2->rawQuery(
            "SELECT item_code,
                    GROUP_CONCAT(batch_number ORDER BY batch_number SEPARATOR ', ') AS aktual_batches
             FROM production_data
             WHERE sub_department = 'ready for tipping'
               AND DATE(step_5) = ?
             GROUP BY item_code
             ORDER BY item_code",
            [$tanggal_laporan]
        ) ?: [];
        if (!empty($db2_rm_tip)) {
            $existing_map = [];
            foreach ($mon_rm_tip_db as $row) {
                $existing_map[strtolower($row['produk'])] = $row;
            }
            $changed = false;
            foreach ($db2_rm_tip as $r) {
                $produk = trim($r['item_code'] ?? '');
                $aktual = trim($r['aktual_batches'] ?? '');
                if ($produk === '' && $aktual === '') continue;
                $key = strtolower($produk);
                if (isset($existing_map[$key])) {
                    if ($existing_map[$key]['aktual'] !== $aktual) {
                        $db->rawQuery(
                            "UPDATE monitoring SET aktual=? WHERE id=?",
                            [$aktual, $existing_map[$key]['id']]
                        );
                        $changed = true;
                    }
                } else {
                    $db->rawQuery(
                        "INSERT INTO monitoring (tanggal, jenis, produk, shift_id, aktual, note) VALUES (?,?,?,?,?,?)",
                        [$tanggal_laporan, 'rm_siap_tipping', $produk, null, $aktual, null]
                    );
                    $changed = true;
                }
            }
            if ($changed) {
                $mon_rm_tip_db = $db->rawQuery(
                    "SELECT m.id, m.produk, s.shift AS shift_name, m.shift_id, m.aktual, m.total, m.note
                     FROM monitoring m LEFT JOIN shift s ON m.shift_id = s.id
                     WHERE m.tanggal=? AND m.jenis='rm_siap_tipping' ORDER BY m.id ASC",
                    [$tanggal_laporan]
                ) ?: [];
            }
        }
    } catch(Exception $e) {}

    // Auto-import dari batch_tracker (DB2): insert atau update RM siap timbang
    try {
        if (!isset($db_bt2)) $db_bt2 = $this->GetModelDB2();
        $db2_rm_tim = $db_bt2->rawQuery(
            "SELECT item_code,
                    GROUP_CONCAT(batch_number ORDER BY batch_number SEPARATOR ', ') AS aktual_batches
             FROM production_data
             WHERE sub_department = 'pause'
               AND DATE(step_4) = ?
             GROUP BY item_code
             ORDER BY item_code",
            [$tanggal_laporan]
        ) ?: [];
        if (!empty($db2_rm_tim)) {
            $existing_map_tim = [];
            foreach ($mon_rm_tim_db as $row) {
                $existing_map_tim[strtolower($row['produk'])] = $row;
            }
            $changed_tim = false;
            foreach ($db2_rm_tim as $r) {
                $produk = trim($r['item_code'] ?? '');
                $aktual = trim($r['aktual_batches'] ?? '');
                if ($produk === '' && $aktual === '') continue;
                $key = strtolower($produk);
                if (isset($existing_map_tim[$key])) {
                    if ($existing_map_tim[$key]['aktual'] !== $aktual) {
                        $db->rawQuery(
                            "UPDATE monitoring SET aktual=? WHERE id=?",
                            [$aktual, $existing_map_tim[$key]['id']]
                        );
                        $changed_tim = true;
                    }
                } else {
                    $db->rawQuery(
                        "INSERT INTO monitoring (tanggal, jenis, produk, shift_id, aktual, note) VALUES (?,?,?,?,?,?)",
                        [$tanggal_laporan, 'rm_siap_timbang', $produk, null, $aktual, null]
                    );
                    $changed_tim = true;
                }
            }
            if ($changed_tim) {
                $mon_rm_tim_db = $db->rawQuery(
                    "SELECT m.id, m.produk, s.shift AS shift_name, m.shift_id, m.aktual, m.total, m.note
                     FROM monitoring m LEFT JOIN shift s ON m.shift_id = s.id
                     WHERE m.tanggal=? AND m.jenis='rm_siap_timbang' ORDER BY m.id ASC",
                    [$tanggal_laporan]
                ) ?: [];
            }
        }
    } catch(Exception $e) {}

    $data->mon_tipping_db     = $mon_tipping_db;
    $data->mon_tipping_api_db = $mon_tipping_api_db;
    $data->mon_rm_tip_db      = $mon_rm_tip_db;
    $data->mon_rm_tim_db  = $mon_rm_tim_db;
    $data->mon_spare_api_db = $mon_spare_api_db;
    $data->mon_spare_db   = $mon_spare_db;

    // ── Ambil data realtime dari opc_production (DB1) ────────────────────────
    $opc_per_line = [];
    try {
        $opc_rows = $this->GetModel()->rawQuery("
            SELECT op.TagName, op.Value
            FROM opc_production op
            INNER JOIN (
                SELECT TagName, MAX(Timestamp) AS max_ts
                FROM opc_production
                GROUP BY TagName
            ) latest ON op.TagName = latest.TagName AND op.Timestamp = latest.max_ts
        ");
        foreach (($opc_rows ?: []) as $row) {
            $tagName   = trim((string)($row['TagName'] ?? ''));
            $value     = $row['Value'];
            $tagUpper  = strtoupper($tagName);
            $clean_val = trim(preg_replace('/[^\x20-\x7E]/', '', (string)$value));

            $ln        = '';
            $suffix    = '';
            if (preg_match('/^([A-Z0-9]+)_/', $tagUpper, $matches)) {
                $ln     = $matches[1];
                $suffix = substr($tagUpper, strlen($matches[1]) + 1);
            } else {
                $suffix = $tagUpper;
            }

            if ($ln === '' && ($tagUpper === 'TOYO.NUMBER_OF_FILL' || $tagUpper === 'C_TOYO.NUMBER_OF_FILL')) {
                $ln = 'C';
                $suffix = 'TOYO.NUMBER_OF_FILL';
            }
            if ($ln === '' && ($tagUpper === 'TOYO.PRODUCT_NUMBER' || $tagUpper === 'C_TOYO.PRODUCT_NUMBER')) {
                $ln = 'C';
                $suffix = 'TOYO.PRODUCT_NUMBER';
            }

            if ($ln === 'C') {
                if ($tagUpper === 'C_TOYO.PRODUCT_NUMBER' || $tagUpper === 'TOYO.PRODUCT_NUMBER') {
                    // "EPJB FFJ49C9J NU82" → produk = word[0], batch_running = word[1]
                    $words = preg_split('/\s+/', $clean_val);
                    $opc_per_line['C']['produk']        = $words[0] ?? '';
                    $opc_per_line['C']['batch_running'] = $words[1] ?? '';
                }
                if ($tagUpper === 'C_TOYO.NUMBER_OF_FILL' || $tagUpper === 'TOYO.NUMBER_OF_FILL') {
                    $opc_per_line['C']['counter_sachet'] = $value;
                }
            } else {
                if ($suffix === 'RVS.PD_SHIFTLEADER') {
                    $opc_per_line[$ln]['produk'] = $clean_val;
                }
                if ($suffix === 'RVS.PD_PRODUCTIONNUMBER') {
                    // "JF942D JUN28" → first word, max 5 chars
                    $word = explode(' ', $clean_val)[0];
                    $opc_per_line[$ln]['batch_running'] = substr($word, 0, 5);
                }
                if ($suffix === 'RVS.PD_GOODBAGS') {
                    $opc_per_line[$ln]['counter_sachet'] = $value;
                }
            }
        }
    } catch (Exception $e) {}
    $data->opc_per_line = $opc_per_line;

    // ── Produk & Batch Running dari Batch Reporter (discharging monitor / ibc_center) ──
    $data->discharge_per_line = $this->get_discharge_per_line();

    $page_title = $this->view->page_title = "Pencapaian";
    $this->view->report_filename    = date('Y-m-d') . '-' . $page_title;
    $this->view->report_title       = $page_title;
    $this->view->report_layout      = "report_layout.php";
    $this->view->report_paper_size  = "A4";
    $this->view->report_orientation = "portrait";
    $this->render_view("filling_kemas/pencapaian.php", $data);
}
	function pencapaian_opc_json(){
		header('Content-Type: application/json');
		$opc_per_line = [];
		try {
			$opc_rows = $this->GetModel()->rawQuery("
				SELECT op.TagName, op.Value
				FROM opc_production op
				INNER JOIN (
					SELECT TagName, MAX(Timestamp) AS max_ts
					FROM opc_production
					GROUP BY TagName
				) latest ON op.TagName = latest.TagName AND op.Timestamp = latest.max_ts
			");
			foreach (($opc_rows ?: []) as $row) {
				$tagName   = trim((string)($row['TagName'] ?? ''));
				$value     = $row['Value'];
				$tagUpper  = strtoupper($tagName);
				$clean_val = trim(preg_replace('/[^\x20-\x7E]/', '', (string)$value));

				$ln        = '';
				$suffix    = '';
				if (preg_match('/^([A-Z0-9]+)_/', $tagUpper, $matches)) {
					$ln     = $matches[1];
					$suffix = substr($tagUpper, strlen($matches[1]) + 1);
				} else {
					$suffix = $tagUpper;
				}

				if ($ln === '' && ($tagUpper === 'TOYO.NUMBER_OF_FILL' || $tagUpper === 'C_TOYO.NUMBER_OF_FILL')) {
					$ln = 'C';
					$suffix = 'TOYO.NUMBER_OF_FILL';
				}
				if ($ln === '' && ($tagUpper === 'TOYO.PRODUCT_NUMBER' || $tagUpper === 'C_TOYO.PRODUCT_NUMBER')) {
					$ln = 'C';
					$suffix = 'TOYO.PRODUCT_NUMBER';
				}

				if ($ln === 'C') {
					if ($tagUpper === 'C_TOYO.PRODUCT_NUMBER' || $tagUpper === 'TOYO.PRODUCT_NUMBER') {
						$words = preg_split('/\s+/', $clean_val);
						$opc_per_line['C']['produk']        = $words[0] ?? '';
						$opc_per_line['C']['batch_running'] = $words[1] ?? '';
					}
					if ($tagUpper === 'C_TOYO.NUMBER_OF_FILL' || $tagUpper === 'TOYO.NUMBER_OF_FILL') {
						$opc_per_line['C']['counter_sachet'] = $value;
					}
				} else {
					if ($suffix === 'RVS.PD_SHIFTLEADER') {
						$opc_per_line[$ln]['produk'] = $clean_val;
					}
					if ($suffix === 'RVS.PD_PRODUCTIONNUMBER') {
						$word = explode(' ', $clean_val)[0];
						$opc_per_line[$ln]['batch_running'] = substr($word, 0, 5);
					}
					if ($suffix === 'RVS.PD_GOODBAGS') {
						$opc_per_line[$ln]['counter_sachet'] = $value;
					}
				}
			}
		} catch (Exception $e) {
			echo json_encode(['error' => $e->getMessage()]);
			return;
		}
		echo json_encode($opc_per_line);
	}

	/**
	 * AJAX: Produk & Batch Running per line dari Batch Reporter (discharge).
	 * Dipanggil berkala dari frontend - aman karena get_discharge_per_line() sudah
	 * di-cache bersama (file, TTL BATCH_REPORTER_DISCHARGE_CACHE_TTL) jadi tidak
	 * memicu HTTP request baru ke Batch Reporter di setiap panggilan.
	 */
	function pencapaian_discharge_json(){
		header('Content-Type: application/json');
		echo json_encode($this->get_discharge_per_line());
	}

	function pencapaian_bulanan($fieldname = null, $fieldvalue = null){
		$this->view->page_title = "Pencapaian Bulanan & Tahunan";
		$db = $this->GetModel();
		$view = (!empty($_GET['view']) && $_GET['view'] === 'tahunan') ? 'tahunan' : 'bulanan';
		$thn_filter = !empty($_GET['filling_kemas_tahun']) ? $_GET['filling_kemas_tahun'] : date('Y');
		if ($view === 'tahunan') {
			$rows = $db->rawQuery(
				"SELECT bulan_dimasukkan FROM target_bulanan WHERE tahun_dimasukkan = ?",
				[$thn_filter]
			);
			foreach ($rows ?: [] as $r) {
				$bln = $r['bulan_dimasukkan'];
				$done = $db->rawQueryOne(
					"SELECT COUNT(*) AS total FROM filling_kemas WHERE bulan = ? AND status = 'Done'",
					[$bln]
				);
				$actual = (int)($done['total'] ?? 0);
				$db->where('bulan_dimasukkan', $bln);
				$db->update('target_bulanan', ['actual_batch_per_bulan' => $actual]);
			}
		} else {
			$bln_filter = !empty($_GET['filling_kemas_bulan']) ? $_GET['filling_kemas_bulan'] : date('Y-m');
			$existing = $db->rawQueryOne(
				"SELECT id, target_per_bulan FROM target_bulanan WHERE bulan_dimasukkan = ?",
				[$bln_filter]
			);
			if ($existing) {
				$done = $db->rawQueryOne(
					"SELECT COUNT(*) AS total FROM filling_kemas WHERE bulan = ? AND status = 'Done'",
					[$bln_filter]
				);
				$actual = (int)($done['total'] ?? 0);
				$db->where('id', $existing['id']);
				$db->update('target_bulanan', ['actual_batch_per_bulan' => $actual]);
			}
		}
		$this->render_view("filling_kemas/pencapaian_bulanan.php", new stdClass);
	}

	/**
	 * AJAX: simpan override Next Batch manual ke tabel next_batch_manual
	 * POST: { tanggal, line, batch_kode, produk_id }
	 */
	function next_batch_manual_save($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){
			http_response_code(403);
			exit;
		}
		$tanggal    = trim($this->post->tanggal ?? '');
		$line       = trim($this->post->line ?? '');
		$batch_kode = trim($this->post->batch_kode ?? '');
		$produk_id_raw = trim($this->post->produk_id ?? '');
		$produk_id     = $produk_id_raw !== '' ? (int)$produk_id_raw : null;

		if($tanggal === '' || $line === '' || $batch_kode === ''){
			render_error('Parameter tidak lengkap');
			return;
		}

		$db = $this->GetModel();

		$running_check = $db->rawQuery(
			"SELECT id FROM filling_kemas WHERE batch_kemas = ? LIMIT 1",
			[$batch_kode]
		);
		if(!empty($running_check)){
			render_error('Batch ' . $batch_kode . ' sudah ada di kolom Batch Running. Tidak bisa dijadikan Next Batch.');
			return;
		}

		// Validate Line R / W-prefix item_code constraint
		try {
			$db_bt_val = $this->GetModelDB2();
			$batch_column = 'batch_number';
			$batch_column = ($db_bt_val->rawQuery("SHOW COLUMNS FROM warehouse_data LIKE ?", ['batch_number']) ?: []) ? 'batch_number' : 'batch';
			$batch_field = "`{$batch_column}`";
			$ic_row = $db_bt_val->rawQuery(
				"SELECT item_code FROM warehouse_data WHERE {$batch_field} = ? AND sub_department = 'warehouse' LIMIT 1",
				[$batch_kode]
			);
			if(!empty($ic_row)){
				$item_code = trim($ic_row[0]['item_code'] ?? '');
				$is_w_item = (strtoupper(substr($item_code, 0, 1)) === 'W');
				if($line === 'R' && !$is_w_item){
					render_error('Line R hanya bisa menerima batch dengan item_code awalan W. Item code batch ini: ' . $item_code);
					return;
				}
				if($line !== 'R' && $is_w_item){
					render_error('Batch dengan item_code awalan W hanya bisa masuk ke Line R. Item code: ' . $item_code);
					return;
				}
			}
		} catch(Exception $e){}

		try {
			$other_line_check = $db->rawQuery(
				"SELECT line FROM next_batch_manual WHERE tanggal = ? AND batch_kode = ? AND line != ? LIMIT 1",
				[$tanggal, $batch_kode, $line]
			);
			if(!empty($other_line_check)){
				render_error('Batch ' . $batch_kode . ' sudah diatur sebagai Next Batch untuk line ' . $other_line_check[0]['line'] . '. Satu batch hanya bisa dipakai satu line.');
				return;
			}
		} catch (Exception $e) {
		}

		try {
			$db_bt = $this->GetModelDB2();

			$running_rows = $db->rawQuery(
				"SELECT DISTINCT batch_kemas FROM filling_kemas WHERE batch_kemas IS NOT NULL AND batch_kemas != '' AND status != 'Done'"
			);
			$running_set = array_flip(array_column($running_rows ?: [], 'batch_kemas'));

			$manual_map = [];
			try {
				$mo_rows = $db->rawQuery("SELECT line, batch_kode FROM next_batch_manual WHERE tanggal = ?", [$tanggal]) ?: [];
				foreach($mo_rows as $mr){ $manual_map[$mr['line']] = $mr['batch_kode']; }
			} catch(Exception $e2){}

			$ex_params = array_keys($running_set);
			$sub_department_filter = "AND sub_department = 'warehouse'";
			$fetch_db2 = function(string $filter) use($db_bt, $ex_params, $batch_field, $sub_department_filter) {
				$ex  = $ex_params ? "AND {$batch_field} NOT IN(" . implode(',', array_fill(0, count($ex_params), '?')) . ")" : '';
				$sql = "SELECT {$batch_field} AS batch_number FROM warehouse_data
				        WHERE  product_type = 'kemas' {$sub_department_filter}
				        AND    {$filter} {$ex}
				        ORDER  BY {$batch_field} ASC";
				$rows = $db_bt->rawQuery($sql, $ex_params ?: null);
				return array_column($rows ?: [], 'batch_number');
			};

			$queues = [
				'PEBJF-CHIMEI' => $fetch_db2("REPLACE(UPPER(item_code),' ','') LIKE '%PEBJF%CHIMEI%'"),
				'PEBJF-TOYO'   => $fetch_db2("REPLACE(UPPER(item_code),' ','') LIKE '%PEBJF%TOYO%'"),
				'PEBJF-STV'    => $fetch_db2("REPLACE(UPPER(item_code),' ','') LIKE '%PEBJF%STV%'"),
				'Varian'       => $fetch_db2("REPLACE(UPPER(item_code),' ','') NOT LIKE '%PEBJF%' AND UPPER(item_code) NOT LIKE 'W%'"),
				'W-items'      => $fetch_db2("UPPER(item_code) LIKE 'W%'"),
			];

			$line_group_map = [
				'A'=>'PEBJF-CHIMEI','B'=>'PEBJF-CHIMEI','K'=>'PEBJF-CHIMEI','L'=>'PEBJF-CHIMEI',
				'C'=>'PEBJF-TOYO',
				'D'=>'PEBJF-STV','E'=>'PEBJF-STV','F'=>'PEBJF-STV','G'=>'PEBJF-STV','H'=>'PEBJF-STV','J'=>'PEBJF-STV',
				'M'=>'Varian','N'=>'Varian','S'=>'Varian','T'=>'Varian','P'=>'Varian','MF1'=>'Varian','MF2'=>'Varian',
				'R'=>'W-items',
			];
			$ptr = ['PEBJF-CHIMEI'=>0,'PEBJF-TOYO'=>0,'PEBJF-STV'=>0,'Varian'=>0,'W-items'=>0];

			$all_lines_list = array_column($db->rawQuery("SELECT line FROM line WHERE is_active = 1 ORDER BY line ASC") ?: [], 'line');

			foreach($all_lines_list as $check_ln){
				$group = $line_group_map[$check_ln] ?? 'Varian';
				$auto_batch = null;
				while(isset($queues[$group][$ptr[$group]])){
					$candidate = $queues[$group][$ptr[$group]];
					$ptr[$group]++;
					if(!isset($running_set[$candidate])){ $auto_batch = $candidate; break; }
				}
				if($check_ln === $line) continue;
				$displayed = isset($manual_map[$check_ln]) ? $manual_map[$check_ln] : $auto_batch;
				if($displayed !== null && $displayed === $batch_kode){
					$src = isset($manual_map[$check_ln]) ? 'manual' : 'auto dari DB2';
					render_error('Batch ' . $batch_kode . ' sudah ditampilkan sebagai Next Batch untuk line ' . $check_ln . ' (' . $src . ').');
					return;
				}
			}
		} catch(Exception $e){
		}

		$db->rawQuery(
			"CREATE TABLE IF NOT EXISTS next_batch_manual (
			    tanggal    VARCHAR(20) NOT NULL,
			    line       VARCHAR(10) NOT NULL,
			    batch_kode VARCHAR(50) NOT NULL,
			    produk_id  INT(11) DEFAULT NULL,
			    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			    PRIMARY KEY (tanggal, line)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8",
			[]
		);

		$existing = $db->rawQuery(
			"SELECT tanggal FROM next_batch_manual WHERE tanggal = ? AND line = ? LIMIT 1",
			[$tanggal, $line]
		);
		if(!empty($existing)){
			$db->rawQuery(
				"UPDATE next_batch_manual SET batch_kode = ?, produk_id = ?, updated_at = NOW() WHERE tanggal = ? AND line = ?",
				[$batch_kode, $produk_id, $tanggal, $line]
			);
		} else {
			$affected = $db->rawQuery(
				"INSERT INTO next_batch_manual (tanggal, line, batch_kode, produk_id) VALUES (?, ?, ?, ?)",
				[$tanggal, $line, $batch_kode, $produk_id]
			);
			if(!$affected){
				$errMsg = $db->getLastError() ?: 'INSERT gagal. Periksa permission user MySQL pada tabel next_batch_manual.';
				http_response_code(500);
				header('Content-type: application/json; charset=utf-8');
				echo json_encode(['status' => 'error', 'message' => $errMsg]);
				exit;
			}
		}

		$saved = $db->rawQuery(
			"SELECT batch_kode FROM next_batch_manual WHERE tanggal = ? AND line = ? LIMIT 1",
			[$tanggal, $line]
		);
		if(empty($saved) || $saved[0]['batch_kode'] !== $batch_kode){
			http_response_code(500);
			header('Content-type: application/json; charset=utf-8');
			echo json_encode(['status' => 'error', 'message' => 'Data tidak tersimpan di database. Periksa permission INSERT/UPDATE user MySQL.']);
			exit;
		}

		$this->tablename = 'next_batch_manual';
		$this->rec_id = "$tanggal:$line";
		$this->modeldata = ['tanggal' => $tanggal, 'line' => $line, 'batch_kode' => $batch_kode, 'produk_id' => $produk_id];
		$this->write_to_log(!empty($existing) ? 'edit' : 'add', 'true');

		render_json(['status' => 'ok', 'line' => $line, 'batch_kode' => $batch_kode]);
	}

	/**
	 * AJAX: hapus override Next Batch manual dari tabel next_batch_manual
	 * POST: { tanggal, line }
	 */
	function next_batch_manual_delete($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){
			http_response_code(403);
			exit;
		}
		$tanggal = trim($this->post->tanggal ?? '');
		$line    = trim($this->post->line ?? '');

		if($tanggal === '' || $line === ''){
			render_error('Parameter tidak lengkap');
			return;
		}

		$db = $this->GetModel();
		$db->rawQuery(
			"CREATE TABLE IF NOT EXISTS next_batch_manual (
			    tanggal    VARCHAR(20) NOT NULL,
			    line       VARCHAR(10) NOT NULL,
			    batch_kode VARCHAR(50) NOT NULL,
			    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			    PRIMARY KEY (tanggal, line)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8",
			[]
		);

		$db->rawQuery("DELETE FROM next_batch_manual WHERE tanggal = ? AND line = ?", [$tanggal, $line]);
		if($db->getLastError() && $db->getLastError()[1]){
			render_error($db->getLastError()[2] ?? 'Gagal menghapus');
		} else {
			$this->tablename = 'next_batch_manual';
			$this->rec_id = "$tanggal:$line";
			$this->modeldata = ['tanggal' => $tanggal, 'line' => $line];
			$this->write_to_log('delete', 'true');
			render_json(['status' => 'ok', 'line' => $line]);
		}
	}

	/**
	 * AJAX: simpan entri mesin off manual ke mesin_off_harian
	 * POST: { tanggal, line, jam_start, jam_end, keterangan }
	 */
	function save_mesin_off_harian($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){
			http_response_code(403);
			exit;
		}
		$tanggal    = trim($this->post->tanggal    ?? '');
		$line       = trim($this->post->line       ?? '');
		$jam_start  = trim($this->post->jam_start  ?? '');
		$jam_end    = trim($this->post->jam_end    ?? '');
		$keterangan = trim($this->post->keterangan ?? '');

		if(!$tanggal || !$line || !$jam_start || !$jam_end || !$keterangan){
			render_error('Parameter tidak lengkap');
			return;
		}

		$dibuat_oleh = defined('USER_NAME') ? USER_NAME : 'unknown';

		$db = $this->GetModel();
		$db->rawQuery(
			"INSERT INTO mesin_off_harian (tanggal, line, jam_start, jam_end, keterangan, dibuat_oleh, created_at, updated_at)
			 VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())",
			[$tanggal, $line, $jam_start, $jam_end, $keterangan, $dibuat_oleh]
		);

		if($db->getLastError() && $db->getLastError()[1]){
			render_error($db->getLastError()[2] ?? 'Gagal menyimpan');
		} else {
			$new_id = (int)$db->getLastInsertId();
			$this->tablename = 'mesin_off_harian';
			$this->rec_id = $new_id;
			$this->modeldata = ['tanggal' => $tanggal, 'line' => $line, 'jam_start' => $jam_start, 'jam_end' => $jam_end, 'keterangan' => $keterangan];
			$this->write_to_log('add', 'true');
			render_json(['status' => 'ok', 'id' => $new_id]);
		}
	}

	/**
	 * AJAX: hapus entri mesin off dari mesin_off_harian
	 * POST: { id }
	 */
	function delete_mesin_off_harian($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){
			http_response_code(403);
			exit;
		}
		$id = intval($this->post->id ?? 0);
		if($id <= 0){
			render_error('ID tidak valid');
			return;
		}

		$db = $this->GetModel();
		$db->rawQuery("DELETE FROM mesin_off_harian WHERE id = ?", [$id]);

		if($db->getLastError() && $db->getLastError()[1]){
			render_error($db->getLastError()[2] ?? 'Gagal menghapus');
		} else {
			$this->tablename = 'mesin_off_harian';
			$this->rec_id = $id;
			$this->write_to_log('delete', 'true');
			render_json(['status' => 'ok', 'id' => $id]);
		}
	}

	/**
	 * AJAX: simpan target_produk ke tabel produk
	 * POST: { updates: '[{"kode":"PEBJF","value":1.2},...]', csrf_token }
	 */
	function save_target_produk($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){ http_response_code(403); exit; }
		if(!ACL::is_allowed("filling_kemas/manage_monitoring")){
			render_error('Akses ditolak', 403); return;
		}
		$raw = trim($_POST['updates'] ?? '');
		$updates = $raw ? json_decode($raw, true) : null;
		if(empty($updates) || !is_array($updates)){
			render_error('Data tidak valid'); return;
		}
		$db = $this->GetModel();
		$applied = [];
		foreach($updates as $u){
			$kode  = trim($u['kode']  ?? '');
			$value = isset($u['value']) ? (float)$u['value'] : null;
			if(!$kode || $value === null || $value < 0) continue;
			$db->where('kode', $kode);
			$db->update('produk', ['target_produk' => $value]);
			$applied[$kode] = $value;
		}
		if(!empty($applied)){
			$this->tablename = 'produk';
			$this->rec_id = array_keys($applied);
			$this->modeldata = ['target_produk' => $applied];
			$this->write_to_log('edit', 'true');
		}
		render_json(['status' => 'ok']);
	}

	/**
	 * AJAX: simpan target_capaian ke tabel produk
	 * POST: { updates: '[{"kode":"PEBJF","value":31250},...]', csrf_token }
	 */
	function save_target_capaian($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){ http_response_code(403); exit; }
		if(!ACL::is_allowed("filling_kemas/manage_monitoring")){
			render_error('Akses ditolak', 403); return;
		}
		$raw = trim($_POST['updates'] ?? '');
		$updates = $raw ? json_decode($raw, true) : null;
		if(empty($updates) || !is_array($updates)){
			render_error('Data tidak valid'); return;
		}
		$db = $this->GetModel();
		$applied = [];
		foreach($updates as $u){
			$kode  = trim($u['kode']  ?? '');
			$value = isset($u['value']) ? (float)$u['value'] : null;
			if(!$kode || $value === null || $value <= 0) continue;
			$db->where('kode', $kode);
			$db->update('produk', ['target_capaian' => $value]);
			$applied[$kode] = $value;
		}
		if(!empty($applied)){
			$this->tablename = 'produk';
			$this->rec_id = array_keys($applied);
			$this->modeldata = ['target_capaian' => $applied];
			$this->write_to_log('edit', 'true');
		}
		render_json(['status' => 'ok']);
	}

	/**
	 * AJAX: simpan baris batching ke tabel monitoring
	 * POST: { tanggal, rows: JSON array of {produk_id, shift_id, aktual} }
	 */
	function save_monitoring_batching($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){ http_response_code(403); exit; }
		if(!ACL::is_allowed("filling_kemas/manage_monitoring")){
			render_error('Akses ditolak', 403); return;
		}
		$tanggal = trim($_POST['tanggal'] ?? '');
		if(!$tanggal || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)){
			render_error('Tanggal tidak valid'); return;
		}
		$rows = json_decode(trim($_POST['rows'] ?? '[]'), true);
		if(!is_array($rows)) $rows = [];

		$db = $this->GetModel();
		$db->rawQuery("DELETE FROM monitoring WHERE tanggal=? AND jenis='batching'", [$tanggal]);
		$errs = [];
		foreach($rows as $r){
			$produk    = trim($r['produk'] ?? '');
			$shift_id  = isset($r['shift_id']) && (int)$r['shift_id'] > 0 ? (int)$r['shift_id'] : null;
			$aktual    = trim($r['aktual'] ?? '');
			if($produk === '' && $aktual === '') continue;
			$db->rawQuery(
				"INSERT INTO monitoring (tanggal, jenis, produk, shift_id, aktual) VALUES (?,?,?,?,?)",
				[$tanggal, 'batching', $produk, $shift_id, $aktual]
			);
			$lastErr = $db->getLastError();
			if($lastErr && $lastErr[2]) $errs[] = $lastErr[2];
		}
		$this->tablename = 'monitoring';
		$this->rec_id = $tanggal;
		$this->modeldata = ['jenis' => 'batching', 'rows' => $rows];
		$this->write_to_log('edit', empty($errs) ? 'true' : 'false');
		render_json(['status' => empty($errs)?'ok':'error', 'saved'=>count($rows), 'errors'=>$errs]);
	}

	/**
	 * AJAX: simpan baris BR sudah setor QA ke tabel monitoring
	 * POST: { tanggal, rows: JSON array of {aktual, produk_id} }
	 */
	function save_monitoring_br($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){ http_response_code(403); exit; }
		if(!ACL::is_allowed("filling_kemas/manage_monitoring")){
			render_error('Akses ditolak', 403); return;
		}
		$tanggal = trim($_POST['tanggal'] ?? '');
		if(!$tanggal || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)){
			render_error('Tanggal tidak valid'); return;
		}
		$rows = json_decode(trim($_POST['rows'] ?? '[]'), true);
		if(!is_array($rows)) $rows = [];

		$db = $this->GetModel();
		$db->rawQuery("DELETE FROM monitoring WHERE tanggal=? AND jenis='br_setor_qa'", [$tanggal]);
		$errs = [];
		foreach($rows as $r){
			$aktual = trim($r['aktual'] ?? '');
			$produk = trim($r['produk'] ?? '');
			if($aktual === '' && $produk === '') continue;
			$db->rawQuery(
				"INSERT INTO monitoring (tanggal, jenis, produk, shift_id, aktual) VALUES (?,?,?,?,?)",
				[$tanggal, 'br_setor_qa', $produk, null, $aktual]
			);
			$lastErr = $db->getLastError();
			if($lastErr && $lastErr[2]) $errs[] = $lastErr[2];
		}
		$this->tablename = 'monitoring';
		$this->rec_id = $tanggal;
		$this->modeldata = ['jenis' => 'br_setor_qa', 'rows' => $rows];
		$this->write_to_log('edit', empty($errs) ? 'true' : 'false');
		render_json(['status' => empty($errs)?'ok':'error', 'saved'=>count($rows), 'errors'=>$errs]);
	}

	/**
	 * AJAX: simpan baris Tipping ke tabel monitoring
	 * POST: { tanggal, rows: JSON array of {produk, shift_id, aktual, note} }
	 */
	function save_monitoring_tipping($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){ http_response_code(403); exit; }
		if(!ACL::is_allowed("filling_kemas/manage_monitoring")){ render_error('Akses ditolak', 403); return; }
		$tanggal = trim($_POST['tanggal'] ?? '');
		if(!$tanggal || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)){ render_error('Tanggal tidak valid'); return; }
		$rows = json_decode(trim($_POST['rows'] ?? '[]'), true);
		if(!is_array($rows)) $rows = [];
		$db = $this->GetModel();
		$db->rawQuery("DELETE FROM monitoring WHERE tanggal=? AND jenis='tipping'", [$tanggal]);
		$errs = [];
		foreach($rows as $r){
			$produk   = trim($r['produk']   ?? '');
			$shift_id = isset($r['shift_id']) && (int)$r['shift_id'] > 0 ? (int)$r['shift_id'] : null;
			$aktual   = trim($r['aktual']   ?? '');
			$note     = trim($r['note']     ?? '');
			if($produk === '' && $aktual === '') continue;
			$total = $aktual ? count(array_filter(array_map('trim', explode(',', $aktual)))) : 0;
			$db->rawQuery(
				"INSERT INTO monitoring (tanggal, jenis, produk, shift_id, aktual, note) VALUES (?,?,?,?,?,?)",
				[$tanggal, 'tipping', $produk, $shift_id, $aktual, $note]
			);
			$lastErr = $db->getLastError();
			if($lastErr && $lastErr[2]) $errs[] = $lastErr[2];
		}
		$this->tablename = 'monitoring';
		$this->rec_id = $tanggal;
		$this->modeldata = ['jenis' => 'tipping', 'rows' => $rows];
		$this->write_to_log('edit', empty($errs) ? 'true' : 'false');
		render_json(['status' => empty($errs)?'ok':'error', 'saved'=>count($rows), 'errors'=>$errs]);
	}

	/**
	 * Fetch semua data dari Batch Reporter API lalu upsert untuk SEMUA tanggal
	 * yang ditemukan (bukan cuma tanggal yang sedang dilihat).
	 * Fallback ke PostgreSQL hanya untuk tanggal yang sedang dilihat.
	 */
	private function sync_monitoring_from_batch_reporter($db, $tanggal){
		$api_ok = false;

		// --- Sumber 1: Batch Reporter HTTP API — sync semua tanggal sekaligus ---
		try {
			require_once ROOT . 'helpers/BatchReporterClient.php';
			$client  = new BatchReporterClient();
			$allData = $client->fetchAllMonitoringData();
			if(!empty($allData)){
				$api_ok = true;
				foreach($allData as $date => $data){
					if(!empty($data['tipping'])){
						$rows = [];
						foreach($data['tipping'] as $item){
							$rows[] = ['item_code' => $item['material_code'], 'batch_no' => $item['batch_no']];
						}
						$this->upsert_monitoring_api($db, $date, 'tipping_api', $rows);
					}
					if(!empty($data['spare_bulk'])){
						$rows = [];
						foreach($data['spare_bulk'] as $item){
							$rows[] = ['item_code' => $item['material_code'], 'batch_no' => $item['batch_no']];
						}
						$this->upsert_monitoring_api($db, $date, 'spare_bulk_api', $rows);
					}
				}
			}
		} catch(Exception $e) {}

		// --- Sumber 2 (fallback): IBC Center PostgreSQL, hanya tanggal yang dilihat ---
		if(!$api_ok){
			$tipping_rows    = $this->fetch_ibc_pg('tip_minor', $tanggal);
			$spare_bulk_rows = $this->fetch_ibc_pg('batched', $tanggal);
			if($tipping_rows !== null)    $this->upsert_monitoring_api($db, $tanggal, 'tipping_api', $tipping_rows);
			if($spare_bulk_rows !== null) $this->upsert_monitoring_api($db, $tanggal, 'spare_bulk_api', $spare_bulk_rows);
		}
	}

	/**
	 * Ambil Produk & Batch Running per line dari Batch Reporter (endpoint discharge).
	 * Di-cache bersama (file, TTL pendek) supaya satu page load tidak memicu 1 HTTP
	 * request per line ke Batch Reporter setiap kali diakses.
	 */
	private function get_discharge_per_line(){
		$cache_file = BATCH_REPORTER_DISCHARGE_CACHE_FILE;
		if(file_exists($cache_file) && (time() - filemtime($cache_file)) < BATCH_REPORTER_DISCHARGE_CACHE_TTL){
			$cached = json_decode(file_get_contents($cache_file), true);
			if(is_array($cached)) return $cached;
		}

		try {
			$lines_raw = $this->GetModel()->rawQuery("SELECT line FROM line WHERE is_active = 1");
			$lines     = array_column($lines_raw ?: [], 'line');

			require_once ROOT . 'helpers/BatchReporterClient.php';
			$client = new BatchReporterClient();
			$discharge_per_line = $client->fetchAllDischargeLines($lines);

			file_put_contents($cache_file, json_encode($discharge_per_line), LOCK_EX);
			return $discharge_per_line;
		} catch(Exception $e) {
			// Batch Reporter tidak terjangkau - pakai cache lama walau kedaluwarsa, drpd kosong total
			if(file_exists($cache_file)){
				$cached = json_decode(file_get_contents($cache_file), true);
				if(is_array($cached)) return $cached;
			}
			return [];
		}
	}

	private function fetch_ibc_pg($status, $tanggal){
		try {
			$pg = new PDO(
				'pgsql:host=' . IBC_CENTER_HOST . ';port=' . IBC_CENTER_PORT . ';dbname=' . IBC_CENTER_DBNAME,
				IBC_CENTER_USERNAME, IBC_CENTER_PASSWORD,
				[PDO::ATTR_TIMEOUT => 5, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
			);
			$stmt = $pg->prepare(
				"SELECT item_code, batch_no
				 FROM ibc_usage_current
				 WHERE status = ?
				   AND weight_kg >= (raw->>'batch_size')::numeric - 3
				   AND (first_fill_at AT TIME ZONE ?)::date = ?::date"
			);
			$stmt->execute([$status, DEFAULT_TIMEZONE, $tanggal]);
			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} catch(Exception $e) {
			return null;
		}
	}

	private function upsert_monitoring_api($db, $tanggal, $jenis, $rows){
		$grouped = [];
		foreach($rows as $r){
			$product = trim($r['item_code'] ?? '');
			$batch   = trim($r['batch_no']  ?? '');
			if($product === '') continue;
			if(!isset($grouped[$product])) $grouped[$product] = [];
			if($batch !== '') $grouped[$product][] = $batch;
		}

		$existing = $db->rawQuery(
			"SELECT id, produk, aktual FROM monitoring WHERE tanggal=? AND jenis=?",
			[$tanggal, $jenis]
		) ?: [];
		$existing_by_produk = [];
		foreach($existing as $row){
			$existing_by_produk[$row['produk']] = $row;
		}

		foreach($grouped as $produk => $batches){
			$batches = array_unique($batches);
			if(isset($existing_by_produk[$produk])){
				$row = $existing_by_produk[$produk];
				$old_batches = array_filter(array_map('trim', explode(',', (string)$row['aktual'])));
				$merged = array_values(array_unique(array_merge($old_batches, $batches)));
				sort($merged);
				$db->rawQuery(
					"UPDATE monitoring SET aktual=? WHERE id=?",
					[implode(', ', $merged), $row['id']]
				);
			} else {
				$db->rawQuery(
					"INSERT INTO monitoring (tanggal, jenis, produk, aktual) VALUES (?,?,?,?)",
					[$tanggal, $jenis, $produk, implode(', ', $batches)]
				);
			}
		}
	}

	/**
	 * AJAX: hapus satu baris monitoring berdasarkan id (untuk baris dari API)
	 */
	function delete_monitoring_entry($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){ http_response_code(403); exit; }
		if(!ACL::is_allowed("filling_kemas/manage_monitoring")){ render_error('Akses ditolak', 403); return; }
		$id = (int)($_POST['id'] ?? 0);
		if($id < 1){ render_error('ID tidak valid'); return; }
		$db = $this->GetModel();
		$db->rawQuery("DELETE FROM monitoring WHERE id=?", [$id]);
		$this->tablename = 'monitoring';
		$this->rec_id = $id;
		$this->write_to_log('delete', 'true');
		render_json(['status' => 'ok']);
	}

	/**
	 * AJAX: update satu baris monitoring berdasarkan id
	 */
	function update_monitoring_entry($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){ http_response_code(403); exit; }
		if(!ACL::is_allowed("filling_kemas/manage_monitoring")){ render_error('Akses ditolak', 403); return; }
		$id       = (int)($_POST['id']       ?? 0);
		$aktual   = trim($_POST['aktual']    ?? '');
		$produk   = trim($_POST['produk']    ?? '');
		$note     = trim($_POST['note']      ?? '');
		$shift_id = isset($_POST['shift_id']) && (int)$_POST['shift_id'] > 0 ? (int)$_POST['shift_id'] : null;
		if($id < 1){ render_error('ID tidak valid'); return; }
		if($aktual === ''){ render_error('Aktual tidak boleh kosong'); return; }
		$total = count(array_filter(array_map('trim', explode(',', $aktual))));
		$db = $this->GetModel();
		$db->rawQuery(
			"UPDATE monitoring SET produk=?, shift_id=?, aktual=?, note=? WHERE id=?",
			[$produk, $shift_id, $aktual, $note, $id]
		);
		$this->tablename = 'monitoring';
		$this->rec_id = $id;
		$this->modeldata = ['produk' => $produk, 'shift_id' => $shift_id, 'aktual' => $aktual, 'note' => $note];
		$this->write_to_log('edit', 'true');
		render_json(['status' => 'ok', 'id' => $id, 'total' => $total]);
	}

	/**
	 * AJAX: simpan baris RM Siap Tipping ke tabel monitoring
	 */
	function save_monitoring_rm_tipping($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){ http_response_code(403); exit; }
		if(!ACL::is_allowed("filling_kemas/manage_monitoring")){ render_error('Akses ditolak', 403); return; }
		$tanggal = trim($_POST['tanggal'] ?? '');
		if(!$tanggal || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)){ render_error('Tanggal tidak valid'); return; }
		$rows = json_decode(trim($_POST['rows'] ?? '[]'), true);
		if(!is_array($rows)) $rows = [];
		$db = $this->GetModel();
		$db->rawQuery("DELETE FROM monitoring WHERE tanggal=? AND jenis='rm_siap_tipping'", [$tanggal]);
		$errs = [];
		foreach($rows as $r){
			$produk   = trim($r['produk']   ?? '');
			$shift_id = isset($r['shift_id']) && (int)$r['shift_id'] > 0 ? (int)$r['shift_id'] : null;
			$aktual   = trim($r['aktual']   ?? '');
			$note     = trim($r['note']     ?? '');
			if($produk === '' && $aktual === '') continue;
			$total = $aktual ? count(array_filter(array_map('trim', explode(',', $aktual)))) : 0;
			$db->rawQuery(
				"INSERT INTO monitoring (tanggal, jenis, produk, shift_id, aktual, note) VALUES (?,?,?,?,?,?)",
				[$tanggal, 'rm_siap_tipping', $produk, $shift_id, $aktual, $note]
			);
			$lastErr = $db->getLastError();
			if($lastErr && $lastErr[2]) $errs[] = $lastErr[2];
		}
		$this->tablename = 'monitoring';
		$this->rec_id = $tanggal;
		$this->modeldata = ['jenis' => 'rm_siap_tipping', 'rows' => $rows];
		$this->write_to_log('edit', empty($errs) ? 'true' : 'false');
		render_json(['status' => empty($errs)?'ok':'error', 'saved'=>count($rows), 'errors'=>$errs]);
	}

	/**
	 * AJAX: simpan baris RM Siap Timbang ke tabel monitoring
	 */
	function save_monitoring_rm_timbang($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){ http_response_code(403); exit; }
		if(!ACL::is_allowed("filling_kemas/manage_monitoring")){ render_error('Akses ditolak', 403); return; }
		$tanggal = trim($_POST['tanggal'] ?? '');
		if(!$tanggal || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)){ render_error('Tanggal tidak valid'); return; }
		$rows = json_decode(trim($_POST['rows'] ?? '[]'), true);
		if(!is_array($rows)) $rows = [];
		$db = $this->GetModel();
		$db->rawQuery("DELETE FROM monitoring WHERE tanggal=? AND jenis='rm_siap_timbang'", [$tanggal]);
		$errs = [];
		foreach($rows as $r){
			$produk   = trim($r['produk']   ?? '');
			$shift_id = isset($r['shift_id']) && (int)$r['shift_id'] > 0 ? (int)$r['shift_id'] : null;
			$aktual   = trim($r['aktual']   ?? '');
			$note     = trim($r['note']     ?? '');
			if($produk === '' && $aktual === '') continue;
			$total = $aktual ? count(array_filter(array_map('trim', explode(',', $aktual)))) : 0;
			$db->rawQuery(
				"INSERT INTO monitoring (tanggal, jenis, produk, shift_id, aktual, note) VALUES (?,?,?,?,?,?)",
				[$tanggal, 'rm_siap_timbang', $produk, $shift_id, $aktual, $note]
			);
			$lastErr = $db->getLastError();
			if($lastErr && $lastErr[2]) $errs[] = $lastErr[2];
		}
		$this->tablename = 'monitoring';
		$this->rec_id = $tanggal;
		$this->modeldata = ['jenis' => 'rm_siap_timbang', 'rows' => $rows];
		$this->write_to_log('edit', empty($errs) ? 'true' : 'false');
		render_json(['status' => empty($errs)?'ok':'error', 'saved'=>count($rows), 'errors'=>$errs]);
	}

	/**
	 * AJAX: simpan baris Spare Bulk ke tabel monitoring
	 */
	function save_monitoring_spare($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){ http_response_code(403); exit; }
		if(!ACL::is_allowed("filling_kemas/manage_monitoring")){ render_error('Akses ditolak', 403); return; }
		$tanggal = trim($_POST['tanggal'] ?? '');
		if(!$tanggal || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)){ render_error('Tanggal tidak valid'); return; }
		$rows = json_decode(trim($_POST['rows'] ?? '[]'), true);
		if(!is_array($rows)) $rows = [];
		$db = $this->GetModel();
		$db->rawQuery("DELETE FROM monitoring WHERE tanggal=? AND jenis='spare_bulk'", [$tanggal]);
		$errs = [];
		foreach($rows as $r){
			$produk = trim($r['produk'] ?? '');
			$aktual = trim($r['aktual'] ?? '');
			$note   = trim($r['note']   ?? '');
			if($produk === '' && $aktual === '') continue;
			$total = $aktual ? count(array_filter(array_map('trim', explode(',', $aktual)))) : 0;
			$db->rawQuery(
				"INSERT INTO monitoring (tanggal, jenis, produk, aktual, note) VALUES (?,?,?,?,?)",
				[$tanggal, 'spare_bulk', $produk, $aktual, $note]
			);
			$lastErr = $db->getLastError();
			if($lastErr && $lastErr[2]) $errs[] = $lastErr[2];
		}
		$this->tablename = 'monitoring';
		$this->rec_id = $tanggal;
		$this->modeldata = ['jenis' => 'spare_bulk', 'rows' => $rows];
		$this->write_to_log('edit', empty($errs) ? 'true' : 'false');
		render_json(['status' => empty($errs)?'ok':'error', 'saved'=>count($rows), 'errors'=>$errs]);
	}

	function tutorial($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("id", 
			"status", 
			"actual_pack", 
			"waste_pack_lain");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				filling_kemas.id LIKE ? OR 
				filling_kemas.operator_filling LIKE ? OR 
				filling_kemas.tanggal_dibuat LIKE ? OR 
				filling_kemas.shift LIKE ? OR 
				filling_kemas.line LIKE ? OR 
				filling_kemas.produk LIKE ? OR 
				filling_kemas.batch_ruah LIKE ? OR 
				filling_kemas.batch_kemas LIKE ? OR 
				filling_kemas.berat_bulk LIKE ? OR 
				filling_kemas.target_sachet LIKE ? OR 
				filling_kemas.counter_sachet LIKE ? OR 
				filling_kemas.sachet_percentage_final LIKE ? OR 
				filling_kemas.nc_bulk LIKE ? OR 
				filling_kemas.nc_sachet_kosong LIKE ? OR 
				filling_kemas.nc_sachet_isi LIKE ? OR 
				filling_kemas.operator_cartoning LIKE ? OR 
				filling_kemas.operator_wrapping LIKE ? OR 
				filling_kemas.target_pack LIKE ? OR 
				filling_kemas.counter_pack LIKE ? OR 
				filling_kemas.proper_pack LIKE ? OR 
				filling_kemas.under_pack LIKE ? OR 
				filling_kemas.over_pack LIKE ? OR 
				filling_kemas.percentage_pack_final LIKE ? OR 
				filling_kemas.nc_sachet_nabrak LIKE ? OR 
				filling_kemas.nc_pack_kosng LIKE ? OR 
				filling_kemas.nc_opp LIKE ? OR 
				filling_kemas.tambahan_pack LIKE ? OR 
				filling_kemas.terakhir_diperbarui LIKE ? OR 
				filling_kemas.tanggal LIKE ? OR 
				filling_kemas.bulan LIKE ? OR 
				filling_kemas.tahun LIKE ? OR 
				filling_kemas.waste_foil LIKE ? OR 
				filling_kemas.waste_sachet LIKE ? OR 
				filling_kemas.waste_pack LIKE ? OR 
				filling_kemas.waste_sachet_filling LIKE ? OR 
				filling_kemas.waste_sachet_packing LIKE ? OR 
				filling_kemas.edit_by LIKE ? OR 
				filling_kemas.status LIKE ? OR 
				filling_kemas.actual_pack LIKE ? OR 
				filling_kemas.waste_pack_lain LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			$db->where($search_condition, $search_params);
			$this->view->search_template = "filling_kemas/search.php";
		}
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("filling_kemas.id", ORDER_TYPE);
		}
		if($fieldname){
			$db->where($fieldname , $fieldvalue);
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
		$page_title = $this->view->page_title = "Filling Kemas";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("filling_kemas/tutorial.php", $data);
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function tutorial_filling($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("id", 
			"status", 
			"actual_pack", 
			"waste_pack_lain");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				filling_kemas.id LIKE ? OR 
				filling_kemas.operator_filling LIKE ? OR 
				filling_kemas.tanggal_dibuat LIKE ? OR 
				filling_kemas.shift LIKE ? OR 
				filling_kemas.line LIKE ? OR 
				filling_kemas.produk LIKE ? OR 
				filling_kemas.batch_ruah LIKE ? OR 
				filling_kemas.batch_kemas LIKE ? OR 
				filling_kemas.berat_bulk LIKE ? OR 
				filling_kemas.target_sachet LIKE ? OR 
				filling_kemas.counter_sachet LIKE ? OR 
				filling_kemas.sachet_percentage_final LIKE ? OR 
				filling_kemas.nc_bulk LIKE ? OR 
				filling_kemas.nc_sachet_kosong LIKE ? OR 
				filling_kemas.nc_sachet_isi LIKE ? OR 
				filling_kemas.operator_cartoning LIKE ? OR 
				filling_kemas.operator_wrapping LIKE ? OR 
				filling_kemas.target_pack LIKE ? OR 
				filling_kemas.counter_pack LIKE ? OR 
				filling_kemas.proper_pack LIKE ? OR 
				filling_kemas.under_pack LIKE ? OR 
				filling_kemas.over_pack LIKE ? OR 
				filling_kemas.percentage_pack_final LIKE ? OR 
				filling_kemas.nc_sachet_nabrak LIKE ? OR 
				filling_kemas.nc_pack_kosng LIKE ? OR 
				filling_kemas.nc_opp LIKE ? OR 
				filling_kemas.tambahan_pack LIKE ? OR 
				filling_kemas.terakhir_diperbarui LIKE ? OR 
				filling_kemas.tanggal LIKE ? OR 
				filling_kemas.bulan LIKE ? OR 
				filling_kemas.tahun LIKE ? OR 
				filling_kemas.waste_foil LIKE ? OR 
				filling_kemas.waste_sachet LIKE ? OR 
				filling_kemas.waste_pack LIKE ? OR 
				filling_kemas.waste_sachet_filling LIKE ? OR 
				filling_kemas.waste_sachet_packing LIKE ? OR 
				filling_kemas.edit_by LIKE ? OR 
				filling_kemas.status LIKE ? OR 
				filling_kemas.actual_pack LIKE ? OR 
				filling_kemas.waste_pack_lain LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "filling_kemas/search.php";
		}
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("filling_kemas.id", ORDER_TYPE);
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
		$page_title = $this->view->page_title = "Filling Kemas";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("filling_kemas/tutorial_filling.php", $data); //render the full page
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function tutorial_kemas($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("id", 
			"status", 
			"actual_pack", 
			"waste_pack_lain");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				filling_kemas.id LIKE ? OR 
				filling_kemas.operator_filling LIKE ? OR 
				filling_kemas.tanggal_dibuat LIKE ? OR 
				filling_kemas.shift LIKE ? OR 
				filling_kemas.line LIKE ? OR 
				filling_kemas.produk LIKE ? OR 
				filling_kemas.batch_ruah LIKE ? OR 
				filling_kemas.batch_kemas LIKE ? OR 
				filling_kemas.berat_bulk LIKE ? OR 
				filling_kemas.target_sachet LIKE ? OR 
				filling_kemas.counter_sachet LIKE ? OR 
				filling_kemas.sachet_percentage_final LIKE ? OR 
				filling_kemas.nc_bulk LIKE ? OR 
				filling_kemas.nc_sachet_kosong LIKE ? OR 
				filling_kemas.nc_sachet_isi LIKE ? OR 
				filling_kemas.operator_cartoning LIKE ? OR 
				filling_kemas.operator_wrapping LIKE ? OR 
				filling_kemas.target_pack LIKE ? OR 
				filling_kemas.counter_pack LIKE ? OR 
				filling_kemas.proper_pack LIKE ? OR 
				filling_kemas.under_pack LIKE ? OR 
				filling_kemas.over_pack LIKE ? OR 
				filling_kemas.percentage_pack_final LIKE ? OR 
				filling_kemas.nc_sachet_nabrak LIKE ? OR 
				filling_kemas.nc_pack_kosng LIKE ? OR 
				filling_kemas.nc_opp LIKE ? OR 
				filling_kemas.tambahan_pack LIKE ? OR 
				filling_kemas.terakhir_diperbarui LIKE ? OR 
				filling_kemas.tanggal LIKE ? OR 
				filling_kemas.bulan LIKE ? OR 
				filling_kemas.tahun LIKE ? OR 
				filling_kemas.waste_foil LIKE ? OR 
				filling_kemas.waste_sachet LIKE ? OR 
				filling_kemas.waste_pack LIKE ? OR 
				filling_kemas.waste_sachet_filling LIKE ? OR 
				filling_kemas.waste_sachet_packing LIKE ? OR 
				filling_kemas.edit_by LIKE ? OR 
				filling_kemas.status LIKE ? OR 
				filling_kemas.actual_pack LIKE ? OR 
				filling_kemas.waste_pack_lain LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "filling_kemas/search.php";
		}
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("filling_kemas.id", ORDER_TYPE);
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
		$page_title = $this->view->page_title = "Filling Kemas";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("filling_kemas/tutorial_kemas.php", $data); //render the full page
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function jam($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("id", 
			"status", 
			"actual_pack", 
			"waste_pack_lain");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				filling_kemas.id LIKE ? OR 
				filling_kemas.operator_filling LIKE ? OR 
				filling_kemas.tanggal_dibuat LIKE ? OR 
				filling_kemas.shift LIKE ? OR 
				filling_kemas.line LIKE ? OR 
				filling_kemas.produk LIKE ? OR 
				filling_kemas.batch_ruah LIKE ? OR 
				filling_kemas.batch_kemas LIKE ? OR 
				filling_kemas.berat_bulk LIKE ? OR 
				filling_kemas.target_sachet LIKE ? OR 
				filling_kemas.counter_sachet LIKE ? OR 
				filling_kemas.sachet_percentage_final LIKE ? OR 
				filling_kemas.nc_bulk LIKE ? OR 
				filling_kemas.nc_sachet_kosong LIKE ? OR 
				filling_kemas.nc_sachet_isi LIKE ? OR 
				filling_kemas.operator_cartoning LIKE ? OR 
				filling_kemas.operator_wrapping LIKE ? OR 
				filling_kemas.target_pack LIKE ? OR 
				filling_kemas.counter_pack LIKE ? OR 
				filling_kemas.proper_pack LIKE ? OR 
				filling_kemas.under_pack LIKE ? OR 
				filling_kemas.over_pack LIKE ? OR 
				filling_kemas.percentage_pack_final LIKE ? OR 
				filling_kemas.nc_sachet_nabrak LIKE ? OR 
				filling_kemas.nc_pack_kosng LIKE ? OR 
				filling_kemas.nc_opp LIKE ? OR 
				filling_kemas.tambahan_pack LIKE ? OR 
				filling_kemas.terakhir_diperbarui LIKE ? OR 
				filling_kemas.tanggal LIKE ? OR 
				filling_kemas.bulan LIKE ? OR 
				filling_kemas.tahun LIKE ? OR 
				filling_kemas.waste_foil LIKE ? OR 
				filling_kemas.waste_sachet LIKE ? OR 
				filling_kemas.waste_pack LIKE ? OR 
				filling_kemas.waste_sachet_filling LIKE ? OR 
				filling_kemas.waste_sachet_packing LIKE ? OR 
				filling_kemas.edit_by LIKE ? OR 
				filling_kemas.status LIKE ? OR 
				filling_kemas.actual_pack LIKE ? OR 
				filling_kemas.waste_pack_lain LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "filling_kemas/search.php";
		}
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("filling_kemas.id", ORDER_TYPE);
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
		$page_title = $this->view->page_title = "Waktu Cikarang";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("filling_kemas/jam.php", $data); //render the full page
	}

	/**
	 * AJAX: simpan atau update target bulanan
	 * POST: { bulan (YYYY-MM), target, csrf_token }
	 */
	function save_target_bulanan_input($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){ http_response_code(403); exit; }
		if(!ACL::is_allowed("filling_kemas/manage_target")){ render_error('Akses ditolak', 403); return; }
		$bulan  = trim($_POST['bulan']  ?? '');
		$target = trim($_POST['target'] ?? '');
		if(!$bulan || !preg_match('/^\d{4}-\d{2}$/', $bulan)){
			render_error('Format bulan tidak valid'); return;
		}
		if(!is_numeric($target) || (float)$target <= 0){
			render_error('Target harus angka positif'); return;
		}
		$tahun = substr($bulan, 0, 4);
		$db = $this->GetModel();
		try {
			$existing = $db->rawQueryOne("SELECT id FROM target_bulanan WHERE bulan_dimasukkan = ?", [$bulan]);
			// Upsert atomik (INSERT ... ON DUPLICATE KEY UPDATE) supaya tidak race
			// dengan request lain yang menyimpan bulan yang sama di waktu bersamaan
			// (SELECT-lalu-INSERT terpisah bisa memicu duplicate key error).
			$db->rawQuery(
				"INSERT INTO target_bulanan (bulan_dimasukkan, tahun_dimasukkan, target_per_bulan)
				 VALUES (?, ?, ?)
				 ON DUPLICATE KEY UPDATE tahun_dimasukkan = VALUES(tahun_dimasukkan), target_per_bulan = VALUES(target_per_bulan)",
				[$bulan, $tahun, (float)$target]
			);
		} catch(Exception $e){
			render_json(['status' => 'error', 'message' => 'Gagal menyimpan target bulanan. Silakan coba lagi.']);
			return;
		}
		$this->tablename = 'target_bulanan';
		$this->rec_id = $bulan;
		$this->modeldata = ['bulan_dimasukkan' => $bulan, 'tahun_dimasukkan' => $tahun, 'target_per_bulan' => (float)$target];
		$this->write_to_log($existing ? 'edit' : 'add', 'true');
		render_json(['status' => 'ok', 'bulan' => $bulan, 'target' => (float)$target]);
	}

	/**
	 * AJAX: hapus target bulanan
	 * POST: { bulan (YYYY-MM), csrf_token }
	 */
	function delete_target_bulanan_input($fieldname = null, $fieldvalue = null){
		if(!is_ajax()){ http_response_code(403); exit; }
		if(!ACL::is_allowed("filling_kemas/manage_target")){ render_error('Akses ditolak', 403); return; }
		$bulan = trim($_POST['bulan'] ?? '');
		if(!$bulan || !preg_match('/^\d{4}-\d{2}$/', $bulan)){
			render_error('Format bulan tidak valid'); return;
		}
		$db = $this->GetModel();
		$existing = $db->rawQueryOne("SELECT id FROM target_bulanan WHERE bulan_dimasukkan = ?", [$bulan]);
		if(!$existing){
			render_json(['status' => 'error', 'message' => 'Tidak ada target untuk bulan tersebut.']);
			return;
		}
		try {
			$db->where('bulan_dimasukkan', $bulan);
			$db->delete('target_bulanan');
		} catch(Exception $e){
			render_json(['status' => 'error', 'message' => 'Gagal menghapus target bulanan. Silakan coba lagi.']);
			return;
		}
		$this->tablename = 'target_bulanan';
		$this->rec_id = $bulan;
		$this->write_to_log('delete', 'true');
		render_json(['status' => 'ok', 'bulan' => $bulan]);
	}
}
