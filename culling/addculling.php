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

if(isset($_POST['cullinginfo'])){
	
	$cow_id 			= $_POST['cow_id'];
	$tagno 				= $_POST['tagno'];
	$farmer_name 		= $_POST['farmer_name'];
	$date_of_culling 	= $_POST['date_of_culling'];
	$reason 			= $_POST['reason'];
	
	

	$db = new database;
	
	$sql= "insert into culling (cow_id, tagno, farmer_name, date_of_culling, reason)
	values('$cow_id','$tagno','$farmer_name', '$date_of_culling', '$reason')";
	$db->insert($sql);
	
	
	header("location:addculling.php?getmsg=".urlencode("<h4 class='gtmsg' style='color:green'>Data Saved successfully</h4>"));

}

?>

<!--mycode-->	
	<div class="container mt-3">
		<h5 class="card-title text-center mb-2 fw-light fs-5">Add Culling Information</h5>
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
			  <label  class="form-label">Farmer's Name:</label>
			  <input type="text" class="form-control" name="farmer_name" readonly>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Culling:</label>
			  <input type="date" class="form-control" name="date_of_culling" required>
			</div>
			
			
			
			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Culling Reason</label>
				<select name="reason" class="form-select form-select-sm" required>
				<option selected value=""></option>
				<option value="Accident">Accident</option>
				<option value="Aged">Aged</option>
				<option value="Breeding">Breeding</option>
				<option value="Beef">Beef</option>
				<option value="Disease">Disease</option>
				<option value="Low-production">Low-production</option>
				<option value="Male-calves">Male-calves</option>
				<option value="Mastitis">Mastitis</option>
				<option value="Need-for-money">Need-for-money</option>
				<option value="Others">Others</option>
				<option value="Poor-reproduction">Poor-reproduction</option>
				<option value="Theft">Theft</option>
				<option value="Unknown">Unknown</option>
			   </select>
			</div>
			
			
		     <button type="submit" name="cullinginfo" class="btn btn-primary">Save</button>
		  </form>
		  
		  
				
	</div>	
<!--endofmycode-->	
		   
		   
		   
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           