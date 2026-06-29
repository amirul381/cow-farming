<?php include __DIR__ . "/../includes/header.php";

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
$sql = "select * from milkproduction where id ='$id'";
$databyid = $db->selectbyid($sql);

//echo $databyid->email;die();
//print_r($databyid);die();

?>

<!--mycode-->	
<div class="container mt-3">
<div class="table-responsive{-sm|-md|-lg|-xl|-xxl}">
	<table class="table table-bordered ">						
		<tr>
		<th>Cow Tag No:</th>
		<td><?php echo $databyid->tagno; ?></td>
		</tr>
		<tr>
		<th>Farmer Name:</th>
		<td><?php echo $databyid->farmer_name; ?></td>
		</tr>
		<tr>
		<th>Date of Collection:</th>
		<td><?php echo date('d-m-y',strtotime($databyid->date_of_collection)); ?></td>
		</tr>
		<tr>
		<th>Morning Collection (Litre) : </th>
		<td><?php echo $databyid->morning_collection; ?></td>
		</tr>
		<tr>
		<th>Afternoon Collection (Litre) : </th>
		<td><?php echo $databyid->afternoon_collection; ?></td>
		</tr>
		<tr>
		<th>Total Collection (Litre) : </th>
		<td><?php echo $databyid->total_collection; ?></td>
		</tr>
 
	</table>
</div>
<div class="small"><a href="milkproduction/allmilkproduction.php">Go to Milk Production List</a></div>			 
		
			
</div>	
<!--endofmycode-->	
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           