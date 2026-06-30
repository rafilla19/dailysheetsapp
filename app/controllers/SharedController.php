<?php 

/**
 * SharedController Controller
 * @category  Controller / Model
 */
class SharedController extends BaseController{
	
	/**
     * filling_kemas_operator_filling_option_list Model Action
     * @return array
     */
	function filling_kemas_operator_filling_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,name AS label FROM users WHERE user_role_id= 2";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_shift_option_list Model Action
     * @return array
     */
	function filling_kemas_shift_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,shift AS label FROM shift";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_line_option_list Model Action
     * @return array
     */
	function filling_kemas_line_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,line AS label FROM line";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_produk_option_list Model Action
     * @return array
     */
	function filling_kemas_produk_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,kode AS label FROM produk";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_operator_filling_option_list_2 Model Action
     * @return array
     */
	function filling_kemas_operator_filling_option_list_2(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,name AS label FROM users WHERE user_role_id = 2";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_operator_cartoning_option_list Model Action
     * @return array
     */
	function filling_kemas_operator_cartoning_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,name AS label FROM users WHERE user_role_id = 3";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_operator_wrapping_option_list Model Action
     * @return array
     */
	function filling_kemas_operator_wrapping_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,name AS label FROM users WHERE user_role_id = 3";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * users_name_value_exist Model Action
     * @return array
     */
	function users_name_value_exist($val){
		$db = $this->GetModel();
		$db->where("name", $val);
		$exist = $db->has("users");
		return $exist;
	}

	/**
     * users_username_value_exist Model Action
     * @return array
     */
	function users_username_value_exist($val){
		$db = $this->GetModel();
		$db->where("username", $val);
		$exist = $db->has("users");
		return $exist;
	}

	/**
     * users_user_role_id_option_list Model Action
     * @return array
     */
	function users_user_role_id_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT role_id AS value, role_name AS label FROM roles";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * users_user_role_id_option_list_2 Model Action
     * @return array
     */
	function users_user_role_id_option_list_2(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT role_id AS value,role_name AS label FROM roles";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * history_filkem_operator_filling_option_list Model Action
     * @return array
     */
	function history_filkem_operator_filling_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT id AS value , name AS label FROM users ORDER BY label ASC";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * history_filkem_shift_option_list Model Action
     * @return array
     */
	function history_filkem_shift_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT id AS value , id AS label FROM shift ORDER BY label ASC";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * history_filkem_line_option_list Model Action
     * @return array
     */
	function history_filkem_line_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT id AS value , id AS label FROM line ORDER BY label ASC";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * history_filkem_produk_option_list Model Action
     * @return array
     */
	function history_filkem_produk_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT id AS value , id AS label FROM produk ORDER BY label ASC";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * history_filkem_operator_cartoning_option_list Model Action
     * @return array
     */
	function history_filkem_operator_cartoning_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,name AS label FROM users WHERE user_role_id= 3";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * history_filkem_operator_wrapping_option_list Model Action
     * @return array
     */
	function history_filkem_operator_wrapping_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,name AS label FROM users WHERE user_role_id= 3";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * total_waste_produk_option_list Model Action
     * @return array
     */
	function total_waste_produk_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT id AS value , id AS label FROM produk ORDER BY label ASC";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * total_waste_line_option_list Model Action
     * @return array
     */
	function total_waste_line_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT id AS value , id AS label FROM line ORDER BY label ASC";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * serah_terima_kode_mesin_option_list Model Action
     * @return array
     */
	function serah_terima_kode_mesin_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,line AS label FROM line";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * serah_terima_kode_produk_option_list Model Action
     * @return array
     */
	function serah_terima_kode_produk_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,kode AS label FROM produk";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * serah_terima_operator_option_list Model Action
     * @return array
     */
	function serah_terima_operator_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT id AS value , name AS label FROM users WHERE user_role_id= 2 OR user_role_id= 3";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * serah_terima_inspektor_qc_option_list Model Action
     * @return array
     */
	function serah_terima_inspektor_qc_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT id AS value , name AS label FROM users WHERE user_role_id= 11";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * serah_terima_inspektor_qc_option_list_2 Model Action
     * @return array
     */
	function serah_terima_inspektor_qc_option_list_2(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,name AS label FROM users WHERE user_role_id= 11";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemasline_option_list Model Action
     * @return array
     */
	function filling_kemas_filling_kemasline_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,line AS label FROM line";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemasshift_option_list Model Action
     * @return array
     */
	function filling_kemas_filling_kemasshift_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,shift AS label FROM shift";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemasproduk_option_list Model Action
     * @return array
     */
	function filling_kemas_filling_kemasproduk_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,kode AS label FROM produk";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemasbatch_kemas_option_list Model Action
     * @return array
     */
	function filling_kemas_filling_kemasbatch_kemas_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT batch_kemas AS value,batch_kemas AS label FROM filling_kemas ORDER BY tanggal_dibuat DESC";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemastanggal_option_list Model Action
     * @return array
     */
	function filling_kemas_filling_kemastanggal_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT tanggal AS value,tanggal AS label FROM filling_kemas";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemasbulan_option_list Model Action
     * @return array
     */
	function filling_kemas_filling_kemasbulan_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT bulan AS value,bulan AS label FROM filling_kemas";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemastahun_option_list Model Action
     * @return array
     */
	function filling_kemas_filling_kemastahun_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT tahun AS value,tahun AS label FROM filling_kemas";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemasbatch_kemas_option_list_2 Model Action
     * @return array
     */
	function filling_kemas_filling_kemasbatch_kemas_option_list_2(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT batch_kemas AS value,batch_kemas AS label FROM filling_kemas";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemasnc_sachet_kosong_option_list Model Action
     * @return array
     */
	function filling_kemas_filling_kemasnc_sachet_kosong_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT 
    MAX(tw.total_sachet_kosong) AS value, 
    'Max' AS label
FROM 
    total_waste AS tw
UNION
SELECT 
    MIN(tw.total_sachet_kosong) AS value, 
    'Min' AS label
FROM 
    total_waste AS tw;";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemasnc_sachet_isi_option_list Model Action
     * @return array
     */
	function filling_kemas_filling_kemasnc_sachet_isi_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT 
    MAX(tw.total_sachet_isi) AS value, 
    'Max' AS label
FROM 
    total_waste AS tw
UNION
SELECT 
    MIN(tw.total_sachet_isi) AS value, 
    'Min' AS label
FROM 
    total_waste AS tw;";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemasnc_sachet_nabrak_option_list Model Action
     * @return array
     */
	function filling_kemas_filling_kemasnc_sachet_nabrak_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT 
    MAX(tw.total_sachet_nabrak) AS value, 
    'Max' AS label
FROM 
    total_waste AS tw
UNION
SELECT 
    MIN(tw.total_sachet_nabrak) AS value, 
    'Min' AS label
FROM 
    total_waste AS tw;";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemasnc_pack_kosng_option_list Model Action
     * @return array
     */
	function filling_kemas_filling_kemasnc_pack_kosng_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT 
    MAX(tw.total_pack_kosong) AS value, 
    'Max' AS label
FROM 
    total_waste AS tw
UNION
SELECT 
    MIN(tw.total_pack_kosong) AS value, 
    'Min' AS label
FROM 
    total_waste AS tw;";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
	* barchart_wasteall Model Action
	* @return array
	*/
	function barchart_wasteall(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT tw.tanggal_dibuat, SUM(tw.percentage_waste_foil) AS sum_of_percentage_waste_foil
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))"    ;
		$queryparams = array($filling_kemas_bulan
);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_percentage_waste_foil');
		$dataset_labels =  array_column($dataset1, 'sum_of_percentage_waste_foil');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 2
		$sqltext = "SELECT tw.tanggal_dibuat, SUM(tw.percentage_waste_sachet) AS sum_of_percentage_waste_sachet
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))"    ;
		$queryparams = array($filling_kemas_bulan

);
		$dataset2 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset2, 'sum_of_percentage_waste_sachet');
		$dataset_labels =  array_column($dataset2, 'sum_of_percentage_waste_sachet');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 3
		$sqltext = "SELECT tw.tanggal_dibuat, SUM(tw.percentage_waste_pack) AS sum_of_percentage_waste_pack
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))"    ;
		$queryparams = array($filling_kemas_bulan

);
		$dataset3 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset3, 'sum_of_percentage_waste_pack');
		$dataset_labels =  array_column($dataset3, 'sum_of_percentage_waste_pack');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_wasteallpcs Model Action
	* @return array
	*/
	function barchart_wasteallpcs(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT 
    tw.tanggal_dibuat, 
    SUM(tw.waste_foil) AS sum_of_waste_foil
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))"   ;
		$queryparams = array($filling_kemas_bulan
);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_waste_foil');
		$dataset_labels =  array_column($dataset1, 'sum_of_waste_foil');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 2
		$sqltext = "SELECT 
    tw.tanggal_dibuat, 
    SUM(tw.waste_sachet) AS sum_of_waste_sachet
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))"    ;
		$queryparams = array($filling_kemas_bulan

);
		$dataset2 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset2, 'sum_of_waste_sachet');
		$dataset_labels =  array_column($dataset2, 'sum_of_waste_sachet');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 3
		$sqltext = "SELECT 
    tw.tanggal_dibuat, 
    SUM(tw.waste_pack) AS sum_of_waste_pack
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))"    ;
		$queryparams = array($filling_kemas_bulan

);
		$dataset3 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset3, 'sum_of_waste_pack');
		$dataset_labels =  array_column($dataset3, 'sum_of_waste_pack');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_wasteallthn Model Action
	* @return array
	*/
	function barchart_wasteallthn(){
		$filling_kemas_tahun = get_value('filling_kemas_tahun');
$filling_kemas_tahun = get_value('filling_kemas_tahun');
$filling_kemas_tahun = get_value('filling_kemas_tahun');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT tw.tanggal_dibuat, SUM(tw.percentage_waste_foil) AS sum_of_percentage_waste_foil
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y') = COALESCE(?, DATE_FORMAT(NOW(), '%Y'))"  ;
		$queryparams = array($filling_kemas_tahun
);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_percentage_waste_foil');
		$dataset_labels =  array_column($dataset1, 'sum_of_percentage_waste_foil');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 2
		$sqltext = "SELECT tw.tanggal_dibuat, SUM(tw.percentage_waste_sachet) AS sum_of_percentage_waste_sachet
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y') = COALESCE(?, DATE_FORMAT(NOW(), '%Y'))"   ;
		$queryparams = array($filling_kemas_tahun);
		$dataset2 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset2, 'sum_of_percentage_waste_sachet');
		$dataset_labels =  array_column($dataset2, 'sum_of_percentage_waste_sachet');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 3
		$sqltext = "SELECT tw.tanggal_dibuat, SUM(tw.percentage_waste_pack) AS sum_of_percentage_waste_pack
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y') = COALESCE(?, DATE_FORMAT(NOW(), '%Y'))"   ;
		$queryparams = array($filling_kemas_tahun);
		$dataset3 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset3, 'sum_of_percentage_waste_pack');
		$dataset_labels =  array_column($dataset3, 'sum_of_percentage_waste_pack');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_wasteallpcsthn Model Action
	* @return array
	*/
	function barchart_wasteallpcsthn(){
		$filling_kemas_tahun = get_value('filling_kemas_tahun');
$filling_kemas_tahun = get_value('filling_kemas_tahun');
$filling_kemas_tahun = get_value('filling_kemas_tahun');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT tw.tanggal_dibuat, SUM(tw.waste_foil) AS sum_of_waste_foil
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y') = COALESCE(?, DATE_FORMAT(NOW(), '%Y'))"   ;
		$queryparams = array($filling_kemas_tahun
);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_waste_foil');
		$dataset_labels =  array_column($dataset1, 'sum_of_waste_foil');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 2
		$sqltext = "SELECT tw.tanggal_dibuat, SUM(tw.waste_sachet) AS sum_of_waste_sachet
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y') = COALESCE(?, DATE_FORMAT(NOW(), '%Y'))"   ;
		$queryparams = array($filling_kemas_tahun);
		$dataset2 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset2, 'sum_of_waste_sachet');
		$dataset_labels =  array_column($dataset2, 'sum_of_waste_sachet');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 3
		$sqltext = "SELECT tw.tanggal_dibuat, SUM(tw.waste_pack) AS sum_of_waste_pack
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y') = COALESCE(?, DATE_FORMAT(NOW(), '%Y'))"   ;
		$queryparams = array($filling_kemas_tahun);
		$dataset3 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset3, 'sum_of_waste_pack');
		$dataset_labels =  array_column($dataset3, 'sum_of_waste_pack');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_persentasewasteperbulan Model Action
	* @return array
	*/
	function barchart_persentasewasteperbulan(){
		$filling_kemas_tahun = get_value('filling_kemas_tahun');
$filling_kemas_tahun = get_value('filling_kemas_tahun');
$filling_kemas_tahun = get_value('filling_kemas_tahun');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT * 
FROM (
    SELECT 
        DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') AS bulan, 
        SUM(tw.percentage_waste_foil) AS sum_of_percentage_waste_foil 
    FROM total_waste AS tw 
    WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y') = COALESCE(?, DATE_FORMAT(tw.tanggal_dibuat, '%Y'))
    GROUP BY bulan
    ORDER BY STR_TO_DATE(DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m'), '%Y-%m') DESC
    LIMIT 36
) AS recent_data
ORDER BY STR_TO_DATE(bulan, '%Y-%m') ASC"  ;
		$queryparams = array($filling_kemas_tahun
);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_percentage_waste_foil');
		$dataset_labels =  array_column($dataset1, 'bulan');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 2
		$sqltext = "SELECT * 
FROM (
    SELECT 
        DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') AS bulan, 
        SUM(tw.percentage_waste_sachet) AS sum_of_percentage_waste_sachet 
    FROM total_waste AS tw 
    WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y') = COALESCE(?, DATE_FORMAT(tw.tanggal_dibuat, '%Y'))
    GROUP BY bulan
    ORDER BY STR_TO_DATE(DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m'), '%Y-%m') DESC
    LIMIT 36
) AS recent_data
ORDER BY STR_TO_DATE(bulan, '%Y-%m') ASC"   ;
		$queryparams = array($filling_kemas_tahun
);
		$dataset2 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset2, 'sum_of_percentage_waste_sachet');
		$dataset_labels =  array_column($dataset2, 'bulan');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 3
		$sqltext = "SELECT * 
FROM (
    SELECT 
        DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') AS bulan, 
        SUM(tw.percentage_waste_pack) AS sum_of_percentage_waste_pack 
    FROM total_waste AS tw 
    WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y') = COALESCE(?, DATE_FORMAT(tw.tanggal_dibuat, '%Y'))
    GROUP BY bulan
    ORDER BY STR_TO_DATE(DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m'), '%Y-%m') DESC
    LIMIT 36
) AS recent_data
ORDER BY STR_TO_DATE(bulan, '%Y-%m') ASC"   ;
		$queryparams = array($filling_kemas_tahun
);
		$dataset3 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset3, 'sum_of_percentage_waste_pack');
		$dataset_labels =  array_column($dataset3, 'bulan');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_persentasewasteperbatch Model Action
	* @return array
	*/
	function barchart_persentasewasteperbatch(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_batch_kemas = get_value('filling_kemas_batch_kemas');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_batch_kemas = get_value('filling_kemas_batch_kemas');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_batch_kemas = get_value('filling_kemas_batch_kemas');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.percentage_waste_foil) AS sum_of_percentage_waste_foil 
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
      AND (tw.batch_kemas = COALESCE(?, tw.batch_kemas))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY tw.tanggal_dibuat DESC
LIMIT 5;"       ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_batch_kemas);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_percentage_waste_foil');
		$dataset_labels =  array_column($dataset1, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 2
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.percentage_waste_sachet) AS sum_of_percentage_waste_sachet
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
      AND (tw.batch_kemas = COALESCE(?, tw.batch_kemas))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY tw.tanggal_dibuat DESC
LIMIT 5;"       ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_batch_kemas
);
		$dataset2 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset2, 'sum_of_percentage_waste_sachet');
		$dataset_labels =  array_column($dataset2, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 3
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.percentage_waste_pack) AS sum_of_percentage_waste_pack 
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
      AND (tw.batch_kemas = COALESCE(?, tw.batch_kemas))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY tw.tanggal_dibuat DESC
