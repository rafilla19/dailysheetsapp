<?php
define("DEFAULT_TIMEZONE", "Asia/Jakarta"); // set php date functions timezone
define("DEVELOPMENT_MODE" , true);// set to false when in production

// return full path of application directory
define("ROOT", str_replace("\\", "/", dirname(__FILE__)) . "/");

// return the application directory name.
define("ROOT_DIR_NAME", basename(ROOT));

define("SITE_NAME", "Daily Sheets App");


// Get Site Address Dynamically
$site_addr = (isset($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off" ? "https" : "http") . "://" . $_SERVER["HTTP_HOST"] . dirname($_SERVER["SCRIPT_NAME"]);

//Must end with /
$site_addr = rtrim($site_addr, "/\\") . "/";

// Can Be Set Manually Like "http://localhost/mysite/".
define("SITE_ADDR", $site_addr);

define("APP_ID", "38718a5405eecf899d3e715e140e1578");

// Application Default Color (Mostly Used By Mobile)
define("META_THEME_COLOR", "#000000");

//Application resource access status
define("AUTHORIZED", 200);
define("UNAUTHORIZED", 401);
define("NOROLE", 404);
define("FORBIDDEN", 403);

// Application Files and Directories 
define("IMG_DIR",  "assets/images/");
define("FONTS_DIR",  "assets/fonts/");
define("SITE_FAVICON", IMG_DIR . "favicon.ico");
define("SITE_LOGO", IMG_DIR . "logo.svg");

define("CSS_DIR", SITE_ADDR . "assets/css/");
define("JS_DIR", SITE_ADDR . "assets/js/");

define("APP_DIR", "app/");
define("SYSTEM_DIR", "system/");
define("HELPERS_DIR", "helpers/");
define("LIBS_DIR", "libs/");
define("LANGS_DIR", "languages/");
define("MODELS_DIR", APP_DIR . "models/");
define("CONTROLLERS_DIR", APP_DIR . "controllers/");
define("VIEWS_DIR", APP_DIR . "views/");
define("LAYOUTS_DIR", VIEWS_DIR . "layouts/");
define("PAGES_DIR", VIEWS_DIR . "partials/");
define("AUDIT_LOGS_DIR", "logs/");

// File Upload Directories 
define("UPLOAD_DIR", "uploads/");
define("UPLOAD_FILE_DIR", UPLOAD_DIR . "files/");
define("UPLOAD_IMG_DIR", UPLOAD_DIR . "photos/");
define("MAX_UPLOAD_FILESIZE", trim(ini_get("upload_max_filesize")));

// First page to see after user login 
define("HOME_PAGE", "Home");
define("DEFAULT_PAGE", "index"); //Default Controller Class
define("DEFAULT_PAGE_ACTION", "index"); //Default Controller Action
define("DEFAULT_LAYOUT", LAYOUTS_DIR . "main_layout.php");
define("DEFAULT_LANGUAGE", "english"); //Default Language

// Page Meta Information
define("META_AUTHOR", "");
define("META_DESCRIPTION", "");
define("META_KEYWORDS", "");
define("META_VIEWPORT", "width=device-width, initial-scale=1.0");
define("PAGE_CHARSET", "UTF-8");

// Email Configuration Default Settings
define("USE_SMTP",false);
define("SMTP_USERNAME", "");
define("SMTP_PASSWORD", "");
define("SMTP_HOST", "");
define("SMTP_PORT", "");

//Default Email Sender Details. Please set this even if you are not using SMTP
define("DEFAULT_EMAIL", "");
define("DEFAULT_EMAIL_ACCOUNT_NAME", "");

// Database Configuration Settings
define("DB_HOST", "10.127.17.10");
define("DB_USERNAME", "pc-shalwaa");
define("DB_PASSWORD", "pc-shalwaa");
define("DB_NAME", "daily_sheets_app");
define("DB_TYPE", "mysql");
define("DB_PORT", "3306");
define("DB_CHARSET", "utf8");

// Database Configuration Settings 2 next batch
define("DB2_HOST", "10.127.6.16");
define("DB2_USERNAME", "pc-shalwa");
define("DB2_PASSWORD", "pc-shalwa");
define("DB2_NAME", "batch_tracker");
define("DB2_TYPE", "mysql");
define("DB2_PORT", "3306");
define("DB2_CHARSET", "utf8");

// Database Configuration Settings 3 breakdown management
define("DB3_HOST", "10.127.17.10");
define("DB3_USERNAME", "pc-shalwaa");
define("DB3_PASSWORD", "pc-shalwaa");
define("DB3_NAME", "new_breakdown_management_2");
define("DB3_TYPE", "mysql");
define("DB3_PORT", "3306");
define("DB3_CHARSET", "utf8");

// IBC Center (Postgres) - cache realtime data IBC Tank dari Batch Reporter, sumber data Tipping di filling_kemas/pencapaian
define("IBC_CENTER_HOST", "10.127.6.16");
define("IBC_CENTER_PORT", "5432");
define("IBC_CENTER_DBNAME", "ibc_center");
define("IBC_CENTER_USERNAME", "ibc");
define("IBC_CENTER_PASSWORD", "ibc123");

// Batch Reporter HTTP API - sumber langsung data Tipping & Spare Bulk
define("BATCH_REPORTER_BASEURL", "http://10.127.15.131:22000");
define("BATCH_REPORTER_LOGIN_PATH", "/api/login");
define("BATCH_REPORTER_REFRESH_PATH", "/api/r/auth");
define("BATCH_REPORTER_IBC_PATH", "/api/r/monitor/ibc-tank");
define("BATCH_REPORTER_DISCHARGE_PATH", "/api/r/monitor/discharge");
define("BATCH_REPORTER_USERNAME", "pkpa");
define("BATCH_REPORTER_PASSWORD", "pkpab7");
define("BATCH_REPORTER_TOKEN_FILE", ROOT . "storage/batch_reporter_token.json");
define("BATCH_REPORTER_DISCHARGE_CACHE_FILE", ROOT . "storage/batch_reporter_discharge_cache.json");
define("BATCH_REPORTER_DISCHARGE_CACHE_TTL", 20); // seconds - shared across all users hitting pencapaian page
// Catatan: endpoint discharge dipanggil dengan machine_no = kode Line apa adanya (mis. "A"),
// BUKAN kode train (K1G#P01) - endpoint balik data kosong kalau dikasih kode train.

define("MAX_RECORD_COUNT", 20); //Default Max Records to Retrieve  per Page
define("ORDER_TYPE", "DESC");  //Default Order Type

// Active User Profile Details
define('USER_ID',(isset($_SESSION[APP_ID.'user_data']) ? $_SESSION[APP_ID.'user_data']['id'] : null ));
define('USER_NAME',(isset($_SESSION[APP_ID.'user_data']) ? $_SESSION[APP_ID.'user_data']['username'] : null ));
define('USER_EMAIL',(isset($_SESSION[APP_ID.'user_data']) ? $_SESSION[APP_ID.'user_data']['name'] : null ));

define('USER_ROLE',(isset($_SESSION[APP_ID.'user_data']) ? $_SESSION[APP_ID.'user_data']['user_role_id'] : null ));