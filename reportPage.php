<?php 
include "includes/header.php" ; 

spl_autoload_register(function($class_name){
	
	include "classes/".$class_name.".php";
});
?> 
 <!--mycode-->	

<hr>
<div style="border:1px solid black;padding:10px; margin:10px">
<p style="background-color:grey; color:white; ">Id Wise Cow details</p>	
<form action="cowstatusR.php" method="POST" target="name" onsubmit="window.open('cowstatusR.php','name','width=600,height=700, left=400')">
	<div class="row">
		<div class="col-sm-3">
			<div class="form-group">
			<label>Cow Tag no.</label>
			<input type="text" name="tagno" class="form-control" required>
		  </div>
		</div>
		
		<div class="col-sm-2">
			<div class="form-group">
			<label></label>
			<input type="submit" name="cowstatus" value="Cow Status" class="form-control">
		  </div>
		</div>

	</div> 
</form>	
</div>
<div style="border:1px solid black;padding:10px; margin:10px">
<p style="background-color:grey; color:white; ">Farmer wise all cows and milk production</p>

<form action="allcowsmilkR.php" method="POST" target="name" onsubmit="window.open('allcowsmilkR.php','name','width=600,height=700, left=400')">
	<div class="row">
		<div class="col-sm-3">
			<div class="form-group">
			<label>Farmer's Name</label>
			<select class="form-control" name="farmer_name">
				<option selected></option>
				<?php 
				$db = new database; 
				$sql="select distinct farmer_name from cow";
				$alldata = $db->selectall($sql);
				?>
				<?php foreach($alldata as $values){ ?>
				<option value="<?php echo $values['farmer_name'] ;?>"><?php echo $values['farmer_name'] ; ?></option>
				<?php } ?>
			</select> 
		  </div>
		</div>
		
		<div class="col-sm-2">
			<div class="form-group">
			<label></label>
			<input type="submit" name="allcowsmilk" class="form-control">
		  </div>
		</div>

	</div>
</form>	
</div>

<div style="border:1px solid black;padding:10px; margin:10px">
<p style="background-color:grey; color:white; ">Monthly || Yearly Calf Production</p>

<form action="calfproductionR.php" method="POST" target="name" onsubmit="window.open('calfproductionR.php','name','width=600,height=700, left=400')">
	<div class="row">
		<div class="col-sm-3">
			<div class="form-group">
			<label>From date</label>
			<input class="form-control" type="date" name="fromdate">
			
		  </div>
		</div>
		<div class="col-sm-3">
			<div class="form-group">
			<label>To date</label>
			<input class="form-control" type="date" name="todate">
		</div>
		</div>
		<div class="col-sm-3">
		 <div class="form-group">
			<label></label>
			<input type="submit" name="calfproduction"  class="form-control">
		  </div>
		</div>
	</div>
</form>	
</div>
 <div style="border:1px solid black;padding:10px; margin:10px">
<p style="background-color:grey; color:white; ">Monthly || Yearly Breeding Information</p>

<form action="breedinginfoR.php" method="POST" target="name" onsubmit="window.open('breedinginfoR.php','name','width=600,height=700, left=400')">
	<div class="row">
		<div class="col-sm-3">
			<div class="form-group">
			<label>From date</label>
			<input class="form-control" type="date" name="fromdate">
			
		  </div>
		</div>
		<div class="col-sm-3">
			<div class="form-group"> 
			<label>To date</label>
			<input class="form-control" type="date" name="todate">
		</div>
		</div>
		
		<div class="col-sm-3">
		 <div class="form-group">
			<label></label>
			<input type="submit" name="breedinginfo"  class="form-control">
		  </div>
		</div>

	</div>
</form>	
</div>
  
  
<!--endofmycode-->	
 
 

<?php include "includes/footer.php" ; ?> 
                        

                        

                        
                  
				  
				  
				  
				  

                   

                   
