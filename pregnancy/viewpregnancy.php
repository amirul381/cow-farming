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
$sql = "select * from pregnancy  where id ='$id'";
$databyid = $db->selectbyid($sql);

//echo $databyid->email;die();
//print_r($databyid);die();

?>

<!--mycode-->	
<div class="container mt-3">
<div class="table-responsive{-sm|-md|-lg|-xl|-xxl}">
	<table class="table table-bordered">						
		<tr>
		<th>Cow Tag No.</th>
		<td><?php echo $databyid->tagno; ?></td>
		</tr>
		<tr>
		<th>Farmer's Name</th>
		<td><?php echo $databyid->farmer_name; ?></td>
		</tr>
		<tr>
		<th>Date of Visit.</th>
		<td><?php echo date('d-m-y',strtotime($databyid->date_of_visit)); ?></td>
		</tr>
		
		<tr>
		<th>Date of Pregnancy Diagnosis:</th>
		<td><?php echo date('d-m-y',strtotime($databyid->date_of_pd)); ?></td>
		</tr>
		<tr>
		<th>Result</th>
		<td><?php echo $databyid->result; ?></td>
		</tr>
		
	</table>
</div>
<div class="small"><a href="pregnancy/allpregnancy.php">Go to Preg Diagnosis List</a></div>			 
		
			
</div>	
<!--endofmycode-->	
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           