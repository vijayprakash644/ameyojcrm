
<?php //echo $this->Html->css('cdn.datatables.netbuttons_1.3.1_cssbuttons.bootstrap.min'); ?>
<?php //echo $this->Html->css('cdn.datatables.net_1.10.16_cssdataTables.bootstrap.min'); ?>

<?php //echo $this->Html->script('cdn.datatables.net_1.10.16_jsjquery.dataTables.min'); ?>
<?php //echo $this->Html->script('cdn.datatables.net_1.10.16_jsdataTables.bootstrap.min'); ?>
<?php //echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsdataTables.buttons.min'); ?>
<?php //echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsbuttons.bootstrap.min'); ?>
<?php //echo $this->Html->script('cdnjs.cloudflare.com_ajax_libs_jszip_3.1.3_jszip.min'); ?>
<?php //echo $this->Html->script('cdn.rawgit.combpampuch_pdfmake_0.1.27_build_pdfmake.min'); ?>
<?php //echo $this->Html->script('cdn.rawgit.combpampuch_pdfmake_0.1.27_build_vfs_fonts'); ?>
<?php //echo $this->Html->script('cdn.datatables.netbuttons_1.4.1_jsbuttons.html5.min'); ?>
<?php //echo $this->Html->script('cdn.datatables.netbuttons_1.4.1_jsbuttons.print.min.js'); ?>
<?php //echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsbuttons.colVis.min'); ?>
<?php //echo $this->Html->script('cdn.datatables.net_plug-ins_1.10.16_sorting_currency'); ?>

<style type="text/css">
a:link { color: #0000ff; }
a:visited { color: #000080; }
a:hover { color: #ff0000; }
a:active { color: #ff8000; }
</style>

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
		var dateFormat = 'yymmdd';
		$( ".datepicker2" ).datepicker({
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
				<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">お名前</td>
				<td width="25%"><?php echo $this->Form->input('s_name_kj_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_name_kj_cu'))); ?></td>
				<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">カナ</td>
				<td width="25%"><?php echo $this->Form->input('s_name_kn_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_name_kn_cu'))); ?></td>
			<tr>
				<!--<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">性別</td>-->
				<!--<td><?php echo $this->Form->input('s_sex_cu', array('label'=>false, 'div'=>false, 'type' => 'select', 'class'=>'form-control', 'options' => $sexOpt, 'empty'=>'-----', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_sex_cu'))); ?></td>-->
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">	住所1</td>
				<td><?php echo $this->Form->input('s_addr_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_addr_cu'))); ?></td>
				<!--<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">生年月日</td>
				<td><?php echo $this->Form->input('s_birth_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control datepicker', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_birth_cu'))); ?></td>-->
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">顧客ID</td>
				<td><?php echo $this->Form->input('s_id_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_id_cu'))); ?></td>				
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">No.</td>
				<td><?php echo $this->Form->input('s_no_cu', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_no_cu'))); ?></td>		
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">商品名</td>
				<td><?php echo $this->Form->input('s_ex1', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_ex1'))); ?></td>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">店舗名</td>
				<td><?php echo $this->Form->input('s_ex2', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_ex2'))); ?></td>		
			</tr>
			<tr>
			<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">購入日</td>
				<td><?php echo $this->Form->input('s_ex3', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control datepicker2', 'style'=>'width:100%;', 'value'=> $this->Session->read('s_ex3'))); ?></td>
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
		if($_SESSION['Auth']['User']['auth'] <> 0 ){ 
			echo $this->Form->submit('検索結果を出力', array('div'=>false, 'name' => 'download', 'type'=>'submit', 'class'=>'btn-success btn-xs', 'style'=>'width:150px;height:30px;cursor:pointer'));
		}
		?>
	</div>
	<?php echo $this->Form->end(); ?>
</div>

<div class="panel panel-primary">
<?php //echo $this->Form->create(null, ['url' => ['action' => 'deleteAll']]); ?>
        <button>Delete All</button>
	<div class="panel-heading">
		<h3 class="panel-title">検索結果一覧</h3><span style="float:right;margin-top:-20px"><?php echo $this->Paginator->counter(array('format' => __('{:page}/{:pages}ページ  {:start}件目から{:end}件目 検索結果{:count}件'))); ?></span>
	</div>
	
	<table id="dt" style="font-size:12px" class="table table-striped table-hover ">
		<thead>
		    
			<tr height="35" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">
			    <td width="2%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">#</td>
				<td width="4%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">顧客ID</td>
				<td width="4%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa"><?php echo $this->paginator->sort('disp_no', 'No.'); ?></td>
				<td width="6%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">お名前</td>
				<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">カナ</td>
				<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">電話番号</td>
				<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">携帯番号</td>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">住所1</td>
				<td width="6%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">商品名</td>
				<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">店舗名</td>
				<td width="5%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">購入日</td>
				<td width="12%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">備考</td>
				<td width="5%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">登録日</td>
			</tr>
		</thead>
		<tbody>
		<?php foreach ($customers as $customer): ?>
		
			<tr onDblClick="location.href='<?php echo $this->webroot; ?>contacts/add/<?php echo $customer['Customer']['id']; ?> '" >
			    <td><?php echo $this->Form->input('ids[]', array('label'=>false, 'name' => 'ids', 'div'=>false, 'type' => 'checkbox',   'value'=> h($customer['Customer']['id']))); ?></td>
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['id']); ?></td>
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['disp_no']); ?></td>
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['name_kj']); ?></td>
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['name_kn']); ?></td>
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['tel']); ?></td>
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['phone']); ?></td>
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['addr1']); ?></td>
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['ex1']); ?></td>
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['ex2']); ?></td>
				<td style="vertical-align:middle;"><?php echo h($customer['Customer']['ex3']); ?></td>
				<td style="vertical-align:middle;">
				<?php 
					if (mb_strlen($customer['Customer']['remark']) > 11){
						echo h(mb_substr($customer['Customer']['remark'],0,11))."..."; 
					}else{
						echo h($customer['Customer']['remark']);
					}
				?></td>
				<td style="vertical-align:middle;"><?php echo h(substr($customer['Customer']['created'],0,10)); ?></td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>

	<div style="width:100%" align="center" class="paginateLinks btn_margin">
		<ul class="pagination pagination-sm">
			<li><?php echo $this->Paginator->first('<< ' . __('', true), array(), null, array('class'=>'disabled'));?></li>
			<li><?php echo $this->Paginator->prev('前へ ' . __('', true), array(), null, array('class'=>'disabled'));?></li>
			<li><?php echo $this->Paginator->numbers(array('separator'=>'')); ?></li>
			<li><?php echo $this->Paginator->next(__('次へ', true) . '', array(), null, array('class' => 'disabled'));?></li>
			<li><?php echo $this->Paginator->last(__('', true) . '>>', array(), null, array('class' => 'disabled'));?></li>
		</ul>
	</div>
	<br><br>
	<?php //echo $this->Form->end(); ?>
</div>




