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
	$sql = "select * from culling where id ='$id'";
	$databyid = $db->selectbyid($sql);


if(isset($_POST['editculling'])){
	
	$cow_id 			= $_POST['cow_id'];
	$tagno				= $_POST['tagno'];
	$farmer_name		= $_POST['farmer_name'];
	$date_of_culling 	= $_POST['date_of_culling'];
	$reason 			= $_POST['reason'];
	
	$db = new database;
	$sql= "update culling set cow_id ='$cow_id', tagno='$tagno', farmer_name='$farmer_name', date_of_culling ='$date_of_culling', reason = '$reason' where id='$id'";
	$db->update($sql);
	
	
	$id = $_GET['id']; 

	$db = new database;
	$sql = "select * from culling where id ='$id'";
	$databyid = $db->selectbyid($sql);
	echo "<span style='color:green'>Updated Successfully</span>";
  
  
}
	
	



?>

<!--mycode-->	
	<div class="container mt-3">
		<h5 class="card-title text-center mb-2 fw-light fs-5">Edit Culling Information</h5>
			
			
			<form method="POST" action="culling/editculling.php?id=<?php echo htmlspecialchars($databyid->id); ?>">
			
			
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
			  <label  class="form-label">Farmer's Name:</label>
			  <input type="text" class="form-control" name="farmer_name" value="<?php echo $databyid->farmer_name ; ?>" readonly>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Culling :</label>
			  <strong><?php echo date('d-m-y',strtotime($databyid->date_of_culling)) ;?></strong>
			  <input type="date" class="form-control" name="date_of_culling" required>
			</div>
			
			
			
			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Culling Reason : </label>
			
				<select name="reason" class="form-select form-select-sm" required>
				<option selected value="<?php echo $databyid->reason;?>"><?php echo $databyid->reason;?></option>
				<option value="Breeding">Breeding</option>
				<option value="Low-production">Low-production</option>
				<option value="Accident">Accident</option>
				<option value="Unknown">Unknown</option>
				<option value="Beef">Beef</option>
				<option value="Poor-reproduction">Poor-reproduction</option>
				<option value="Disease">Disease</option>
				<option value="Male-calves">Male-calves</option>
				<option value="Mastitis">Mastitis</option>
				<option value="Theft">Theft</option>
				<option value="Need-for-money">Need-for-money</option>
				<option value="Aged">Aged</option>
				<option value="Others">Others</option>
			   </select>
			</div>

		     <button type="submit" name="editculling" class="btn btn-primary">Update</button>
		  </form>
		  
		  <div class="mb-3 mt-3">
			<div class="small"><a href="culling/allculling.php">Go to Culling List</a></div> 
		  </div>
				
	</div>	
<!--endofmycode-->	
		   
		   
		  
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           