<?php

include __DIR__ . "/../includes/header.php";

spl_autoload_register(function($class_name){
    // ===== __DIR__ ব্যবহার করে সঠিক পাথ দিন =====
    $file = __DIR__ . "/../classes/" . $class_name . ".php";
    
    if(file_exists($file)){
        include $file;
    } else {
        // ডিবাগিং এর জন্য
        echo "<!-- Class file not found: " . $file . " -->";
    }
});
		   

	if(isset($_GET['id'])){
		$id = $_GET['id']; 
	}


$db = new database;
$sql = "select * from farm where id ='$id'";
$databyid = $db->selectbyid($sql);

//echo $databyid->email;die();
//print_r($databyid);die();

?>

<!--mycode-->	
<div class="container mt-3">
<div class="table-responsive{-sm|-md|-lg|-xl|-xxl}">
	<table class="table table-bordered">
		<tr>
		<th>Date Of Entry :</th>
		<td><?php echo date('d-m-y', strtotime($databyid->date_of_entry)); ?></td>
		</tr>
		<tr>
		<th>First Name :</th>
		<td><?php echo $databyid->first_name; ?></td>
		</tr>
		<tr>
		<th>Surname :</th>
		<td><?php echo $databyid->surname; ?></td>
		</tr>
		<tr>
		<th>Mobile :</th>
		<td><?php echo $databyid->mobile; ?></td>
		</tr>
		<tr>
		<th>Farmer Age :</th>
		<td><?php echo $databyid->farmer_age; ?></td>
		</tr>
		<tr>
		<th>Farmer Education :</th>
		<td><?php echo $databyid->farmer_edu; ?></td>
		</tr>
		<tr>
		<th>Farm Name : </th>
		<td><strong><?php echo $databyid->farm_name; ?></strong></td>
		</tr>
		<tr>
		<th>Village :</th>
		<td><?php echo $databyid->village; ?></td>
		</tr>
		<tr>
		<th>Upazila :</th>
		<td><?php echo $databyid->upazila; ?></td>
		</tr>
		<tr>
		<th>District :</th>
		<td><?php echo $databyid->district; ?></td>
		</tr>
		<tr>
		<th>Latitude :</th>
		<td><?php echo $databyid->latitude; ?></td>
		</tr>
		<tr>
		<th>Longitude :</th>
		<td><?php echo $databyid->longitude; ?></td>
		</tr>

		<tr>
		<th>Purpose :</th>
		<td><?php echo $databyid->purpose; ?></td>
		</tr>
		<tr>
		<th>Homestead Area :</th>
		<td><?php echo $databyid->homestead; ?></td>
		</tr>
		<tr>
		<th>Pasture Area :</th>
		<td><?php echo $databyid->pastureland; ?></td>
		</tr>
		<tr>
		<th>Crops Area :</th>
		<td><?php echo $databyid->cropsland; ?></td>
		</tr>
		<tr>
		<th>Forest Area :</th>
		<td><?php echo $databyid->forestland; ?></td>
		</tr>
		<tr>
		<th>Farm Area :</th>
		<td><?php echo $databyid->farmland; ?></td>
		</tr>
		<tr>
		<th>Rented Area :</th>
		<td><?php echo $databyid->rented; ?></td>
		</tr>
		<tr>
		<th>Total Area :</th>
		<td><?php echo $databyid->total_land; ?></td>
		</tr>
		
		<tr>
		<th>Date of Visit :</th>
		<td><?php echo date('d-m-y', strtotime($databyid->date_of_visit)); ?></td>
		</tr>
		
		<tr>
		<th>Total Cattle Heads:</th>
		<td><?php echo $databyid->total_cattle_heads; ?></td>
		</tr>
		<tr>
		<th>Total breedable Females:</th>
		<td><?php echo $databyid->total_breedable_females; ?></td>
		</tr>
	
		<tr>
		<th>Pregnant Type:</th>
		<td><?php echo $databyid->pregnant_type; ?></td>
		</tr>
		
		<tr>
		<th>Present Total Milk Yield:</th>
		<td><?php echo $databyid->present_total_milk_yield; ?></td>
		</tr>
		
		
		
		
		<tr>
		<th>Feeds :</th>
		<td><?php echo $databyid->feeds; ?></td>
		</tr>
		<tr>
		<th>Concentrate Feed Offer To :</th>
		<td><?php echo $databyid->concentrateto; ?></td>
		</tr>
		<tr>
		<th>Forage :</th>
		<td><?php echo $databyid->forage; ?></td>
		</tr>
		<tr>
		<th>Recording :</th>
		<td><?php echo $databyid->recording; ?></td>
		</tr>
		<tr>
		<th>Breeding Method :</th>
		<td><?php echo $databyid->breeding_method; ?></td>
		</tr>
		<tr>
		<th>Grazing :</th>
		<td><?php echo $databyid->grazing; ?></td>
		</tr>
		<tr>
		<th>No. of Milking :</th>
		<td><?php echo $databyid->no_of_milking; ?></td>
		</tr>
		<tr>
		<th>Milking System :</th>
		<td><?php echo $databyid->milking_system; ?></td>
		</tr>
		
		<tr>
		<th>Suckling:</th>
		<td><?php echo $databyid->suckling; ?></td>
		</tr>
		<tr>
		<th>Mastitis Detection:</th>
		<td><?php echo $databyid->mastitis_detection; ?></td>
		</tr>
		<tr>
		<th>Udder Wash:</th>
		<td><?php echo $databyid->udder_wash; ?></td>
		</tr>
		<tr>
		<th>Teat Dipping:</th>
		<td><?php echo $databyid->teat_dipping; ?></td>
		</tr>
		

	</table>
</div>
<div class="small"><a href="farms/allfarms.php">Go to Farm List</a></div>			 
		
			
</div>	
<!--endofmycode-->	
			
						
<?php include __DIR__ . "/../includes/footer.php" ; ?>          