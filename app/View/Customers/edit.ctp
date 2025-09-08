<script>
	$(function() {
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

	$(function(){
		$("input"). keydown(function(e) {
			if ((e.which && e.which === 13) || (e.keyCode && e.keyCode === 13)) {
				return false;
			} else {
				return true;
			}
		});
	});
	// 数値のみを入力可能にする
	function numOnly(obj){
		var val = obj.value;
		val = val .replace (/[ \t]+/g, '') ; // トリミング ... すべての空白文字を取り除く

		//if (val != "" && val != "-"){
		if (val != ""){
			/*if(val == "00" || val == "--" || val == "-0"){
				alert("半角数値のみを入力してください。");
				// 0～9 以外を削除
				obj.value = "";
			}else if(!val.match(/^[-]?[0-9]+(\.[0-9]+)?$/)){*/
			if(!val.match(/^[-]?[0-9]+(\.[0-9]+)?$/)){
				alert("半角数値のみを入力してください。");
				// 0～9 以外を削除
				obj.value = "";
			}
		}
	}
</script>

	<div class="panel panel-warning">
		<div class="panel-heading">
			<h3 class="panel-title">顧客詳細情報 更新</h3>
		</div>
		<?php echo $this->Form->create('Customer',array('action' => 'edit')); ?>
		<?php echo $this->Form->input('id',array('type'=>'hidden'));?>
		<table class="table">
			<tbody>
				<tr>
					<td width="12%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*No</td>
					<td width="20%"><?php echo $this->Form->input('disp_no', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
					<td width="12%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">お名前</td>
					<td width="20%"><?php echo $this->Form->input('name_kj', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
					<td width="12%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">カナ</td>
					<td><?php echo $this->Form->input('name_kn', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
				</tr>
				<!--<tr>-->
					<!--<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">生年月日</td>-->
					<!--<td><?php echo $this->Form->input('birth', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control datepicker', 'style'=>'width:100%;')); ?></td>-->
					<!--<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">性別</td>-->
					<!--<td><?php echo $this->Form->input('sex', array('label'=>false, 'div'=>false, 'type' => 'select', 'class'=>'form-control if100', 'options' => $sexOpt, 'empty'=>'-----' )); ?></td>-->
				<!--</tr>-->
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">電話番号</td>
					<td><?php echo $this->Form->input('tel', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*電話番号（-無）</td>
					<td><?php echo $this->Form->input('tel_only', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'onkeyUp'=>'return numOnly(this);')); ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">携帯番号</td>
					<td><?php echo $this->Form->input('phone', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">携帯番号（-無）</td>
					<td><?php echo $this->Form->input('phone_only', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'onkeyUp'=>'return numOnly(this);')); ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">郵便番号</td>
					<td><?php echo $this->Form->input('zip_cd', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">住所1</td>
					<td><?php echo $this->Form->input('addr1', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">住所2</td>
					<td><?php echo $this->Form->input('addr2', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
					<!--<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">住所３</td>
					<td><?php echo $this->Form->input('addr3', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>-->
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">商品名</td>
					<td><?php echo $this->Form->input('ex1', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">店舗名</td>
					<td><?php echo $this->Form->input('ex2', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">購入日</td>
					<td><?php echo $this->Form->input('ex3', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control datepicker2', 'style'=>'width:100%;')); ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">備考</td>
					<td colspan="5"><?php echo $this->Form->textarea("remark", array("cols"=>20, "rows"=>3, "class"=>"form-control if100",  "style"=>"width:100%")); ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">登録日</td>
					<td><?php echo $this->request->data['Customer']['created'];?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">登録者</td>
					<td><?php echo $allUsersOpt[$this->request->data['Customer']['created_user_id']];?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">更新日</td>
					<td><?php echo $this->request->data['Customer']['updated'];?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">更新者</td>
					<td><?php echo $allUsersOpt[$this->request->data['Customer']['updated_user_id']];?></td>
				</tr>
			</tbody>
		</table>
		<div style="width:95%;margin-bottom:5px;margin-top:5px;" align="center" class="btn_margin">
			<?php 
			if ($_SESSION['Auth']['User']['auth'] != "0" ){
				echo $this->Form->submit('削　除', array('div'=>false, 'name' => 'delete', 'type'=>'submit', 'style'=>'width:150px;cursor:pointer', 'class'=>'btn btn-danger btn-xs','onClick'=>'return confirm("顧客情報を削除します。よろしいですか？")'));
			}?>
			<?php echo $this->Form->submit('キャンセル', array('div'=>false, 'name' => 'back', 'type'=>'submit', 'style'=>'width:150px;cursor:pointer', 'class'=>'btn btn-default btn-xs')); ?>
			<?php //echo $this->Form->submit('更　新', array('div'=>false, 'name' => 'add', 'type'=>'submit', 'style'=>'width:150px;cursor:pointer', 'class'=>'btn btn-warning btn-xs','onClick'=>'return confirm("顧客情報を更新します。よろしいですか？")')); ?>
			<?php echo $this->Form->submit('更　新', array('div'=>false, 'name' => 'add', 'type'=>'submit', 'style'=>'width:150px;cursor:pointer', 'class'=>'btn btn-warning btn-xs')); ?>
		</div>
		<?php echo $this->Form->end(); ?>
	</div>


