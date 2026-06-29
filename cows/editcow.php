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

if(isset($_GET['id'])){
		
	$id = $_GET['id']; 
}


$db = new database;
$sql = "select * from cow where id='$id'";
$databyid = $db->selectbyid($sql);


if(isset($_POST['editcow'])){


	$tagno				= $_POST['tagno'];
	$farm_id 		    	= $_POST['farm_id'];
	$farmer_name 		    	= $_POST['farmer_name'];
	$breed				= $_POST['breed'];
	$breed_status			= $_POST['breed_status'];
	$date_of_birth 			= $_POST['date_of_birth'];
	
	$date_of_visit 			= $_POST['date_of_visit'];
	$birth_weight 			= $_POST['birth_weight'];
	$weaning_date 			= $_POST['weaning_date'];
	$sire 				= $_POST['sire'];
	$dam				= $_POST['dam'];
	$born_in_farm			= $_POST['born_in_farm'];
	$which_farm			= $_POST['which_farm'];

	$image 				= $_POST['image'];
	
	
	
	$db = new database;

	$sql= "update cow set tagno ='$tagno', farm_id='$farm_id', farmer_name='$farmer_name', breed='$breed', breed_status='$breed_status', date_of_birth='$date_of_birth', date_of_visit='$date_of_visit', birth_weight='$birth_weight', 
	weaning_date='$weaning_date', sire='$sire', dam='$dam', born_in_farm='$born_in_farm', which_farm='$which_farm', image='$image' where id='$id'";
	$db->update($sql);
		


	$id = $_GET['id']; 
	
	$db = new database;
	$sql = "select * from cow where id='$id'";
	$databyid = $db->selectbyid($sql);
	echo "<span style='color:green'>Updated Successfully</span>";

  
}
	
/*
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["image"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

// Check if file already exists
if (file_exists($target_file)) {
	$image = $old_image;
}else{
	move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
	$image	= $target_file ;
	unlink($old_image);
}
 
*/	



?>

