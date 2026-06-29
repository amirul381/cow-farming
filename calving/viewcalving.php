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

	if(isset($_GET['id'])){
		$id = $_GET['id']; 
	}


$db = new database;
$sql = "select * from calving where id ='$id'";
$databyid = $db->selectbyid($sql);

//echo $databyid->email;die();
//print_r($databyid);die();

?>

<!--mycode-->	
<div class="container mt-3">
<div class="table-responsive{-sm|-md|-lg|-xl|-xxl}">
	<table class="table table-bordered">						
		<tr>
		<th>Cow Tag No.:</th>
		<td><?php echo $databyid->tagno; ?></td>
		</tr>
		<tr>
		<th>First Name : </th>
		<td><?php echo $databyid->farmer_name; ?></td>
		</tr>
		<tr>
		<th>Date of Visit</th>
		<td><?php echo date('d-m-y',strtotime($databyid->date_of_visit)); ?></td>
		</tr>
		<tr>
		<th>Date of Calving</th>
		<td><?php echo date('d-m-y',strtotime($databyid->calving_date)); ?></td>
		</tr>
		<tr>
		<th>Calving No.</th>
		<td><?php echo $databyid->calving_no; ?></td>
		</tr>
		<tr>
		<th>Calving Type</th>
		<td><?php echo $databyid->calving_type; ?></td>
		</tr>
		<tr>
		<th>Cow BW (kg)</th>
		<td><?php echo $databyid->cow_bw; ?></td>
		</tr>
		<tr>
		<th>Cow Bcs (1-5 scale)</th>
		<td><?php echo $databyid->cow_bcs; ?></td>
		</tr>
		<tr>
		<th>Calf Conidtion</th>
		<td><?php echo $databyid->calf_condition; ?></td>
		</tr>
		<tr>
		<th>Calf Id</th>
		<td><?php echo $databyid->calf_id; ?></td>
		</tr>
		<tr>
		<th>Calf Sex</th>
		<td><?php echo $databyid->calf_sex; ?></td>
		</tr>
		
		<tr>
		<th>Calf BW (kg)</th>
		<td><?php echo $databyid->calf_bw; ?></td>
		</tr>
		

	</table>
</div>
<div class="small"><a href="calving/allcalving.php">Go to Calving List</a></div>			 
		
			
</div>	
<!--endofmycode-->	
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>         