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

if(isset($_POST['cowinfo'])){



	
	
	$tagno				= $_POST['tagno'];
	$farm_id 		    = $_POST['farm_id'];
	$farmer_name 		    = $_POST['farmer_name'];
	$breed				= $_POST['breed'];
	$breed_status		= $_POST['breed_status'];
	$date_of_birth 		= $_POST['date_of_birth'];
	
	$date_of_visit 		= $_POST['date_of_visit'];
	$birth_weight 			= $_POST['birth_weight'];
	$weaning_date 		= $_POST['weaning_date'];
	$sire 				= $_POST['sire'];
	$dam				= $_POST['dam'];
	$born_in_farm		= $_POST['born_in_farm'];
	$which_farm			= $_POST['which_farm'];

	
	$image 				= $_POST['image'];
	
	
	$db = new database;

	$sql= "insert into cow (tagno, farm_id, farmer_name, breed, breed_status, date_of_birth, date_of_visit, birth_weight, weaning_date, sire, dam,
	born_in_farm, which_farm, image)
	values('$tagno', '$farm_id', '$farmer_name', '$breed', '$breed_status', '$date_of_birth', '$date_of_visit', '$birth_weight', '$weaning_date', '$sire', '$dam',
	'$born_in_farm', '$which_farm', '$image')";
	$db->insert($sql);


	
	header("location:addcow.php?getmsg=".urlencode("<h4 class='gtmsg' style='color:green'>Data Saved successfully</h4>"));
	
	
	
	

}
	
	
	
	 
/*
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["image"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

 Check if image file is a actual image or fake image
//if(isset($_POST["submit"])) {
  $check = getimagesize($_FILES["image"]["tmp_name"]);
  if($check !== false) {
    echo "File is an image - " . $check["mime"] . ".";
    $uploadOk = 1;
  } else {
    echo "File is not an image.";
    $uploadOk = 0;
  }
//}

// Check if file already exists
if (file_exists($target_file)) {
  echo "Sorry, file already exists.";
  $uploadOk = 0;
}

// Check file size
if ($_FILES["image"]["size"] > 500000) {
  echo "Sorry, your file is too large.";
  $uploadOk = 0;
}

// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" ) {
  echo "Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
  $uploadOk = 0;
}

// Check if $uploadOk is set to 0 by an error
if ($uploadOk == 0) {
  echo "Sorry, your file was not uploaded.";
// if everything is ok, try to upload file
} else {
  if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
	  //echo htmlspecialchars( basename( $_FILES["image"]["name"]));
    $image	= $target_file ;
  } else {
    echo "Sorry, there was an error uploading your file.";
  }
}
*/



?>

<!--mycode-->	
	<div class="container mt-3">
		<h5 class="card-title text-center mb-2 fw-light fs-5">Add Cow's Information</h5>
				<?php 
				if(isset($_GET['getmsg'])){
				echo $gtmsg = $_GET['getmsg'];
				}?>
			<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="Post" >
			
			
			
			<div class="mb-1 mt-1">
			  <label  class="form-label">Tag No.:</label>
			  <input type="text" class="form-control" placeholder="Tag No." name="tagno" required>
			</div>
			
			<?php 
			$sql_farmerName = "select id, first_name, surname from farm order by id asc"; 
			$db = new database();
			$alldata = $db->selectall($sql_farmerName);
			
			?>
			<div class="mb-3 mt-1">
			<label for="sel1" class="form-label">Farmer's Name</label>
				<select name="farm_id" class="farmId form-select form-select-sm">
				 <option selected disabled></option>
				 
				 <?php 
			  foreach($alldata as $keys){?>
				<option value="<?php echo $keys['id']; ?>"><?php echo $keys['first_name'].' '.$keys['surname']; ?></option>
			 <?php } ?>
				
			   </select>
			</div>
			<input type="hidden" name="farmer_name" >
			
			<div class="mb-1 mt-1">
			   <label class="form-label">Breed </label>
			  <select class="form-select"  name="breed">
				  <option selected disabled></option>
				  <option value="Local">Local</option>
				  <option value="HFxL">HFxL</option>  
				  <option value="SLxL">SLxL</option>  
				  <option value="HFxSL">HFxSL</option>  
				  <option value="JRxL">JRxL</option>  
			 </select>
			</div>
			<div class="mb-1 mt-1">
			 <label class="form-label">Breed Status</label>
			  <select class="form-select" placeholder="Select One" name="breed_status">
				  <option selected disabled></option>
				  <option value="Crossbred">Crossbred</option>
				  <option value="Indigenous">Indigenous</option>  
			 </select>
			 </div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Birth:</label>
			  <input type="date" class="form-control"  name="date_of_birth" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Date of Visit:</label>
			  <input type="date" class="form-control"  name="date_of_visit" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Birth Weight:</label>
			  <input type="text" class="form-control"  name="birth_weight" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Weaning Date:</label>
			  <input type="date" class="form-control"  name="weaning_date" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Sire info:</label>
			  <input type="text" class="form-control"  name="sire" required>
			</div>
			<div class="mb-1 mt-1">
			  <label  class="form-label">Dam info:</label>
			  <input type="text" class="form-control"  name="dam" required>
			</div>
			
			<label class="form-label" >Born in Farm?</label>
			 <select class="form-select bornFarm" name="born_in_farm">
				  <option selected disabled>Select Yes or No</option>
				  <option value="Yes">Yes</option>
				  <option value="No">No</option> 
			 </select>
			 
			 <script>
			 var borninFarm = document.querySelector(".bornFarm");
				borninFarm.addEventListener('change', function(){
					//console.log("hi");
					var bFarm = this.value;
					if(bFarm == "No"){
						document.querySelector(".farmDiv").style.display = "block";
					}else{
						document.querySelector(".farmDiv").style.display = "none";
					}
				});
			 </script>
			<div style="display:none" class="mb-1 mt-1 farmDiv">
			  <label class="form-label">If not, in Which Farm ?</label>

			  <select class="form-select whichFarm"  name="which_farm">
				  <option selected disabled></option>
				  <option value="Farm record">Farm record</option>
				  <option value="Purchase">Purchase</option>  
				   
			 </select>
			</div>
			
			
			 

			
			<div class="mb-3 mt-3">
				<h5>Take Cow's Photo:</h5>
				<input type="hidden" name="image" id="image">
			</div>
			
			<div class="mb-1 mt-1">
			
				<button id="start-camera">Start Camera</button>
				<video id="video" width="320" height="240" autoplay></video>
				<button id="click-photo">Take Photo</button>
				<canvas id="canvas" width="300" height="240"></canvas>
			</div>
			
			


		     <button type="submit" name="cowinfo" class="btn btn-primary">Save</button>
		  </form>
		  
		 			
	</div>	
<!--endofmycode-->	
		   
	
	
	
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
				   
		   
			
						
<?php include __DIR__."/../includes/footer.php" ; ?>          