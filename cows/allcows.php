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
?>        


 <!--mycode-->	

<div class="container mt-3">
	<h4 style="text-align: center">All Cows List</h4>
	
	<div class="d-flex justify-content-end">
		<!--<a href="treatment.php" class="btn btn-sm btn-secondary">Back</a>-->
		<!--<button type="button" onclick="allcowR()" class="btn btn-sm btn-outline-secondary">Print</button>-->
		<button type="button" onclick="ExportToExcel()" class="btn btn-sm btn-outline-secondary bg-primary text-white">Export To Excel</button>
		<!--<button type="button" onclick="generatePDF()" class="btn btn-sm btn-outline-secondary">PDF</button>-->

				
	</div>
  
  
		<div class="table-responsive">
		  <table id="allcows" class="table">
		  
			<thead>
			  <tr>
				<th>Sl.no.</th>
				<th>Cow Tag No.</th>
				<th>Farmer's Name</th>
				<th>Breed</th>
				<th>Breed Status</th>
				<th>Date of Birth</th>
				<th>Date of Visit</th>
				<th>Birth-Weight</th>
				<th>Weaning Date</th>
				<th>Sire</th>
				<th>Dam</th>
				<th>Born in Farm?</th>
				<th>Which Farm?</th>
				<th>Photo</th>
				
				<th>Action</th>
			  </tr>
			</thead>
			<tbody>
			<?php
			
			$db = new database;
			$sql ="select * from cow";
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
			$sql = "select * from cow limit $start,$limit ";
			$alldata = $db->selectall($sql);
			foreach($alldata as $keys){
				//$sl++;
			?>

	<tr>
		
		<td><?php echo $keys['id'];?></td>
		<td><?php echo $keys['tagno'];?></td>
		<td><?php echo $keys['farmer_name'] ; ?></td>
		<td><?php echo $keys['breed']; ?></td>
		<td><?php echo $keys['breed_status']; ?></td>
		<td><?php echo date('d-m-y',strtotime($keys['date_of_birth'])); ?></td>
		<td><?php echo date('d-m-y',strtotime($keys['date_of_visit'])); ?></td>
		
		<td><?php echo $keys['birth_weight']; ?></td>
		<td><?php echo date('d-m-y',strtotime($keys['weaning_date'])); ?></td>
		<td><?php echo $keys['sire']; ?></td>
		<td><?php echo $keys['dam']; ?></td>
		<td><?php echo $keys['born_in_farm']; ?></td>
		<td><?php echo $keys['which_farm']; ?></td>
		<td><?php echo '<img width="50" height="50" src="data:image/jpeg;base64,'.base64_encode(file_get_contents($keys['image'])).'"/>' ?></td>
		
		
		<td>
		<a href="cows/viewcow.php?id=<?php echo $keys['id']; ?>" ><i class="fa fa-eye"></i></a> 
		<a href="cows/editcow.php?id=<?php echo $keys['id']; ?>" ><i class="icon-edit"></i></a>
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
	<script>

	
// function allcowR(){
	
// window.print();
	
// }
	
function ExportToExcel(mytblId){
       var htmltable= document.getElementById('allcows');
       var html = htmltable.outerHTML;
       window.open('data:application/vnd.ms-excel,' + encodeURIComponent(html));
    }

// function generatePDF() {
	// let p1 = document.createElement('h4');
	// p1.textContent= "Cow Status Report";
	// const content = document.querySelector('.title');
	// content.appendChild(p1);
	// Choose the element that our invoice is rendered in.
	// const element = document.getElementById('cash_table');
	// Choose the element and save the PDF for our user.
	// html2pdf().from(element).save();
// }
		
</script>				
		
			
						
<?php include __DIR__ . "/../includes/footer.php"; ?>           