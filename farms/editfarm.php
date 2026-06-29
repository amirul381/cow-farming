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


if(isset($_POST['editfarm'])){
	
		$date_of_entry					=$_POST['date_of_entry'];
	$first_name 					= $_POST['first_name'];
	$surname 					= $_POST['surname'];
	$mobile 					= $_POST['mobile'];
	$farmer_age					= $_POST['farmer_age'];
	$farmer_edu					= $_POST['farmer_edu'];
	
	$farm_name 					= $_POST['farm_name'];
	$village					= $_POST['village'];
	$upazila					= $_POST['upazila'];
	$district					= $_POST['district'];
	$latitude					= $_POST['latitude'];
	$longitude					= $_POST['longitude'];

	$purpose					= implode(',', $_POST['purpose']);
	
	$homestead					= $_POST['homestead'];
	$pastureland 				= $_POST['pastureland'];
	$cropsland 					= $_POST['cropsland'];
	$forestland 				= $_POST['forestland'];
	$farmland 					= $_POST['farmland'];
	$rented						= $_POST['rented'];
	$total_land 					= $_POST['total_land'];
	
	$date_of_visit					=$_POST['date_of_visit'];
	$total_cattle_heads 				= $_POST['total_cattle_heads'];
	$total_breedable_females 			= $_POST['total_breedable_females'];
	$pregnant_type 					= $_POST['pregnant_type'];
	$present_total_milk_yield 			= $_POST['present_total_milk_yield'];
	
	$feeds 						= $_POST['feeds'];
	$concentrateto 					= $_POST['concentrateto'];
	$forage 					= $_POST['forage'];
	$grazing 					= $_POST['grazing'];
	$recording 					= $_POST['recording'];
	$breeding_method 			= $_POST['breeding_method'];
	
	
	$no_of_milking 					= $_POST['no_of_milking'];
	$milking_system 				= $_POST['milking_system'];
	$suckling 						= $_POST['suckling'];
	$mastitis_detection 			= $_POST['mastitis_detection'];
	$udder_wash 					= $_POST['udder_wash'];
	$teat_dipping 					= $_POST['teat_dipping'];

	$db = new database;
	$sql = "update farm set date_of_entry='$date_of_entry', first_name='$first_name', surname='$surname', mobile='$mobile', 
	farmer_age='$farmer_age',farmer_edu='$farmer_edu', farm_name='$farm_name', village='$village',upazila='$upazila', 
	district='$district', latitude='$latitude', longitude='$longitude', purpose='$purpose', homestead='$homestead', 
	pastureland='$pastureland', cropsland='$cropsland', forestland='$forestland', farmland='$farmland', rented='$rented', 
	total_land='$total_land', date_of_visit='$date_of_visit', total_cattle_heads='$total_cattle_heads', 
	total_breedable_females='$total_breedable_females', pregnant_type='$pregnant_type', 
	present_total_milk_yield='$present_total_milk_yield', feeds='$feeds', concentrateto='$concentrateto', forage='$forage', grazing='$grazing',
	recording='$recording', breeding_method='$breeding_method', no_of_milking='$no_of_milking', milking_system='$milking_system', 
    suckling='$suckling', mastitis_detection='$mastitis_detection', udder_wash='$udder_wash', teat_dipping='$teat_dipping' 
	where id='$id'";
	
	
	$db->update($sql);
	
	$id = $_GET['id']; 

	$db = new database;
	$sql = "select * from farm where id ='$id'";
	$databyid = $db->selectbyid($sql);
	echo "<span style='color:green'>Updated Successfully</span>";

}

?>

