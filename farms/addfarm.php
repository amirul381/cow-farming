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

if(isset($_POST['farminfo'])){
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
	$breeding_method 					= $_POST['breeding_method'];
	
	
	$no_of_milking 					= $_POST['no_of_milking'];
	$milking_system 				= $_POST['milking_system'];
	$suckling 					= $_POST['suckling'];
	$mastitis_detection 				= $_POST['mastitis_detection'];
	$udder_wash 					= $_POST['udder_wash'];
	$teat_dipping 					= $_POST['teat_dipping'];
	

	$db = new database;
	$sql= "insert into farm (date_of_entry, first_name, surname, mobile, farmer_age, farmer_edu, farm_name, village, upazila, district, latitude, longitude,
	purpose, homestead, pastureland, cropsland, forestland, farmland, rented, total_land, date_of_visit, total_cattle_heads, total_breedable_females,
	pregnant_type, present_total_milk_yield, feeds, concentrateto, forage, grazing, recording, breeding_method, no_of_milking, milking_system, suckling, mastitis_detection, udder_wash, teat_dipping)
	values('$date_of_entry', '$first_name', '$surname', '$mobile', '$farmer_age', '$farmer_edu', '$farm_name', '$village', '$upazila', '$district', '$latitude', '$longitude',
	'$purpose', '$homestead', '$pastureland', '$cropsland', '$forestland', '$farmland', '$rented', '$total_land', '$date_of_visit',
	'$total_cattle_heads', '$total_breedable_females','$pregnant_type', '$present_total_milk_yield', '$feeds', '$concentrateto', '$forage', '$grazing','$recording', 
	'$breeding_method', '$no_of_milking', '$milking_system', '$suckling', '$mastitis_detection', '$udder_wash', '$teat_dipping')";
	$db->insert($sql);
	
	
	header("location:addfarm.php?getmsg=".urlencode("<h5 style='color:green'>Data Saved Successfully</h5>"));

}

?>

