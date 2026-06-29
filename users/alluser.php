<?php include "header.php" ;  ?>

<?php 
spl_autoload_register(function($class_name){
	
	include "classes/".$class_name.".php";
});
?>        


 <!--mycode-->	

<div class="container mt-3">
	<h4 style="text-align: center">All User List</h4>
	
	
  
  
		<div class="table-responsive">
		  <table class="table">
		  
			<thead>
			  <tr>
				<th>Sl.no.</th>
				<th>User Name</th>
				<th>Phone</th>
				<th>E-mail</th>
				<th>User-type</th>
				<th>Action</th>
			  </tr>
			</thead>
			<tbody>
			<?php
			
			$db = new database;
			$sql ="select * from users";
			$res = $db->selectall($sql);
			//print_r($res);die();
			$start = 0;
			$limit = 10;
			$rows = count($res);
			$pprow= ceil($rows/$limit);
			
			
			if(isset($_GET['id'])){
				$id = $_GET['id'];
				$start = ($id-1)*$limit;
				
			}else{
				$id = 1;
			}
			
			 
			   
			
			
			/*
			
			if(isset($_GET['deletid'])){
			$id = $_GET['deletid'];
			$sql = "delete from goatinfo where id='$id'";
			$db = new database;
			$db->clear($sql);
				
			}*/
			$db = new database;
			$sql = "select * from users limit $start,$limit ";
			$alldata = $db->selectall($sql);
			foreach($alldata as $keys){
				$sl++;
			?>

	<tr>
		
		<td><?php echo $sl ;?></td>
		<td><?php echo $keys['username'];?></td>
		<td><?php echo $keys['phone']; ?></td>
		<td><?php echo $keys['email']; ?></td>
		<td><?php echo $keys['loginas']; ?></td>
		
		
		
		<td>
		<a href="viewuser.php?id=<?php echo $keys['id']; ?>" ><i class="fa fa-eye"></i></a> 
		<a href="edituser.php?id=<?php echo $keys['id']; ?>" ><i class="icon-edit"></i></a>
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
		     <nav aria-label="Page navigation example">
				<ul class='pagination'>
				
					<?php if ($id>1){ ?>
					<li  class="page-item"><a class="page-link" href='?id=<?php echo ($id-1); ?>'>Previous</a></li>
					<?php } 
					
					?>
					
					<?php for($i =1; $i <=$pprow; $i++){ 
					if($id == $i){
					?>
					
					<li class="page-item" aria-current="page">
					<a class="page-link bg-dark text-white" href='#'><?php echo $i ?></a>
					</li>
					<?php 
						}else{
							?>
					<li class="page-item" >
					<a class="page-link" href='?id=<?php echo $i ?>'><?php echo $i ?></a>
					</li>
					<?php 
						} 
					}
					?>
					
					<li class="page-item"><a class="page-link" href='?id=<?php echo ($id+1); ?>'>Next</a></li>
				</ul>
			</nav>
			
			
			
			
			
			
		</div>	
</div>	
					
		
			
						
<?php include "footer.php" ; ?>           