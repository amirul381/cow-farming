<?php 

spl_autoload_register(function($class_name){
    // ===== __DIR__ ব্যবহার করে সঠিক পাথ দিন =====
    $file = __DIR__ . "/classes/" . $class_name . ".php";
    
    if(file_exists($file)){
        include $file;
    } else {
        // ডিবাগিং এর জন্য
        echo "<!-- Class file not found: " . $file . " -->";
    }
});

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["cowstatus"])){


		  $tagno       = $_POST['tagno'];
		 
		
	
if($tagno != null){
$sql="select farm.id, cow.tagno, farm.farm_name, farm.first_name, farm.surname, farm.mobile, farm.village,
farm.upazila, farm.district, farm.latitude, farm.longitude, farm.purpose, farm.pastureland, farm.cropsland, farm.forestland, 
farm.farmland, farm.total_land, farm.date_of_visit, farm.total_cattle_heads, farm.total_breedable_females, farm.pregnant_type, farm.present_total_milk_yield, farm.feeds, farm.concentrateto, farm.forage, farm.recording, 
farm.breeding_method, farm.grazing, farm.no_of_milking, farm.milking_system, farm.suckling, farm.mastitis_detection, farm.udder_wash, 
farm.teat_dipping, cow.breed, cow.breed_status, cow.date_of_birth, cow.image, cow.date_of_visit, cow.birth_weight, cow.weaning_date, culling.date_of_culling,
culling.reason, calving.cow_bw, calving.cow_bcs, calving.calving_no, calving.calving_date, calving.calving_type, 
calving.calf_condition, calving.calf_id, calving.calf_sex, calving.calf_bw, services.sire_id, 
services.serviceno, services.semen, services.heat_sign, services.induced_heat, services.fixed_time, services.date_of_service, 
pregnancy.date_of_pd, pregnancy.result, milkproduction.total_collection from cow

inner join farm on farm.id = cow.farm_id
left join culling on cow.id = culling.cow_id
left join services on cow.id = services.cow_id
left join pregnancy on cow.id = pregnancy.cow_id
left join calving on cow.id = calving.cow_id
left join milkproduction on cow.id = milkproduction.cow_id where cow.tagno = '$tagno'";

$db = new database;
$databyid = $db->selectbyid($sql);

//print_r($databyid); die();
        	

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

    <title>Cow Status</title>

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
             
				
<h3 style="text-align:center;border-bottom:2px solid black">Cow Status</h3>

<!--mycode-->
<div class="table-responsive">						
<table id="cow_status">

				<table class="table table-bordered">
				<tr>
				<th>Cow Tag no.</th>
				<td><?php echo $databyid->tagno; ?></td>
				</tr>
				<tr>
				<th>Farm Name</th>
				<td><?php echo $databyid->farm_name; ?></td>
				</tr>
				<tr>
				<th>Date Of Birth</th>
				<td><?php echo date('d-m-y',strtotime( $databyid->date_of_birth)); ?></td>
				</tr>
				<tr>
				<th>Age in Month</th>
				<td><?php 

					$start = new DateTime($databyid->date_of_birth);
					$end = new DateTime($today);
					$diff = $start->diff($end);

					$yearsInMonths = $diff->format('%r%y') * 12;
					$months = $diff->format('%r%m');
					$totalMonths = $yearsInMonths + $months;
					echo $totalMonths;
					
				   ?>  
				</td>
				</tr>
				<tr>
				<th>Photo</th>
				<td><img src="<?php echo $databyid->image ; ?>" width="100" height="100" ></td>
				</tr>
				<tr>
				<th>Date Of Visit</th>
				<td><?php echo date('d-m-y',strtotime( $databyid->date_of_visit)); ?></td>
				</tr>
				<tr>
				<th>Birth-Weight</th>
				<td><?php echo $databyid->birth_weight; ?></td>
				</tr>
				<tr>
				<th>Weaning Date</th>
				<td><?php echo date('d-m-y',strtotime( $databyid->weaning_date)); ?></td>
				</tr>
				<tr>
				<th>Date Of Culling : </th>
				<td><?php echo date('d-m-y',strtotime( $databyid->date_of_culling)); ?></td>
				</tr>
				<tr>
				<th>Culling Reason</th>
				<td><?php echo $databyid->reason; ?></td>
				</tr>
				<tr>
				<th>Cow Body-Weight</th>
				<td><?php echo $databyid->cow_bw; ?></td>
				</tr>
				<tr>
				<th>Cow BCS</th>
				<td><?php echo $databyid->cow_bcs; ?></td>
				</tr>
				<tr>
				<th>Date of Pregnancy Diagnosis</th>
				<td>: <?php echo date('d-m-y',strtotime( $databyid->date_of_pd)); ?></td>
				</tr>
				<tr>
				<th>Pregnancy Result</th>
				<td><?php echo $databyid->result; ?></td>
				</tr>
				<tr>
				<th>Total Milk COllection</th>
				<td><?php echo $databyid->total_collection; ?></td>
				</tr>
				</table>
				
				<table class="table table-bordered">
				<tr>
				<th colspan="6">Farmer's information</th>
				</tr>
				<tr>
				<th>Farmer's First Name</th>
				<th>Farmer's Surname</th>
				<th>Mobile</th>
				<th>Village</th>
				<th>Upazila</th>
				<th>District</th>
				</tr>
				<tr>
				<td><?php echo $databyid->first_name; ?></td>
				<td><?php echo $databyid->surname; ?></td>
				<td><?php echo $databyid->mobile; ?></td>
				<td><?php echo  $databyid->village; ?></td>
				<td><?php echo $databyid->upazila ; ?></td>
				<td><?php echo $databyid->district; ?></td>
				</tr>
				</table>
				
				<table class="table table-bordered">
				<tr>
				<th colspan="9">Farm's information</th>
				</tr>
				<tr>
				<th>Date of Visit</th>
				<th>Latitude</th>
				<th>Longitude</th>
				<th>Purpose</th>
				<th>Pasture Area</th>
				<th>Crops Area</th>
				<th>Forest Area</th>
				<th>Farm Area</th>
				<th>Total Farm Area</th>
				</tr>
				<tr>
				<td><?php echo  $databyid->date_of_visit; ?></td>
				<td><?php echo  $databyid->latitude; ?></td>
				<td><?php echo  $databyid->longitude; ?></td>
				<td><?php echo  $databyid->purpose; ?></td>
				<td><?php echo  $databyid->pastureland; ?></td>
				<td><?php echo  $databyid->cropsland; ?></td>
				<td><?php echo  $databyid->forestland; ?></td>
				<td><?php echo  $databyid->farmland; ?></td>
				<td><?php echo  $databyid->total_land; ?></td>
				</tr>
				<tr>
				<th>Total Cattle Heads</th>
				<th>Total breedable females</th>
				<th>Pregnant Type</th>
				<th>Present Total Milk Yield</th>
				</tr>
				<tr>
				<td><?php echo $databyid->total_cattle_heads; ?></td>
				<td><?php echo $databyid->total_breedable_females; ?></td>
				<td><?php echo $databyid->pregnant_type; ?></td>
				<td><?php echo $databyid->present_total_milk_yield; ?></td>
				</tr>
				 
				</table>
				
				<table class="table table-bordered">
				<tr>
				<th colspan="6">Management</th>
				</tr>
				<tr>
				<th>Feeds</th>
				<th>Concentrate To</th>
				<th>Forage</th>
				<th>Grazing</th>
				<th>Recording</th>
				<th>Breeding Method</th>
				</tr>
				<tr>
				<td><?php echo $databyid->feeds; ?></td>
				<td><?php echo $databyid->concentrateto; ?></td>
				<td><?php echo $databyid->forage; ?></td>
				<td><?php echo $databyid->grazing; ?></td>
				<td><?php echo $databyid->recording; ?></td>
				<td><?php echo $databyid->breeding_method ; ?></td>
				</tr>
				</table>
				
				<table class="table table-bordered">
				<tr>
				<th colspan="6">Dairy</th>
				</tr>
				<tr>
				<th>No. of Milking</th>
				<th>Milking System</th>
				<th>Suckling</th>
				<th>Mastitis Detection</th>
				<th>Udder Wash</th>
				<th>Teat Dipping</th>
				
				</tr>
				<tr>
				<td><?php echo $databyid->no_of_milking; ?></td>
				<td><?php echo $databyid->milking_system; ?></td>
				<td><?php echo $databyid->suckling; ?></td>
				<td><?php echo $databyid->mastitis_detection; ?></td>
				<td><?php echo $databyid->udder_wash; ?></td>
				<td><?php echo $databyid->teat_dipping; ?></td>
				</tr>
				</table>
				
				<table class="table table-bordered">
				<tr>
				<th colspan="6">Breeding Information</th>
				</tr>
				<tr>
				<th>Breed</th>
				<th>Breed Status</th>
				</tr>
				<tr>
				<td><?php echo $databyid->breed; ?></td>
				<td><?php echo $databyid->breed_status; ?></td>
				</tr>
				</table>
				
				<table class="table table-bordered">
				<tr>
				<th colspan="7">Calving Information</th>
				</tr>
				<tr>
				<th>Calving No.</th>
				<th>Calving Date</th>
				<th>Calving Type</th>
				<th>Calf Condition</th>
				<th>Calf Id</th>
				<th>Calf Sex</th>
				<th>Calf Body-weight</th>
				</tr>
				<tr>
				<td><?php echo date('d-m-y',strtotime( $databyid->calving_date)); ?></td>
				<td><?php echo $databyid->calving_no; ?></td>
				<td><?php echo $databyid->calving_type; ?></td>
				<td><?php echo $databyid->calf_condition; ?></td>
				<td><?php echo $databyid->calf_id; ?></td>
				<td><?php echo $databyid->calf_sex; ?></td>
				<td><?php echo $databyid->calf_bw; ?></td>
				</tr>
				</table>
				
				<table class="table table-bordered">
				<tr>
				<th colspan="7">Service Information</th>
				</tr>
				<tr>
				<th>Date of Service : </th>
				<th>Service No.</th>
				<th>Sire Id</th>
				<th>Semen</th>
				<th>Heat sign</th>
				<th>Induced Heat</th>
				<th>Fixed Time AI</th>
				</tr>
				
				<tr>
				<td><?php echo date('d-m-y',strtotime( $databyid->date_of_service)); ?></td>
				<td><?php echo $databyid->serviceno; ?></td>
				<td><?php echo $databyid->sire_id; ?></td>
				<td><?php echo $databyid->semen; ?></td>
				<td><?php echo $databyid->heat_sign; ?></td>
				<td><?php echo $databyid->induced_heat; ?></td>
				<td><?php echo $databyid->fixed_time; ?></td>
				</tr>
				</table>
				
				
				
	</div>
	
	<div style='text-align:center; margin-top:100px'></div>
	<div class="d-flex justify-content-end">
		<!--<a href="treatment.php" class="btn btn-sm btn-secondary">Back</a>-->
		<button type="button" onclick="cowstatusR()" class="btn btn-sm btn-outline-secondary">Print</button>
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
       var htmltable= document.getElementById('cow_status');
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