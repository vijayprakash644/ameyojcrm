
<?php echo $this->Form->create('CoreSetting',array('class'=>'form-horizontal') ); ?>
<!--<div class="container">-->
	<div class="panel panel-info filterable">
		<div class="panel-heading">
			<h3 class="panel-title">高度な設定 新規登録</h3>
		</div>
		<table class="table table-hover ">
			<tbody>
				<tr>
					<td width="30%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*コンタクトセンターID</td>
					<td width="70%"><?php echo $this->Form->input('ccid', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*ホスト名</td>
					<td width="80%"><?php echo $this->Form->input('host_name', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*DNC Default LeadID</td>
					<td width="80%"><?php echo $this->Form->input('dnc_lead_id', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*DNC API URL</td>
					<td width="80%"><?php echo $this->Form->input('dnc_api_url', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*通録ファイル URL</td>
					<td width="80%"><?php echo $this->Form->input('voicelog_url', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*コール履歴 API URL</td>
					<td width="80%"><?php echo $this->Form->input('ch_api_url', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*コール履歴表示件数</td>
					<td width="80%"><?php echo $this->Form->input('limit', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*Manual Dial API URL</td>
					<td width="80%"><?php echo $this->Form->input('dial_api_url', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<!--<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*Ameyoパラメータ取得確認アラート</td>
					<td width="80%"><?php echo $this->Form->input('ameyo_alert_enabled', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'select', 'options' => $activeOpt, 'class'=>'form-control', 'empty'=>'------' )); ?></td>
				</tr>-->
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*コールバック通知時間（分）</td>
					<td width="80%"><?php echo $this->Form->input('callback_notice_time', array('label'=>false, 'required' => true,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<tr>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">備考</td>
					<td width="80%"><?php echo $this->Form->input('memo', array('label'=>false, 'required' => false,'div'=>false, 'type' => 'text', 'size' => '50', 'class'=>'form-control' )); ?></td>
				</tr>
				<!--<tr>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">登録者</td>
					<td width="18%"></td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">登録日時</td>
					<td width="18%"></td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">更新者</td>
					<td width="18%"></td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">更新日時</td>
					<td width="18%"></td>
				</tr>-->
			</tbody>
		</table>
		<br />
		<div style="width:95%;" align="center">
			<button type="button" style="width:150px;height:30px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/core_settings/index/');?>';" class="btn-default btn-xs" >キャンセル</button>
			<?php echo $this->Form->submit('登　録', array('div'=>false, 'name' => 'add', 'type'=>'submit', 'style'=>'width:150px;height:30px;cursor:pointer', 'class'=>'btn-info btn-xs')); ?>
		</div>
		<br />
	</div>
<!--</div>-->
<?php echo $this->Form->end(); ?>
<br>
</div>