<!--mycode-->	
	<div class="container mt-3">
		<h5 class="card-title text-center mb-2 fw-light fs-5">Add Farm's Information</h5>
				<div style="height:30px"><?php 
				if(isset($_GET['getmsg'])){
				echo $gtmsg = $_GET['getmsg'];
				}?>
				
				</div>
				
			<form  method="Post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
			  
			
			 
			
			<div class="mb-3">
			<fieldset>
			 
			  <legend class="bg-dark text-light text-center">Farm</legend>
			  <label class="form-label">Date of Entry</label>
			  <input type="date" class="form-control"  name="date_of_entry" >
			  <label class="form-label">First Name</label>
			  <input type="text" class="form-control"  name="first_name" >
			   <label class="form-label">Surname</label>
			  <input type="text" class="form-control"  name="surname" >
			  <label class="form-label">Mobile</label>
			  <input type="text" class="form-control"  name="mobile">
			  <label class="form-label">Farmer Age</label>
			  <input type="text" class="form-control"  name="farmer_age">
			   <label class="form-label">Farmer Education</label>
			  <select class="form-control" name="farmer_edu">
				<option selected disabled></option>
				<option value="Upto-5">Upto-5</option>
				<option value="Upto-8">Upto-8</option>
				<option value="SSC">SSC</option>
				<option value="HSC">HSC</option>
				<option value="Graduate">Graduate</option>
			  </select>
			  
			   <label class="form-label">Farm Name</label>
			  <input type="text" class="form-control"  name="farm_name" >
			   <label class="form-label">Village</label>
			  <input type="text" class="form-control"  name="village">
			   <label class="form-label">Upazila</label>
			  <input type="text" class="form-control"  name="upazila">
			   <label class="form-label">District</label>
			  <input type="text" class="form-control"  name="district">
			   <label class="form-label">Latitude</label>
			  <input type="text" class="form-control"  name="latitude">
			   <label class="form-label">Longitude</label>
			  <input type="text" class="form-control"  name="longitude">
			
			  <label class="form-label">Purpose</label>
			  <select class="form-select" name="purpose[]" multiple="multiple">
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
			 
			   <input type="text" class="form-control homestead" placeholder="Homestead Land in decimal" name="homestead" >
			  <script>
				document.querySelector(".homestead").addEventListener('keyup', function(){
					var homestead = Number(document.querySelector(".homestead").value);
					var totalLand = Number(document.querySelector(".total_land").value);
					document.querySelector(".total_land").value = Number(totalLand + homestead);

				}); 
			</script>
			<label class="form-label">Pasture Land</label>
			  <input type="text" class="form-control pastureLand" placeholder="Pasture Land in decimal" name="pastureland" >
			  <script>
				document.querySelector(".pastureLand").addEventListener('keyup', function(){
					var pastureLand = Number(document.querySelector(".pastureLand").value);
					var totalLand = Number(document.querySelector(".total_land").value);
					document.querySelector(".total_land").value = Number(totalLand + pastureLand);

				});
			</script>
			  <label class="form-label">Crops Land</label>
			  <input type="text" class="form-control cropsLand" placeholder="Crops Land in decimal" name="cropsland">
			  <script>
					document.querySelector(".cropsLand").addEventListener('keyup', function(){
					var cropsLand = Number(document.querySelector(".cropsLand").value);
					var totalLand = Number(document.querySelector(".total_land").value);
					document.querySelector(".total_land").value = Number(totalLand + cropsLand);

				});
			</script>
			  <label class="form-label">Forest Land</label>
			  <input type="text" class="form-control forestLand" placeholder="Forest Land in decimal" name="forestland">
			  <script>
					document.querySelector(".forestLand").addEventListener('keyup', function(){
					var forestLand =Number(document.querySelector(".forestLand").value);
					var totalLand = Number(document.querySelector(".total_land").value);
					document.querySelector(".total_land").value = Number(totalLand + forestLand);

				});
			</script>
			  <label class="form-label">Farm Land</label>
			  <input type="text" class="form-control farmLand" placeholder="Farm Land in decimal" name="farmland">
			  <script>
					document.querySelector(".farmLand").addEventListener('keyup', function(){
					var farmLand = Number(document.querySelector(".farmLand").value);
					var totalLand = Number(document.querySelector(".total_land").value);
					document.querySelector(".total_land").value = Number(totalLand + farmLand);

				});
				</script>
				
				<label class="form-label">Rented Land</label>
			 
			   <input type="text" class="form-control rented" placeholder="Rented Land in decimal" name="rented" >
			  <script>
				document.querySelector(".rented").addEventListener('keyup', function(){
					var rented = Number(document.querySelector(".rented").value);
					var totalLand = Number(document.querySelector(".total_land").value);
					document.querySelector(".total_land").value = Number(totalLand + rented);

				});
			</script>
	
			<label class="form-label">Total Land</label>
			  <input type="text" class="form-control total_land" placeholder="Total Land in decimal" name="total_land" readonly>
			</div>
			
			
			 <div class="mt-3 mb-3">
			  <label class="form-label">Date of Visit : </label>
			  <input type="date" class="form-control"  name="date_of_visit" required>
			  <label class="form-label">Total Cattle Heads : </label>
			  <input type="text" class="form-control" placeholder="Total Cattle Heads" name="total_cattle_heads" required>
			   <label class="form-label">Total Breedable Females (age > 12 months ) : </label>
			  <input type="text" class="form-control" placeholder="Total Breedable Females (age > 12 months )" name="total_breedable_females" required>
				<label class="form-label">Pregnant Type : </label>
			  <select class="form-control" name="pregnant_type">
				<option selected disabled>Select-One</option>
				<option value="Lactating Pregnant">Lactating Pregnant</option>
				<option value="Dry Pregnant">Dry Pregnant</option>
			  </select>
			 <label class="form-label">Present Total Milk Yield : </label>
			  <input type="text" class="form-control" placeholder="Present Total Milk Yield" name="present_total_milk_yield" required>

			 </fieldset> 
			</div>
			
			 <div class="mb-3">
			 
			<fieldset>
			<legend class="bg-dark text-light text-center">Management</legend>
			  <label class="form-label" >Feeds</label>
			  <select class="form-select" name="feeds">
				  <option selected disabled></option>
				  <option value="Forage">Grazing</option>
				  <option value="Forage">Forage</option>
				  <option value="Forage+Concentrate">Forage+Concentrate</option>
				  <option value="Forage+Grazing">Forage+Grazing</option>
				  <option value="Grazing+Concentrate">Grazing+Concentrate</option>
				  <option value="Forage+Concentrate+Grazing">Forage+Concentrate+Grazing</option>
			 </select>
			 <label class="form-label" >Concentrate Feed offer to</label>
			 <select class="form-select" name="concentrateto">
				  <option selected disabled></option>
				  <option value="lactating cows">Lactating Cows</option>
				  <option value="All Animals">All Animals</option> 
			 </select>
			
			 <label class="form-label">Forage</label>
			 <select class="form-select" name="forage">
				  <option selected disabled></option>
				  <option value="Fresh">Fresh</option>
				  <option value="Silage">Silage</option>
				  <option value="Hay">Hay</option>
				  <option value="Straw">Straw</option>
			 </select>
			 <label class="form-label">Grazing</label>
			 <select class="form-select" name="grazing">
				  <option selected disabled></option>
				  <option value="None">None</option>
				  <option value="Pasture">Pasture</option>
				  <option value="Communal Land">Communal Land</option>
				  <option value="Forest">Forest</option>
				  <option value="Road Side/Follow">Road Side/Follow</option>
				  <option value="Others">Others</option>
				 
			 </select>
			 
			  <label class="form-label" >Recording</label>
			 <select class="form-select" name="recording">
				  <option selected disabled>Select Yes or No</option>
				  <option value="Yes">Yes</option>
				  <option value="No">No</option> 
			 </select>
			  <label class="form-label" >Breeding Method</label>
			 <select class="form-select" name="breeding_method">
				  <option selected disabled></option>
				  <option value="AI">AI</option>
				  <option value="Natural mating">Natural mating</option> 
				  <option value="Both">Both</option> 
			 </select>
			 
			 </fieldset>
			</div>
			<!--
			<div class="mb-3">
			<fieldset></fieldset>
			<legend></legend>
			
			</div> 
			-->
			<div class="mb-3">
			<fieldset>
			<legend class="bg-dark text-light text-center">Dairy</legend>
			<label class="form-label" >No.of Milking per day </label>
			<input class="form-control" type="number" name="no_of_milking">
			
			<label class="form-label" >Milking System</label>
			  <select class="form-select" name="milking_system">
				  <option selected disabled></option>
				  <option value="Hand">Hand</option>
				  <option value="Machine">Machine</option>
				  <option value="Both">Both</option>
				  
			 </select>
			 <label class="form-label">Suckling</label>
			 <select class="form-select" name="suckling">
				  <option selected disabled></option>
				  <option value="None">None</option>
				  <option value="Milt let down only">Milk let down only</option>
				  <option value="Once a Day">Once a Day</option>
				  <option value="Twice a day">Twice a day</option>
				  <option value="Several Times">Several Times</option>
			 </select>
			</fieldset>
			
			
			
			
			<label class="form-label">Mastitis Detection ?</label>
				<select name="mastitis_detection" class="form-select form-select-sm">
				 <option selected disabled>Select Yes or No</option>
				 <option value="Yes">Yes</option>
				 <option value="No">No</option>
			   </select>
			
			
			
			<label class="form-label">Udder Wash?</label>
				<select name="udder_wash" class="form-select form-select-sm">
				 <option selected disabled>Select Yes or No</option>
				 <option value="Yes">Yes</option>
				 <option value="No">No</option>
			   </select>
			
			
			<label  class="form-label">Teat Dipping?</label>
				<select name="teat_dipping" class="form-select form-select-sm">
				 <option selected disabled>Select Yes or No</option>
				 <option value="Yes">Yes</option>
				 <option value="No">No</option>
			   </select>
			
			</div> 
			
			
		     <button type="submit" name="farminfo" class="btn btn-primary">Save</button>
		  </form>
		  
		  
				
	</div>	
<!--endofmycode-->	
		   
		   
		   
			
						
<?php include __DIR__."/../includes/footer.php" ; ?>           