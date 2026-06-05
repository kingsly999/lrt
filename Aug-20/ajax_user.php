<?
error_reporting(1);
session_start();
require_once"Database/clsuser.php";
$obj=new user();
extract($_REQUEST);

if($action=='consignor_user'){

$user=$obj->searchuser($id);
while($val=mysql_fetch_assoc($user)){?>
<div>
<!--<b><span><?=$val['client_name']?></span></b><br/>-->
<span><?$cit=$val['client_city'];$res=mysql_query("SELECT * from city_details where id='$cit'");
$row = mysql_fetch_array($res);
echo $row['city'];?> - <?=$val['client_mobile']?></span><br/>
<span><?=$val['client_gst']?></span>
</div>

<? }}
if($action=='consignee_user'){

$user=$obj->searchuser($id);
while($val=mysql_fetch_assoc($user)){?>
<div>
<!--<b><span><?=$val['client_name']?></span></b><br/>-->
<span><?$cit=$val['client_city'];$res=mysql_query("SELECT * from city_details where id='$cit'");
$row = mysql_fetch_array($res);
echo $row['city'];?> - <?=$val['client_mobile']?></span><br/>
<span><?=$val['client_gst']?></span>
</div>
<? }}
if($action=='catsearch'){
    
        $row=mysql_query("SELECT * from client_details where id='$consignoruser'");
         $rs=mysql_fetch_assoc($row);
         $ca=$rs['category'];     
	    $res=mysql_query("SELECT * from category where category='$ca'");
			$json=array();
			while($re=mysql_fetch_assoc($res)){
			    
			$json[]=$re['id']."~~~".$re['goods_description'];
			
				}
    
    
    
    $row=mysql_query("SELECT * from client_details where id='$consigneeuser'");
    $rs=mysql_fetch_assoc($row);
    $ca=$rs['category'];
    $consigneecategory=$ca;
    $client_city=$rs['client_city'];
    
$res=mysql_query("SELECT * from category where category='$ca'");
	//$json=array();
	while($re=mysql_fetch_assoc($res)){
	$json[]=$re['id']."~~~".$re['goods_description'];
	
		}
		$categoryrates=explode(",",$rs['category_rate']);
		$flag=false;
		foreach($categoryrates as $categoryrate){
		    $splitrate=explode("~",$categoryrate);
		    if($splitrate[1]!=0){
		        $flag=true;
		        
		    }
		    
		}
	
	
	
	
		
		$consigneeflag=false;
		if($flag==false){
		    
		     $row=mysql_query("SELECT * from client_details where id='$consignoruser'");
             $rs=mysql_fetch_assoc($row);
             $ca=$rs['category'];
             $res=mysql_query("SELECT * from category where category='$ca'");
        	$json=array();
        	while($re=mysql_fetch_assoc($res)){
        	$json[]=$re['id']."~~~".$re['goods_description'];
        	
        	}
        	$categoryrates=explode(",",$rs['category_rate']);
		    
		   foreach($categoryrates as $categoryrate){
		    $splitrate=explode("~",$categoryrate);
		    if($splitrate[1]!=0){
		        $consigneeflag=true;
		        
		     }
		    
	    	}
		    //var_dump($categoryrates);
		}
	
	     
	 
	
	
		if($consigneeflag==false){
		   
		    if($consigneecategory=="SS Goods"){
		    $citydetails=mysql_query("SELECT ss_goods from city_details where id='$client_city'");
		    
		    }
			if($consigneecategory=="Hardware"){
		    $citydetails=mysql_query("SELECT hardware from city_details where id='$client_city'");
		    
		    
		    }
			if($consigneecategory=="MS Goods"){
		    $citydetails=mysql_query("SELECT ms_goods from city_details where id='$client_city'");
		    
		    
		    }
			if($consigneecategory=="Leather"){
		    $citydetails=mysql_query("SELECT leather from city_details where id='$client_city'");
		    
		   
		    }
			if($consigneecategory=="Sanitary Ware"){
		    $citydetails=mysql_query("SELECT sanitaryware from city_details where id='$client_city'");
		    
		    
		    }
			if($consigneecategory=="Plywood"){
		    $citydetails=mysql_query("SELECT plywoods from city_details where id='$client_city'");
		    
		    
		    }
			if($consigneecategory=="Plastic Goods"){
		    $citydetails=mysql_query("SELECT plastic_goods from city_details where id='$client_city'");
		    
		    
		    }
			if($consigneecategory=="Chemical"){
		    $citydetails=mysql_query("SELECT chemical from city_details where id='$client_city'");
		    
		    
		    }
			if($consigneecategory=="Auto Parts"){
		    $citydetails=mysql_query("SELECT auto_parts from city_details where id='$client_city'");
		    
		    
		    }
			if($consigneecategory=="Fancy Goods"){
		    $citydetails=mysql_query("SELECT fancy_goods from city_details where id='$client_city'");
		    
		    
		    }
			if($consigneecategory=="Stationary Goods"){
		    $citydetails=mysql_query("SELECT stationary_goods from city_details where id='$client_city'");
		    
		    }
			if($consigneecategory=="Kum Kum"){
		    $citydetails=mysql_query("SELECT kumkum from city_details where id='$client_city'");
		    
		    
		    
		    }
			if($consigneecategory=="Electrical Good"){
		    $citydetails=mysql_query("SELECT electric_goods from city_details where id='$client_city'");
		    
		    
		    }
			if($consigneecategory=="HLM Goods"){
		    $citydetails=mysql_query("SELECT hlm_goods from city_details where id='$client_city'");
		    
		    
		    }
			if($consigneecategory=="Aluminium"){
		    $citydetails=mysql_query("SELECT aluminium from city_details where id='$client_city'");
		    
		    
		    }
		    
		    
		    
			$citydetailsresult=mysql_fetch_assoc($citydetails);
			//var_dump($citydetailsresult);
		/*	$res=mysql_query("SELECT * from category where category='$consignoruser'");
		//	$json=array();
			while($re=mysql_fetch_assoc($res)){
			$json[]=$re['id']."~~~".$re['goods_description'];
			
				}*/
			$resothers=mysql_query("SELECT * from category where category='Others'");
		    	while($reothres=mysql_fetch_assoc($resothers)){
		    	    $json[]=$reothres['id']."~~~".$reothres['goods_description'];
		    	    
		    	}
		
		
			//$json['datarate']=$citydetailsresult['stationary_goods'];
		}
		
		
	
	
	echo json_encode($json);
}


