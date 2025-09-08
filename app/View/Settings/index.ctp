<script>
$(function() {
	//フォームの中身を検証
	inputCheck();
	
	//inputフィールドの値が変わったら
	$("#ImportResult").change(function(){
		inputCheck();
	});
	//ファイルチェック
	function inputCheck(){
	
		//inputフィールドの文字数を取得
		fileCheck = $("#ImportResult").val().length;
		
		//値が無ければボタンを非表示
		if(fileCheck == 0){
			$("#import").attr("disabled","disabled");
			$("#import").removeClass('btn-info');
		}else{
			$("#import").attr("disabled",false);
			$("#import").addClass('btn-info');
		}
	}
});
function formSubmit() {
	//実行確認
	/*if ($("input[id='importresult']").val() == "") {
		alert("ファイルを選択してください");
		return false;
	}*/
	if (!$(".pattern").val()) {
		alert("取込パターンを選択してください");
		return false;
	}

	if(window.confirm('取込を開始します。よろしいですか？')){
		//$('#ImportImportForm').submit();
		return true;
	}else{
		return false;
	}
}
function submitStop(e){
	if (!e) var e = window.event;

		if(e.keyCode == 13)
			return false;
}

</script>



<div class="bs-docs-section clearfix">

<?php
//$patternOpt = array('1'=>'取込パターン①（新規）','2'=> '取込パターン②（オーナー）','3'=>'取込パターン③（連番）');
$patternOpt = array('1'=>'取込パターン①（新規）');
?>
	<div class="panel panel-primary filterable">
		<div class="panel-heading">
			<h3 class="panel-title">データ取込</h3>
		</div>
		<table class="table table-hover ">
			<tbody>
				<?php echo $this->Form->create('Import', array('controller' => 'imports','action'=>'import', 'type'=>'file', "enctype" => "multipart/form-data")); ?>
				<tr>
					<th width="10%" style="vertical-align:middle">&nbsp;顧客データ</th>
					<td width="20%" style="vertical-align:middle"><?php echo $this->Form->input('pattern', array('label'=>false, 'div'=>false, 'type' => 'select', 'class'=>'form-control if100 pattern', 'options' => $patternOpt, 'empty'=>'-----')); ?></td>
					<td width="40%" style="vertical-align:middle">
					<?php echo $this->Form->file('result'); ?>
						<!--<input id="lefile" type="file" style="display:none">
						<div class="input-group">
							<input type="text" name="data[Import][result]" id="importresult" size="40" class="form-control" placeholder="ファイル選択">
							<span class="input-group-btn">
								<button type="button" class="btn btn-info" onclick="$('input[id=lefile]').click();"><span class="glyphicon glyphicon-file" aria-hidden="true"></span></button>
							</span>
						</div>-->						
					</td>
					<td width="30%" style="vertical-align:middle">
						<?php $url = $this->webroot."files/temp.xlsx"; ?>
						
						<button type="button" style="width:100px;height:34px;cursor:pointer;" onclick="location.href='<?php echo $url;?>';" class="btn-warning btn-xs" >雛形DL</button>
						<?php echo $this->Form->submit('取　込', array('div'=>false, 'id' => 'import', 'name' => 'import', 'type'=>'submit', 'class'=>'btn-info btn-xs', 'style'=>'width:100px;height:34px;cursor:pointer','onClick'=>'return formSubmit();')); ?>
						<?php //echo $this->Form->button('クリア', array('type'=>'reset', 'class'=>'btn-default btn-xs', 'style'=>'width:100px;height:34px;cursor:pointer')); ?>
					</td>
				</tr>
				<?php echo $this->Form->end();?>
			</tbody>
		</table>

	</div>

	<div class="panel panel-primary filterable">
		<div class="panel-heading">
			<h3 class="panel-title">設定項目一覧</h3>
		</div>
		<table class="table table-hover ">
			<tbody>
				<tr>
					<th style="vertical-align:middle">&nbsp;ステータスリスト</th>
					<td width="50%"><button onclick="location.href='<?php echo $this->Html->url('/mt_statuses/index/');?>';" class="btn-info btn-xs" style='width:150px;height:30px;cursor:pointer'>一覧</button></td>
				</tr>
					<tr>
					<th style="vertical-align:middle">&nbsp;店舗への連絡</th>
					<td width="50%"><button onclick="location.href='<?php echo $this->Html->url('/mt_queues/index/');?>';" class="btn-info btn-xs" style='width:150px;height:30px;cursor:pointer'>一覧</button></td>
				</tr>
				<tr>
					<th style="vertical-align:middle">&nbsp;商品案内</th>
					<td width="50%"><button onclick="location.href='<?php echo $this->Html->url('/mt_products/index/');?>';" class="btn-info btn-xs" style='width:150px;height:30px;cursor:pointer'>一覧</button></td>
				</tr>
				<tr>
					<th style="vertical-align:middle">&nbsp;電話帳＆店舗リスト</th>
					<td width="50%"><button onclick="location.href='<?php echo $this->Html->url('/mt_phonelists/index/');?>';" class="btn-info btn-xs" style='width:150px;height:30px;cursor:pointer'>一覧</button></td>
				</tr>
				<tr>
					<th style="vertical-align:middle">&nbsp;発信者番号リスト</th>
					<td width="50%"><button onclick="location.href='<?php echo $this->Html->url('/mt_cids/index/');?>';" class="btn-info btn-xs" style='width:150px;height:30px;cursor:pointer'>一覧</button></td>
				</tr>
				<tr>
					<th style="vertical-align:middle">&nbsp;高度な設定</th>
					<td width="50%"><button onclick="location.href='<?php echo $this->Html->url('/core_settings/index/');?>';" class="btn-danger btn-xs" style='width:150px;height:30px;cursor:pointer'>一覧</button></td>
				</tr>
			
			</tbody>
		</table>

	</div>

</div>
<script>
	//CSVファイルパスを表示
	//$('input[id=lefile]').change(function() {
		//$('#importresult').val($(this).val());
		//$('#importresult').val($(this).prop('files')[0].name);
	//});
</script>

