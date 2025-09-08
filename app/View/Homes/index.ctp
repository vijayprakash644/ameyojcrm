<?php echo $this->Html->css('cdn.datatables.netbuttons_1.3.1_cssbuttons.bootstrap.min'); ?>
<?php echo $this->Html->css('cdn.datatables.net_1.10.16_cssdataTables.bootstrap.min'); ?>
<?php //echo $this->Html->css('maxcdn.bootstrapcdn.combootstrap_3.3.7_cssbootstrap.min'); ?>

<?php echo $this->Html->script('cdn.datatables.net_1.10.16_jsjquery.dataTables.min'); ?>
<?php echo $this->Html->script('cdn.datatables.net_1.10.16_jsdataTables.bootstrap.min'); ?>
<?php echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsdataTables.buttons.min'); ?>
<?php echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsbuttons.bootstrap.min'); ?>
<?php //echo $this->Html->script('cdnjs.cloudflare.com_ajax_libs_jszip_3.1.3_jszip.min'); ?>
<?php //echo $this->Html->script('cdn.rawgit.combpampuch_pdfmake_0.1.27_build_pdfmake.min'); ?>
<?php //echo $this->Html->script('cdn.rawgit.combpampuch_pdfmake_0.1.27_build_vfs_fonts'); ?>
<?php echo $this->Html->script('cdn.datatables.netbuttons_1.4.1_jsbuttons.html5.min'); ?>
<?php echo $this->Html->script('cdn.datatables.netbuttons_1.4.1_jsbuttons.print.min.js'); ?>
<?php //echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsbuttons.colVis.min'); ?>
<?php echo $this->Html->script('cdn.datatables.net_plug-ins_1.10.16_sorting_currency'); ?>

