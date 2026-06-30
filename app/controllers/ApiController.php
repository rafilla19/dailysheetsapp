<?php

/**
 * Info Contoller Class
 * @category  Controller
 */

class ApiController extends BaseController
{

	/**
	 * call model action to retrieve data
	 * @return json data
	 */

	function json($action, $arg1 = null, $arg2 = null)
	{
		$model = new SharedController;
		$args = array($arg1, $arg2);
		$data = call_user_func_array(array($model, $action), $args);
		render_json($data);
	}
	
	public function __construct() {
        // Database connection
        global $db;
    
        $host = 'localhost'; 
        $dbname = 'logbook_dummy'; 
        $username = 'root'; 
        $password = '';
        $port = '3310'; // Ensure this is set to the correct port
    
        try {
            // Initialize the database connection with port
            $db = new PDO("mysql:host=$host;port=$port;dbname=$dbname", $username, $password);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Set error mode to exception
        } catch (PDOException $e) {
            // Handle connection error
            echo "Connection failed: " . $e->getMessage();
        }
    }
	
	public function get_latest_batch_updates()
    {
        // Ensure the database connection is established
        global $db;
    
        // Check if the database connection exists
        if ($db === null) {
            // Handle the error (e.g., log it, throw an exception)
            return render_json(['error' => 'Database connection not established']);
        }
    
        // SQL Query for getting the latest updates
        $sql = "SELECT * FROM filling_kemas";
        
        // Execute the query
        $stmt = $db->prepare($sql);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        // Return results in JSON format
        render_json($result);
    }
}
