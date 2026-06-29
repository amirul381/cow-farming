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
	$sql ="select * from calving where id ='$id'";
	$databyid = $db->selectbyid($sql);


if(isset($_POST['editcalving'])){
	
	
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
	$calf_id 			    = $_POST['calf_id'];
	$calf_sex		    	= $_POST['calf_sex'];
	$calf_bw			    = $_POST['calf_bw'];
	
	$db = new database;
	$sql= "update calving set cow_id='$cow_id', tagno='$tagno', farmer_name='$farmer_name', date_of_visit='$date_of_visit', calving_date='$calving_date', calving_no='$calving_no', calving_type='$calving_type', cow_bw='$cow_bw', cow_bcs='$cow_bcs', 
	calf_condition='$calf_condition', calf_id='$calf_id', calf_sex='$calf_sex', calf_bw='$calf_bw' where id='$id'";
	$db->update($sql);
	
	
	$id = $_GET['id']; 

	$db = new database;
	$sql ="select * from calving where id ='$id'";
	$databyid = $db->selectbyid($sql);
	echo "<span style='color:green'>Updated Successfully</span>";
  
  
}
	
	



?>

<!--mycode-->	
	<div class="container mt-3">
		<h5 class="card-title text-center mb-2 fw-light fs-5">Edit Calving Information</h5>
			
			
			<form method="POST" action="calving/editcalving.php?id=<?php echo htmlspecialchars($databyid->id); ?>">
			<?php 
			$sql_cowName ="select id, tagno from cow order by id asc"; 
			$db = new database();
			$alldata = $db->selectall($sql_cowName);
			
			?>
			<div class="mb-3 mt-1">
			<label for="sel1" class="form-label">Cow Tag No. : </label>
		
				<select name="cow_id" class="form-select form-select-sm cowId" required>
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
			  <label  class="form-label">Farmer Name:</label>
			  <input type="text" class="form-control" name="farmer_name" value="<?php echo $databyid->farmer_name ; ?>" readonly>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Visit:</label>
			  <strong><?php echo date('d-m-y',strtotime($databyid->date_of_visit))  ; ?></strong>
			  <input type="date" class="form-control" name="date_of_visit" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Calving Date : </label>
			   <strong><?php echo date('d-m-y',strtotime($databyid->calving_date))  ; ?></strong>
			  <input type="date" class="form-control" name="calving_date" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Calving no.:</label>
			  <input type="text" class="form-control" value="<?php echo $databyid->calving_no ; ?>" name="calving_no" required>
			</div>

			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Calving Type</label>
			

				<select name="calving_type" class="form-select form-select-sm" required>
			 <option selected value="<?php echo $databyid->calving_type;?>"><?php echo $databyid->calving_type;?></option>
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
			  <input type="text" class="form-control"  value="<?php echo $databyid->cow_bw ; ?>" name="cow_bw" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Cow BCS (1-5 Scale) :</label>
			  <input type="text" class="form-control" value="<?php echo $databyid->cow_bcs ; ?>" name="cow_bcs" required>
			</div>
			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Calf Condition</label>
				<strong><?php echo $databyid->calf_condition ; ?></strong>
				
				<select name="calf_condition" class="form-select form-select-sm" required>
			 <option selected value="<?php echo $databyid->calf_condition;?>"><?php echo $databyid->calf_condition;?></option>
				<option value="Alive">Alive</option>
				<option value="Aborted">Aborted</option>
				<option value="Still-born">Still-born</option>
				
			   </select>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Calf Id.:</label>
			  <input type="text" class="form-control" value="<?php echo $databyid->calf_id ; ?>" name="calf_id" required>
			</div>
			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Calf Sex</label>
				<strong><?php echo $databyid->calf_sex ; ?></strong>
				
				<select name="calf_sex" class="form-select form-select-sm" required>
			 <option selected value="<?php echo $databyid->calf_sex;?>"><?php echo $databyid->calf_sex;?></option>
				<option value="Female">Female</option>
				<option value="Male">Male</option>
				
			   </select>
			</div>
			
			<div class="mb-1 mt-1">
			  <label  class="form-label">Calf Body-Weight (kg):</label>
			  
			  <input type="text" class="form-control" value="<?php echo $databyid->calf_bw ; ?>" name="calf_bw" required>
			</div>
			
			
			<div class="mb-1 mt-3">
		     <button type="submit" name="editcalving" class="btn btn-primary">Update</button>
			 </div>
		  </form>
		  
		  <div class="mb-3 mt-3">
			<div class="small"><a href="calving/allcalving.php">Go to Calving List</a></div> 
		  </div>
				
	</div>	
<!--endofmycode-->	
		   
		   
		  
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           