<?php
// allfarms.php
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

// এখন database class ব্যবহার করুন
$db = new database();
?>       


 <!--mycode-->	

<div class="container mt-3">
	<h4 style="text-align: center">All Farm List</h4>
	
	
  
  
		<div class="table-responsive">
		  <table class="table">
		  
			<thead>
			  <tr>
				<th>Date Of entry</th>
				<th>Farmer's Name</th>
				<th>Mobile</th>
				<th>Farm Name</th>
				<th>Village</th>
				<th>Upazila</th>
				<th>Purpose</th>
				<th>Total Area</th>
				
				<th>Action</th>
			  </tr>
			</thead>
			<tbody>
			<?php
			
			$db = new database;
			$sql = "select * from farm ORDER BY id DESC ";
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
			$sql = "select * from farm limit $start,$limit ";
			$alldata = $db->selectall($sql);
			foreach($alldata as $keys){
			?>

	<tr>
		<td><?php echo date('d-m-y', strtotime($keys['date_of_entry']));?></td>
		<td><?php echo $keys['first_name'].' '.$keys['surname'];?></td>
		<td><?php echo $keys['mobile']; ?></td>
		<td><?php  echo $keys['farm_name'];?></td>
		<td><?php echo $keys['village']; ?></td>
		<td><?php echo $keys['upazila']; ?></td>
		<td><?php echo $keys['purpose']; ?></td>
		<td><?php echo $keys['total_land']; ?></td>
		
		
		<td>
		<a href="farms/viewfarm.php?id=<?php echo $keys['id']; ?>" ><i class="fa fa-eye"></i></a> 
		<a href="farms/editfarm.php?id=<?php echo $keys['id']; ?>" ><i class="icon-edit"></i></a>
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
		
			
						
<?php include __DIR__."/../includes/footer.php" ; ?>          