LIMIT 5;"     ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_batch_kemas
);
		$dataset3 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset3, 'sum_of_percentage_waste_pack');
		$dataset_labels =  array_column($dataset3, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_persentasewasteperline Model Action
	* @return array
	*/
	function barchart_persentasewasteperline(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_line = get_value('filling_kemas_line');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_line = get_value('filling_kemas_line');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_line = get_value('filling_kemas_line');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT 
    l.line AS line_name, 
    tw.filkem_id, 
    SUM(tw.percentage_waste_foil) AS sum_of_percentage_waste_foil 
FROM 
    total_waste AS tw
JOIN 
    line AS l ON tw.line = l.id
WHERE 
    DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
    AND (tw.line = COALESCE(?, tw.line))
GROUP BY 
    l.line
ORDER BY 
    tw.tanggal_dibuat DESC
    LIMIT 7;
"     ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_line
);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_percentage_waste_foil');
		$dataset_labels =  array_column($dataset1, 'line_name');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 2
		$sqltext = "SELECT 
    l.line AS line_name, 
    tw.filkem_id, 
    SUM(tw.percentage_waste_sachet) AS sum_of_percentage_waste_sachet
FROM 
    total_waste AS tw
JOIN 
    line AS l ON tw.line = l.id
WHERE 
    DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
    AND (tw.line = COALESCE(?, tw.line))
GROUP BY 
    l.line
ORDER BY 
    tw.tanggal_dibuat DESC
    LIMIT 7;
"     ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_line
);
		$dataset2 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset2, 'sum_of_percentage_waste_sachet');
		$dataset_labels =  array_column($dataset2, 'line_name');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 3
		$sqltext = "SELECT 
    l.line AS line_name, 
    tw.filkem_id, 
    SUM(tw.percentage_waste_pack) AS sum_of_percentage_waste_pack
