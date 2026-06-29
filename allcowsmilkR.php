<?php 


spl_autoload_register(function($class_name){
   
    $file = __DIR__ . "/classes/" . $class_name . ".php";
    
    if(file_exists($file)){
        include $file;
    } else {
        
        echo "<!-- Class file not found: " . $file . " -->";
    }
});


if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["allcowsmilk"])){


		  $farmerName       = $_POST['farmer_name'];
		 

	
if($farmerName != null){
$sql="select * from cow where farmer_name='$farmerName' order by id ";
$db = new database;
$alldata = $db->selectall($sql);
//print_r($databyid); die();

$sql="select * from milkproduction where farmer_name='$farmerName'";
$db = new database;
$data = $db->selectall($sql);

$total=0;
foreach($data as $val){
	$total = $total + $val['total_collection'];
}

 }
		
}


	







?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Farmer wise all cows and milk production</title>

    <!-- Custom fonts for this template-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    	<style>
	*{
		box-sizing:border-box;
	}
	
	.padlogo{
		font-size:30px;
	}
	#cash_table {
	  font-family:Helvetica;
	  font-size:12px;
	  text-align:center;
	  border-collapse: collapse;
	  width: 100%;
	}

#cash_table td, #stock_table th {
	  border: 1px solid #ddd;
	  padding: 8px;
	}

#cash_table tr:nth-child(even){background-color: #f2f2f2;}

#cash_table tr:hover {background-color: #ddd;}

#cash_table th {
	  padding-top: 12px;
	  padding-bottom: 12px;
	  text-align: center;
	  background-color: #80ced6;
	 
	}
	
	.headingPad{
		text-align:center;
	}
	.caption-top{
		padding:10px;
		background-color:#ddd;
		display:inline-block;
	}
	
	
	
	</style>
    
    
     

</head>

<body>

            
<div class='headingPad'>

<div class='companyLogo'>
<img src='images/crdcLogo.png' width='100' height='100'>
</div>
<div class='companyName'>
Cattle Research And Development Center
</div>
<div class='companyAddress'>
Rural Development Academy, Sherpur, Bogura.
</div>
<div class='date'></div>
 
</div>
             
				
<h5 style="text-align:center;border-bottom:2px solid black">Farmer wise all cows and Milk production</h5>

<!--mycode-->
<div class="table-responsive">	
			
<strong>Total Milk Collection: <?php  echo $total ; ?></strong>
			
<table id="allcows" class="table table-bordered text-center">
		  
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
				
				
			  </tr>
			</thead>
			<tbody>
			<?php

			foreach($alldata as $keys){
				$sl++;
			?>

	<tr>
		
		<td><?php echo $sl ;?></td>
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
	</tr>
	<?php } ?>		
	</tbody>
</table>

				
				
</div>
	
<div style='text-align:center; margin-top:100px'>
	<div class="d-flex justify-content-end">
		<!--<a href="treatment.php" class="btn btn-sm btn-secondary">Back</a>-->
		<button type="button" onclick="allcowsmilkR()" class="btn btn-sm btn-outline-secondary">Print</button>
		<button type="button" onclick="ExportToExcel()" class="btn btn-sm btn-outline-secondary">Excel</button>
		<button type="button" onclick="generatePDF()" class="btn btn-sm btn-outline-secondary">PDF</button>	
	</div>
</div>
<!--endofmycode-->		 

<script>

	
function cowstatusR(){
	
window.print();
	
}
	
function ExportToExcel(mytblId){
       var htmltable= document.getElementById('allcows');
       var html = htmltable.outerHTML;
       window.open('data:application/vnd.ms-excel,' + encodeURIComponent(html));
    }

function generatePDF() {
	let p1 = document.createElement('h4');
	p1.textContent= "Cow Status Report";
	const content = document.querySelector('.title');
	content.appendChild(p1);
	// Choose the element that our invoice is rendered in.
	const element = document.getElementById('cash_table');
	// Choose the element and save the PDF for our user.
	html2pdf().from(element).save();
}
		
</script>
</body>

</html>