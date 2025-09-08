
<?php echo $this->Html->css('cdn.datatables.netbuttons_1.3.1_cssbuttons.bootstrap.min'); ?>
<?php echo $this->Html->css('cdn.datatables.net_1.10.16_cssdataTables.bootstrap.min'); ?>
<?php //echo $this->Html->css('maxcdn.bootstrapcdn.combootstrap_3.3.7_cssbootstrap.min'); ?>

<?php echo $this->Html->script('cdn.datatables.net_1.10.16_jsjquery.dataTables.min'); ?>
<?php echo $this->Html->script('cdn.datatables.net_1.10.16_jsdataTables.bootstrap.min'); ?>
<?php echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsdataTables.buttons.min'); ?>
<?php echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsbuttons.bootstrap.min'); ?>
<?php echo $this->Html->script('cdnjs.cloudflare.com_ajax_libs_jszip_3.1.3_jszip.min'); ?>
<?php //echo $this->Html->script('cdn.rawgit.combpampuch_pdfmake_0.1.27_build_pdfmake.min'); ?>
<?php //echo $this->Html->script('cdn.rawgit.combpampuch_pdfmake_0.1.27_build_vfs_fonts'); ?>
<?php echo $this->Html->script('cdn.datatables.netbuttons_1.4.1_jsbuttons.html5.min'); ?>
<?php //echo $this->Html->script('cdn.datatables.netbuttons_1.4.1_jsbuttons.print.min.js'); ?>
<?php echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsbuttons.colVis.min'); ?>
<?php echo $this->Html->script('cdn.datatables.net_plug-ins_1.10.16_sorting_currency'); ?>

<script>
	$(function() {
		/*$.datetimepicker.setLocale('ja');
		$( ".datetimepicker" ).datetimepicker({
			defaultTime: '00:00',
			step: 30
		});*/
		var dateFormat = 'yy-mm-dd';
		$( ".datepicker" ).datepicker({
			changeMonth: true,
			changeYear: true,
			yearRange: "-100:+0",
			dateFormat: dateFormat,
		});
	});
</script>

<div class="panel panel-primary">
	<div class="panel-heading">
		<h3 class="panel-title">顧客情報検索条件</h3>
	</div>

	<?php echo $this->Form->create('Customer'); ?>
	<table class="table   ">
		<tbody>
			<tr>
				<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">電話番号</td>
				<td width="20%"><?php echo $this->Form->input('s_tel_only_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_tel_only_cu'))); ?></td>
				<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">氏名</td>
				<td width="25%"><?php echo $this->Form->input('s_name_kj_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_name_kj_cu'))); ?></td>
				<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">カナ</td>
				<td width="25%"><?php echo $this->Form->input('s_name_kn_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_name_kn_cu'))); ?></td>
			<tr>
				<!--<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">性別</td>-->
				<!--<td><?php echo $this->Form->input('s_sex_cu', array('label'=>false, 'div'=>false, 'type' => 'select', 'class'=>'form-control', 'options' => $sexOpt, 'empty'=>'-----', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_sex_cu'))); ?></td>-->
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">住所</td>
				<td><?php echo $this->Form->input('s_addr_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_addr_cu'))); ?></td>
				<!--<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">生年月日</td>
				<td><?php echo $this->Form->input('s_birth_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control datepicker', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_birth_cu'))); ?></td>-->
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">No.</td>
				<td><?php echo $this->Form->input('s_no_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_no_cu'))); ?></td>		
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">顧客ID</td>
				<td><?php echo $this->Form->input('s_id_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_id_cu'))); ?></td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">登録日（From）</td>
				<td><?php echo $this->Form->input('s_date_from_create_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control datepicker', 'size'=>'10', 'value'=> $this->Session->read('s_date_from_create_cu'))); ?></td>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">登録日（To）</td>
				<td><?php echo $this->Form->input('s_date_to_create_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control datepicker', 'size'=>'10', 'value'=> $this->Session->read('s_date_to_create_cu'))); ?></td>
				<td></td><td></td>
			</tr>
		</tbody>
	</table>
	<div style="width:95%;margin-bottom:5px;margin-top:5px;" align="center" class="btn_margin">
		<?php echo $this->Form->submit('検　索', array('div'=>false, 'name' => 'searching', 'type'=>'submit', 'class'=>'btn-success btn-xs', 'style'=>'width:150px;height:30px;cursor:pointer')); ?>
		<?php echo $this->Form->submit('クリア', array('div'=>false, 'name' => 'clear', 'type'=>'submit', 'class'=>'btn-success btn-xs', 'style'=>'width:150px;height:30px;cursor:pointer')); ?>
		<?php echo $this->Form->submit('新規登録', array('div'=>false, 'name' => 'add', 'type'=>'submit', 'class'=>'btn-info btn-xs', 'style'=>'width:150px;height:30px;cursor:pointer')); ?>
		<?php
		/*if($_SESSION['Auth']['User']['auth'] == 9 ){ 
			echo $this->Form->submit('CSV出力', array('div'=>false, 'name' => 'download', 'type'=>'submit', 'class'=>'btn-success btn-xs', 'style'=>'width:150px;height:30px;cursor:pointer'));
		}*/
		?>
	</div>
	<?php echo $this->Form->end(); ?>
