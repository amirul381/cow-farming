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
	$sql_services = "SELECT * from services where id ='$id'";
	$databyid = $db->selectbyid($sql_services);


if(isset($_POST['editservice'])){
	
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
	
	$serviceno			= $_POST['serviceno'];
	$semen_source		= $_POST['semen_source'];
	$semen				= $_POST['semen'];
	 
	$db = new database;
	$sql= "update services set cow_id='$cow_id', tagno='$tagno', farmer_name='$farmer_name', date_of_visit='$date_of_visit',
	first_post_partum_heat_date ='$first_post_partum_heat_date', date_of_service='$date_of_service', cow_bw='$cow_bw', 
	cow_bcs='$cow_bcs', datetime_of_heat='$datetime_of_heat',heat_sign='$heat_sign', datetime_of_ai='$datetime_of_ai', 
	induced_heat='$induced_heat', fixed_time='$fixed_time', technician_id='$technician_id', sire_id='$sire_id', 
	serviceno='$serviceno', semen_source='$semen_source', semen='$semen' where id='$id'";
	$db->update($sql);
	 
	
	$id = $_GET['id']; 

	$db = new database;
	$sql_services = "SELECT * from services where id ='$id'";
	$databyid = $db->selectbyid($sql_services);
	echo "<span style='color:green'>Updated Successfully</span>";
  
  
}
	
	



?>

<!--mycode-->	
	<div class="container mt-3">
		<h5 class="card-title text-center mb-2 fw-light fs-5">Edit Service Information</h5>
			
			
			<form method="POST" action="services/editservice.php?id=<?php echo htmlspecialchars($databyid->id); ?>">
			<?php 
			$sql_cowtagno = "select id, tagno from cow order by id asc"; 
			$db = new database();
			$alldata = $db->selectall($sql_cowtagno);
			?>
			<div class="mb-3 mt-1">
			<label for="sel1" class="form-label">Cow Tag No.</label>
				<select name="cow_id" class="form-select form-select-sm cowId">
				 <option selected value="<?php echo $databyid->cow_id; ?>"><?php echo $databyid->tagno; ?></option>
				 <?php 
			  foreach($alldata as $keys){?>
				<option value="<?php echo $keys['id']; ?>"><?php echo $keys['tagno']; ?></option>
				
			 <?php } ?>
				
			   </select>
			</div>
			
			
			<div class="mb-1 mt-1">
			 
			  <input type="hidden" class="form-control" name="tagno" value="<?php echo $databyid->tagno; ?>">
			</div>
		
			<div class="mb-1 mt-1">
			  <label  class="form-label">Farmer's Name:</label>
			  <input type="text" class="form-control" name="farmer_name" value="<?php echo $databyid->farmer_name; ?>" readonly>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Visit:</label>
			  <strong><?php echo date('d-m-y',strtotime($databyid->date_of_visit)) ;?></strong>
			  <input type="date" class="form-control"  name="date_of_visit" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">First Post Partum Heat Date:</label>
			  <strong><?php echo date('d-m-y',strtotime($databyid->first_post_partum_heat_date)) ;?></strong>
			  <input type="date" class="form-control" name="first_post_partum_heat_date" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Service :</label>
			   <strong><?php echo date('d-m-y',strtotime($databyid->date_of_service)) ;?></strong>
			  <input type="date" class="form-control" name="date_of_service" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Female BW (Kg):</label>
			  <input type="text" class="form-control" placeholder="Female BW" name="cow_bw" value="<?php echo $databyid->cow_bw;?>" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Female BCS :</label>
			  <input type="text" class="form-control" placeholder="Female BCS" name="cow_bcs" value="<?php echo $databyid->cow_bcs;?>" required>
			</div>
			<div class="mb-1 mt-1">
			 
			  <label  class="form-label">Date and Time of Heat :</label>
			  <strong><?php echo date('d-m-y H:i:s',strtotime($databyid->datetime_of_heat)) ;?></strong>
			  <input type="datetime-local" class="form-control" name="datetime_of_heat" required>
			</div>
			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Heat Sign :</label>
				
				<select name="heat_sign" class="form-select form-select-sm" required>
				<option selected value="<?php echo $databyid->heat_sign;?>"><?php echo $databyid->heat_sign;?></option>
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
			  <strong><?php echo date('d-m-y H:i:s',strtotime($databyid->datetime_of_ai)) ;?></strong>
			  <input type="datetime-local" class="form-control" name="datetime_of_ai" required>
			</div>
			<div class="mb-3 mt-1">
			<label class="form-label" >Induced Heat :</label>
			
			 <select class="form-select" name="induced_heat" required>
				   <option selected value="<?php echo $databyid->induced_heat;?>"><?php echo $databyid->induced_heat;?></option>
				  <option value="Yes">Yes</option>
				  <option value="No">No</option> 
			 </select>
			 </div>
			 <div class="mb-3 mt-1">
			<label class="form-label" >Fixed Time :</label>
			
			 <select class="form-select" name="fixed_time" required>
				 <option selected value="<?php echo $databyid->fixed_time;?>"><?php echo $databyid->fixed_time;?></option>
				  <option value="Yes">Yes</option>
				  <option value="No">No</option> 
			 </select>
			 </div>
			
			<div class="mb-1 mt-1">
			  <label  class="form-label">Technician ID/Name :</label>
			  <input type="text" class="form-control" value="<?php echo $databyid->technician_id;?>" name="technician_id" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Sire ID :</label>
			  <input type="text" class="form-control" value="<?php echo $databyid->sire_id;?>" name="sire_id" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Service no. :</label>
			  <input type="text" class="form-control" value="<?php echo $databyid->serviceno ;?>" name="serviceno" required>
			</div>
			
			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Source of Semen :</label>
				<select name="semen_source" class="form-select form-select-sm" required>
				<option selected value="<?php echo $databyid->semen_source;?>"><?php echo $databyid->semen_source;?></option>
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
				<label for="sel1" class="form-label">Type of Semen :</label>
				
				<select name="semen" class="form-select form-select-sm" required>
				<option selected value="<?php echo $databyid->semen ;?>"><?php echo $databyid->semen ;?></option>
				<option value="Embryo">Embryo</option>
				<option value="Fresh">Fresh</option>
				<option value="Mini-straw-0.25ml">Mini-straw-0.25ml</option>
				<option value="Mummified-foetus">Mummified-foetus</option>
				<option value="Natural-mating">Natural-mating</option>
				<option value="Straw-0.5ml">Straw-0.5ml</option>
				<option value="Chilled">Chilled</option>
			   </select>
			</div>
			
			

		     <button type="submit" name="editservice" class="btn btn-primary">Update</button>
		  </form>
		  
		  <div class="mb-3 mt-3">
			<div class="small"><a href="services/allservices.php">Go to Services List</a></div> 
		  </div>
				
	</div>	
<!--endofmycode-->	
		   
		   
		  
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           