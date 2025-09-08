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

<div class="panel panel-info">
	<div class="panel-heading">
		<h3 class="panel-title">顧客詳細情報新規登録</h3>
	</div>
	<?php echo $this->Form->create('Customer',array('action' => 'add','novalidate' => true)); ?>
	<table class="table ">
		<tbody>
			<tr>
				<td width="12%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*No</td>
				<td width="20%"><?php echo $this->Form->input('disp_no', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
				<td width="12%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">お名前</td>
				<td width="20%"><?php echo $this->Form->input('name_kj', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
				<td width="12%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">カナ</td>
				<td><?php echo $this->Form->input('name_kn', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
			</tr>
			<!--<tr>-->
				<!--<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">生年月日</td>-->
				<!--<td><?php echo $this->Form->input('birth', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control datepicker', 'style'=>'width:100%;')); ?></td>-->
				<!--<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">性別</td>-->
				<!--<td><?php echo $this->Form->input('sex', array('label'=>false, 'div'=>false, 'type' => 'select', 'class'=>'form-control if100', 'options' => $sexOpt, 'empty'=>'-----' )); ?></td>-->
			<!--</tr>-->
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">電話番号</td>
				<td><?php echo $this->Form->input('tel', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*電話番号（-無）</td>
				<td><?php echo $this->Form->input('tel_only', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'onkeyUp'=>'return numOnly(this);')); ?></td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">携帯番号</td>
				<td><?php echo $this->Form->input('phone', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">携帯番号（-無）</td>
				<td><?php echo $this->Form->input('phone_only', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;', 'onkeyUp'=>'return numOnly(this);')); ?></td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">郵便番号</td>
				<td><?php echo $this->Form->input('zip_cd', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">住所1</td>
				<td><?php echo $this->Form->input('addr1', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">住所2</td>
				<td><?php echo $this->Form->input('addr2', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
				<!--<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">住所３</td>
				<td><?php echo $this->Form->input('addr3', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>-->
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">商品名</td>
				<td><?php echo $this->Form->input('ex1', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">店舗名</td>
				<td><?php echo $this->Form->input('ex2', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%;')); ?></td>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">購入日</td>
				<td><?php echo $this->Form->input('ex3', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control datepicker2', 'style'=>'width:100%;')); ?></td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">備考</td>
				<td colspan="5"><?php echo $this->Form->textarea("remark", array("cols"=>20, "rows"=>3, "class"=>"form-control if100",  "style"=>"width:100%")); ?></td>
			</tr>
			<!--<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">登録日</td>
				<td></td>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">登録者</td>
				<td></td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">更新日</td>
				<td></td>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">更新者</td>
				<td></td>
			</tr>-->
		</tbody>
	</table>
	<div style="width:95%;margin-bottom:5px;margin-top:5px;" align="center" class="btn_margin">
		<?php echo $this->Form->submit('キャンセル', array('div'=>false, 'name' => 'back', 'type'=>'submit', 'style'=>'width:150px;height:30px;cursor:pointer', 'class'=>'btn-default btn-xs')); ?>
		<?php //echo $this->Form->submit('登　録', array('div'=>false, 'name' => 'add', 'type'=>'submit', 'style'=>'width:150px;height:30px;cursor:pointer', 'class'=>'btn-info btn-xs','onClick'=>'return confirm("顧客情報を登録します。よろしいですか？")')); ?>
		<?php echo $this->Form->submit('登　録', array('div'=>false, 'name' => 'add', 'type'=>'submit', 'style'=>'width:150px;height:30px;cursor:pointer', 'class'=>'btn-info btn-xs')); ?>
	</div>
	<?php echo $this->Form->end(); ?>
</div>


