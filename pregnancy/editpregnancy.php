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
	$sql = "select * from pregnancy where id ='$id'";
	$databyid = $db->selectbyid($sql);


if(isset($_POST['editpregnancy'])){
	
	$cow_id 			= $_POST['cow_id'];
	$tagno			    = $_POST['tagno'];
	$farmer_name 		= $_POST['farmer_name'];
	$date_of_visit		= $_POST['date_of_visit'];
	$date_of_pd 		= $_POST['date_of_pd'];
	$result 			= $_POST['result'];
	
	$db = new database;
	$sql= "update pregnancy set cow_id ='$cow_id', tagno='$tagno', farmer_name='$farmer_name', date_of_visit='$date_of_visit', 
	date_of_pd ='$date_of_pd', result = '$result' where id='$id'";
	$db->update($sql);
	
	
	$id = $_GET['id']; 

	$db = new database;
	$sql = "select * from pregnancy where id ='$id'";
	$databyid = $db->selectbyid($sql);
	echo "<span style='color:green'>Updated Successfully</span>";
  
  
}
	
	



?>

<!--mycode-->	
	<div class="container mt-3">
		<h5 class="card-title text-center mb-2 fw-light fs-5">Edit Pregnancy Diagnosis</h5>
			
			
			<form method="POST" action="pregnancy/editpregnancy.php?id=<?php echo htmlspecialchars($databyid->id); ?>">
			
			<?php 
			$sql_cowtagno = "select id, tagno from cow order by id asc"; 
			$db = new database();
			$alldata = $db->selectall($sql_cowtagno);
			
			?>
			<div class="mb-3 mt-1">
			<label for="sel1" class="form-label">Cow Tag No.</label>
			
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
			  <input type="text" class="form-control" name="farmer_name" value="<?php echo $databyid->farmer_name; ?>" readonly>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Visit:</label>
			   <strong><?php echo date('d-m-y',strtotime($databyid->date_of_visit)) ;?></strong>
			  <input type="date" class="form-control" name="date_of_visit" required>
			</div>
			
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of PD:</label>
			  <strong><?php echo date('d-m-y',strtotime($databyid->date_of_pd)) ;?></strong>
			  <input type="date" class="form-control" name="date_of_pd" required>
			</div>
			
			
			<div class="mb-3 mt-1">
				<label for="sel1" class="form-label">Result</label>
				<select name="result" class="form-select form-select-sm" required>
				<option selected value="<?php echo $databyid->result;?>"><?php echo $databyid->result;?></option>
				<option value="Abortion">Abortion</option>
				<option value="Dboutful-pregnant">Dboutful-pregnant</option>
				<option value="Non-pregnant">Non-pregnant</option>
				<option value="Pregnant">Pregnant</option>
				
			   </select>
			</div>
			
		     <button type="submit" name="editpregnancy" class="btn btn-primary">Update</button>
		  </form>
		  
		  <div class="mb-3 mt-3">
			<div class="small"><a href="pregnancy/allpregnancy.php">Go to Preg Diagnosis List</a></div> 
		  </div>
				
	</div>	
<!--endofmycode-->	
		   
		   
		  
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           