</div>

<div class="panel panel-primary">
	<div class="panel-heading">
		<h3 class="panel-title">検索結果一覧</h3><!--<span style="float:right;margin-top:-20px"><?php echo $this->Paginator->counter(array('format' => __('{:page}/{:pages}ページ  {:start}件目から{:end}件目 検索結果{:count}件'))); ?></span>-->
	</div>
	<table id="dt" style="font-size:12px" class="table table-striped table-hover ">
		<thead>
			<tr height="35" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">
				<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">No.</td>
				<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">顧客ID</td>
				<td width="9%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">電話番号</td>
				<!--<td width="9%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">携帯番号</td>-->
				<td width="10%"style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">氏名</td>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">カナ</td>
				<!--<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">性別</td>-->
				<td width="30%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">住所</td>
				<td width="11%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">登録日</td>
				<!--Excel出力フィールド-->
				<td style="display:none;">No.</td>
				<td style="display:none;">顧客ID</td>
				<td style="display:none;">氏名</td>
				<td style="display:none;">カナ</td>
				<!--<td style="display:none;">生年月日</td>-->
				<!--<td style="display:none;">性別</td>-->
				<!--<td style="display:none;">携帯番号</td>-->
				<td style="display:none;">電話番号</td>
				<td style="display:none;">郵便番号</td>
				<td style="display:none;">住所1</td>
				<td style="display:none;">住所2</td>
				<td style="display:none;">住所3</td>
				<td style="display:none;">登録者</td>
				<td style="display:none;">登録日時</td>
				<td style="display:none;">更新者</td>
				<td style="display:none;">更新日時</td>
				<td style="display:none;">削除者</td>
				<td style="display:none;">削除日時</td>
			</tr>
		</thead>
		<tbody>
		<?php foreach ($customers as $customer): ?>
			<tr onDblClick="location.href='<?php echo $this->webroot; ?>contacts/add/<?php echo $customer['Customer']['id']; ?> '" >
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['disp_no']); ?></td>
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['id']); ?></td>
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['tel_only']); ?></td>
				<!--<td style="vertical-align:middle;"><?php echo h($customer['Customer']['phone_only']); ?></td>-->
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['name_kj']); ?></td>
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['name_kn']); ?></td>
				<!--<td style="vertical-align:middle;"><?php if(!empty($sexOpt[$customer['Customer']['sex']]) ) echo h($sexOpt[$customer['Customer']['sex']]); ?>-->
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['addr1']); ?></td>
				<td style="vertical-align:middle;"><?php echo h(substr($customer['Customer']['created'],0,16)); ?></td>
				<!--Excel出力フィールド-->
				<td style="display:none;"><?php echo h($customer['Customer']['disp_no']); ?></td>
				<td style="display:none;"><?php echo h($customer['Customer']['id']); ?></td>
				<td style="display:none;"><?php echo h($customer['Customer']['name_kj']); ?></td>
				<td style="display:none;"><?php echo h($customer['Customer']['name_kn']); ?></td>
				<!--<td style="display:none;"><?php echo h($customer['Customer']['birth']); ?></td>-->
				<!--<td style="display:none;"><?php if(!empty($sexOpt[$customer['Customer']['sex']]) ) echo h($sexOpt[$customer['Customer']['sex']]); ?></td>-->
				<!--<td style="display:none;"><?php echo h($customer['Customer']['phone']); ?></td>-->
				<td style="display:none;"><?php echo h($customer['Customer']['tel']); ?></td>
				<td style="display:none;"><?php echo h($customer['Customer']['zip_cd']); ?></td>
				<td style="display:none;"><?php echo h($customer['Customer']['addr1']); ?></td>
				<td style="display:none;"><?php echo h($customer['Customer']['addr2']); ?></td>
				<td style="display:none;"><?php echo h($customer['Customer']['addr3']); ?></td>
				<td style="display:none;"><?php if(!empty($allUsersOpt[$customer['Customer']['created_user_id']]) ) echo h($allUsersOpt[$customer['Customer']['created_user_id']]); ?></td>
				<td style="display:none;"><?php echo h($customer['Customer']['created']); ?></td>
				<td style="display:none;"><?php if(!empty($allUsersOpt[$customer['Customer']['updated_user_id']]) ) echo h($allUsersOpt[$customer['Customer']['updated_user_id']]); ?></td>
				<td style="display:none;"><?php echo h($customer['Customer']['created']); ?></td>
				<td style="display:none;"><?php if(!empty($allUsersOpt[$customer['Customer']['deleted_user_id']]) ) echo h($allUsersOpt[$customer['Customer']['deleted_user_id']]); ?></td></td>
				<td style="display:none;"><?php echo h($customer['Customer']['deleted']); ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>

	<!--<div style="width:100%" align="center" class="paginateLinks btn_margin">
		<ul class="pagination pagination-sm">
			<li><?php echo $this->Paginator->first('<< ' . __('', true), array(), null, array('class'=>'disabled'));?></li>
			<li><?php echo $this->Paginator->prev('前へ ' . __('', true), array(), null, array('class'=>'disabled'));?></li>
			<li><?php echo $this->Paginator->numbers(array('separator'=>'')); ?></li>
			<li><?php echo $this->Paginator->next(__('次へ', true) . '', array(), null, array('class' => 'disabled'));?></li>
			<li><?php echo $this->Paginator->last(__('', true) . '>>', array(), null, array('class' => 'disabled'));?></li>
		</ul>
	</div>-->
	<br><br>
