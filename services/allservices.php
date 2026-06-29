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
?>        


 <!--mycode-->	

<div class="container mt-3">
	<h4 style="text-align: center">All Services List</h4>
	
	
  
  
		<div class="table-responsive">
		  <table class="table text-center">
		  
			<thead>
			  <tr>
				<th>Cow Tag No</th>
				<th>Farmer's Name</th>
				<th>Date of Visit</th>
				<th>Date of Service</th>
				<th>Cow BW</th>
				<th>Cow BCS</th>
				<th>Heat Sign</th>
				<th>Induced Heat</th>
				<th>Fixed Time</th>
				<th>Technician ID</th>
				<th>Sire ID</th>
				<th>Service No.</th>
				<th>Semen</th>
				<th>Action</th>
			  </tr>
			</thead>
			<tbody>
			<?php
			
			$db = new database;
			$sql = "select * from services";
			$res = $db->selectall($sql);
			//print_r($res);die();
			$start = 0;
			$limit = 2;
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
			$sql = "select * from services order by id limit $start,$limit ";
			$alldata = $db->selectall($sql);
			foreach($alldata as $keys){
			?>

	<tr>
		<td><?php echo $keys['tagno'];?></td>
		<td><?php echo $keys['farmer_name'];?></td>
		<td><?php echo date('d-m-y',strtotime($keys['date_of_visit'])); ?></td>
		<td><?php echo date('d-m-y',strtotime($keys['date_of_service'])); ?></td>
		<td><?php echo $keys['cow_bw']; ?></td>
		<td><?php echo $keys['cow_bcs']; ?></td>
		<td><?php echo $keys['heat_sign']; ?></td>
		<td><?php echo $keys['induced_heat']; ?></td>
		<td><?php echo $keys['fixed_time']; ?></td>
		<td><?php echo $keys['technician_id']; ?></td>
		<td><?php echo $keys['sire_id']; ?></td>
		
		<td><?php echo $keys['serviceno']; ?></td>
		<td><?php echo $keys['semen']; ?></td>
		<td>
		<a href="services/viewservice.php?id=<?php echo $keys['id']; ?>" ><i class="fa fa-eye"></i></a> 
		<a href="services/editservice.php?id=<?php echo $keys['id']; ?>" ><i class="icon-edit"></i></a>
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
					<?php } ?>
					
					<?php for($i =1; $i <=$pprow; $i++){ ?>
					<li class="page-item" ><a class="page-link" href='?id=<?php echo $i ?>'><?php echo $i ?></a></li>
					<?php } ?>
					
					<li class="page-item"><a class="page-link" href='?id=<?php echo ($id+1); ?>'>Next</a></li>
				</ul>
			</nav>
			
			
			
			
			
			
		</div>	
</div>	
						<!--endofmycode-->		
		
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           