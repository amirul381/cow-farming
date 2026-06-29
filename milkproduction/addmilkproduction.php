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
if(isset($_POST['milkproduction'])){
	
	$cow_id 				= $_POST['cow_id'];
	$tagno					= $_POST['tagno'];
	$farmer_name 			= $_POST['farmer_name'];
	$date_of_visit 			= $_POST['date_of_visit'];
	$date_of_collection 	= $_POST['date_of_collection'];
	$morning_collection 	= $_POST['morning_collection'];
	$afternoon_collection 	= $_POST['afternoon_collection'];
	
	$db = new database;
	
	$sql= "insert into milkproduction (cow_id, tagno, farmer_name, date_of_visit, date_of_collection, morning_collection, afternoon_collection, total_collection)
	values('$cow_id', '$tagno','$farmer_name', '$date_of_visit', '$date_of_collection', '$morning_collection', '$afternoon_collection', 
	'$morning_collection' + '$afternoon_collection')";
	$db->insert($sql);
	
	
	header("location:addmilkproduction.php?getmsg=".urlencode("<h4 class='gtmsg' style='color:green'>Data Saved successfully</h4>"));

}

?>

<!--mycode-->	
	<div class="container mt-3">
		<h5 class="card-title text-center mb-2 fw-light fs-5">Add Milk Production</h5>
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
			  <label  class="form-label">Date of visit : </label>
			  <input type="date" class="form-control" name="date_of_visit" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Milk Collection : </label>
			  <input type="date" class="form-control" name="date_of_collection" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Morning Collection (Litre): </label>
			  <input type="text" class="form-control" placeholder="Morning Collection(L)" name="morning_collection" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Afternoon_collection (Liltre) :</label>
			  <input type="text" class="form-control" placeholder="Afternoon Collection(L)" name="afternoon_collection" required>
			</div>
			
			
			<div class="mb-1 mt-3">
		     <button type="submit" name="milkproduction" class="btn btn-primary">Save</button>
			</div>
		  </form>
		  
		  
				
	</div>	
<!--endofmycode-->	
		   
		   
		   
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           