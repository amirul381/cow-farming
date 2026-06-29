<?php include "header.php" ;  ?>

<?php
spl_autoload_register(function($class_name){
	
	include "classes/".$class_name.".php";
});
?>        
		   
<?php
	if(isset($_SESSION['id'])){
		$id = $_SESSION['id']; 
	}


$db = new database;
$sql = "select * from users where id ='$id'";
$databyid = $db->selectbyid($sql);

//echo $databyid->email;die();
//print_r($databyid);die();



if(isset($_POST['profile'])){
	
	$username = $_POST['username'];
	$phone = $_POST['phone'];
	$email = $_POST['email'];
	

	
	$db = new database;
	$sql= "update users set  username = '$username', phone = '$phone', 
	       email = '$email' where id='$id'";
	$db->update($sql);
	
	$id = $_GET['id']; 

	$db = new database;
	$sql = "select * from users where id ='$id'";
	$databyid = $db->selectbyid($sql);
	echo "<span style='color:green'>Updated Successfully</span>";
}

?>

<!--mycode-->	
<div class="container mt-3">
	<h5 class="card-title text-center mb-5 fw-light fs-5">Edit Profile </h5>
		<form class="mb-2" action="" method="POST">
		  <div class="form-floating mb-3">
			<input name="username" type="text" value="<?php echo $databyid->username ;?>"  class="form-control" id="floatingInput" placeholder="name">
			<label for="floatingInput">User Name</label>
		  </div>
		   <div class="form-floating mb-3">
			<input name="phone" type="text" value="<?php echo $databyid->phone ;?>"  class="form-control" id="floatingInput" placeholder="phone">
			<label for="floatingInput">Mobile Number</label>
		  </div>
		  <div class="form-floating mb-3">
			<input name="email" type="email" value="<?php echo $databyid->email ;?>" class="form-control" id="floatingInput" placeholder="name@example.com">
			<label for="floatingInput">Email address</label>
		  </div>
		
		  
		  <div class="d-grid">
			<button name="profile" class="mb-1 btn btn-info text-uppercase fw-bold" type="submit">Update
			 </button>
		  </div>
		 
		</form>
		
		<a href="changepassword.php?id=<?php echo $_SESSION['id'];; ?>">Change Password</a>
		
			
</div>	
<!--endofmycode-->	
			
						
<?php include "footer.php" ; ?>           