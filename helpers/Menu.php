<?php
/**
 * Menu Items
 * All Project Menu
 * @category  Menu List
 */

class Menu{
	
	
			public static $navbarsideleft = array(
		array(
			'path' => 'home', 
			'label' => 'Home', 
			'icon' => '<i class="fa fa-home "></i>'
		),
		
		array(
			'path' => '/', 
			'label' => 'Data', 
			'icon' => '<i class="fa fa-folder-open "></i>','submenu' => array(
		array(
			'path' => 'filling_kemas', 
			'label' => 'Filling - Packing', 
			'icon' => '<i class="fa fa-caret-right "></i>'
		),
		
		array(
			'path' => 'filling_kemas/filling', 
			'label' => 'Filling', 
			'icon' => '<i class="fa fa-caret-right "></i>'
		),
		
		array(
			'path' => 'filling_kemas/kemas', 
			'label' => 'Packing', 
			'icon' => '<i class="fa fa-caret-right "></i>'
		),
		
		array(
			'path' => 'total_waste', 
			'label' => 'Waste', 
			'icon' => '<i class="fa fa-caret-right "></i>'
		),
		
		array(
			'path' => 'history_filkem', 
			'label' => 'Record', 
			'icon' => '<i class="fa fa-caret-right "></i>'
		)
	)
		),
		
		array(
			'path' => 'serah_terima', 
			'label' => 'Serah Terima', 
			'icon' => '<i class="fa fa-book "></i>'
		),
		
		array(
			'path' => '/', 
			'label' => 'Summary', 
			'icon' => '<i class="fa fa-bullhorn "></i>','submenu' => array(
		array(
			'path' => 'filling_kemas/pencapaian',
			'label' => 'Pencapaian Harian',
			'icon' => '<i class="fa fa-caret-right "></i>'
		),

		array(
			'path' => 'filling_kemas/pencapaian_bulanan',
			'label' => 'Pencapaian Bulanan & Tahunan',
			'icon' => '<i class="fa fa-caret-right "></i>'
		),

		array(
			'path' => 'filling_kemas/waste',
			'label' => 'Waste',
			'icon' => '<i class="fa fa-caret-right "></i>'
		)
	)
		),
		
		array(
			'path' => '/', 
			'label' => 'Target', 
			'icon' => '<i class="fa fa-crosshairs "></i>','submenu' => array(
		array(
			'path' => 'target_bulanan', 
			'label' => 'Bulanan', 
			'icon' => '<i class="fa fa-caret-right "></i>'
		),
		
		array(
			'path' => 'target_harian', 
			'label' => 'Harian', 
			'icon' => '<i class="fa fa-caret-right "></i>'
		),
		
		array(
			'path' => 'role_permissions/access_2', 
			'label' => 'Anda Tidak Memiliki Akses', 
			'icon' => '<i class="fa fa-close "></i>'
		)
	)
		),
		
		array(
			'path' => '/', 
			'label' => 'Developer', 
			'icon' => '<i class="fa fa-keyboard-o "></i>','submenu' => array(
		array(
			'path' => 'users', 
			'label' => 'Users', 
			'icon' => '<i class="fa fa-caret-right "></i>'
		),
		
		array(
			'path' => 'line', 
			'label' => 'Line', 
			'icon' => '<i class="fa fa-caret-right "></i>'
		),
		
		array(
			'path' => 'produk', 
			'label' => 'Produk', 
			'icon' => '<i class="fa fa-caret-right "></i>'
		),
		
		array(
			'path' => 'shift', 
			'label' => 'Shift', 
			'icon' => '<i class="fa fa-caret-right "></i>'
		),
		
		array(
			'path' => 'roles', 
			'label' => 'Roles', 
			'icon' => '<i class="fa fa-caret-right "></i>'
		),
		
		array(
			'path' => 'total_counter', 
			'label' => 'Total Counter', 
			'icon' => '<i class="fa fa-caret-right "></i>'
		),
		
		array(
			'path' => 'role_permissions/access', 
			'label' => 'Anda Tidak Memiliki Akses', 
			'icon' => '<i class="fa fa-close "></i>'
		)
	)
		),
		
		array(
			'path' => 'app_logs', 
			'label' => 'Audit Trail', 
			'icon' => '<i class="fa fa-shield "></i>'
		),
		
		array(
			'path' => 'filling_kemas/jam', 
			'label' => 'Waktu Cikarang', 
			'icon' => '<i class="fa fa-calendar-o "></i>'
		)
	);
		
			public static $navbartopright = array(
		array(
			'path' => 'home', 
			'label' => 'Home', 
			'icon' => ''
		),
		
		array(
			'path' => '/', 
			'label' => 'Data', 
			'icon' => '','submenu' => array(
		array(
			'path' => 'filling_kemas', 
			'label' => 'Filkem', 
			'icon' => '<i class="fa fa-angle-right "></i>'
		),
		
		array(
			'path' => 'filling_kemas/filling', 
			'label' => 'Filling', 
			'icon' => '<i class="fa fa-angle-right "></i>'
		),
		
		array(
			'path' => 'filling_kemas/kemas', 
			'label' => 'Kemas', 
			'icon' => '<i class="fa fa-angle-right "></i>'
		),
		
		array(
			'path' => 'total_waste', 
			'label' => 'Waste', 
			'icon' => '<i class="fa fa-angle-right "></i>'
		),
		
		array(
			'path' => 'history_filkem', 
			'label' => 'Record', 
			'icon' => '<i class="fa fa-angle-right "></i>'
		)
	)
		),
		
		array(
			'path' => 'serah_terima', 
			'label' => 'Serah-Terima', 
			'icon' => ''
		)
	);
		
	
	
			public static $status = array(
		array(
			"value" => "Done", 
			"label" => "Done", 
		),
		array(
			"value" => "Halfway", 
			"label" => "Halfway", 
		),
		array(
			"value" => "Ongoing", 
			"label" => "Ongoing", 
		),);
		
			public static $titik_sampling = array(
		array(
			"value" => "Awal", 
			"label" => "AWAL", 
		),
		array(
			"value" => "Tengah", 
			"label" => "TENGAH", 
		),
		array(
			"value" => "Akhir", 
			"label" => "AKHIR", 
		),);
		
			public static $status2 = array(
		array(
			"value" => "Approved", 
			"label" => "Approved", 
		),);
		
}