<style>
	a:link { color: #0000ff; }
	a:visited { color: #000080; }
	a:hover { color: #ff0000; }
	a:active { color: #ff8000; }
</style>

<script>
	//$(document).ready(function() {
	//});
	function openPhoneList(){
		//var param = GetQueryString();
		window.open('./homes/phoneList/','','width=500,height=700');
	}
	function openPlayWindow(id,crtobjectid){
		//var param = GetQueryString();
		window.open('./homes/play/'+id+'/'+crtobjectid,'','width=310,height=80');
	}
</script>

<div class="bs-docs-section clearfix">

<?php
//var_dump($response);
//print_r($response);

/*
if ($warning <> '0'){
		echo '<div class="alert alert-warning margin" role="alert">';
		echo "<strong>Warning!</strong> ".$warning."件の再コールの時間が近づいています。";
		echo '</div>';
}*/
?>
	<div class="panel panel-primary filterable">
		<div class="panel-heading">
			<h3 class="panel-title">AmeyoJ ダッシュボード</h3>
		</div>
		<!--<input type="button" class="in_btn" value="ウォールボード" onclick="open_dashboard_in()"/>
		<input type="button" class="in_btn" value="リード情報" onclick="open_dashboard_out()"/>
		<input type="button" class="fetch_btn" value="私のコール集計" onclick="open_mypage()"/>-->
		<?
		if (!empty($campaign_id)){?>
			<!--<form id="form" name="form" method="post">-->
			<?php echo $this->Form->create('Home', array('controller' => 'homes','action' => 'manualDialAPI')); ?>
				<table class="table">
					<tr>
						<td width="20%"><?php echo $this->Form->input('cid', array('label'=>false, 'div'=>false, 'type' => 'select', 'class'=>'form-control if100', 'options' => $cidOpt, 'empty'=>'--- 通知番号 ---' )); ?></td>
						<td width="20%"><?php echo $this->Form->input('tel', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control if100','placeholder'=> '発信先TEL')); ?></td>
						<td width="6%"><button style="height:34px;width:80px;cursor:pointer;" type="button" id="phonelist" onClick="openPhoneList()" class="btn-success btn-xs">電話帳</button></td>
						<td><!--<button style="height:34px;width:80px;cursor:pointer;" type="button" id="dial" onClick="manual_dial()" class="btn-info btn-xs">発信</button>-->
						<?php echo $this->Form->submit('発信', array('div'=>false, 'name' => 'dial', 'type'=>'submit', 'style'=>'height:34px;width:80px;cursor:pointer;', 'class'=>'btn-info btn-xs')); ?></td>
					</tr>
				</table>
			</form>
		<? } ?>
		<div style="background-color:midnightblue;color:#fff" class="panel-heading">コール履歴一覧（直近<?php echo $limit;?>件まで表示）</div>

		<table id="ch" class="table table-hover display" style="font-size:12px">
			<thead>
				<tr height="35" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">
					<td width="3%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">No.</td>
					<td width="5%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">campaign_id</td>
					<td width="5%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">call_id</td>
					<td width="9%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">キャンペーン</td>
					<td width="5%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">キューID</td>
					<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">種別</td>
					<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">キュー名</td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">電話番号</td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">発信元</td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">発信先</td>
					<td width="5%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">lead_id</td>
					<td width="5%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">lead_name</td>
					<td width="8%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">システム結果</td>
					<td width="16%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">コール結果</td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">転送先</td>
					<td width="5%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">ユーザID</td>
					<td width="9%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">ユーザ名</td>
					<td width="9%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">開始日時</td>
					<td width="11%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">終了日時</td>
					<td width="5%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">呼出時間</td>
					<td width="5%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">IVR時間</td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">通話時間</td>
					<td width="5%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">保留時間</td>
					<td width="5%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">待機時間</td>
					<td width="5%" style="vertical-align:middle;color:#ffffff;display:none" bgcolor="#46b8da">後処理時間</td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">通録</td>
				</tr>
			</thead>
			<tbody>
			<?php if (!empty($response)){?>
			<?php foreach ($response as $row): ?>
				<!--<tr onDblClick="location.href='<?php echo $this->webroot; ?>customers/jump/<?php echo $row['phone']; ?> '" >-->
				<tr>
					<td style="vertical-align:middle;"><?php echo h($row['row_number']); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h($row['campaign_id']); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h($row['call_id']); ?></td>
					<td style="vertical-align:middle;"><?php echo h($row['campaign_name']); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h($row['agent_queue_id']); ?></td>
					<td style="vertical-align:middle;"><?php echo h($row['call_type']); ?></td>
					<td style="vertical-align:middle;"><?php echo h($row['agent_queue_name']); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h($row['phone']); ?></td>
					<td style="vertical-align:middle;"><a href="customers/jump/<?php echo $row['phone']; ?>"><?php echo h($row['srcphone']); ?></a></td>
					<td style="vertical-align:middle;"><?php echo h($row['dstphone']); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h($row['lead_id']); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h($row['lead_name']); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h($row['system_disposition']); ?></td>
					<td style="vertical-align:middle;"><?php echo h($row['disposition_code']); ?></td>
					<td style="vertical-align:middle;"><?php echo h($row['transfer_to']); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h($row['user_id']); ?></td>
					<td style="vertical-align:middle;"><?php echo h($row['user_name']); ?></td>
					<td style="vertical-align:middle;"><?php echo h(substr($row['call_originate_time'],0,16)); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h(substr($row['call_end_time'],0,16)); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h($row['ringing_time']); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h($row['ivr_time']); ?></td>
					<td style="vertical-align:middle;"><?php echo h($row['talk_time']); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h($row['hold_time']); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h($row['wait_time']); ?></td>
					<td style="vertical-align:middle;display:none"><?php echo h($row['wrap_time']); ?></td>
					<!--<td style="vertical-align:middle;"><?php //echo h(substr($row['recording_file_url'],0,10)); ?></td>-->
					<?php
					$param = '{"crtObjectId": "'.$row['crt_object_id'].'", "targetFormat": "mp3"}';
					$voicelog = $url.urlencode($param);
					?>
					<td style="vertical-align:middle;">
					<?php
					$campaign_id = $row['campaign_id'];
					$talk_time = $row['talk_time'];
					$voicelog_view = "";
					//echo file_get_contents($voicelog);

					//if ($campaign_id == "14"){?>
						<img title="再生" src="<?php echo IMAGES_URL;?>play.png" onclick="openPlayWindow('<?php echo $row['call_id'];?>','<?php echo $row['crt_object_id'];?>');">
						<!--<img title="ダウンロード" src="<?php echo IMAGES_URL;?>download.png" onclick="location.href='<?php echo $voicelog;?>';">-->
						<?php
					//}elseif (!empty($talk_time)){?>
						<!--<img title="再生" src="<?php echo IMAGES_URL;?>play.png" onclick="openPlayWindow('<?php echo $row['call_id'];?>','<?php echo $row['crt_object_id'];?>');">
						<img title="ダウンロード" src="<?php echo IMAGES_URL;?>download.png" onclick="location.href='<?php echo $voicelog;?>';">-->
						<?php
					//}
					?>
					</td>
				</tr>
				<?php //echo $this->Form->end();?>
			<?php endforeach; ?>
			<?php }?>
			</tbody>
		</table>
		<!--
		<br><br>
		<br><?php //var_dump($callbacks);?>
		<div style="background-color:midnightblue;color:#fff" class="panel-heading">再コール予約一覧</div>
		<table id="cb" class="table table-hover display" style="font-size:12px">
			<thead>
				<tr height="35" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">
					<td width="5%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">ID</td>
					<td width="11%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">再コール日時</td>
					<td width="8%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">顧客ID</td>
					<td width="11%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">電話番号</td>
					<td width="8%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">ステータス</td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">伝達事項</td>
					<td width="8%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">更新日</td>
					<td width="8%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">更新者</td>
					<td width="8%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">登録日</td>
					<td width="8%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da">登録者</td>
					<td width="6%" style="vertical-align:middle;color:#ffffff;" bgcolor="#46b8da" class="actions"><?php echo __('操作'); ?></td>
				</tr>
			</thead>
			<tbody>
			<?php //$callback_notice_time = "-".$callback_notice_time." minute"; ?>

			<?php //foreach ($callbacks as $row): ?>
			<?php
				/*$class = "";
				$now = date("Y-m-d H:i:s");
				$callback_datetime = $row['Callback']['callback_datetime'];
				$notice_datetime = date('Y-m-d H:i:s', strtotime($callback_datetime.$callback_notice_time));
				*/
				/*echo "callback".$callback_datetime;
				echo "<br>";
				echo "notice".$notice_datetime;
				echo "<br>";*/
				/*
				if ($row['Callback']['updated_user_id'] == $userid ){
					if (strtotime($now) > strtotime($callback_datetime)){
						//echo "期限切れ";
						$class = "class=\"tomato\"";
					  }else if (strtotime($now) > strtotime($notice_datetime)){
						//echo "警告";
						$class = "class=\"yellow\"";
					  }else{
						//echo "まだ先";
					  }
					  if ($row['Callback']['is_done'] <> "0") {
						  $class = "class=\"silver\"";
					  }
				}*/
				
			?>
				<tr>
					<td <?php //echo $class;?> style="vertical-align:middle;"><?php //echo h($row['Callback']['id']); ?></td>
					<td <?php //echo $class;?> style="vertical-align:middle;"><?php //echo h(substr($row['Callback']['callback_datetime'],0,16)); ?></td>
					<td <?php //echo $class;?> style="vertical-align:middle;"><?php //echo h($row['Callback']['customer_id']); ?></td>
					<td <?php //echo $class;?> style="vertical-align:middle;"><?php //echo h($row['Callback']['phone']); ?></td>
					<td <?php //echo $class;?> style="vertical-align:middle;"><?php //if(!empty($callbackStatusOpt[$row['Callback']['is_done']]) ) echo h($callbackStatusOpt[$row['Callback']['is_done']]); ?></td>
					<td <?php //echo $class;?> style="vertical-align:middle;"><?php //echo h($row['Callback']['remark']); ?></td>
					<td <?php //echo $class;?> style="vertical-align:middle;"><?php //echo h(substr($row['Callback']['updated'],0,10)); ?></td>
					<td <?php //echo $class;?> style="vertical-align:middle;"><?php //if(!empty($opeOpt[$row['Callback']['updated_user_id']]) ) echo h($opeOpt[$row['Callback']['updated_user_id']]); ?>
					<td <?php //echo $class;?> style="vertical-align:middle;"><?php //echo h(substr($row['Callback']['created'],0,10)); ?></td>
					<td <?php //echo $class;?> style="vertical-align:middle;"><?php //if(!empty($opeOpt[$row['Callback']['created_user_id']]) ) echo h($opeOpt[$row['Callback']['created_user_id']]); ?>
					<td style="vertical-align:middle;color:#000000;" bgcolor="#20b2aa" class="actions">
						<?php //echo $this->Html->link(__('編集'), array('controller'=>'contacts', 'action' => 'callback_edit', $row['Callback']['id'])); ?>
						<?php //echo $this->Form->postLink(__('削除'), array('controller'=>'contacts','action' => 'callback_delete', $row['Callback']['id']), null, __('本当に削除してもよろしいですか?  ID:%s', $row['Callback']['id'])); ?>
					</td>
				</tr>
				<?php //endforeach; ?>
				<?php //echo $callback_notice_time;?>
				<?php //echo $this->Form->end();?>
			</tbody>
		</table>
		<br><br>
	</div>
</div>
-->
<!--
<script>
	function open_mypage(){
		var param = GetQueryString();
		var url = "getMycall.php?campaignId=" + param['campaignId'] + "&userId=" + param['userId'];
		window.open(url,'','width=550,height=600');
	}
	function open_dashboard_in(){
		var param = GetQueryString();
		var url = "./mini-wallboard/dashboard_in.php?campaignId=" + param['campaignId'];
		window.open(url,'','width=110,height=750');
	}
	function open_dashboard_out(){
		var param = GetQueryString();
		var url = "./mini-wallboard/dashboard_out.php?campaignId=" + param['campaignId'];
		window.open(url,'','width=900,height=260');
	}
	
</script>
-->
<br><br>
<!--
<br><br>
<?php echo "campaign:".$this->Session->read('campaign');?><br>
<?php echo "sessionId:".$this->Session->read('sessionId');?><br>
<?php echo "queueName:".$this->Session->read('queueName');?><br>
<?php echo "phone:".$this->Session->read('phone');?><br>
<?php echo "dstphone:".$this->Session->read('dstPhone');?><br>
<?php echo "customerId:".$this->Session->read('customerId');?><br>
-->

<script>
	var dt = new Date();
	var year = dt.getFullYear();//年
	var month = dt.getMonth()+1;//月　1月が0、12月が11。そのため+1をする。
	var date = dt.getDate();//日
	var hours = dt.getHours();//時
	var minutes = dt.getMinutes();//分
	var current_time = ""+year+month+date+hours+minutes;

	$(document).ready(function() {
		var dt = $('#ch').DataTable( {
				autoWidth: false,
				pageLength: 20,
				lengthChange: false,
				language: 
					{
						url: "//cdn.datatables.net/plug-ins/3cfcc339e89/i18n/Japanese.json"
					},
				//dom : "<'header_area'<'#header_left'B>f>t<'footer_area'<'#footer_left'i>p>",
				//dom : "<lBf<t>ip>",
				dom: '<"pull-left"f><"pull-right"Bl>ti<"pull-left"p>',
				order: [[0, "asc" ]], 
				columnDefs: [
					{ type: 'currency', targets: [0] }, // targetsにはCurrencyでソートしたい列のインデックスを渡します
				],
				buttons: [
					{
						extend: 'excelHtml5',
						text: 'Excel DL',
						className: 'green',
						title: 'コール履歴'+'_'+current_time ,
						exportOptions: {
							//columns: ':visible',
							columns:[0,3,5,6,8,9,13,14,16,17,21]
							/*format: {
								//電話番号の0落ち対策
								body: function (data, row, column, node) {
									return (column == 5 || column == 6) ? '\"'+data+'\"' : data;
								}
							}*/
						}
					},
					//{ extend: 'colvis', text: 'カラム選択', className: 'darkslategray'}
				]
			} )

		//dt.buttons().container()
		//.appendTo( '#dt_wrapper .col-md-6:eq(0)' );
		$('.dataTables_filter').addClass('pull-left');

	});
/*
	$(document).ready(function() {
		var dt = $('#cb').DataTable( {
				autoWidth: false,
				pageLength: 20,
				lengthChange: false,
				language: 
					{
						url: "//cdn.datatables.net/plug-ins/3cfcc339e89/i18n/Japanese.json"
					},
				//dom : "<'header_area'<'#header_left'B>f>t<'footer_area'<'#footer_left'i>p>",
				//dom : "<lBf<t>ip>",
				dom: '<"pull-left"f><"pull-right"Bl>ti<"pull-left"p>',
				order: [[1, "asc" ]], //「再コール日時」の昇順
				columnDefs: [
					{ type: 'currency', targets: [0] }, // targetsにはCurrencyでソートしたい列のインデックスを渡します
					{ type: 'currency', targets: [2] },
				],
				buttons: [
					{
						extend: 'excelHtml5',
						text: 'Excel DL',
						className: 'green',
						title: '再コール'+'_'+current_time ,
						exportOptions: {
							//columns: ':visible',
							columns:[0,1,2,3,4,5,6,7,8,9]
							/*format: {
								//電話番号の0落ち対策
								body: function (data, row, column, node) {
									return (column == 5 || column == 6) ? '\"'+data+'\"' : data;
								}
							}*/
//						}
//					},
					//{ extend: 'colvis', text: 'カラム選択', className: 'darkslategray'}
//				]
//			} )

		//dt.buttons().container()
		//.appendTo( '#dt_wrapper .col-md-6:eq(0)' );
//		$('.dataTables_filter').addClass('pull-left');
//	});
</script>