FROM 
    total_waste AS tw
JOIN 
    line AS l ON tw.line = l.id
WHERE 
    DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
    AND (tw.line = COALESCE(?, tw.line))
GROUP BY 
    l.line
ORDER BY 
    tw.tanggal_dibuat DESC
    LIMIT 7;
"     ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_line
);
		$dataset3 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset3, 'sum_of_percentage_waste_pack');
		$dataset_labels =  array_column($dataset3, 'line_name');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_persentasewasteperproduk Model Action
	* @return array
	*/
	function barchart_persentasewasteperproduk(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_produk = get_value('filling_kemas_produk');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_produk = get_value('filling_kemas_produk');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_produk = get_value('filling_kemas_produk');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT 
    p.kode AS kode_produk, 
    tw.filkem_id, 
    SUM(tw.percentage_waste_foil) AS sum_of_percentage_waste_foil 
FROM 
    total_waste AS tw
JOIN 
    produk AS p ON tw.produk = p.id
WHERE 
    DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
    AND (tw.produk = COALESCE(?, tw.produk))
GROUP BY 
    p.kode
ORDER BY 
    tw.tanggal_dibuat DESC
    LIMIT 7;"   ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_produk
);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_percentage_waste_foil');
		$dataset_labels =  array_column($dataset1, 'kode_produk');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 2
		$sqltext = "SELECT 
    p.kode AS kode_produk, 
    tw.filkem_id, 
    SUM(tw.percentage_waste_sachet) AS sum_of_percentage_waste_sachet
