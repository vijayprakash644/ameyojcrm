<script>
	$(function() {
		$.datetimepicker.setLocale('ja');
		$( ".datetimepicker" ).datetimepicker({
			format: 'Y-m-d H:i',
			defaultTime: '<?php echo date("H:00");?>',
			step: 30
		});
		$(".datetimepicker").datepicker("option", "dateFormat", 'yy-mm-dd');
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
			var validate_code;
			var phone = $("#ContactPhone option:selected").val();
			var date = $("#ContactCallbackDatetime").val();
			var memo = $("#ContactMemo").val();

			if (!phone){validate_code = "1";}else{validate_code = "0";}
			if (!date){validate_code += "1";}else{validate_code += "0";}
			if (!memo){validate_code += "1";}else{validate_code += "0";}

			//入力チェック
			switch (validate_code) {
				case "000": break;
				case "111": break;
				case "001": break;
				case "110":
					alert('電話番号、再コール日時は必須項目です');
					return false;
				case "100":
					alert('電話番号は必須項目です');
					return false;
				case "101":
					alert('電話番号は必須項目です');
					return false;
				case "010":
					alert('再コール日時は必須項目です');
					return false;
				case "011":
					alert('再コール日時は必須項目です');
					return false;
			}

			if(window.confirm('再コール予約を更新します。よろしいですか？')){
				$('.form').submit();
			}else{
				return false;
			}
		}
	});
	$(function(){
		$("input"). keydown(function(e) {
			if ((e.which && e.which === 13) || (e.keyCode && e.keyCode === 13)) {
				return false;
			} else {
				return true;
			}
		});
	});
</script>
<?php 
//var_dump($this->request->data);
?>

	<div class="panel panel-warning">
		<div class="panel-heading">
			<h3 class="panel-title">再コール予約 更新</h3>
		</div>
		<?php echo $this->Form->create('Contact',array('class'=>'form','action' => 'callback_edit')); ?>
		<?php echo $this->Form->input('id',array('type'=>'hidden', 'value'=> $id));?>
		<?php echo $this->Form->input('customer_id',array('type'=>'hidden', 'value'=> $customer['Customer']['id'] ));?>
		<?php 
		//再コール先電話番号プルダウンリスト作成
		$tel = $customer['Customer']['tel'];
		if (empty($tel)){
			$tel = $customer['Customer']['tel_only'];
		}
		$phone = $customer['Customer']['phone'];
		if (empty($tel)){
			$phone = $customer['Customer']['phone_only'];
		}
		$phoneNumberOpt = array($tel=>$tel,$phone=>$phone);
		?>
		<table class="table">
			<table class="table">
				<tbody>
					<tr>
						<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">電話番号＊</td>
						<td width="18%"><?php echo $this->Form->input('phone', array('label'=>false, 'div'=>false, 'type' => 'select', 'required' => true, 'options'=> $phoneNumberOpt, 'class'=>'if100 form-control', 'empty'=>'------', 'value'=>$this->request->data['Callback']['phone'])); ?></td>
						<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">再コール日時＊</td>
						<td width="18%"><?php echo $this->Form->input('callback_datetime', array('label'=>false, 'div'=>false, 'type' => 'text', 'required' => true,'class'=>'if100 form-control datetimepicker', 'value'=>$this->request->data['Callback']['callback_datetime'])); ?></td>
						<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">ステータス</td>
						<td width="19%"><?php echo $this->Form->input('is_done', array('label'=>false, 'div'=>false, 'type' => 'select', 'required' => false,'class'=>'if100 form-control', 'options'=> $callbackStatusOpt,'value'=>$this->request->data['Callback']['is_done'])); ?></td>
					</tr>
					<tr>
						<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">再コールに関する<br>伝達事項</td>
						<td colspan="5">
							<?php echo $this->Form->textarea("memo", array("cols"=>40, "rows"=>3, "class"=>"form-control if100",  "style"=>"width:100%", 'value'=>$this->request->data['Callback']['remark'])); ?>
						</td>
					</tr>
					<tr>
						<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">登録日</td>
						<td><?php echo $this->request->data['Callback']['created'];?></td>
						<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">登録者</td>
						<td colspan="3"><?php echo $allUsersOpt[$this->request->data['Callback']['created_user_id']];?></td>
					</tr>
					<tr>
						<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">更新日</td>
						<td><?php echo $this->request->data['Callback']['updated'];?></td>
						<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">更新者</td>
						<td colspan="3"><?php echo $allUsersOpt[$this->request->data['Callback']['updated_user_id']];?></td>
					</tr>
				</tbody>
			</table>
		<div style="width:95%;margin-bottom:5px;margin-top:5px;" align="center" class="btn_margin">
			<?php 
			/*if ($_SESSION['Auth']['User']['auth'] == "9" ){
				echo $this->Form->submit('削　除', array('div'=>false, 'name' => 'delete', 'type'=>'submit', 'style'=>'width:150px;cursor:pointer', 'class'=>'btn btn-danger btn-xs','onClick'=>'return confirm("顧客情報を削除します。よろしいですか？")'));
			}*/?>
			<?php //echo $this->Form->submit('キャンセル', array('div'=>false, 'name' => 'back', 'type'=>'submit', 'style'=>'width:150px;cursor:pointer', 'class'=>'btn btn-default btn-xs')); ?>
			<?php //echo $this->Form->submit('更　新', array('div'=>false, 'name' => 'add', 'type'=>'submit', 'style'=>'width:150px;cursor:pointer', 'class'=>'btn btn-warning btn-xs','onClick'=>'return confirm("顧客情報を更新します。よろしいですか？")')); ?>
			<button type="button" style="width:150px;height:30px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/Homes/index/');?>';" class="btn-default btn-xs" >戻　る</button>
			<button style="width:150px;height:30px;cursor:pointer" type="button" class="btn-warning btn-xs EditButton" >更　新</button>
			<?php //echo $this->Form->submit('更　新', array('div'=>false, 'name' => 'add', 'type'=>'submit', 'style'=>'width:150px;cursor:pointer', 'class'=>'btn btn-warning btn-xs')); ?>
		</div>
		<?php echo $this->Form->end(); ?>
	</div>