<!--mycode-->	
	<div class="container mt-3">
		<h5 class="card-title text-center mb-2 fw-light fs-5">Add Farm's Information</h5>
			
			
			<form method="POST" action="farms/editfarm.php?id=<?php echo htmlspecialchars($databyid->id); ?>">

			<div class="mb-3">
			<fieldset>
			  <legend class="bg-dark text-light text-center">Farm</legend>
			  <label class="form-label">Date of Entry</label>
			  <strong><?php echo date('d-m-y', strtotime($databyid->date_of_entry)); ?></strong>
			  <input type="date" class="form-control"  name="date_of_entry" required>
			  <label class="form-label">First Name</label>
			  <input type="text" class="form-control" name="first_name" value="<?php echo $databyid->first_name ;?>" required>
			  <label class="form-label">Surname</label>
			  <input type="text" class="form-control" name="surname" value="<?php echo $databyid->surname;?>" required>
			  <label class="form-label">Mobile</label>
			  <input type="text" class="form-control" name="mobile" value="<?php echo $databyid->mobile ;?>"required>
			  <label class="form-label">Farmer Age</label>
			  <input type="text" class="form-control"  name="farmer_age" value="<?php echo $databyid->farmer_age ;?>"required>
			   <label class="form-label">Farmer Education</label>
			  <select class="form-control" name="farmer_edu" required>
				<option selected value="<?php echo $databyid->farmer_edu ;?>"><?php echo $databyid->farmer_edu ;?></option>
				<option value="Upto-5">Upto-5</option>
				<option value="Upto-8">Upto-8</option>
				<option value="SSC">SSC</option>
				<option value="HSC">HSC</option>
				<option value="Graduate">Graduate</option>
			  </select>
			  <label class="form-label">Farm Name</label>
			  <input type="text" class="form-control" value="<?php echo $databyid->farm_name;?>" name="farm_name" required>
			  <label class="form-label">Village</label>
			  <input type="text" class="form-control" value="<?php echo $databyid->village;?>" name="village" required>
			  <label class="form-label">Upazila</label>
			  <input type="text" class="form-control" value="<?php echo $databyid->upazila;?>" name="upazila" required>
			  <label class="form-label">District</label>
			  <input type="text" class="form-control" value="<?php echo $databyid->district ;?>" name="district" required>
			  <label class="form-label">Latitude</label>
			  <input type="text" class="form-control" value="<?php echo $databyid->latitude;?>" name="latitude" required>
			  <label class="form-label">Longitude</label>
			  <input type="text" class="form-control" value="<?php echo $databyid->longitude;?>" name="longitude" required>
			
			  <label class="form-label">Purpose</label>
			   <strong><?php echo $databyid->purpose;?></strong>
			  <select class="form-select" name="purpose[]" multiple="multiple" required>
				  <option selected value="<?php echo $databyid->purpose;?>"><?php echo $databyid->purpose;?></option>
				  <option value="Milk">Milk</option>
				  <option value="Meat">Meat</option>
				  <option value="Draught">Draught</option>
				  <option value="Milk & Meat">Milk & Meat</option>
				  <option value="Milk & Draught">Milk & Draught</option>
				  <option value="Meat & Draught">Meat & Draught</option>
				  <option value="Milk, Meat & Draught">Milk, Meat & Draught</option>
			 </select>
			 </div>  
			 <div class="mt-3">
			 <label class="form-label">Homestead Land</label>
			 <input type="text" class="form-control homestead" value="<?php echo $databyid->homestead;?>" name="homestead" required>
			  <script>
				document.querySelector(".homestead").addEventListener('keyup', function(){
					var homestead = Number(document.querySelector(".homestead").value);
					var totalLand = Number(document.querySelector(".total_land").value);
					document.querySelector(".total_land").value = Number(totalLand + homestead);

				}); 
			</script>
			 <label class="form-label">Pasture Area :</label>
			  <input type="text" class="form-control pastureLand" value="<?php echo $databyid->pastureland;?>" name="pastureland" required>
			  <script>
				document.querySelector(".pastureLand").addEventListener('keyup', function(){
					var pastureLand = Number(document.querySelector(".pastureLand").value);
					var totalLand = Number(document.querySelector(".total_land").value);
					document.querySelector(".total_land").value = Number(totalLand + pastureLand);

				});
			</script>
			  <label class="form-label">Crops Area :</label>
			  <input type="text" class="form-control cropsLand" value="<?php echo $databyid->cropsland;?>" name="cropsland" required>
			  <script>
					document.querySelector(".cropsLand").addEventListener('keyup', function(){
					var cropsLand = Number(document.querySelector(".cropsLand").value);
					var totalLand = Number(document.querySelector(".total_land").value);
					document.querySelector(".total_land").value = Number(totalLand + cropsLand);

				});
			</script>
			  <label class="form-label">Forest Area :</label>
			  <input type="text" class="form-control forestLand" value="<?php echo $databyid->forestland;?>" name="forestland" required>
			  <script>
					document.querySelector(".forestLand").addEventListener('keyup', function(){
					var forestLand =Number(document.querySelector(".forestLand").value);
					var totalLand = Number(document.querySelector(".total_land").value);
					document.querySelector(".total_land").value = Number(totalLand + forestLand);

				});
			</script>
			  <label class="form-label">Farm Area :</label>
			  <input type="text" class="form-control farmLand" value="<?php echo $databyid->farmland;?>" name="farmland" required>
			  <script>
					document.querySelector(".farmLand").addEventListener('keyup', function(){
					var farmLand = Number(document.querySelector(".farmLand").value);
					var totalLand = Number(document.querySelector(".total_land").value);
					document.querySelector(".total_land").value = Number(totalLand + farmLand);

				});
				</script>
				<label class="form-label">Rented Land</label>
			 
			   <input type="text" class="form-control rented" value="<?php echo $databyid->rented;?>" name="rented" required>
			  <script>
				document.querySelector(".rented").addEventListener('keyup', function(){
					var rented = Number(document.querySelector(".rented").value);
					var totalLand = Number(document.querySelector(".total_land").value);
					document.querySelector(".total_land").value = Number(totalLand + rented);

				});
			</script>
			 <label class="form-label">Total Land</label>
			 <input type="text" class="form-control total_land" value="<?php echo $databyid->total_land;?>" name="total_land" required>
			</div>
			
			
			 <div class="mt-3">
			  <label class="form-label">Date of Visit : </label>
			  <strong><?php echo date('d-m-y', strtotime($databyid->date_of_visit)); ?></strong>
			  <input type="date" class="form-control"  name="date_of_visit" required>
			  <label class="form-label">Total Cattle Heads : </label>
			  <input type="text" class="form-control" value="<?php echo $databyid->total_cattle_heads;?>" name="total_cattle_heads" required>
			  <label class="form-label">Total Breedable Females (age > 12 months ) : </label>
			  <input type="text" class="form-control" value="<?php echo $databyid->total_breedable_females;?>"  name="total_breedable_females" required>
				<label class="form-label">Pregnant Type : </label>
			  <select class="form-control" name="pregnant_type" required>
				<option selected Value="<?php echo $databyid->pregnant_type;?>"><?php echo $databyid->pregnant_type;?></option>
				<option value="Lactating Pregnant">Lactating Pregnant</option>
				<option value="Dry Pregnant">Dry Pregnant</option>
			  </select>
			  <label class="form-label">Present Total Milk Yield : </label>
			  <input type="text" class="form-control" value="<?php echo $databyid->present_total_milk_yield;?>" name="present_total_milk_yield" required>

			 </fieldset> 
			</div>
			
			<div class="mb-3">
			 
			<fieldset>
			<legend class="bg-dark text-light text-center">Management</legend>
			  <label class="form-label" >Feeds : </label>
			  <select class="form-select" name="feeds" required>
				  <option selected Value="<?php echo $databyid->feeds;?>"><?php echo $databyid->feeds;?></option>
				  <option value="Forage">Grazing</option>
				  <option value="Forage">Forage</option>
				  <option value="Forage+Concentrate">Forage+Concentrate</option>
				  <option value="Forage+Grazing">Forage+Grazing</option>
				  <option value="Grazing+Concentrate">Grazing+Concentrate</option>
				  <option value="Forage+Concentrate+Grazing">Forage+Concentrate+Grazing</option>
			 </select>
			 <label class="form-label" >Concentrate feed offer To : </label>
			 <select class="form-select" name="concentrateto" required>
				 <option selected Value="<?php echo $databyid->concentrateto;?>"><?php echo $databyid->concentrateto;?></option>
				  <option value="lactating cows">Lactating Cows</option>
				  <option value="All Animals">All Animals</option> 
			 </select>
			
			 <label class="form-label">Forage : </label>
			 <select class="form-select" name="forage" required>
				  <option selected Value="<?php echo $databyid->forage;?>"><?php echo $databyid->forage;?></option>
				  <option value="Fresh">Fresh</option>
				  <option value="Silage">Silage</option>
				  <option value="Hay">Hay</option>
				  <option value="Straw">Straw</option>
			 </select>
			  <label class="form-label">Grazing : </label>
			 <select class="form-select" name="grazing" required>
				  <option selected Value="<?php echo $databyid->grazing;?>"><?php echo $databyid->grazing;?></option>
				  <option value="Pasture">Pasture</option>
				  <option value="Communal Land">Communal Land</option>
				  <option value="Forest">Forest</option>
				  <option value="Road Side/Follow">Road Side/Follow</option>
				  <option value="Others">Others</option>
				 
			 </select>
			 <label class="form-label" >Recording :</label>
			 <select class="form-select" name="recording" required>
				 <option selected Value="<?php echo $databyid->recording;?>"><?php echo $databyid->recording;?></option>
				  <option value="Yes">Yes</option>
				  <option value="No">No</option> 
			 </select>
			  <label class="form-label" >Breeding Method : </label>
			 <select class="form-select" name="breeding_method" required>
				 <option selected Value="<?php echo $databyid->breeding_method;?>"><?php echo $databyid->breeding_method;?></option>
				  <option value="AI">AI</option>
				  <option value="Natural mating">Natural mating</option> 
				  <option value="Both">Both</option> 
			 </select>
			
			 </fieldset>
			</div>
			
			<div class="mb-3">
			<fieldset>
			<legend class="bg-dark text-light text-center">Dairy</legend>
			
			<label class="form-label" >No.of Milking</label>
			<input class="form-control" type="number" name="no_of_milking" Value="<?php echo $databyid->no_of_milking;?>" required>
			
			<label class="form-label" >Milking System</label>
			  <select class="form-select" name="milking_system" required>
				 <option selected Value="<?php echo $databyid->milking_system;?>"><?php echo $databyid->milking_system;?></option>
				  <option value="Hand">Hand</option>
				  <option value="Machine">Machine</option>
				  <option value="Both">Both</option>
				  
			 </select>
			 <label class="form-label">Suckling</label>
			 
			 <select class="form-select" name="suckling" required>
				 <option selected Value="<?php echo $databyid->suckling;?>"><?php echo $databyid->suckling;?></option>
				  <option value="None">None</option>
				  <option value="Milt let down">Milk let down</option>
				  <option value="Once a Day">Once a Day</option>
				  <option value="Twice a day">Twice a day</option>
				  <option value="Several Times">Several Times</option>
			 </select>
			</fieldset>
			
			<div class="mb-3 mt-1">
			<label for="sel1" class="form-label">Mastitis Detection</label>
			
				<select name="mastitis_detection" class="form-select form-select-sm" required>
				 <option selected Value="<?php echo $databyid->mastitis_detection;?>"><?php echo $databyid->mastitis_detection;?></option>
				 <option value="Yes">Yes</option>
				 <option value="No">No</option>
			   </select>
			</div>
			
			<div class="mb-3 mt-1">
			<label for="sel1" class="form-label">Udder Wash</label>
			
				<select name="udder_wash" class="form-select form-select-sm" required>
				<option selected Value="<?php echo $databyid->udder_wash;?>"><?php echo $databyid->udder_wash;?></option>
				 <option value="Yes">Yes</option>
				 <option value="No">No</option>
			   </select>
			</div>
			<div class="mb-3 mt-1">
			<label for="sel1" class="form-label">Teat Dipping</label>
			
				<select name="teat_dipping" class="form-select form-select-sm" required>
				<option selected Value="<?php echo $databyid->teat_dipping;?>"><?php echo $databyid->teat_dipping;?></option>
				 <option value="Yes">Yes</option>
				 <option value="No">No</option>
			   </select>
			</div>
			
			
		     <button type="submit" name="editfarm" class="btn btn-primary">Update</button>
		  </form>
		  
		  
			
	</div>	
<!--endofmycode-->	
		   
		<div class="small"><a href="farms/allfarms.php">Go to Farm List</a></div>	   
		   
			
						
<?php include __DIR__ . "/../includes/footer.php" ; ?>           