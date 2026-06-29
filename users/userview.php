<?php include "header.php" ;  ?>

<?php
spl_autoload_register(function($class_name){
	
	include "classes/".$class_name.".php";
});
?>        
		   
<?php
	if(isset($_GET['id'])){
		$id = $_GET['id']; 
	}


$db = new database;
$sql = "select * from users where id ='$id'";
$databyid = $db->selectbyid($sql);

//echo $databyid->email;die();
//print_r($databyid);die();







?>

<!--mycode-->	
<div class="container mt-3">
<div class="table-responsive">
	<table class="table table-striped">						
		<tr>
		<th>User Name:</th>
		<td><?php echo $databyid->username; ?></td>
		</tr>
		<tr>
		<th>Phone:</th>
		<td><?php echo $databyid->phone; ?></td>
		</tr>
		<tr>
		<th>Email:</th>
		<td><?php echo $databyid->email; ?></td>
		</tr>
		<tr>
		<th>User Type:</th>
		<td><?php echo $databyid->loginas; ?></td>
		</tr>

	</table>
</div>
<div class="small"><a href="users.php">Go to Search User</a></div>			 
		
			
</div>	
<!--endofmycode-->	
			
						
<?php include "footer.php" ; ?>           