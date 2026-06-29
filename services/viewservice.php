<?php 

include __DIR__ . "/../includes/header.php";

spl_autoload_register(function($class_name){
   
    $file = __DIR__ . "/../classes/" . $class_name . ".php";
    
    if(file_exists($file)){
        include $file;
    } else {
        
        echo "<!-- Class file not found: " . $file . " -->";
    }
});
?>        
		   
<?php
	if(isset($_GET['id'])){
		$id = $_GET['id']; 
	}


$db = new database;
$sql = " select * from services where id ='$id'";
$databyid = $db->selectbyid($sql);

//echo $databyid->email;die();
//print_r($databyid);die();

?>

<!--mycode-->	
<div class="container mt-3">
<div class="table-responsive{-sm|-md|-lg|-xl|-xxl}">
	<table class="table table-bordered">						
		<tr>
		<th>Tag no.</th>
		<td><?php echo $databyid->tagno; ?></td>
		</tr>
		<tr>
		<th>Farmer's Name</th>
		<td><?php echo $databyid->farmer_name; ?></td>
		</tr>
		<tr>
		<th>Date of Visit</th>
		<td><?php echo date('d-m-y',strtotime($databyid->date_of_visit)) ;?></td>
		</tr>
		<tr>
		<th>First Post Partum Heat Date</th>
		<td><?php echo date('d-m-y',strtotime($databyid->first_post_partum_heat_date)) ;?></td>
		</tr>
		<tr>
		<th>Date of Service</th>
		<td><?php echo date('d-m-y',strtotime($databyid->date_of_service)) ;?></td>
		</tr>
		<tr>
		<th>Cow BW (kg)</th>
		<td><?php echo $databyid->cow_bw ;?></td>
		</tr>
		<tr>
		<th>Cow BCS (1-5 scale)</th>
		<td><?php echo $databyid->cow_bcs ;?></td>
		</tr>
		<tr>
		<th>Date and Time of Heat</th>
		<td><?php echo date('d-m-y H:i:s',strtotime($databyid->datetime_of_heat)) ;?></td>
		</tr>
		<tr>
		<th>Heat Sign</th>
		<td><?php echo $databyid->heat_sign; ?></td>
		</tr>
		<tr>
		<th>Date and Time of AI</th>
		<td><?php echo date('d-m-y H:i:s',strtotime($databyid->datetime_of_ai)) ;?></td>
		</tr>
		<tr>
		<th>Induced Heat</th>
		<td><?php echo $databyid->induced_heat; ?></td>
		</tr>
		<tr>
		<th>Fixed Time AI</th>
		<td><?php echo $databyid->fixed_time; ?></td>
		</tr>
		<tr>
		<th>Technician Id</th>
		<td><?php echo $databyid->technician_id; ?></td>
		</tr>
		<tr>
		<th>Sire Id</th>
		<td><?php echo $databyid->sire_id; ?></td>
		</tr>
		
		<tr>
		<th>Service No.</th>
		<td><?php echo $databyid->serviceno; ?></td>
		</tr>
		<tr>
		<th>Semen Source</th>
		<td><?php echo $databyid->semen_source; ?></td>
		</tr>
		<tr>
		<th>Semen</th>
		<td><?php echo $databyid->semen; ?></td>
		</tr>

	</table>
</div>
<div class="small"><a href="services/allservices.php">Go to Services List</a></div>			 
		
			
</div>	
<!--endofmycode-->	
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           