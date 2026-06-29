<?php include "header.php" ;  ?>

<?php 


spl_autoload_register(function($class_name){
	
	include "classes/".$class_name.".php";
});

if(isset($_SESSION['id'])){
	$id = $_SESSION['id'];
}

$db = new database;
$sql = "select * from users where id = '$id'";
$databyid = $db->selectbyid($sql);

$password = $databyid->password;

if(isset($_POST['editpassword'])){
	
	$oldpassword = $_POST['oldpassword'];
	$newpassword = $_POST['password'];
	
	if($password == $oldpassword){
	
	$db = new database;
	$sql= "update users set  password = '$newpassword' where id='$id'";
	$db->update($sql);
	echo "<span style='color:green'>Password Changed Successfully</span>";
	}else{
	echo "<span style='color:red'>old Password is wrong</span>";
	}
}

?>
<!--mycode-->	
<div class="container mt-3">
	<h5 class="card-title text-center mb-5 fw-light fs-5">Change Password</h5>
		<form class="mb-2" action="" method="POST">
		 
		   <div class="form-floating mb-3">
			<input name="oldpassword" type="password" class="form-control" id="floatingInput" placeholder="type old password">
			<label for="floatingInput">Old Password</label>
		  </div>
		  <div class="form-floating mb-3">
			<input name="password" type="password" class="form-control" id="floatingInput" placeholder="Type New Password">
			<label for="floatingInput">New Password</label>
		  </div>
		
		 
		  <div class="d-grid">
			<button name="editpassword" class="mb-1 btn btn-info text-uppercase fw-bold" type="submit">Change Password
			 </button>
		  </div>
		 
		</form>
		<div class="small"><a href="editprofile.php?<?php echo $_SESSION['id'] ?>">Go to Profile</a></div>	
		
			
</div>	
<!--endofmycode-->	
			
						
<?php include "footer.php" ; ?>           