if($action=='ratesearch'){
   
   
   
   
   
    $row=mysql_query("SELECT * from client_details where id='$id'");
    $rs=mysql_fetch_assoc($row);
   
     $ca=$rs['category'];
    $consigneecategory=$ca;
    $client_city=$rs['client_city'];
    
    	$categoryrates=explode(",",$rs['category_rate']);
		$flag=false;
		foreach($categoryrates as $categoryrate){
		    $splitrate=explode("~",$categoryrate);
		    if($splitrate[1]!=0){
		        $flag=true;
		        
		    }
		    
		}
		
		$consigneeflag=false;
		if($flag==false){
		    
		     $row=mysql_query("SELECT * from client_details where id='$consignoruser'");
             $rs=mysql_fetch_assoc($row);
             $ca=$rs['category'];
             $res=mysql_query("SELECT * from category where category='$ca'");
        	$json=array();
        	while($re=mysql_fetch_assoc($res)){
        	$json[]=$re['id']."~~~".$re['goods_description'];
        	
        	}
        	$categoryrates=explode(",",$rs['category_rate']);
		    
		   foreach($categoryrates as $categoryrate){
		    $splitrate=explode("~",$categoryrate);
		    if($splitrate[1]!=0){
		        $consigneeflag=true;
		        
		     }
		    
	    	}
		    //var_dump($categoryrates);
		}

		if($consigneeflag==false){
		   
		    if($consigneecategory=="SS Goods"){
		    $citydetails=mysql_query("SELECT ss_goods from city_details where id='$client_city'");
		    }
			if($consigneecategory=="Hardware"){
		    $citydetails=mysql_query("SELECT hardware from city_details where id='$client_city'");
		    }
			if($consigneecategory=="MS Goods"){
		    $citydetails=mysql_query("SELECT ms_goods from city_details where id='$client_city'");
		    }
			if($consigneecategory=="Leather"){
		    $citydetails=mysql_query("SELECT leather from city_details where id='$client_city'");
		    }
			if($consigneecategory=="Sanitary Ware"){
		    $citydetails=mysql_query("SELECT sanitaryware from city_details where id='$client_city'");
		    }
			if($consigneecategory=="Plywood"){
		    $citydetails=mysql_query("SELECT plywoods from city_details where id='$client_city'");
		    }
			if($consigneecategory=="Plastic Goods"){
		    $citydetails=mysql_query("SELECT plastic_goods from city_details where id='$client_city'");
		    }
			if($consigneecategory=="Chemical"){
		    $citydetails=mysql_query("SELECT chemical from city_details where id='$client_city'");
		    }
			if($consigneecategory=="Auto Parts"){
		    $citydetails=mysql_query("SELECT auto_parts from city_details where id='$client_city'");
		    }
			if($consigneecategory=="Fancy Goods"){
		    $citydetails=mysql_query("SELECT fancy_goods from city_details where id='$client_city'");
		    }
			if($consigneecategory=="Stationary Goods"){
		    $citydetails=mysql_query("SELECT stationary_goods from city_details where id='$client_city'");
		    
		    }
			if($consigneecategory=="Kum Kum"){
		    $citydetails=mysql_query("SELECT kumkum from city_details where id='$client_city'");
		    }
			if($consigneecategory=="Electrical Good"){
		    $citydetails=mysql_query("SELECT electric_goods from city_details where id='$client_city'");
		    }
			if($consigneecategory=="HLM Goods"){
		    $citydetails=mysql_query("SELECT hlm_goods from city_details where id='$client_city'");
		    
		    }
			if($consigneecategory=="Aluminium"){
		    $citydetails=mysql_query("SELECT aluminium from city_details where id='$client_city'");
		    }
		    
			$citydetailsresult=mysql_fetch_assoc($citydetails);
			
			$res=mysql_query("SELECT * from category where category='$consigneecategory'");
		    
		    
			$citydetailarray=explode(",",$citydetailsresult['stationary_goods']);
			
		//	$jsonnew=array();
		$jsonnew='';
			$k=0;
			$len=sizeof($citydetailarray);
			while($re=mysql_fetch_assoc($res)){
			    
			    $jsonnew.= $re['id']."~".$citydetailarray[$k];
			    if($k<($len-1)){
			         $jsonnew.=",";
			    }
			    $k++;
			}
			
		
			//$jsonnew=$citydetailsresult['stationary_goods'];
		}
        
         $rowconsignor=mysql_query("SELECT * from client_details where id='$consignoruser'");
         $rsnor=mysql_fetch_assoc($rowconsignor);
         $category_rate=$rsnor['category_rate'];
        
        
        
        $categorycolumn=mysql_query("SELECT * from category where category='Others'");
        $category_rate.=$rs['category_rate'];
		
		
		
		$citydetailsothers=mysql_query("SELECT others from city_details where id='$client_city'");
    	$citydetailsothersresult=mysql_fetch_assoc($citydetailsothers);
        $othersrate=explode(",",$citydetailsothersresult['others']);
		
		$j=0;
         while($categoryresult=mysql_fetch_assoc($categorycolumn)){
             $category_rate.=", ".$categoryresult['id']."~".$othersrate[$j];
             $j++;
         }
		
       

    
    if($rs['category_rate']==''){
        echo json_encode($jsonnew);
    }else{
        // echo json_encode($rs['category_rate']);
        echo json_encode($category_rate);
        
    }
    
  
	//echo json_encode($rs['category_rate']);
}




?>