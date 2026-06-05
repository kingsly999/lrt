 $( function() {
	 var date=new Date();
	 var dd = (date.getDate() < 10 ? '0' : '') + date.getDate();
	 var MM = ((date.getMonth() + 1) < 10 ? '0' : '') + (date.getMonth() + 1);
     var yyyy = date.getFullYear();
	 var today=dd+'/'+MM+'/'+yyyy;
	 $('.date').val(today);
	 
    $( ".date" ).datepicker({
		maxDate:date,
		defaultDate:date
	});
	
	$("#stockAssign").change(function(){
		var id=$(this).val();
		var action="getstockdetailsAssign";
		$.ajax({
        type:'post',
        url:'ajax_data.php',
        data:{
          id:id,
		  action:action
        },
        success:function(response) {
		var datas=eval(response);
		var data=datas.split('~~~');
		$('#consignorAssign').html(data[0]);
		$('#consigneeAssign').html(data[1]);
		$('#amountAssign').html(data[2]);
		$('#weightAssign').html(data[3]);
		$('#stockdetailAssign').css('display','block');
        }
      });
	});
	$("#lorryStatus").change(function(){
		var id=$(this).val();
		var action="getlorrystatus";
		$.ajax({
        type:'post',
        url:'ajax_data.php',
        data:{
          id:id,
		  action:action
        },
        success:function(response) {
		$('#lorrystockdata').html(response);
        }
      });
	});
	
	

	});
	
	function account(){
		var fromdate=$(".from-date").val();
		var todate=$(".to-date").val();
		var consignor=$("#consignor-user").val();

			var city=$("#city").val();
		var action="account";
		$.ajax({
					type:'post',
					url:'ajax_data.php',
					data:{city:city,fromdate:fromdate,todate:todate,consignor:consignor,action:action},
					success:function(response){
						$("#account_table").html(response);
					}
		});
	}
	
	
	
	function account2(){
		var fromdate=$(".from-date").val();
		var todate=$(".to-date").val();
		
		var consignee=$("#consignee-user").val();
			var city=$("#city").val();
		var action="account2";
		$.ajax({
					type:'post',
					url:'ajax_data.php',
					data:{city:city,fromdate:fromdate,todate:todate,consignee:consignee,action:action},
					success:function(response){
						$("#account_table").html(response);
					}
		});
	}	
	
	