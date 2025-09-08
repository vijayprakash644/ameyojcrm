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



.box select {
  background-color: #0563af;
  color: white;
  padding: 7px;
  width: 150px;
  border: none;  
  box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
  -webkit-appearance: button;
  appearance: button;
  outline: none;
}



.box:hover::before {
  color: rgba(255, 255, 255, 0.6);
  background-color: rgba(255, 255, 255, 0.2);
}

.box select option {
  padding: 20px;
}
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
		$('.box').on('change', function() {
           alert( this.value );
});
$('#refresh').click(function() {
    location.reload();
});
	});
</script>
<div style="    margin-top: 60px;    margin-left: 90px;" > <button name="refresh" id="refresh" style="width:100px;height:30px;cursor:pointer" type="button" class="btn-warning btn-xs EditButton">更新</button> </div>
<div style="    margin-top: 10px;    margin-left: 100px;    margin-right: 100px;" class="panel panel-primary">
	<div  class="panel-heading">
		<span style="float:right;margin-top:-9px"><?php echo $this->Paginator->counter(array('format' => __('{:page}/{:pages}ページ  {:start}件目から{:end}件目 検索結果{:count}件'))); ?></span>
	</div>
	<table id="dt" style="font-size:18px; margin-left: auto;  margin-right: auto;" class="table table-striped table-hover ">
		<thead>
			<tr height="35" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">			
				<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">電話番号</td>					
				<td width="30%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">着信日時</td>		
				<td width="30%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">折り返し希望日時</td>
				<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">対応状況</td>
			</tr>
		</thead>
		<tbody>
		<?php foreach ($callbacks as $row): ?>
			<tr onDblClick="location.href='<?php echo $this->webroot; ?>callbacks/view/<?php echo $row['Callback']['id']; ?> '" >
				
				<td style="vertical-align:middle;"><?php echo h($row['Callback']['phone']); ?></td>		
				<td style="vertical-align:middle;"><?php echo h(substr($row['Callback']['created'],0,16)); ?></td>
				<td style="vertical-align:middle;"><?php echo h(substr($row['Callback']['callback_datetime'],0,16)); ?></td>
				<td style="vertical-align:middle;"> <div  <?php if ( h($row['Callback']['is_done'] )) echo "  style =  'background-color:green'"; else  echo "style =  'background-color:red' ";?> > <?php if(!empty($is_doneOpt[$row['Callback']['is_done']]) ){ echo h($is_doneOpt[$row['Callback']['is_done']]); }?></div> </td>
				
  </div>
</div>
			</tr>
			<?php endforeach; ?>
		</tbody>
	<?php //echo var_dump($callbacks);  ?>
	</table>
	<br><br>
	<div style="width:100%" align="center" class="paginateLinks btn_margin">
		<ul class="pagination pagination-sm">
			<li><?php echo $this->Paginator->first('<< ' . __('', true), array(), null, array('class'=>'disabled'));?></li>
			<li><?php echo $this->Paginator->prev('前へ ' . __('', true), array(), null, array('class'=>'disabled'));?></li>
			<li><?php echo $this->Paginator->numbers(array('separator'=>'')); ?></li>
			<li><?php echo $this->Paginator->next(__('次へ', true) . '', array(), null, array('class' => 'disabled'));?></li>
			<li><?php echo $this->Paginator->last(__('', true) . '>>', array(), null, array('class' => 'disabled'));?></li>
		</ul>
	</div>

</div>

