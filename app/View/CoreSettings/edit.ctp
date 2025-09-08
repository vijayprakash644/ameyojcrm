
<?php echo $this->Form->create('CoreSetting',array('class'=>'form-horizontal') ); ?>
<?php echo $this->Form->input('id',array('type'=>'hidden'));?>
<!--<div class="container">-->
	<div class="panel panel-warning filterable">
		<div class="panel-heading">
			<h3 class="panel-title">高度な設定 更新</h3>
		</div>
		<table class="table table-hover ">
			<tbody>
				<tr>
					<td width="30%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*コンタクトセンターID</td>
					<td width="70%"><?php echo $this->Form->input('ccid', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*ホスト名</td>
					<td width="80%"><?php echo $this->Form->input('host_name', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*DNC Default LeadID</td>
					<td width="80%"><?php echo $this->Form->input('dnc_lead_id', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*DNC API URL</td>
					<td width="80%"><?php echo $this->Form->input('dnc_api_url', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*通録ファイル URL</td>
					<td width="80%"><?php echo $this->Form->input('voicelog_url', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*コール履歴 API URL</td>
					<td width="80%"><?php echo $this->Form->input('ch_api_url', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*コール履歴表示件数</td>
					<td width="80%"><?php echo $this->Form->input('limit', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*Manual Dial API URL</td>
					<td width="80%"><?php echo $this->Form->input('dial_api_url', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<!--<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*Ameyoパラメータ取得確認アラート</td>
					<td width="80%"><?php echo $this->Form->input('ameyo_alert_enabled', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'select', 'options' => $activeOpt, 'class'=>'form-control', 'empty'=>'------' )); ?></td>
				</tr>-->
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">*コールバック通知時間（分）</td>
					<td width="80%"><?php echo $this->Form->input('callback_notice_time', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">備考</td>
					<td width="80%"><?php echo $this->Form->input('memo', array('label'=>false, 'required' => false,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">更新者</td>
					<td><?php echo $opeOpt[$this->request->data['CoreSetting']['updated_user_id']]; ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">更新日時</td>
					<td><?php echo $this->request->data['CoreSetting']['updated']; ?></td>
				</tr>
			</tbody>
		</table>
		<br />
		<div style="width:95%;" align="center">
			<button type="button" style="width:150px;height:30px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/core_settings/index/');?>';" class="btn-default btn-xs" >キャンセル</button>
			<?php echo $this->Form->submit('更　新', array('div'=>false, 'name' => 'edit', 'type'=>'submit', 'style'=>'width:150px;height:30px;cursor:pointer', 'class'=>'btn-warning btn-xs')); ?>
		</div>
		<br />
	</div>
<!--</div>-->
<?php echo $this->Form->end(); ?>
<br>
</div>


