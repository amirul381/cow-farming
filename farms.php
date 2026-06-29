<?php include "header.php" ;  ?>

<?php 
spl_autoload_register(function($class_name){
	
	include "classes/".$class_name.".php";
});
?>        


 <!--mycode-->	

<div class="container mt-3">
	<h4 style="text-align: center">All-Farms Information</h4>
	
	<div class="form-group has-search">
	<span class="fa fa-search form-control-feedback"></span>
	<input name="searchdata" type="text" class="searchgoat form-control" placeholder="Search with Keyword">
 </div>
  
  
		<div class="table-responsive">
		  <table>
		  
			<thead>
			  <tr>
				<th>Owner Name</th>
				<th>Owner Address</th>
				<th>Owner Contact</th>
				<th>Tag No.</th>
				<th>Source</th>
				<th>DOB/DOP</th>
				<th>Gender</th>
				<th>Color</th>
				<th>Pregnancy</th>
				<th>Age(y-m-d)</th>
				<!--<th>Group</th>-->
				<th>Status</th>
				<th>Action</th>
			  </tr>
			</thead>
			<tbody class="tablebodyallgoat">
			<?php
			/*
			if(isset($_GET['deletid'])){
			$id = $_GET['deletid'];
			$sql = "delete from goatinfo where id='$id'";
			$db = new database;
			$db->clear($sql);
				
			}*/
			$db = new database;
			$sql = "select * from goatinfo ORDER BY id DESC ";
			$alldata = $db->selectall($sql);
			foreach($alldata as $keys){
			?>

	<tr>
		<td><?php echo $keys['owner_name'];?></td>
		<td><?php echo $keys['owner_address']; ?></td>
		<td><?php  echo $keys['owner_contact'];?></td>
		<td><?php echo $keys['tag']; ?></td>
		<td><?php echo $keys['source']; ?></td>
		<td><?php echo date('d-m-y',strtotime($keys['dob'])); ?></td>
		<td><?php echo $keys['gender']; ?></td>
		<td><?php echo $keys['color']; ?></td>
		<td><?php echo $keys['pregnancy']; ?></td>
		<td><?php 
		$dateOfBirth = $keys['dob'];
		$today = date("Y-m-d");
		$diff = date_diff(date_create($dateOfBirth), date_create($today));
		echo $diff->format('%y-%m-%d');
		?></td>
		<!--<td><?php //echo $keys['g_group']; ?></td>-->
		<td><?php echo $keys['g_status']; ?></td>
		
		
		
		
		<td>
		<a href="viewgoatinfo.php?id=<?php echo $keys['id']; ?>" ><i class="fa fa-eye"></i></a> 
		<a href="editgoatinfo.php?id=<?php echo $keys['id']; ?>" ><i class="icon-edit"></i></a>
		<?php
		if($_SESSION['loginas'] == 'Admin'){?>
			<a href="?deletid=<?php echo $keys['id']; ?> " ><i class="fa fa-trash" aria-hidden="true"></i></a>
		<?php } ?>
			 
		</td> 
	</tr>

<?php
	}
	
	?>		
			</tbody>
		  </table>
		</div>	
</div>	
						<!--endofmycode-->		
		
			
						
<?php include "footer.php" ; ?>           