FROM 
    total_waste AS tw
JOIN 
    produk AS p ON tw.produk = p.id
WHERE 
    DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
    AND (tw.produk = COALESCE(?, tw.produk))
GROUP BY 
    p.kode
ORDER BY 
    tw.tanggal_dibuat DESC
    LIMIT 7;"    ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_produk

);
		$dataset2 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset2, 'sum_of_percentage_waste_sachet');
		$dataset_labels =  array_column($dataset2, 'kode_produk');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 3
		$sqltext = "SELECT 
    p.kode AS kode_produk, 
    tw.filkem_id, 
    SUM(tw.percentage_waste_pack) AS sum_of_percentage_waste_pack
FROM 
    total_waste AS tw
JOIN 
    produk AS p ON tw.produk = p.id
WHERE 
    DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
    AND (tw.produk = COALESCE(?, tw.produk))
GROUP BY 
    p.kode
ORDER BY 
    tw.tanggal_dibuat DESC
    LIMIT 7;"    ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_produk

);
		$dataset3 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset3, 'sum_of_percentage_waste_pack');
		$dataset_labels =  array_column($dataset3, 'kode_produk');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_beratwasteperbatch Model Action
	* @return array
	*/
	function barchart_beratwasteperbatch(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_batch_kemas = get_value('filling_kemas_batch_kemas');
$filling_kemas_nc_sachet_kosong = get_value('filling_kemas_nc_sachet_kosong');
$filling_kemas_nc_sachet_isi = get_value('filling_kemas_nc_sachet_isi');
$filling_kemas_nc_sachet_nabrak = get_value('filling_kemas_nc_sachet_nabrak');
$filling_kemas_nc_pack_kosng = get_value('filling_kemas_nc_pack_kosng');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_batch_kemas = get_value('filling_kemas_batch_kemas');
$filling_kemas_nc_sachet_kosong = get_value('filling_kemas_nc_sachet_kosong');
$filling_kemas_nc_sachet_isi = get_value('filling_kemas_nc_sachet_isi');
$filling_kemas_nc_sachet_nabrak = get_value('filling_kemas_nc_sachet_nabrak');
$filling_kemas_nc_pack_kosng = get_value('filling_kemas_nc_pack_kosng');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_batch_kemas = get_value('filling_kemas_batch_kemas');
$filling_kemas_nc_sachet_kosong = get_value('filling_kemas_nc_sachet_kosong');
$filling_kemas_nc_sachet_isi = get_value('filling_kemas_nc_sachet_isi');
$filling_kemas_nc_sachet_nabrak = get_value('filling_kemas_nc_sachet_nabrak');
$filling_kemas_nc_pack_kosng = get_value('filling_kemas_nc_pack_kosng');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_batch_kemas = get_value('filling_kemas_batch_kemas');
$filling_kemas_nc_sachet_kosong = get_value('filling_kemas_nc_sachet_kosong');
$filling_kemas_nc_sachet_isi = get_value('filling_kemas_nc_sachet_isi');
$filling_kemas_nc_sachet_nabrak = get_value('filling_kemas_nc_sachet_nabrak');
$filling_kemas_nc_pack_kosng = get_value('filling_kemas_nc_pack_kosng');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.total_sachet_kosong) AS sum_of_total_sachet_kosong 
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
      AND (tw.batch_kemas = COALESCE(?, tw.batch_kemas))
      AND (tw.total_sachet_kosong = COALESCE(?, tw.total_sachet_kosong))
      AND (tw.total_sachet_isi = COALESCE(?, tw.total_sachet_isi))
      AND (tw.total_sachet_nabrak = COALESCE(?, tw.total_sachet_nabrak))
      AND (tw.total_pack_kosong = COALESCE(?, tw.total_pack_kosong))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY tw.tanggal_dibuat DESC
