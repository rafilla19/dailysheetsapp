<?php 
/**
 * History_filkem Page Controller
 * @category  Controller
 */
class History_filkemController extends SecureController{
	function __construct(){
		parent::__construct();
		$this->tablename = "history_filkem";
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
		$fields = array("history_filkem.id", 
			"history_filkem.tanggal_dibuat", 
			"history_filkem.terakhir_diperbarui", 
			"history_filkem.shift", 
			"shift.shift AS shift_shift", 
			"history_filkem.line", 
			"line.line AS line_line", 
			"history_filkem.produk", 
			"produk.kode AS produk_kode", 
			"history_filkem.batch_kemas", 
			"history_filkem.edit_by", 
			"history_filkem.tanggal", 
			"history_filkem.bulan", 
			"history_filkem.tahun", 
			"history_filkem.waste_foil", 
			"history_filkem.waste_sachet", 
			"history_filkem.waste_pack", 
			"history_filkem.filkem_id", 
			"history_filkem.waste_sachet_filling", 
			"history_filkem.waste_sachet_packing", 
			"history_filkem.status", 
			"filling_kemas.id AS filling_kemas_id", 
			"filling_kemas.operator_filling AS filling_kemas_operator_filling", 
			"filling_kemas.tanggal_dibuat AS filling_kemas_tanggal_dibuat", 
			"filling_kemas.shift AS filling_kemas_shift", 
			"filling_kemas.line AS filling_kemas_line", 
			"filling_kemas.produk AS filling_kemas_produk", 
			"filling_kemas.batch_ruah AS filling_kemas_batch_ruah", 
			"filling_kemas.batch_kemas AS filling_kemas_batch_kemas", 
			"filling_kemas.berat_bulk AS filling_kemas_berat_bulk", 
			"filling_kemas.target_sachet AS filling_kemas_target_sachet", 
			"filling_kemas.counter_sachet AS filling_kemas_counter_sachet", 
			"filling_kemas.sachet_percentage_final AS filling_kemas_sachet_percentage_final", 
			"filling_kemas.nc_bulk AS filling_kemas_nc_bulk", 
			"filling_kemas.nc_sachet_kosong AS filling_kemas_nc_sachet_kosong", 
			"filling_kemas.nc_sachet_isi AS filling_kemas_nc_sachet_isi", 
			"filling_kemas.operator_cartoning AS filling_kemas_operator_cartoning", 
			"filling_kemas.operator_wrapping AS filling_kemas_operator_wrapping", 
			"filling_kemas.target_pack AS filling_kemas_target_pack", 
			"filling_kemas.counter_pack AS filling_kemas_counter_pack", 
			"filling_kemas.proper_pack AS filling_kemas_proper_pack", 
			"filling_kemas.under_pack AS filling_kemas_under_pack", 
			"filling_kemas.over_pack AS filling_kemas_over_pack", 
			"filling_kemas.percentage_pack_final AS filling_kemas_percentage_pack_final", 
			"filling_kemas.nc_sachet_nabrak AS filling_kemas_nc_sachet_nabrak", 
			"filling_kemas.nc_pack_kosng AS filling_kemas_nc_pack_kosng", 
			"filling_kemas.nc_opp AS filling_kemas_nc_opp", 
			"filling_kemas.tambahan_pack AS filling_kemas_tambahan_pack", 
			"filling_kemas.terakhir_diperbarui AS filling_kemas_terakhir_diperbarui", 
			"filling_kemas.tanggal AS filling_kemas_tanggal", 
			"filling_kemas.bulan AS filling_kemas_bulan", 
			"filling_kemas.tahun AS filling_kemas_tahun", 
			"filling_kemas.waste_foil AS filling_kemas_waste_foil", 
			"filling_kemas.waste_sachet AS filling_kemas_waste_sachet", 
			"filling_kemas.waste_pack AS filling_kemas_waste_pack", 
			"filling_kemas.waste_sachet_filling AS filling_kemas_waste_sachet_filling", 
			"filling_kemas.waste_sachet_packing AS filling_kemas_waste_sachet_packing", 
			"filling_kemas.edit_by AS filling_kemas_edit_by", 
			"filling_kemas.status AS filling_kemas_status", 
			"history_filkem.actual_pack", 
			"history_filkem.waste_pack_lain");
		$pagination = $this->get_pagination(15); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				history_filkem.produk LIKE ? OR 
				history_filkem.batch_kemas LIKE ? OR 
				history_filkem.edit_by LIKE ? OR 
				history_filkem.tanggal LIKE ? OR 
				history_filkem.bulan LIKE ? OR 
				history_filkem.tahun LIKE ? OR 
				history_filkem.waste_foil LIKE ? OR 
				history_filkem.waste_sachet LIKE ? OR 
				history_filkem.waste_pack LIKE ? OR 
				history_filkem.filkem_id LIKE ? OR 
				history_filkem.waste_sachet_filling LIKE ? OR 
				history_filkem.waste_sachet_packing LIKE ? OR 
				history_filkem.status LIKE ? OR 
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
				history_filkem.actual_pack LIKE ? OR 
				history_filkem.waste_pack_lain LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "history_filkem/search.php";
		}
		$db->join("shift", "history_filkem.shift = shift.id", "INNER");
		$db->join("line", "history_filkem.line = line.id", "INNER");
		$db->join("produk", "history_filkem.produk = produk.id", "INNER");
		$db->join("filling_kemas", "history_filkem.filkem_id = filling_kemas.id", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("history_filkem.id", ORDER_TYPE);
		}
		$db->where("filling_kemas.id = history_filkem.filkem_id AND filling_kemas.terakhir_diperbarui = history_filkem.terakhir_diperbarui");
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
		if(!empty($request->history_filkem_batch_kemas)){
			$val = $request->history_filkem_batch_kemas;
			$db->where("history_filkem.batch_kemas", $val , "=");
		}
		if(!empty($request->history_filkem_status)){
			$val = $request->history_filkem_status;
			$db->where("history_filkem.status", $val , "=");
		}
		if(!empty($request->history_filkem_tanggal)){
			$val = $request->history_filkem_tanggal;
			$db->where("history_filkem.tanggal", $val , "=");
		}
		if(!empty($request->history_filkem_bulan)){
			$val = $request->history_filkem_bulan;
			$db->where("history_filkem.bulan", $val , "=");
		}
		if(!empty($request->history_filkem_tahun)){
			$val = $request->history_filkem_tahun;
			$db->where("history_filkem.tahun", $val , "=");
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
		$page_title = $this->view->page_title = "History Filkem";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("history_filkem/list.php", $data); //render the full page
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
		$fields = array("history_filkem.id", 
			"history_filkem.tanggal_dibuat", 
			"history_filkem.shift", 
			"shift.shift AS shift_shift", 
			"history_filkem.line", 
			"line.line AS line_line", 
			"history_filkem.produk", 
			"produk.kode AS produk_kode", 
			"history_filkem.batch_ruah", 
			"history_filkem.batch_kemas", 
			"history_filkem.berat_bulk", 
			"history_filkem.filkem_id", 
			"history_filkem.status");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("history_filkem.id", $rec_id);; //select record based on primary key
		}
		$db->join("shift", "history_filkem.shift = shift.id", "INNER");
		$db->join("line", "history_filkem.line = line.id", "INNER");
		$db->join("produk", "history_filkem.produk = produk.id", "INNER");
		$db->join("users AS cartoning", "history_filkem.operator_cartoning = cartoning.id", "INNER ");
		$db->join("users AS wrapping", "history_filkem.operator_wrapping = wrapping.id", "INNER ");  
		$record = $db->getOne($tablename, $fields );
		if($record){
			$this->write_to_log("view", "true");
			$page_title = $this->view->page_title = "View  History Filkem";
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
		return $this->render_view("history_filkem/view.php", $record);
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
		$fields = $this->fields = array("id","operator_filling","shift","line","produk","batch_ruah","batch_kemas","berat_bulk","target_sachet","counter_sachet","sachet_percentage_final","nc_bulk","nc_sachet_kosong","nc_sachet_isi","operator_cartoning","operator_wrapping","target_pack","counter_pack","proper_pack","under_pack","over_pack","percentage_pack_final","nc_sachet_nabrak","nc_pack_kosng","nc_opp","tambahan_pack","edit_by","filkem_id","status","actual_pack","waste_pack_lain");
		$page_error = null;
		if($formdata){
			$postdata = array();
			$fieldname = $formdata['name'];
			$fieldvalue = $formdata['value'];
			$postdata[$fieldname] = $fieldvalue;
			$postdata = $this->format_request_data($postdata);
			$this->rules_array = array(
				'operator_filling' => 'required',
				'shift' => 'required',
				'line' => 'required',
				'produk' => 'required',
				'batch_ruah' => 'required',
				'batch_kemas' => 'required',
				'berat_bulk' => 'required',
				'target_sachet' => 'required|numeric',
				'counter_sachet' => 'required|numeric',
				'sachet_percentage_final' => 'required',
				'nc_bulk' => 'required',
				'nc_sachet_kosong' => 'required',
				'nc_sachet_isi' => 'required',
				'operator_cartoning' => 'required',
				'operator_wrapping' => 'required',
				'target_pack' => 'required|numeric',
				'counter_pack' => 'required|numeric',
				'proper_pack' => 'required|numeric',
				'under_pack' => 'required|numeric',
				'over_pack' => 'required|numeric',
				'percentage_pack_final' => 'required',
				'nc_sachet_nabrak' => 'required',
				'nc_pack_kosng' => 'required',
				'nc_opp' => 'required',
				'tambahan_pack' => 'required|numeric',
				'edit_by' => 'required',
				'filkem_id' => 'required|numeric',
				'status' => 'required',
				'actual_pack' => 'required|numeric',
				'waste_pack_lain' => 'required|numeric',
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
				'edit_by' => 'sanitize_string',
				'filkem_id' => 'sanitize_string',
				'status' => 'sanitize_string',
				'actual_pack' => 'sanitize_string',
				'waste_pack_lain' => 'sanitize_string',
			);
			$this->filter_rules = true; //filter validation rules by excluding fields not in the formdata
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if($this->validated()){
				$db->where("history_filkem.id", $rec_id);;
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
		$db->where("history_filkem.id", $arr_rec_id, "in");
		$bool = $db->delete($tablename);
		if($bool){
			$this->write_to_log("delete", "true");
		#Statement to execute after delete record
		// Delete the associated data in total_counter
$db->rawQuery("DELETE FROM total_counter WHERE history_id = ?", [$rec_id]);
		# End of after delete statement
			$this->set_flash_msg("Record deleted successfully", "success");
		}
		elseif($db->getLastError()){
			$page_error = $db->getLastError();
			$this->set_flash_msg($page_error, "danger");
		}
		return	$this->redirect("history_filkem");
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
		$fields = array("history_filkem.id", 
			"history_filkem.terakhir_diperbarui", 
			"filling.name AS filling_name", 
			"history_filkem.shift", 
			"shift.shift AS shift_shift", 
			"history_filkem.line", 
			"line.line AS line_line", 
			"history_filkem.target_sachet", 
			"history_filkem.counter_sachet", 
			"history_filkem.sachet_percentage_final", 
			"history_filkem.nc_bulk", 
			"history_filkem.nc_sachet_kosong", 
			"history_filkem.waste_foil", 
			"history_filkem.nc_sachet_isi", 
			"history_filkem.waste_sachet_filling", 
			"history_filkem.filkem_id", 
			"history_filkem.status", 
			"history_filkem.actual_pack", 
			"history_filkem.waste_pack_lain");
		$pagination = $this->get_pagination(10); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				history_filkem.terakhir_diperbarui LIKE ? OR 
				filling.name LIKE ? OR 
				history_filkem.target_sachet LIKE ? OR 
				history_filkem.counter_sachet LIKE ? OR 
				history_filkem.sachet_percentage_final LIKE ? OR 
				history_filkem.nc_bulk LIKE ? OR 
				history_filkem.nc_sachet_kosong LIKE ? OR 
				history_filkem.waste_foil LIKE ? OR 
				history_filkem.nc_sachet_isi LIKE ? OR 
				history_filkem.waste_sachet_filling LIKE ? OR 
				history_filkem.filkem_id LIKE ? OR 
				history_filkem.status LIKE ? OR 
				history_filkem.actual_pack LIKE ? OR 
				history_filkem.waste_pack_lain LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "history_filkem/search.php";
		}
		$db->join("shift", "history_filkem.shift = shift.id", "INNER");
		$db->join("line", "history_filkem.line = line.id", "INNER");
		$db->join("users AS filling", "history_filkem.operator_filling = filling.id", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("history_filkem.id", ORDER_TYPE);
		}
		$db->where("edit_by= 'Filling'");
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
		$page_title = $this->view->page_title = "History Filkem";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("history_filkem/filling_list_view.php", $data); //render the full page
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
		$fields = array("history_filkem.id", 
			"history_filkem.terakhir_diperbarui", 
			"cartoning.name AS cartoning_name", 
			"wrapping.name AS wrapping_name", 
			"history_filkem.shift", 
			"shift.shift AS shift_shift", 
			"history_filkem.line", 
			"line.line AS line_line", 
			"history_filkem.target_pack", 
			"history_filkem.counter_pack", 
			"history_filkem.proper_pack", 
			"history_filkem.under_pack", 
			"history_filkem.over_pack", 
			"history_filkem.percentage_pack_final", 
			"history_filkem.nc_sachet_nabrak", 
			"history_filkem.waste_sachet_packing", 
			"history_filkem.nc_pack_kosng", 
			"history_filkem.waste_pack", 
			"history_filkem.nc_opp", 
			"history_filkem.filkem_id", 
			"history_filkem.status", 
			"history_filkem.actual_pack", 
			"history_filkem.waste_pack_lain");
		$pagination = $this->get_pagination(10); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				history_filkem.terakhir_diperbarui LIKE ? OR 
				cartoning.name LIKE ? OR 
				wrapping.name LIKE ? OR 
				history_filkem.target_pack LIKE ? OR 
				history_filkem.counter_pack LIKE ? OR 
				history_filkem.proper_pack LIKE ? OR 
				history_filkem.under_pack LIKE ? OR 
				history_filkem.over_pack LIKE ? OR 
				history_filkem.nc_sachet_nabrak LIKE ? OR 
				history_filkem.waste_sachet_packing LIKE ? OR 
				history_filkem.nc_pack_kosng LIKE ? OR 
				history_filkem.waste_pack LIKE ? OR 
				history_filkem.nc_opp LIKE ? OR 
				history_filkem.filkem_id LIKE ? OR 
				history_filkem.status LIKE ? OR 
				history_filkem.actual_pack LIKE ? OR 
				history_filkem.waste_pack_lain LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "history_filkem/search.php";
		}
		$db->join("shift", "history_filkem.shift = shift.id", "INNER");
		$db->join("line", "history_filkem.line = line.id", "INNER");
		$db->join("users AS cartoning", "history_filkem.operator_cartoning = cartoning.id", "INNER");
		$db->join("users AS wrapping", "history_filkem.operator_wrapping = wrapping.id", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("history_filkem.id", ORDER_TYPE);
		}
		$db->where("edit_by= 'Packing'");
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
		$page_title = $this->view->page_title = "History Filkem";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("history_filkem/kemas_list_view.php", $data); //render the full page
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
		$fields = array("id", 
			"tanggal_dibuat", 
			"produk", 
			"batch_ruah", 
			"batch_kemas", 
			"berat_bulk", 
			"filkem_id", 
			"status");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("history_filkem.id", $rec_id);; //select record based on primary key
		}
		$record = $db->getOne($tablename, $fields );
		if($record){
			$this->write_to_log("view", "true");
			$page_title = $this->view->page_title = "View  History Filkem";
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
		return $this->render_view("history_filkem/kemas_view.php", $record);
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
		$fields = array("history_filkem.id", 
			"history_filkem.tanggal_dibuat", 
			"history_filkem.shift", 
			"shift.shift AS shift_shift", 
			"history_filkem.line", 
			"line.line AS line_line", 
			"history_filkem.produk", 
			"produk.kode AS produk_kode", 
			"history_filkem.batch_ruah", 
			"history_filkem.batch_kemas", 
			"history_filkem.berat_bulk", 
			"history_filkem.filkem_id", 
			"history_filkem.status");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("history_filkem.id", $rec_id);; //select record based on primary key
		}
		$db->join("shift", "history_filkem.shift = shift.id", "INNER");
		$db->join("line", "history_filkem.line = line.id", "INNER");
		$db->join("produk", "history_filkem.produk = produk.id", "INNER");  
		$record = $db->getOne($tablename, $fields );
		if($record){
			$this->write_to_log("view", "true");
			$page_title = $this->view->page_title = "View  History Filkem";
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
		return $this->render_view("history_filkem/filling_view.php", $record);
	}
}
