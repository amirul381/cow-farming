
//usershelper
$(document).ready(function(){
	
	
	$('.search').on("keyup", function(){
		
		var valu = $(this).val();
		//alert(valu);
		
		$.ajax({
			type: "POST",
			
			url:"http://crdc-rda.org/cow/usershelper.php",
			
			data:{ "username": valu},
			
			success:function(d){
				
				$('.tablebody').empty(d);	
				$('.tablebody').html(d);
			}
			
		});
		
		
	});
	
});




 $(document).ready(function(){
	
	$('.cowId').on("change", function(){
		
		var valu = $(this).val();
		//alert(valu);
		
		$.ajax({
			type: "POST",
			
			url:"https://crdc-rda.org/cow/ajaxresponsehelper.php",
			
			data:{"cowId": valu, 'helpertype' : 'farmerName'  },
			
			success:function(data){
				
				//console.log(data);
				var records =JSON.parse(data);
				console.log(records);
				document.querySelector("input[name='farmer_name']").value = records.first_name+' '+records.surname;
				document.querySelector("input[name='tagno']").value = records.tagno;
			}
			
		});
		
	});
	
});
 
  
 $(document).ready(function(){
	
	$('.farmId').on("change", function(){
		
		var valu = $(this).val();
		alert(valu);
		
		$.ajax({
			type: "POST",
			
			url:"https://crdc-rda.org/cow/ajaxresponsehelper.php",
			
			data:{"farmId": valu, 'helpertype' : 'firstLastName'  },
			
			success:function(data){
				
				//console.log(data);
				var records =JSON.parse(data);
				console.log(records);
				document.querySelector("input[name='farmer_name']").value = records.first_name+' '+records.surname;
				
			}
			
		});
		
	});
	
});






	


	
	