LIMIT 5;"           ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_batch_kemas,
$filling_kemas_nc_sachet_kosong,
$filling_kemas_nc_sachet_isi,
$filling_kemas_nc_sachet_nabrak,
$filling_kemas_nc_pack_kosng
);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_total_sachet_kosong');
		$dataset_labels =  array_column($dataset1, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 2
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.total_sachet_isi) AS sum_of_total_sachet_isi_1
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
      AND (tw.batch_kemas = COALESCE(?, tw.batch_kemas))
      AND (tw.total_sachet_kosong = COALESCE(?, tw.total_sachet_kosong))
      AND (tw.total_sachet_isi = COALESCE(?, tw.total_sachet_isi))
      AND (tw.total_sachet_nabrak = COALESCE(?, tw.total_sachet_nabrak))
      AND (tw.total_pack_kosong = COALESCE(?, tw.total_pack_kosong))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY tw.tanggal_dibuat DESC
LIMIT 5;"              ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_batch_kemas,
$filling_kemas_nc_sachet_kosong,
$filling_kemas_nc_sachet_isi,
$filling_kemas_nc_sachet_nabrak,
$filling_kemas_nc_pack_kosng

);
		$dataset2 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset2, 'sum_of_total_sachet_isi_1');
		$dataset_labels =  array_column($dataset2, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 3
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.total_sachet_nabrak) AS sum_of_total_sachet_nabrak_2
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
      AND (tw.batch_kemas = COALESCE(?, tw.batch_kemas))
      AND (tw.total_sachet_kosong = COALESCE(?, tw.total_sachet_kosong))
      AND (tw.total_sachet_isi = COALESCE(?, tw.total_sachet_isi))
      AND (tw.total_sachet_nabrak = COALESCE(?, tw.total_sachet_nabrak))
      AND (tw.total_pack_kosong = COALESCE(?, tw.total_pack_kosong))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY tw.tanggal_dibuat DESC
LIMIT 5;"             ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_batch_kemas,
$filling_kemas_nc_sachet_kosong,
$filling_kemas_nc_sachet_isi,
$filling_kemas_nc_sachet_nabrak,
$filling_kemas_nc_pack_kosng

);
		$dataset3 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset3, 'sum_of_total_sachet_nabrak_2');
		$dataset_labels =  array_column($dataset3, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 4
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.total_pack_kosong) AS sum_of_total_pack_kosong 
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
      AND (tw.batch_kemas = COALESCE(?, tw.batch_kemas))
      AND (tw.total_sachet_kosong = COALESCE(?, tw.total_sachet_kosong))
      AND (tw.total_sachet_isi = COALESCE(?, tw.total_sachet_isi))
      AND (tw.total_sachet_nabrak = COALESCE(?, tw.total_sachet_nabrak))
      AND (tw.total_pack_kosong = COALESCE(?, tw.total_pack_kosong))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY tw.tanggal_dibuat DESC
LIMIT 5;"           ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_batch_kemas,
$filling_kemas_nc_sachet_kosong,
$filling_kemas_nc_sachet_isi,
$filling_kemas_nc_sachet_nabrak,
$filling_kemas_nc_pack_kosng

);
		$dataset4 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset4, 'sum_of_total_pack_kosong');
		$dataset_labels =  array_column($dataset4, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_jumlahwasteperbatch Model Action
	* @return array
	*/
	function barchart_jumlahwasteperbatch(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_batch_kemas = get_value('filling_kemas_batch_kemas');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_batch_kemas = get_value('filling_kemas_batch_kemas');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_batch_kemas = get_value('filling_kemas_batch_kemas');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_batch_kemas = get_value('filling_kemas_batch_kemas');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.waste_foil) AS sum_of_total_waste_foil 
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
      AND (tw.batch_kemas = COALESCE(?, tw.batch_kemas))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY tw.tanggal_dibuat DESC
LIMIT 5;"         ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_batch_kemas);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_total_waste_foil');
		$dataset_labels =  array_column($dataset1, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 2
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.waste_sachet_filling) AS sum_of_total_waste_sachet_filling
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
      AND (tw.batch_kemas = COALESCE(?, tw.batch_kemas))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY tw.tanggal_dibuat DESC
LIMIT 5;"         ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_batch_kemas
);
		$dataset2 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset2, 'sum_of_total_waste_sachet_filling');
		$dataset_labels =  array_column($dataset2, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 3
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.waste_sachet_packing) AS sum_of_total_waste_sachet_packing
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
      AND (tw.batch_kemas = COALESCE(?, tw.batch_kemas))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY tw.tanggal_dibuat DESC
LIMIT 5;"          ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_batch_kemas

);
		$dataset3 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset3, 'sum_of_total_waste_sachet_packing');
		$dataset_labels =  array_column($dataset3, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 4
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.waste_pack) AS sum_of_total_waste_pack 
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
      AND (tw.batch_kemas = COALESCE(?, tw.batch_kemas))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY tw.tanggal_dibuat DESC
