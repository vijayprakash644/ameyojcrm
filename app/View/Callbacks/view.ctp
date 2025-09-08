<script>
	$(function() {
		$.datetimepicker.setLocale('ja');
		$( ".datetimepicker" ).datetimepicker({
			format: 'Y-m-d H:i',
			defaultTime: '<?php echo date("H:00");?>',
			step: 30
		});
		var dateFormat = 'yy-mm-dd';
		$( ".datepicker" ).datepicker({
			changeMonth: true,
			changeYear: true,
			dateFormat: dateFormat,
		});
		//更新ボタンクリック時
		$('.EditButton').click(function(){validate();});

		//未入力チェック
function validate(){

			
				$('.form').submit();
			}
			
	
	});
	 
</script>


	

	<a name="anc"></a>


	<?php echo $this->Form->create('Callback',array('class' => 'form','controller' => 'callback', 'action' => 'edit'.'/'.$callback[0]['Callback']['id'] ,'novalidate' => true)  ); ?>
	<?php //echo $this->Form->create('Callback',array('controller' => 'callback', 'action' => 'edit'.'/'.$callback[0]['Callback']['id'])  ); ?>
	<?php echo $this->Form->input('id',array('type'=>'hidden','value'=>$callback[0]['Callback']['id']));?>
	<?php  echo $this->Form->input('id',array('type'=>'hidden','value'=>$callback[0]['Callback']['id']));?>
	
	<div class="panel panel-warning">
		<div class="panel-heading">
			<h3 class="panel-title">対応履歴更新</h3>
		</div>

		<table class="table">
			<tbody>
				<tr>
					<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">電話番号</td>
					<td><?php echo $this->Form->input('phone', array('label'=>false, 'div'=>false, 'type' => 'text', 'readonly' => 'readonly', 'class'=>'form-control if100', 'value'=>$callback[0]['Callback']['phone'])); ?></td>
					<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">折り返し希望日時</td>
					<td><?php echo $this->Form->input('callback_datetime', array('label'=>false, 'div'=>false, 'type' => 'text', 'readonly' => 'readonly', 'class'=>'form-control if100', 'value'=>$callback[0]['Callback']['callback_datetime'])); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">対応状況</td>
					<td><?php echo $this->Form->input('is_done', array('label'=>false, 'div'=>false, 'type' => 'select', 'class'=>'form-control if100', 'value'=>$callback[0]['Callback']['is_done'], 'options' => $is_doneOpt  )); ?></td>
				</tr>
				
			</tbody>
		</table>
		<?php //echo var_dump($callback[]['Callback']);  ?>
	

		
		
		
		<div style="width:95%;margin-bottom:5px;margin-top:5px;" align="center" class="btn_margin">
			<?php 
			if ($_SESSION['Auth']['User']['auth'] != "0" ){
				//echo $this->Form->submit('削　除', array('div'=>false, 'name' => 'delete', 'type'=>'submit', 'style'=>'width:150px;height:30px;cursor:pointer', 'class'=>'btn-danger btn-xs'));
			}?>
			<?php //echo $this->Form->submit('更　新', array('div'=>false, 'name' => 'edit', 'type'=>'submit', 'style'=>'width:150px;height:30px;cursor:pointer', 'class'=>'btn-warning btn-xs')); ?>
			<button style="width:150px;height:30px;cursor:pointer" type="button" class="btn-warning btn-xs EditButton" >更　新</button>
			
			
		</div>
	</div>
	<?php echo $this->Form->end(); ?>
</div>
<br><br>


