<script>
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

<?php echo $this->Form->create('MtCid',array('class'=>'form-horizontal') ); ?>
<?php echo $this->Form->input('id',array('type'=>'hidden'));?>
<!--<div class="container">-->
	<div class="panel panel-warning filterable">
		<div class="panel-heading">
			<h3 class="panel-title">発信者番号 更新</h3>
		</div>
		<table class="table table-hover ">
			<tbody>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*キャンペーンID</td>
					<td width="80%"><?php echo $this->Form->input('campaign_id', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*名称</td>
					<td width="80%"><?php echo $this->Form->input('item_name', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*発信者番号</td>
					<td width="80%"><?php echo $this->Form->input('cid', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control', 'onkeyUp'=>'return numOnly(this);'  )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">並び順</td>
					<td width="80%"><?php echo $this->Form->input('disp_cd', array('label'=>false, 'required' => false,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">備考</td>
					<td width="80%"><?php echo $this->Form->input('item_memo', array('label'=>false, 'required' => false,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">登録者</td>
					<td><?php echo $opeOpt[$this->request->data['MtCid']['created_user_id']]; ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">登録日時</td>
					<td><?php echo $this->request->data['MtCid']['created']; ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">更新者</td>
					<td><?php echo $opeOpt[$this->request->data['MtCid']['updated_user_id']]; ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">更新日時</td>
					<td><?php echo $this->request->data['MtCid']['updated']; ?></td>
				</tr>
			</tbody>
		</table>
		<br />
		<div style="width:95%;" align="center">
			<button type="button" style="width:150px;height:30px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/mt_cids/index/');?>';" class="btn-default btn-xs" >キャンセル</button>
			<?php echo $this->Form->submit('更　新', array('div'=>false, 'name' => 'edit', 'type'=>'submit', 'style'=>'width:150px;height:30px;cursor:pointer', 'class'=>'btn-warning btn-xs')); ?>
		</div>
		<br />
	</div>
<!--</div>-->
<?php echo $this->Form->end(); ?>
<br>
</div>