</div>

<script>
		var dt = new Date();
		var year = dt.getFullYear();//年
		var month = dt.getMonth()+1;//月　1月が0、12月が11。そのため+1をする。
		var date = dt.getDate();//日
		var hours = dt.getHours();//時
		var minutes = dt.getMinutes();//分
		var current_time = ""+year+month+date+hours+minutes;
		
		$(document).ready(function() {
			var dt = $('#dt').DataTable( {
					autoWidth: false,
					pageLength: 20,
					lengthChange: false,
					/*language: 
						{
							url: "//cdn.datatables.net/plug-ins/3cfcc339e89/i18n/Japanese.json"
						},*/
					//dom : "<'header_area'<'#header_left'B>f>t<'footer_area'<'#footer_left'i>p>",
					//dom : "<lBf<t>ip>",
					//dom: '<"pull-left"f><"pull-right"Bl>ti<"pull-left"p>',
					<?php if($_SESSION['Auth']['User']['auth'] == 9 ){ ?>
						dom: '<"pull-right"Bl>ti<"pull-left"p>',
					<?php }else{?>
						dom: 'ti<"pull-left"p>',
					<?php }?>

					order: [[ 0, "desc" ]], //「顧客ID」の降順
					columnDefs: [
						{ type: 'currency', targets: [0] }, // targetsにはCurrencyでソートしたい列のインデックスを渡します
					],
					buttons: [
						{
							extend: 'excelHtml5',
							text: 'Excel DL',
							className: 'green',
							title: '顧客情報'+'_'+current_time ,
							exportOptions: {
								//columns: ':visible',
								columns: [7,8,9,10,11,12,13,14,15,16,17,18,19,20,21],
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
	</script>




