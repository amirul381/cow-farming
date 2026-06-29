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
$sql = "select cow.tagno, farm.first_name, farm.surname, cow.breed, cow.breed_status, cow.date_of_birth, cow.date_of_visit, cow.birth_weight, cow.weaning_date, cow.sire, cow.dam, cow.born_in_farm, cow.which_farm, cow.image from cow

inner join farm on farm.id=cow.farm_id where cow.id='$id'";
$databyid = $db->selectbyid($sql);

//echo $databyid->email;die();
//print_r($databyid);die();

?>

<!--mycode-->	
<div class="container mt-3">
<div class="table-responsive{-sm|-md|-lg|-xl|-xxl}">
	<table class="table table-bordered">						
		<tr>
		<th>Cow Tag No.  :</th>
		<td><?php echo $databyid->tagno; ?></td>
		</tr>
		<tr>
		<th>Farmer Name:</th>
		<td><?php echo $databyid->first_name.' '.$databyid->surname; ?></td>
		</tr>
		<tr>
		<th>Breed</th>
		<td><?php echo $databyid->breed; ?></td>
		</tr>
		<tr>
		<th>Breed Status:</th>
		<td><?php echo $databyid->breed_status; ?></td>
		</tr>
		<tr>
		<th>Date of Birth:</th>
		<td><?php echo date('d-m-y',strtotime($databyid->date_of_birth)); ?></td>
		</tr>
		<tr>
		<th>Date of Visit:</th>
		<td><?php echo date('d-m-y',strtotime($databyid->date_of_visit)); ?></td>
		</tr>
		<tr>
		<th>Weight:</th>
		<td><?php echo $databyid->birth_weight; ?></td>
		</tr>
		<tr>
		<th>Weaning Date:</th>
		<td><?php echo date('d-m-y',strtotime($databyid->weaning_date)); ?></td>
		</tr>
		<tr>
		<th>Sire:</th>
		<td><?php echo $databyid->sire; ?></td>
		</tr>
		<tr>
		<th>Dam:</th>
		<td><?php echo $databyid->dam; ?></td>
		</tr>
		<tr>
		<th>Born in Farm ?:</th>
		<td><?php echo $databyid->born_in_farm; ?></td>
		</tr>
		<tr>
		<th>Which Farm?:</th>
		<td><?php echo $databyid->which_farm; ?></td>
		</tr>
		<tr>
		<th>Photo:</th>
		<td>
		<?php 
			if(!empty($databyid->image)){
				
				echo '<img width="100" height="100" src="data:image/jpeg;base64,'.base64_encode(file_get_contents($databyid->image)).'"/>' ;
			}else{
				echo "No image"; 
			} ?>
		
		</td>
		</tr>
		
	</table>
</div>
<div class="small"><a href="cows/allcows.php">Go to Cow List</a></div>			 
		
			
</div>	
<!--endofmycode-->	
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           