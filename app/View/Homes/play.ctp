<?php
//var_dump($id);
//var_dump($crt_object_id);
//var_dump($url);
//$url = "https://032.ameyoj.com:8443/ameyowebaccess/command?command=downloadVoiceLog&data=";
$param = '{"crtObjectId": "'.$crt_object_id.'", "targetFormat": "mp3"}';
$url .= urlencode($param);
?>


<html>
	<head>
		<!-- CSS -->
		<?php echo $this->Html->css('bootstrap'); ?>
		<?php echo $this->Html->css('bootstrap.min'); ?>
		<?php echo $this->Html->css('style'); ?>
		<?php echo $this->Html->css('bootstrap-datepicker'); ?>
		<?php echo $this->Html->css('jquery-ui-1.10.2.custom.min'); ?>
		<!--<link rel="stylesheet" type="text/css" href="/html/css/south-street/jquery-ui-1.10.2.custom.min.css" />-->
		<?php echo $this->Html->css('jquery.datetimepicker.min'); ?>
	</head>
	<body style="overflow-x:hidden">
	<?php 
		//echo $url;
		//echo $param;
	?>

		<audio id="<?php echo $id;?>" preload="auto" controls>
			<source src="<?php echo $url;?>" type="audio/mp3">
		</audio>
		
		<!--<div style="width:100%;margin-bottom:5px;margin-top:5px;" align="left" class="btn_margin">
			<button style="width:40px;cursor:pointer;" onclick="location.href='<?php echo $url;?>';" class="btn-info btn-xs" >DL</button>
		</div>-->
	</body>
</html>
