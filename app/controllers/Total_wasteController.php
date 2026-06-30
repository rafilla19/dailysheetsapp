<?php 
/**
 * Total_waste Page Controller
 * @category  Controller
 */
class Total_wasteController extends SecureController{
	function __construct(){
		parent::__construct();
		$this->tablename = "total_waste";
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
		$fields = array("total_waste.id", 
			"total_waste.line", 
			"line.line AS line_line", 
			"total_waste.produk", 
			"produk.kode AS produk_kode", 
			"total_waste.batch_kemas", 
			"total_waste.waste_foil", 
			"total_waste.waste_sachet", 
			"total_waste.waste_pack", 
			"total_waste.percentage_waste_foil", 
			"total_waste.percentage_waste_sachet", 
			"total_waste.percentage_waste_pack");
		$pagination = $this->get_pagination(MAX_RECORD_COUNT); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				total_waste.id LIKE ? OR 
				total_waste.filkem_id LIKE ? OR 
				total_waste.history_id LIKE ? OR 
				total_waste.tanggal_dibuat LIKE ? OR 
				total_waste.terakhir_diperbarui LIKE ? OR 
				total_waste.line LIKE ? OR 
				total_waste.produk LIKE ? OR 
				total_waste.batch_kemas LIKE ? OR 
				total_waste.total_nc_bulk LIKE ? OR 
				total_waste.total_sachet_kosong LIKE ? OR 
				total_waste.total_sachet_isi LIKE ? OR 
				total_waste.total_sachet_nabrak LIKE ? OR 
				total_waste.total_pack_kosong LIKE ? OR 
				total_waste.total_nc_opp LIKE ? OR 
				total_waste.waste_foil LIKE ? OR 
				total_waste.waste_sachet LIKE ? OR 
				total_waste.waste_sachet_filling LIKE ? OR 
				total_waste.waste_sachet_packing LIKE ? OR 
				total_waste.waste_pack LIKE ? OR 
				total_waste.waste_pack_lain LIKE ? OR 
				total_waste.percentage_waste_foil LIKE ? OR 
				total_waste.percentage_waste_sachet LIKE ? OR 
				total_waste.percentage_waste_pack LIKE ? OR 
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
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "total_waste/search.php";
		}
		$db->join("line", "total_waste.line = line.id", "INNER");
		$db->join("produk", "total_waste.produk = produk.id", "INNER");
		$db->join("filling_kemas", "total_waste.filkem_id = filling_kemas.id", "INNER");
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("total_waste.id", ORDER_TYPE);
		}
		$db->where("filling_kemas.id = total_waste.filkem_id AND filling_kemas.terakhir_diperbarui = total_waste.terakhir_diperbarui");
		if($fieldname){
			$db->where($fieldname , $fieldvalue); //filter by a single field name
		}
		if(!empty($request->total_waste_line)){
			$val = $request->total_waste_line;
			$db->where("total_waste.line", $val , "=");
		}
		if(!empty($request->total_waste_produk)){
			$val = $request->total_waste_produk;
			$db->where("total_waste.produk", $val , "=");
		}
		if(!empty($request->total_waste_batch_kemas)){
			$val = $request->total_waste_batch_kemas;
			$db->where("total_waste.batch_kemas", $val , "=");
		}
		if(!empty($request->total_waste_tanggal_dari)){
    		$db->where("DATE(total_waste.tanggal_dibuat)", $request->total_waste_tanggal_dari, ">=");
		}
		if(!empty($request->total_waste_tanggal_sampai)){
    		$db->where("DATE(total_waste.tanggal_dibuat)", $request->total_waste_tanggal_sampai, "<=");
		}
		if(!empty($request->total_waste_bulan_dibuat)){
    		$db->where("DATE_FORMAT(total_waste.tanggal_dibuat, '%Y-%m')", 
			$request->total_waste_bulan_dibuat, "=");
		}
		if(!empty($request->total_waste_tahun_dibuat)){
    		$db->where("YEAR(total_waste.tanggal_dibuat)", $request->total_waste_tahun_dibuat, "=");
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
		$page_title = $this->view->page_title = "Total Waste";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("total_waste/list.php", $data); //render the full page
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
		$fields = array("total_waste.id", 
			"total_waste.filkem_id", 
			"total_waste.tanggal_dibuat", 
			"total_waste.terakhir_diperbarui", 
			"total_waste.line", 
			"line.line AS line_line", 
			"total_waste.produk", 
			"produk.kode AS produk_kode", 
			"total_waste.batch_kemas", 
			"total_waste.percentage_waste_foil", 
			"total_waste.percentage_waste_sachet", 
			"total_waste.percentage_waste_pack");
		if($value){
			$db->where($rec_id, urldecode($value)); //select record based on field name
		}
		else{
			$db->where("total_waste.id", $rec_id);; //select record based on primary key
		}
		$db->join("line", "total_waste.line = line.id", "INNER");
		$db->join("produk", "total_waste.produk = produk.id", "INNER");
		$db->join("filling_kemas", "total_waste.filkem_id = filling_kemas.id", "INNER ");  
		$record = $db->getOne($tablename, $fields );
		if($record){
			$this->write_to_log("view", "true");
			$page_title = $this->view->page_title = "View  Total Waste";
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
		return $this->render_view("total_waste/view.php", $record);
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
		$fields = $this->fields = array("filkem_id","total_nc_bulk","total_sachet_kosong","total_sachet_isi","total_sachet_nabrak","total_pack_kosong","total_nc_opp","produk","batch_kemas","id","waste_foil","waste_sachet","waste_sachet_filling","waste_sachet_packing","waste_pack","percentage_waste_foil","percentage_waste_sachet","percentage_waste_pack","waste_pack_lain","line","history_id");
		$page_error = null;
		if($formdata){
			$postdata = array();
			$fieldname = $formdata['name'];
			$fieldvalue = $formdata['value'];
			$postdata[$fieldname] = $fieldvalue;
			$postdata = $this->format_request_data($postdata);
			$this->rules_array = array(
				'filkem_id' => 'required|numeric',
				'total_nc_bulk' => 'required|numeric',
				'total_sachet_kosong' => 'required|numeric',
				'total_sachet_isi' => 'required|numeric',
				'total_sachet_nabrak' => 'required|numeric',
				'total_pack_kosong' => 'required|numeric',
				'total_nc_opp' => 'required|numeric',
				'produk' => 'required',
				'batch_kemas' => 'required',
				'waste_foil' => 'required|numeric',
				'waste_sachet' => 'required|numeric',
				'waste_sachet_filling' => 'required|numeric',
				'waste_sachet_packing' => 'required|numeric',
				'waste_pack' => 'required|numeric',
				'percentage_waste_foil' => 'required|numeric',
				'percentage_waste_sachet' => 'required|numeric',
				'percentage_waste_pack' => 'required|numeric',
				'waste_pack_lain' => 'required|numeric',
				'line' => 'required',
				'history_id' => 'required|numeric',
			);
			$this->sanitize_array = array(
				'filkem_id' => 'sanitize_string',
				'total_nc_bulk' => 'sanitize_string',
				'total_sachet_kosong' => 'sanitize_string',
				'total_sachet_isi' => 'sanitize_string',
				'total_sachet_nabrak' => 'sanitize_string',
				'total_pack_kosong' => 'sanitize_string',
				'total_nc_opp' => 'sanitize_string',
				'produk' => 'sanitize_string',
				'batch_kemas' => 'sanitize_string',
				'waste_foil' => 'sanitize_string',
				'waste_sachet' => 'sanitize_string',
				'waste_sachet_filling' => 'sanitize_string',
				'waste_sachet_packing' => 'sanitize_string',
				'waste_pack' => 'sanitize_string',
				'percentage_waste_foil' => 'sanitize_string',
				'percentage_waste_sachet' => 'sanitize_string',
				'percentage_waste_pack' => 'sanitize_string',
				'waste_pack_lain' => 'sanitize_string',
				'line' => 'sanitize_string',
				'history_id' => 'sanitize_string',
			);
			$this->filter_rules = true; //filter validation rules by excluding fields not in the formdata
			$modeldata = $this->modeldata = $this->validate_form($postdata);
			if($this->validated()){
				$db->where("total_waste.id", $rec_id);;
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
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function waste_filling_list($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("filkem_id", 
			"total_nc_bulk", 
			"total_sachet_kosong", 
			"total_sachet_isi", 
			"id", 
			"waste_foil", 
			"waste_sachet_filling");
		$pagination = $this->get_pagination(1); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				total_waste.filkem_id LIKE ? OR 
				total_waste.total_nc_bulk LIKE ? OR 
				total_waste.total_sachet_kosong LIKE ? OR 
				total_waste.total_sachet_isi LIKE ? OR 
				total_waste.total_sachet_nabrak LIKE ? OR 
				total_waste.total_pack_kosong LIKE ? OR 
				total_waste.total_nc_opp LIKE ? OR 
				total_waste.produk LIKE ? OR 
				total_waste.batch_kemas LIKE ? OR 
				total_waste.id LIKE ? OR 
				total_waste.tanggal_dibuat LIKE ? OR 
				total_waste.terakhir_diperbarui LIKE ? OR 
				total_waste.waste_foil LIKE ? OR 
				total_waste.waste_sachet LIKE ? OR 
				total_waste.waste_sachet_filling LIKE ? OR 
				total_waste.waste_sachet_packing LIKE ? OR 
				total_waste.waste_pack LIKE ? OR 
				total_waste.percentage_waste_foil LIKE ? OR 
				total_waste.percentage_waste_sachet LIKE ? OR 
				total_waste.percentage_waste_pack LIKE ? OR 
				total_waste.waste_pack_lain LIKE ? OR 
				total_waste.line LIKE ? OR 
				total_waste.history_id LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "total_waste/search.php";
		}
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("terakhir_diperbarui", "DESC");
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
		$page_title = $this->view->page_title = "Total Waste";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("total_waste/waste_filling_list.php", $data); //render the full page
	}
	/**
     * List page records
     * @param $fieldname (filter record by a field) 
     * @param $fieldvalue (filter field value)
     * @return BaseView
     */
	function waste_packing($fieldname = null , $fieldvalue = null){
		$request = $this->request;
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$fields = array("filkem_id", 
			"total_sachet_nabrak", 
			"total_pack_kosong", 
			"total_nc_opp", 
			"id", 
			"waste_sachet_packing", 
			"waste_pack", 
			"waste_pack_lain");
		$pagination = $this->get_pagination(1); // get current pagination e.g array(page_number, page_limit)
		//search table record
		if(!empty($request->search)){
			$text = trim($request->search); 
			$search_condition = "(
				total_waste.filkem_id LIKE ? OR 
				total_waste.total_nc_bulk LIKE ? OR 
				total_waste.total_sachet_kosong LIKE ? OR 
				total_waste.total_sachet_isi LIKE ? OR 
				total_waste.total_sachet_nabrak LIKE ? OR 
				total_waste.total_pack_kosong LIKE ? OR 
				total_waste.total_nc_opp LIKE ? OR 
				total_waste.produk LIKE ? OR 
				total_waste.batch_kemas LIKE ? OR 
				total_waste.id LIKE ? OR 
				total_waste.tanggal_dibuat LIKE ? OR 
				total_waste.terakhir_diperbarui LIKE ? OR 
				total_waste.waste_foil LIKE ? OR 
				total_waste.waste_sachet LIKE ? OR 
				total_waste.waste_sachet_filling LIKE ? OR 
				total_waste.waste_sachet_packing LIKE ? OR 
				total_waste.waste_pack LIKE ? OR 
				total_waste.percentage_waste_foil LIKE ? OR 
				total_waste.percentage_waste_sachet LIKE ? OR 
				total_waste.percentage_waste_pack LIKE ? OR 
				total_waste.waste_pack_lain LIKE ? OR 
				total_waste.line LIKE ? OR 
				total_waste.history_id LIKE ?
			)";
			$search_params = array(
				"%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%","%$text%"
			);
			//setting search conditions
			$db->where($search_condition, $search_params);
			 //template to use when ajax search
			$this->view->search_template = "total_waste/search.php";
		}
		if(!empty($request->orderby)){
			$orderby = $request->orderby;
			$ordertype = (!empty($request->ordertype) ? $request->ordertype : ORDER_TYPE);
			$db->orderBy($orderby, $ordertype);
		}
		else{
			$db->orderBy("terakhir_diperbarui", "DESC");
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
		$page_title = $this->view->page_title = "Total Waste";
		$this->view->report_filename = date('Y-m-d') . '-' . $page_title;
		$this->view->report_title = $page_title;
		$this->view->report_layout = "report_layout.php";
		$this->view->report_paper_size = "A4";
		$this->view->report_orientation = "portrait";
		$this->render_view("total_waste/waste_packing.php", $data); //render the full page
	}
}
