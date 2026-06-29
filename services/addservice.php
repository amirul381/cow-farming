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
if(isset($_POST['serviceinfo'])){
	
	$cow_id 			= $_POST['cow_id'];
	$tagno				= $_POST['tagno'];
	$farmer_name 		= $_POST['farmer_name'];
	$date_of_visit		= $_POST['date_of_visit'];
	$first_post_partum_heat_date 					= $_POST['first_post_partum_heat_date'];
	$date_of_service 	= $_POST['date_of_service'];
	$cow_bw				= $_POST['cow_bw'];
	$cow_bcs			= $_POST['cow_bcs'];
	$datetime_of_heat								= $_POST['datetime_of_heat'];
	$heat_sign 			= $_POST['heat_sign'];
	$datetime_of_ai									= $_POST['datetime_of_ai'];
	$induced_heat 		= $_POST['induced_heat'];
	$fixed_time 		= $_POST['fixed_time'];
	
	
	$technician_id		= $_POST['technician_id'];
	$sire_id			= $_POST['sire_id'];
	//$semen_id			= $_POST['semen_id'];
	$serviceno			= $_POST['serviceno'];
	$semen_source		= $_POST['semen_source'];
	$semen				= $_POST['semen'];
	
	

	$db = new database;
	
	$sql= "insert into services (cow_id, tagno, farmer_name, date_of_visit, first_post_partum_heat_date, date_of_service, cow_bw, cow_bcs, 
	datetime_of_heat, heat_sign, datetime_of_ai, induced_heat, fixed_time, technician_id, sire_id, serviceno, semen_source, semen)
	values('$cow_id', '$tagno', '$farmer_name', '$date_of_visit', '$first_post_partum_heat_date', '$date_of_service', '$cow_bw', '$cow_bcs',
'$datetime_of_heat', '$heat_sign', '$datetime_of_ai', '$induced_heat', '$fixed_time', '$technician_id', '$sire_id', 
'$serviceno', '$semen_source', '$semen')";
	$db->insert($sql);
	
	
	header("location:addservice.php?getmsg=".urlencode("<h4 class='gtmsg' style='color:green'>Data Saved successfully</h4>"));

}

?>

<!--mycode-->	
	<div class="container mt-3">
		<h5 class="card-title text-center mb-2 fw-light fs-5">Add Insemination Information</h5>
				<?php 
				if(isset($_GET['getmsg'])){
				echo $gtmsg = $_GET['getmsg'];
				}?>
			<form  method="Post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
			
			<?php 
			$sql_cowtagno = "select id, tagno from cow order by id asc"; 
			$db = new database();
			$alldata = $db->selectall($sql_cowtagno);
			
			?>
			<div class="mb-3 mt-1">
			<label for="sel1" class="form-label">Cow Tag No.</label>
				<select name="cow_id" class="form-select form-select-sm cowId">
				 <option selected disabled></option>
				 <?php 
			  foreach($alldata as $keys){?>
				<option value="<?php echo $keys['id']; ?>"><?php echo $keys['tagno']; ?></option>
				
			 <?php } ?>
				
			   </select>
			</div>
			<div class="mb-1 mt-1">
			 
			  <input type="hidden" class="form-control" name="tagno"  readonly>
			</div>
			
			<div class="mb-1 mt-1">
			  <label  class="form-label">Farmer's Name:</label>
			  <input type="text" class="form-control" name="farmer_name" readonly>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Visit:</label>
			  <input type="date" class="form-control" name="date_of_visit" required>
			</div>
			
			<div class="mb-1 mt-1">
			  <label  class="form-label">First Post Partum Heat Date:</label>
			  <input type="date" class="form-control" name="first_post_partum_heat_date" required>
			</div>
			
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Service :</label>
			  <input type="date" class="form-control" name="date_of_service" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Cow BW (kg) :</label>
			  <input type="text" class="form-control"  name="cow_bw" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Cow BCS (1-5 scale) :</label>
			  <input type="text" class="form-control"  name="cow_bcs" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date and Time of Heat :</label>
			  <input type="datetime-local" class="form-control" name="datetime_of_heat" required>
			</div>
			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Heat Sign :</label>
				<select name="heat_sign" class="form-select form-select-sm" required>
				<option selected value=""></option>
				<option value="Bellowing">Bellowing</option>
				<option value="Mounting">Mounting </option>
				<option value="Mucus">Mucus</option>
				<option value="Others">Others</option>
				<option value="Restlessness">Restlessness</option>
				<option value="Standing">Standing</option>
				
				
			   </select>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date and Time of AI :</label>
			  <input type="datetime-local" class="form-control" name="datetime_of_ai" required>
			</div>
			<div class="mb-3 mt-1">
			<label class="form-label" >Induced Heat :</label>
			 <select class="form-select" name="induced_heat">
				 <option selected value=""></option>
				  <option value="Yes">Yes</option>
				  <option value="No">No</option> 
			 </select>
			 </div>
			 <div class="mb-3 mt-1">
			<label class="form-label" >Fixed Time AI :</label>
			 <select class="form-select" name="fixed_time">
				 <option selected value=""></option>
				  <option value="Yes">Yes</option>
				  <option value="No">No</option> 
			 </select>
			 </div>
			
			<div class="mb-1 mt-1">
			  <label  class="form-label">Technician ID/Name :</label>
			  <input type="text" class="form-control" placeholder="Technician ID" name="technician_id" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Sire ID :</label>
			  <input type="text" class="form-control" placeholder="Sire ID" name="sire_id" required>
			</div>
			<!--<div class="mb-1 mt-1">
			  <label  class="form-label">Semen ID :</label>
			  <input type="text" class="form-control" placeholder="Semen ID" name="semen_id" required>
			</div>-->
			<div class="mb-1 mt-1">
			  <label  class="form-label">Service No.:</label>
			  <input type="text" class="form-control" placeholder="Service Number" name="serviceno" required>
			</div>
			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Source of Semen :</label>
				<select name="semen_source" class="form-select form-select-sm" required>
				<option selected value=""></option>
				<option value="ADL">ADL</option>
				<option value="BRAC">BRAC</option>
				<option value="CRDC-RDA">CRDC-RDA</option>
				<option value="DLS">DLS</option>
				<option value="DSO-BAU">DSO-BAU</option>
				<option value="Ejab-Elience">Ejab-Elience</option>
				<option value="Imported">Imported</option>
				<option value="Lal-Teer-Livestock">Lal-Teer-Livestock</option>
				<option value="National Diary">National Diary</option>
				<option value="Others">Others</option>
				<option value="TDL">TDL</option>
			   </select>
			</div>
			
			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Type of Semen</label>
				<select name="semen" class="form-select form-select-sm" required>
				<option selected value=""></option>
				<option value="Embryo">Embryo</option>
				<option value="Fresh">Fresh</option>
				<option value="Mini-straw">Mini-straw-0.25ml</option>
				<option value="Mummified-foetus">Mummified-foetus</option>
				<option value="Natural-mating">Natural-mating</option>
				<option value="Straw">Straw-0.5ml</option>
				<option value="Chilled">Chilled</option>
			   </select>
			</div>
			
			
		     <button type="submit" name="serviceinfo" class="btn btn-primary">Save</button>
		  </form>
		  
		  
				
	</div>	
<!--endofmycode-->	
		   
		   
		   
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           