<!--mycode-->	
	<div class="container mt-3">
		<h5 class="card-title text-center mb-2 fw-light fs-5">Edit Cow's Information</h5>
			
			
			<form method="POST" action="cows/editcow.php?id=<?php echo htmlspecialchars($databyid->id); ?>">

			<div class="mb-1 mt-1">
			  <label  class="form-label">Tag No.: </label>
			  <input type="text" class="form-control"  value="<?php echo $databyid->tagno ;?>" name="tagno" required>
			</div>
			
			<?php 
			$sql_farmerName = "select id, first_name, surname from farm order by id asc"; 
			//$sql_farmerName = "select id, first_name from farm where id='$databyid->farm_id' id asc"; 
			$db = new database();
			$alldata = $db->selectall($sql_farmerName);
			
			?>
			<div class="mb-3 mt-1">
			<label for="sel1" class="form-label">Farmer's Name : </label>
			
				<select class="farmId form-select form-select-sm" name="farm_id"  required>
				<?php 
				$sql_firstName = "select id, first_name, surname from farm where id='$databyid->farm_id' "; 
				$db = new database();
				$data = $db->selectbyid($sql_firstName);
				
				?>
				  <option selected value="<?php echo $data->id; ?>"><?php echo $data->first_name.' '.$data->surname; ?></option>
				
				 <?php 
			  foreach($alldata as $keys){?>
				<option value="<?php echo $keys['id']; ?>"><?php echo $keys['first_name'].' '.$keys['surname']; ?></option>
			 <?php } ?>
				
			   </select>
			</div>
			 <input type="hidden" name="farmer_name" value="<?php echo $databyid->farmer_name ;?>">
			<div class="mb-1 mt-1">
			  <label  class="form-label">Breed : </label>
			 
			  <select class="form-select"  name="breed">
				   <option selected value="<?php echo $databyid->breed;?>"><?php echo $databyid->breed;?></option>
				  <option value="Local">Local</option>
				  <option value="HFxL">HFxL</option>  
				  <option value="SLxL">SLxL</option>  
				  <option value="HFxSL">HFxSL</option>  
				  <option value="JRxL">JRxL</option>  
			 </select>
			</div>
			
			 <label class="form-label">Breed Status : </label>
			 
			  <select class="form-select"  name="breed_status">
				  <option selected value="<?php echo $databyid->breed_status;?>"><?php echo $databyid->breed_status;?></option>
				  <option value="Crossbred">Crossbred</option>
				  <option value="Indigenous">Indigenous</option>  
			 </select>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Birth : </label>
			  <strong><?php echo date('d-m-y',strtotime($databyid->date_of_birth));?></strong>
			  <input type="date" class="form-control"  name="date_of_birth" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Visit : </label>
			  <strong><?php echo date('d-m-y',strtotime($databyid->date_of_visit));?></strong>
			  <input type="date" class="form-control"  name="date_of_visit" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Birth Weight : </label>
			  <input type="text" class="form-control" value="<?php echo $databyid->birth_weight;?>" name="birth_weight">
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Weaning Date : </label>
			  <strong><?php echo date('d-m-y',strtotime($databyid->weaning_date));?></strong>
			  <input type="date" class="form-control"  name="weaning_date" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Sire info : </label>
			  <input type="text" class="form-control" value="<?php echo $databyid->sire ;?>" name="sire">
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Dam info : </label>
			  <input type="text" class="form-control" value="<?php echo $databyid->dam ;?>" name="dam">
			</div>
			
			<label class="form-label" >Born in Farm</label>
			
			 <select class="form-select bornFarm" name="born_in_farm">
				  <option selected value="<?php echo $databyid->born_in_farm;?>"><?php echo $databyid->born_in_farm;?></option>
				  <option value="Yes">Yes</option>
				  <option value="No">No</option> 
			 </select>
			 
			 <script>
			 var borninFarm = document.querySelector(".bornFarm");
				borninFarm.addEventListener('change', function(e){
					//console.log("hi");
					e.preventDefault();
					var bFarm = this.value;
					if(bFarm == "No"){
						document.querySelector(".farmDiv").style.display = "block";
					}else{
						document.querySelector(".farmDiv").style.display = "none";
					}
				});
			 </script>
			<div style="display:none" class="mb-1 mt-1 farmDiv">
			  <label class="form-label">If not, in Which Farm</label>
			 
			  
			  <select class="form-select whichFarm"  name="which_farm">
				  <option selected value="<?php echo $databyid->which_farm;?>"><?php echo $databyid->which_farm;?></option>
				  <option value="Farm record">Farm record</option>
				  <option value="Purchase">Purchase</option>  
				   
			 </select>
			  
			</div>

			
			<h5>Change Cow's Photo:</h5>
			<div class="mb-1 mt-1">
			
				<button id="start-camera">Start Camera</button>
				<video id="video" width="320" height="240" autoplay></video>
				<button id="click-photo">Take Photo</button>
				<canvas id="canvas" width="240" height="240"></canvas>
			</div>	

			<div class="mb-3 mt-3">
				
				<?php echo '<img width="100" height="100" src="data:image/jpg;base64,'.base64_encode(file_get_contents($databyid->image)).'"/>' ?>
				
				<input type="hidden" name="image" id="image" value="<?php echo 'data:image/jpg;base64,'.base64_encode(file_get_contents($databyid->image)); ?>">
			</div>

		     <button type="submit" name="editcow" class="btn btn-primary">Update</button>
		  </form>
		  
		  
		 	 
			<script>
			
			let camera_button = document.querySelector("#start-camera");
			let video = document.querySelector("#video");
			let click_button = document.querySelector("#click-photo");
			let canvas = document.querySelector("#canvas");
			let image= document.querySelector("#image");
			
			camera_button.addEventListener('click', async function(e) {
				e.preventDefault();
				let stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: false });
				video.srcObject = stream;
			});

			click_button.addEventListener('click', function(e) {
				e.preventDefault();
				canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
				let image_data_url = canvas.toDataURL('image/jpeg');
				image.value = image_data_url ;

				// data url of the image
				//console.log(image_data_url);
			});
			</script>
		  

		  
		  
		  <div class="mb-3 mt-3">
			<div class="small"><a href="cows/allcows.php">Go to Cow List</a></div> 
		  </div>
				
	</div>	
<!--endofmycode-->	
		   
		   
		  
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           