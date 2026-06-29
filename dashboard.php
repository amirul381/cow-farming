<?php 

include __DIR__."../includes/header.php" ; ?> 
<?php 
spl_autoload_register(function($class_name){
	
	include "classes/".$class_name.".php";
});
?> 
<!--<div class="justify-content-xl-center">
<img class="img-fluid" src="images/cowfield-background.jpg">
</div>-->
<div class="row">
<div class="col-xl-3 col-sm">
    <div class="card bg-danger text-white mb-4">
    <div class="card-body">Total Registered Farm</div>
    <div class="card-footer d-flex align-items-center justify-content-between">
        <a class="large text-white" href="allfarms.php">
		
		<?php 
		$sql = "select * from farm order by id";
		$db = new database;
		$alldata = $db->selectall($sql);
		echo count($alldata);
		?>
		
		</a>
        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
    </div>
</div>                         
</div>

<div class="col-xl-3 col-sm">
    <div class="card bg-success text-white mb-4">
    <div class="card-body">Total Cows</div>
    <div class="card-footer d-flex align-items-center justify-content-between">
        <a class="large text-white" href="allcows.php">
		
		<?php 
		$sql = "select * from cow order by id";
		$db = new database;
		$alldata = $db->selectall($sql);
		echo count($alldata);
		?>
		
		</a>
        <div class="small text-white"><i class="fas fa-angle-right"></i></div>
    </div>
</div>                         
</div>


</div>

<div class="row">
	
	<div class="col-sm">
		<div class="card mb-4">
			<div class="card-header">
				<i class="fas fa-chart-bar me-1"></i>
				Monthly Calf-Production
			</div>
			<div class="card-body">
			<div id="barchart_values" style="width: 100%; height: 200px;"></div>
			</div>
		</div>
	</div>
</div>
<div class="row">
	
	<!--<div class="col-sm">
		<div class="card mb-4">
			<div class="card-header">
				<i class="fas fa-chart-bar me-1"></i>
				First Post partum Heat Date
			</div>
			<div class="card-body">
			<div id="myChart" style="width:100%; max-width:600px; height:500px;"></div>	
			</div>
		</div>
	</div>-->
</div>



<script>
 
// //Line chart

// google.charts.load('current',{packages:['corechart']});
// google.charts.setOnLoadCallback(drawChart);

// function drawChart() {
// // Set Data
// var data = google.visualization.arrayToDataTable([
  // ['cow_id', 'first_post_partum_heat_date'],
		 
// ]);
// // Set Options
// var options = {
  // title: 'First Post Partum Heat Date After Calving',
  // hAxis: {title: 'cow_id'},
  // vAxis: {title: 'first_post_partum_heat_date'},
  // legend: 'none'
// };
// // Draw
// var chart = new google.visualization.LineChart(document.getElementById('myChart'));
// chart.draw(data, options);
// }

//Bar Chart
google.charts.load('current', {'packages':['corechart']});
google.charts.setOnLoadCallback(drawbarChart);

function drawbarChart() {
      var data = google.visualization.arrayToDataTable([
        ["month", "calfproduction", { role: "style" } ],
        <?php 
		
		
		$sql = "select MONTHNAME(calving_date) as month, count(calf_id) as calfproduction from calving group by month(calving_date) limit 5";
		$db = new database;
		$alldata = $db->selectall($sql);
		foreach($alldata as $data){
			$month = $data['month'];
			$calfproduction = $data['calfproduction'];
			?>
			['<?php echo $month ; ?>',<?php echo $calfproduction ; ?>,'blue' ],
		
		<?php
		}
	 ?>
		
      ]);

      var view = new google.visualization.DataView(data);
      view.setColumns([0, 1,
                       { calc: "stringify",
                         sourceColumn: 1,
                         type: "string",
                         role: "annotation" },
                       2]);

      var options = {
        title: "",
        width: "",
        height: "",
        bar: {groupWidth: "95%"},
        legend: { position: "none" },
		hAxis: {title: 'Calf-Production'},
		vAxis: {title: 'Month', minValue: 0}
      };
      var chart = new google.visualization.BarChart(document.getElementById("barchart_values"));
      chart.draw(view, options);
  }
</script>
                        
						
<?php include __DIR__."../includes/footer.php" ; ?>           