LIMIT 5;"       ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_batch_kemas
);
		$dataset4 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset4, 'sum_of_total_waste_pack');
		$dataset_labels =  array_column($dataset4, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_wastefoilterbanyak Model Action
	* @return array
	*/
	function barchart_wastefoilterbanyak(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.total_sachet_kosong) AS sum_of_total_sachet_kosong 
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY sum_of_total_sachet_kosong DESC
LIMIT 7;"     ;
		$queryparams = array($filling_kemas_bulan);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_total_sachet_kosong');
		$dataset_labels =  array_column($dataset1, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_wastesachetisiterbanyak Model Action
	* @return array
	*/
	function barchart_wastesachetisiterbanyak(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.total_sachet_isi) AS sum_of_total_sachet_isi 
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY sum_of_total_sachet_isi DESC
LIMIT 7;"      ;
		$queryparams = array($filling_kemas_bulan);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_total_sachet_isi');
		$dataset_labels =  array_column($dataset1, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_wastesachetnabrakterbanyak Model Action
	* @return array
	*/
	function barchart_wastesachetnabrakterbanyak(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.total_sachet_nabrak) AS sum_of_total_sachet_nabrak 
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY sum_of_total_sachet_nabrak DESC
LIMIT 7;"       ;
		$queryparams = array($filling_kemas_bulan);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_total_sachet_nabrak');
		$dataset_labels =  array_column($dataset1, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_wastepackterbanyak Model Action
	* @return array
	*/
	function barchart_wastepackterbanyak(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT tw.batch_kemas, tw.filkem_id, SUM(tw.total_pack_kosong) AS sum_of_total_pack_kosong 
FROM total_waste AS tw
WHERE DATE_FORMAT(tw.tanggal_dibuat, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
GROUP BY tw.batch_kemas, tw.filkem_id
ORDER BY sum_of_total_pack_kosong DESC
LIMIT 7;"       ;
		$queryparams = array($filling_kemas_bulan);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'sum_of_total_pack_kosong');
		$dataset_labels =  array_column($dataset1, 'batch_kemas');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
     * filling_kemas_filling_kemastanggal_option_list_2 Model Action
     * @return array
     */
	function filling_kemas_filling_kemastanggal_option_list_2(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT tanggal_dimasukkan AS value,tanggal_dimasukkan AS label FROM target_harian";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemasbulan_option_list_2 Model Action
     * @return array
     */
	function filling_kemas_filling_kemasbulan_option_list_2(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT bulan_dimasukkan AS value,bulan_dimasukkan AS label FROM target_bulanan";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_filling_kemastahun_option_list_2 Model Action
     * @return array
     */
	function filling_kemas_filling_kemastahun_option_list_2(){
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT 
    tahun_dimasukkan AS value, 
    tahun_dimasukkan AS label 
FROM 
    target_bulanan";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
	* barchart_targetbulanan Model Action
	* @return array
	*/
	function barchart_targetbulanan(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT tb.bulan_dimasukkan, tb.target_per_bulan
FROM target_bulanan AS tb
WHERE tb.bulan_dimasukkan = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))" ;
		$queryparams = array($filling_kemas_bulan);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'target_per_bulan');
		$dataset_labels =  array_column($dataset1, 'bulan_dimasukkan');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 2
		$sqltext = "SELECT tb.bulan_dimasukkan, tb.actual_batch_per_bulan
FROM target_bulanan AS tb
WHERE tb.bulan_dimasukkan = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))" ;
		$queryparams = array($filling_kemas_bulan);
		$dataset2 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset2, 'actual_batch_per_bulan');
		$dataset_labels =  array_column($dataset2, 'bulan_dimasukkan');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_targetharian Model Action
	* @return array
	*/
	function barchart_targetharian(){
		$filling_kemas_tanggal = get_value('filling_kemas_tanggal');
$filling_kemas_tanggal = get_value('filling_kemas_tanggal');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT th.tanggal_dimasukkan, th.target_per_hari
FROM target_harian AS th
WHERE DATE_FORMAT(th.tanggal_dimasukkan, '%Y-%m-%d') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m-%d'))"  ;
		$queryparams = array($filling_kemas_tanggal);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'target_per_hari');
		$dataset_labels =  array_column($dataset1, 'tanggal_dimasukkan');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		//set query result for dataset 2
		$sqltext = "SELECT th.tanggal_dimasukkan, th.actual_batch_per_hari
FROM target_harian AS th
WHERE DATE_FORMAT(th.tanggal_dimasukkan, '%Y-%m-%d') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m-%d'))" ;
		$queryparams = array($filling_kemas_tanggal);
		$dataset2 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset2, 'actual_batch_per_hari');
		$dataset_labels =  array_column($dataset2, 'tanggal_dimasukkan');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_counterpersentasebulanan Model Action
	* @return array
	*/
	function barchart_counterpersentasebulanan(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT tb.bulan_dimasukkan, tb.percentage_per_bulan
FROM target_bulanan AS tb
WHERE tb.bulan_dimasukkan = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))"   ;
		$queryparams = array($filling_kemas_bulan);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'percentage_per_bulan');
		$dataset_labels =  array_column($dataset1, 'bulan_dimasukkan');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* doughnutchart_persentasebulanan Model Action
	* @return array
	*/
	function doughnutchart_persentasebulanan(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT 
    'Progres' AS label, 
    SUM(tb.actual_batch_per_bulan) AS value, 
    tb.bulan_dimasukkan 
FROM 
    target_bulanan AS tb 
WHERE 
    tb.bulan_dimasukkan = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m')) 
GROUP BY 
    tb.bulan_dimasukkan

UNION ALL

SELECT 
    'Sisa Target' AS label, 
    (SUM(tb.target_per_bulan) - SUM(tb.actual_batch_per_bulan)) AS value, 
    tb.bulan_dimasukkan 
FROM 
    target_bulanan AS tb 
WHERE 
    tb.bulan_dimasukkan = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m')) 
GROUP BY 
    tb.bulan_dimasukkan" ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_bulan);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'value');
		$dataset_labels =  array_column($dataset1, 'label');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_counterpersentaseharian Model Action
	* @return array
	*/
	function barchart_counterpersentaseharian(){
		$filling_kemas_tanggal = get_value('filling_kemas_tanggal');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT th.tanggal_dimasukkan, th.percentage_per_hari
FROM target_harian AS th
WHERE DATE_FORMAT(th.tanggal_dimasukkan, '%Y-%m-%d') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m-%d'))" ;
		$queryparams = array($filling_kemas_tanggal);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'percentage_per_hari');
		$dataset_labels =  array_column($dataset1, 'tanggal_dimasukkan');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* doughnutchart_persentaseharian Model Action
	* @return array
	*/
	function doughnutchart_persentaseharian(){
		$filling_kemas_tanggal = get_value('filling_kemas_tanggal');
$filling_kemas_tanggal = get_value('filling_kemas_tanggal');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT 
    'Progres' AS label, 
    SUM(th.actual_batch_per_hari) AS value, 
    th.tanggal_dimasukkan 
FROM 
    target_harian AS th 
WHERE 
    DATE_FORMAT(th.tanggal_dimasukkan, '%Y-%m-%d') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m-%d'))
GROUP BY 
    th.tanggal_dimasukkan

UNION ALL

SELECT 
    'Sisa Target' AS label, 
    (SUM(th.target_per_hari) - SUM(th.actual_batch_per_hari)) AS value, 
    th.tanggal_dimasukkan 
FROM 
    target_harian AS th 
WHERE 
    DATE_FORMAT(th.tanggal_dimasukkan, '%Y-%m-%d') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m-%d'))
GROUP BY 
    th.tanggal_dimasukkan" ;
		$queryparams = array($filling_kemas_tanggal,
$filling_kemas_tanggal);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'value');
		$dataset_labels =  array_column($dataset1, 'label');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_batchperbulan Model Action
	* @return array
	*/
	function barchart_batchperbulan(){
		$filling_kemas_tahun = get_value('filling_kemas_tahun');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT * FROM (
    SELECT tb.bulan_dimasukkan, tb.actual_batch_per_bulan 
    FROM target_bulanan AS tb 
    WHERE (tahun_dimasukkan = COALESCE(?, tahun_dimasukkan))
    GROUP BY tb.bulan_dimasukkan
    ORDER BY STR_TO_DATE(tb.bulan_dimasukkan, '%Y-%m') DESC
    LIMIT 24
) AS recent_data
ORDER BY STR_TO_DATE(bulan_dimasukkan, '%Y-%m') ASC" ;
		$queryparams = array($filling_kemas_tahun);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'actual_batch_per_bulan');
		$dataset_labels =  array_column($dataset1, 'bulan_dimasukkan');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_batchperhari Model Action
	* @return array
	*/
	function barchart_batchperhari(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT * FROM (
    SELECT th.tanggal_dimasukkan, th.actual_batch_per_hari 
    FROM target_harian AS th 
    WHERE (bulan_dimasukkan = COALESCE(?, bulan_dimasukkan))
    GROUP BY th.tanggal_dimasukkan
    ORDER BY th.tanggal_dimasukkan DESC
    LIMIT 31
) AS recent_data
ORDER BY tanggal_dimasukkan ASC" ;
		$queryparams = array($filling_kemas_bulan);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'actual_batch_per_hari');
		$dataset_labels =  array_column($dataset1, 'tanggal_dimasukkan');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_lineperbulan Model Action
	* @return array
	*/
	function barchart_lineperbulan(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT 
    l.line AS line_name, 
    SUM(COALESCE(current_month_data.total_batch, 0) - COALESCE(previous_month_data.total_batch, 0)) AS actual_batch
FROM (
    -- Subquery to get the latest cumulative total_batch per line for the current month
    SELECT tc.line, tc.filkem_id, MAX(tc.total_batch) AS total_batch
    FROM total_counter AS tc
    WHERE DATE_FORMAT(tc.terakhir_diperbarui, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
    GROUP BY tc.line, tc.filkem_id
) AS current_month_data
LEFT JOIN (
    -- Subquery to get the latest cumulative total_batch per line before the current month
    SELECT tc.line, tc.filkem_id, tc.total_batch
    FROM total_counter AS tc
    WHERE tc.terakhir_diperbarui = (
        SELECT MAX(tc2.terakhir_diperbarui)
        FROM total_counter AS tc2
        WHERE tc2.line = tc.line AND tc2.filkem_id = tc.filkem_id AND DATE_FORMAT(tc2.terakhir_diperbarui, '%Y-%m') < COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
    )
) AS previous_month_data
ON current_month_data.line = previous_month_data.line AND current_month_data.filkem_id = previous_month_data.filkem_id
JOIN line AS l
ON current_month_data.line = l.id
GROUP BY l.line" ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_bulan);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'actual_batch');
		$dataset_labels =  array_column($dataset1, 'line_name');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_lineperhari Model Action
	* @return array
	*/
	function barchart_lineperhari(){
		$filling_kemas_tanggal = get_value('filling_kemas_tanggal');
$filling_kemas_tanggal = get_value('filling_kemas_tanggal');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT 
    l.line AS line_name, 
    SUM(COALESCE(current_date_data.total_batch, 0) - COALESCE(previous_date_data.total_batch, 0)) AS actual_total_batch
FROM (
    -- Subquery to get the latest cumulative total_batch per line for the current date
    SELECT tc.line, tc.filkem_id, MAX(tc.total_batch) AS total_batch
    FROM total_counter AS tc
    WHERE DATE(tc.terakhir_diperbarui) = COALESCE(?, CURDATE())
    GROUP BY tc.line, tc.filkem_id
) AS current_date_data
LEFT JOIN (
    -- Subquery to get the latest cumulative total_batch per line before the current date
    SELECT tc.line, tc.filkem_id, tc.total_batch
    FROM total_counter AS tc
    WHERE tc.terakhir_diperbarui = (
    SELECT MAX(tc2.terakhir_diperbarui)
        FROM total_counter AS tc2
        WHERE tc2.line = tc.line AND tc2.filkem_id = tc.filkem_id AND DATE(tc2.terakhir_diperbarui) < COALESCE(?, CURDATE())
    )
) AS previous_date_data
ON current_date_data.line = previous_date_data.line AND current_date_data.filkem_id = previous_date_data.filkem_id
JOIN line AS l
ON current_date_data.line = l.id
GROUP BY l.line" ;
		$queryparams = array($filling_kemas_tanggal,
$filling_kemas_tanggal);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'actual_total_batch');
		$dataset_labels =  array_column($dataset1, 'line_name');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_produkperbulan Model Action
	* @return array
	*/
	function barchart_produkperbulan(){
		$filling_kemas_bulan = get_value('filling_kemas_bulan');
$filling_kemas_bulan = get_value('filling_kemas_bulan');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT 
    p.kode AS kode_produk, 
    SUM(COALESCE(current_month_data.total_batch, 0) - COALESCE(previous_month_data.total_batch, 0)) AS actual_batch
FROM (
    -- Subquery to get the latest cumulative total_batch per produk for the current month
    SELECT tc.produk, tc.filkem_id, MAX(tc.total_batch) AS total_batch
    FROM total_counter AS tc
    WHERE DATE_FORMAT(tc.terakhir_diperbarui, '%Y-%m') = COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
    GROUP BY tc.produk, tc.filkem_id
) AS current_month_data
LEFT JOIN (
    -- Subquery to get the latest cumulative total_batch per produk before the current month
    SELECT tc.produk, tc.filkem_id, tc.total_batch
    FROM total_counter AS tc
    WHERE tc.terakhir_diperbarui = (
    SELECT MAX(tc2.terakhir_diperbarui)
        FROM total_counter AS tc2
        WHERE tc2.produk = tc.produk AND tc2.filkem_id = tc.filkem_id AND DATE_FORMAT(tc2.terakhir_diperbarui, '%Y-%m') < COALESCE(?, DATE_FORMAT(NOW(), '%Y-%m'))
    )
) AS previous_month_data
ON current_month_data.produk = previous_month_data.produk AND current_month_data.filkem_id = previous_month_data.filkem_id
JOIN produk AS p
ON current_month_data.produk = p.id
GROUP BY p.kode" ;
		$queryparams = array($filling_kemas_bulan,
$filling_kemas_bulan);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'actual_batch');
		$dataset_labels =  array_column($dataset1, 'kode_produk');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
	* barchart_produkperhari Model Action
	* @return array
	*/
	function barchart_produkperhari(){
		$filling_kemas_tanggal = get_value('filling_kemas_tanggal');
$filling_kemas_tanggal = get_value('filling_kemas_tanggal');
		$db = $this->GetModel();
		$chart_data = array(
			"labels"=> array(),
			"datasets"=> array(),
		);
		
		//set query result for dataset 1
		$sqltext = "SELECT 
    p.kode AS kode_produk, 
    SUM(COALESCE(current_date_data.total_batch, 0) - COALESCE(previous_date_data.total_batch, 0)) AS actual_batch
FROM (
    -- Subquery to get the latest cumulative total_batch per produk for the current month
    SELECT tc.produk, tc.filkem_id, MAX(tc.total_batch) AS total_batch
    FROM total_counter AS tc
    WHERE DATE(tc.terakhir_diperbarui) = COALESCE(?, CURDATE())
    GROUP BY tc.produk, tc.filkem_id
) AS current_date_data
LEFT JOIN (
    -- Subquery to get the latest cumulative total_batch per produk before the current month
    SELECT tc.produk, tc.filkem_id, tc.total_batch
    FROM total_counter AS tc
    WHERE tc.terakhir_diperbarui = (
    SELECT MAX(tc2.terakhir_diperbarui)
        FROM total_counter AS tc2
        WHERE tc2.produk = tc.produk AND tc2.filkem_id = tc.filkem_id AND DATE(tc2.terakhir_diperbarui) < COALESCE(?, CURDATE())
    )
) AS previous_date_data
ON current_date_data.produk = previous_date_data.produk AND current_date_data.filkem_id = previous_date_data.filkem_id
JOIN produk AS p
ON current_date_data.produk = p.id
GROUP BY p.kode" ;
		$queryparams = array($filling_kemas_tanggal,
$filling_kemas_tanggal);
		$dataset1 = $db->rawQuery($sqltext, $queryparams);
		$dataset_data =  array_column($dataset1, 'actual_batch');
		$dataset_labels =  array_column($dataset1, 'kode_produk');
		$chart_data["labels"] = array_unique(array_merge($chart_data["labels"], $dataset_labels));
		$chart_data["datasets"][] = $dataset_data;

		return $chart_data;
	}

	/**
     * filling_kemas_history_filkembatch_kemas_option_list Model Action
     * @return array
     */
	function filling_kemas_history_filkembatch_kemas_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT batch_kemas AS value,batch_kemas AS label FROM history_filkem";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_history_filkemtanggal_option_list Model Action
     * @return array
     */
	function filling_kemas_history_filkemtanggal_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT tanggal AS value,tanggal AS label FROM history_filkem";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_history_filkembulan_option_list Model Action
     * @return array
     */
	function filling_kemas_history_filkembulan_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT bulan AS value,bulan AS label FROM history_filkem";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_history_filkemtahun_option_list Model Action
     * @return array
     */
	function filling_kemas_history_filkemtahun_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT tahun AS value,tahun AS label FROM history_filkem";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_target_bulananbulan_dimasukkan_option_list Model Action
     * @return array
     */
	function filling_kemas_target_bulananbulan_dimasukkan_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT bulan_dimasukkan AS value,bulan_dimasukkan AS label FROM target_bulanan";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_target_hariantanggal_dimasukkan_option_list Model Action
     * @return array
     */
	function filling_kemas_target_hariantanggal_dimasukkan_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT tanggal_dimasukkan AS value,tanggal_dimasukkan AS label FROM target_harian";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_total_wasteline_option_list Model Action
     * @return array
     */
	function filling_kemas_total_wasteline_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,line AS label FROM line";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_total_wasteproduk_option_list Model Action
     * @return array
     */
	function filling_kemas_total_wasteproduk_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT id AS value,kode AS label FROM produk";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * filling_kemas_total_wastebatch_kemas_option_list Model Action
     * @return array
     */
	function filling_kemas_total_wastebatch_kemas_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT batch_kemas AS value,batch_kemas AS label FROM total_waste";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

}
