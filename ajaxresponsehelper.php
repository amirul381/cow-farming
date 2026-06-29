<?php 
spl_autoload_register(function($class_name){
	
	include "classes/".$class_name.".php";
});

if(isset($_POST['helpertype'])){
	
	if($_POST['helpertype'] == 'farmerName'  ){
		
		$cowId = $_POST['cowId'];

		$sql = "select cow.tagno, farm.first_name, farm.surname from cow left join farm on farm.id=cow.farm_id where cow.id = '$cowId' ";
		$db = new database;
		$alldata = $db->selectbyid($sql);
		
		echo json_encode($alldata);
		exit;
	}
	
	if($_POST['helpertype'] == 'firstLastName'  ){
		
		$farmId = $_POST['farmId'];

		$sql = "select farm.first_name, farm.surname from farm where id = '$farmId' ";
		$db = new database;
		$alldata = $db->selectbyid($sql);
		
		echo json_encode($alldata);
		exit;
	}
	
	
}