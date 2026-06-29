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
if(isset($_POST['calvinginfo'])){
	
	$cow_id 				= $_POST['cow_id'];
	$tagno 				    = $_POST['tagno'];
	$farmer_name 			= $_POST['farmer_name'];
	$date_of_visit 			= $_POST['date_of_visit'];
	$calving_date 			= $_POST['calving_date'];
	$calving_no 			= $_POST['calving_no'];
	$calving_type			= $_POST['calving_type'];
	$cow_bw				    = $_POST['cow_bw'];
	$cow_bcs		    	= $_POST['cow_bcs'];
	
	
	$calf_condition			= $_POST['calf_condition'];
	$calf_id 			= $_POST['calf_id'];
	$calf_sex			= $_POST['calf_sex'];
	$calf_bw			= $_POST['calf_bw'];
	
	
	

	$db = new database;
	
	$sql= "insert into calving (cow_id, tagno, farmer_name, date_of_visit, calving_date, calving_no, calving_type, cow_bw, cow_bcs, calf_condition, calf_id, calf_sex, calf_bw)
	values('$cow_id', '$tagno', '$farmer_name', '$date_of_visit', '$calving_date', '$calving_no', '$calving_type', '$cow_bw', '$cow_bcs', '$calf_condition', '$calf_id', '$calf_sex', '$calf_bw')";
	$db->insert($sql);
	
	
	header("location:addcalving.php?getmsg=".urlencode("<h4 class='gtmsg' style='color:green'>Data Saved successfully</h4>"));

}

?>

<!--mycode-->	
	<div class="container mt-3">
		<h5 class="card-title text-center mb-2 fw-light fs-5">Add Calving Information</h5>
				<?php 
				if(isset($_GET['getmsg'])){
				echo $gtmsg = $_GET['getmsg'];
				}?>
			<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="Post">
			
			<?php 
			$sql_cowName = "select id, tagno from cow order by id asc"; 
			$db = new database();
			$alldata = $db->selectall($sql_cowName);
			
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
			 
			  <input type="hidden" class="form-control" name="tagno">
			</div>
			
			<div class="mb-1 mt-1">
			  <label  class="form-label">Farmer Name:</label>
			  <input type="text" class="form-control" name="farmer_name" readonly>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Visit:</label>
			  <input type="date" class="form-control" name="date_of_visit" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Calving Date:</label>
			  <input type="date" class="form-control" name="calving_date" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Calving no.:</label>
			  <input type="text" class="form-control" Placeholder="Calving no." name="calving_no" required>
			</div>

			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Calving Type</label>
				<select name="calving_type" class="form-select form-select-sm" required>
				<option selected value=""></option>
				<option value="Caesarean">Caesarean</option>
				<option value="Dystocia">Dystocia </option>
				<option value="Minor Assistance">Minor Assistance</option>
				<option value="Normal">Normal</option>
				<option value="Others">Others</option>
				<option value="Retained-Placenta">Retained-Placenta</option>
				<option value="Uterine prolapse">Uterine prolapse</option>
				
			   </select>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Cow Body-Weight (kg) :</label>
			  <input type="text" class="form-control" Placeholder="Cow body-weight" name="cow_bw" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Cow BCS (1-5 scale) :</label>
			  <input type="text" class="form-control" Placeholder="Cow BCS" name="cow_bcs" required>
			</div>
			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Calf Condition</label>
				<select name="calf_condition" class="form-select form-select-sm" required>
				<option selected value="">Select Calf Condition</option>
				<option value="Alive">Alive</option>
				<option value="Aborted">Aborted</option>
				<option value="Still-born">Still-born</option>
				
			   </select>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Calf Id.:</label>
			  <input type="text" class="form-control" Placeholder="Calf Id" name="calf_id" required>
			</div>
			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Calf Sex</label>
				<select name="calf_sex" class="form-select form-select-sm" required>
				<option selected value="">Select Calf sex</option>
				<option value="Female">Female</option>
				<option value="Male">Male</option>
				
			   </select>
			</div>
			
			<div class="mb-1 mt-1">
			  <label  class="form-label">Calf Body-Weight (kg):</label>
			  <input type="text" class="form-control" Placeholder="Calf BW" name="calf_bw" required>
			</div>
			
			<div class="mb-1 mt-3">
		     <button type="submit" name="calvinginfo" class="btn btn-primary">Save</button>
			 </div>
		  </form>
		  
		  
				
	</div>	
<!--endofmycode-->	
		   
		   
		   
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           