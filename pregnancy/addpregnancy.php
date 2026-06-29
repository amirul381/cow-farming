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


if(isset($_POST['pregnancy'])){
	
	$cow_id 			= $_POST['cow_id'];
	$tagno			    = $_POST['tagno'];
	$farmer_name			= $_POST['farmer_name'];
	$date_of_visit		= $_POST['date_of_visit'];
	
	$date_of_pd 		= $_POST['date_of_pd'];
	$result 			= $_POST['result'];
	
	
	

	$db = new database;
	
	$sql= "insert into pregnancy(cow_id, tagno, farmer_name, date_of_visit, date_of_pd, result) 
	values('$cow_id', '$tagno', '$farmer_name', '$date_of_visit', '$date_of_pd', '$result')";
	$db->insert($sql);
	
	
	header("location:addpregnancy.php?getmsg=".urlencode("<h4 class='gtmsg' style='color:green'>Data Saved successfully</h4>"));

}

?>

<!--mycode-->	
	<div class="container mt-3">
		<h5 class="card-title text-center mb-2 fw-light fs-5">Add Pregnancy Diagnosis</h5>
				<?php 
				if(isset($_GET['getmsg'])){
				echo $gtmsg = $_GET['getmsg'];
				}?>
			<form action="" method="Post">
			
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
			  <label  class="form-label">Date of PD:</label>
			  <input type="date" class="form-control" name="date_of_pd" required>
			</div>
			
			
			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Result of PD</label>
				<select name="result" class="form-select form-select-sm" required>
				<option selected value=""></option>
				<option value="Abortion">Abortion</option>
				<option value="Dboutful-pregnant">Dboutful-pregnant</option>
				<option value="Non-pregnant">Non-pregnant</option>
				<option value="Pregnant">Pregnant</option>
			   </select>
			</div>
			
			
		     <button type="submit" name="pregnancy" class="btn btn-primary">Save</button>
		  </form>
		  
		  
				
	</div>	
<!--endofmycode-->	
		   
		   
		   
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           