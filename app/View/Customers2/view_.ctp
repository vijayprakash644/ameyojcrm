<div class="panel panel-primary">
<div class="panel-heading">
	<h3 class="panel-title">顧客詳細情報</h3><span style="float:right;margin-top:-20px"><input type="button" class="btn btn-warning btn-xs" style="width:150px;" value="修　正"  onClick="location.href='<?php echo $this->Html->url('/customers/edit/' . $customer['Customer']['id']);?>'" /></span>
</div>
<table class="table" border="0">
	<tr>
		<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">顧客ID</td>
		<td><?php echo h($customer['Customer']['id']); ?></td>
		<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">氏名</td>
		<td><?php echo h($customer['Customer']['name_kj']); ?></td>
		<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">カナ</td>
		<td><?php echo h($customer['Customer']['name_kn']); ?></td>
	</tr>
	<tr>
		<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">生年月日</td>
		<td><?php echo h($customer['Customer']['birth']); ?></td>
		<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">性別</td>
		<td><?php if(!empty($sexOpt[$customer['Customer']['sex']]) ) echo h($sexOpt[$customer['Customer']['sex']]);  ?></td>
	</tr>
	<tr>
		<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">携帯番号</td>
		<td width="15%"><?php echo h($customer['Customer']['tel']); ?></td>
		<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">携帯番号（-無）</td>
		<td width="15%"><?php echo h($customer['Customer']['tel_only']); ?></td>
		<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">電話番号</td>
		<td width="15%"><?php echo h($customer['Customer']['phone']); ?></td>
		<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">電話番号（-無）</td>
		<td width="15%"><?php echo h($customer['Customer']['phone_only']); ?></td>
	</tr>
	<tr>
		<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">郵便番号</td>
		<td><?php echo h($customer['Customer']['zip_cd']); ?></td>
		<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">住所１</td>
		<td><?php echo h($customer['Customer']['addr1']); ?></td>
	</tr>
	<tr>
		<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">住所２</td>
		<td><?php echo h($customer['Customer']['addr2']); ?></td>
		<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">住所３</td>
		<td><?php echo h($customer['Customer']['addr3']); ?></td>
	</tr>
	<tr>
		<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">登録日</td>
		<td><?php echo h($customer['Customer']['created']); ?></td>
		<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">登録者</td>
		<td><?php if(!empty($allUsersOpt[$customer['Customer']['created_user_id']]) ) echo h($allUsersOpt[$customer['Customer']['created_user_id']]);  ?></td>
		<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">更新日</td>
		<td><?php echo h($customer['Customer']['updated']); ?></td>
		<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">更新者</td>
		<td><?php if(!empty($allUsersOpt[$customer['Customer']['updated_user_id']]) ) echo h($allUsersOpt[$customer['Customer']['updated_user_id']]);  ?></td>
	</tr>
</table>
</div>

<?php //var_dump($contacts) ?>

<div class="panel panel-primary">
<div class="panel-heading">
	<h3 class="panel-title">履歴一覧</h3><span style="float:right;margin-top:-20px">検索結果<?php echo count($contacts); ?>件</span>
</div>
<table class="table table-striped table-hover ">
	<tbody>
		<tr>
			<td width="6%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">履歴番号</td>
			<td width="11%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">登録日時</td>
			<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">ステータス</td>
			<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">担当OP</td>
			<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">概要</td>
			<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">対応内容</td>
			<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">メモ</td>
		</tr>
		<?php foreach ($contacts as $row): ?>
		<tr onDblClick="location.href='<?php echo $this->webroot; ?>contacts/view/<?php echo $row['Contact']['id']; ?> '" >
			<td style="vertical-align:middle;"><?php echo h($row['Contact']['id']); ?></td>
			<td style="vertical-align:middle;"><?php echo h(substr($row['Contact']['created'],0,16));; ?></td>
			<td style="vertical-align:middle;"><?php if(!empty($row['Contact']['status']) ) echo h($statusOpt[$row['Contact']['status']]); ?></td>
			<td style="vertical-align:middle;"><?php if(!empty($allUsersOpt[$row['Contact']['created_user_id']]) ) echo h($allUsersOpt[$row['Contact']['created_user_id']]); ?></td>
			<td style="vertical-align:middle;">
			<?php 
				if (mb_strlen($row['Contact']['summary']) > 15){
					echo h(mb_substr($row['Contact']['summary'],0,15))."..."; 
				}else{
					echo h($row['Contact']['summary']);
				}
			?>
			</td>
			<td style="vertical-align:middle;">
			<?php 
				if (mb_strlen($row['Contact']['detail']) > 20){
					echo h(mb_substr($row['Contact']['detail'],0,20))."..."; 
				}else{
					echo h($row['Contact']['detail']);
				}
			?>
			</td>
			<td style="vertical-align:middle;">
			<?php 
				if (mb_strlen($row['Contact']['remark']) > 15){
					echo h(mb_substr($row['Contact']['remark'],0,15))."..."; 
				}else{
					echo h($row['Contact']['remark']);
				}
			?>
			</td>
		</tr>
		<?php endforeach; ?>
	</tbody>
</table>
</div>

<div class="panel panel-info">
<div class="panel-heading">
	<h3 class="panel-title">対応履歴新規登録</h3>
</div>
<?php echo $this->Form->create('Contact', array('controller' => 'contacts','action' => 'add','novalidate' => true)); ?>
<?php echo $this->Form->input('customer_id',array('type'=>'hidden', 'value'=>$customer['Customer']['id'] )); ?>
<table class="table">
	<tbody>
		<tr>
			<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">概要</td>
			<td><?php echo $this->Form->input('summary', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control if100')); ?></td>
			<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">ステータス</td>
			<td><?php echo $this->Form->input('status', array('label'=>false, 'div'=>false, 'type' => 'select', 'class'=>'form-control if100', 'options' => $statusOpt, 'empty'=>'-----' )); ?>
			<b><?php echo $this->Form->error('contact.statsu'); ?></b>
			</td>
		</tr>
		<tr>
			<td rowspan="12" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">対応内容</td>
			<td rowspan="12">
			<?php echo $this->Form->textarea("detail", array("cols"=>20, "rows"=>20, "class"=>"form-control if100",  "style"=>"width:100%")); ?>
			<b><?php echo $this->Form->error('contact.detail'); ?></b>
			</td>
			<td rowspan="12" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">メモ</td>
			<td rowspan="12">
			<?php echo $this->Form->textarea("remark", array("cols"=>20, "rows"=>20, "class"=>"form-control if100",  "style"=>"width:100%")); ?>
			<b><?php echo $this->Form->error('contact.remark'); ?></b>
			</td>
		</tr>
	</tbody>
</table>
<div style="width:95%;margin-bottom:5px;margin-top:5px;" align="center" class="btn_margin">
	<?php echo $this->Form->submit('登　録', array('div'=>false, 'name' => 'add', 'type'=>'submit', 'class'=>'btn-info btn-xs', 'style'=>'width:150px;height:30px;cursor:pointer','onClick'=>'return confirm("対応履歴を登録します。よろしいですか？")')); ?>
</div>
<?php echo $this->Form->end();?>
</div>



