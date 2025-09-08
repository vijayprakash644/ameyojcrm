<!--<div class="container">-->
	<div class="panel panel-primary">
		<div style="background-color:#d43f3a" class="panel-heading">
			<h3 class="panel-title">高度な設定</h3>
		</div>
		<?php //var_dump($mtCuscons) ?>
		<br>
		<table class="table table-striped table-hover ">
			<?php //foreach ($coreSettings as $row): ?>
			<tr>
				<td width="25%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">コンタクトセンターID</td>
				<td><?php if (!empty($coreSettings)){echo h($coreSettings[0]['CoreSetting']['ccid']);} ?>&nbsp;</td>
			</tr>
			<tr>
				<td width="25%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">ホスト名</td>
				<td><?php if (!empty($coreSettings)){echo h($coreSettings[0]['CoreSetting']['host_name']);} ?>&nbsp;</td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">DNC Default LeadID</td>
				<td><?php if (!empty($coreSettings)){echo h($coreSettings[0]['CoreSetting']['dnc_lead_id']);} ?>&nbsp;</td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">DNC API URL</td>
				<td><?php if (!empty($coreSettings)){echo h($coreSettings[0]['CoreSetting']['dnc_api_url']);} ?>&nbsp;</td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">通録ファイル URL</td>
				<td><?php if (!empty($coreSettings)){echo h($coreSettings[0]['CoreSetting']['voicelog_url']);} ?>&nbsp;</td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">コール履歴 API URL</td>
				<td><?php if (!empty($coreSettings)){echo h($coreSettings[0]['CoreSetting']['ch_api_url']);} ?>&nbsp;</td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">コール履歴表示件数</td>
				<td><?php if (!empty($coreSettings)){echo h($coreSettings[0]['CoreSetting']['limit']);} ?>&nbsp;</td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">Manual Dial API URL</td>
				<td><?php if (!empty($coreSettings)){echo h($coreSettings[0]['CoreSetting']['dial_api_url']);} ?>&nbsp;</td>
			</tr>
			<!--<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">Ameyoパラメータ取得確認アラート</td>
				<td><?php if (!empty($coreSettings)){if (!empty($activeOpt[$coreSettings[0]['CoreSetting']['ameyo_alert_enabled']])){ echo h($activeOpt[$coreSettings[0]['CoreSetting']['ameyo_alert_enabled']]);}} ?>&nbsp;</td>
			</tr>-->
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">コールバック通知時間（分）</td>
				<td><?php if (!empty($coreSettings)){echo h($coreSettings[0]['CoreSetting']['callback_notice_time']);} ?>&nbsp;</td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">備考</td>
				<td><?php if (!empty($coreSettings)){echo h($coreSettings[0]['CoreSetting']['memo']);} ?>&nbsp;</td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">更新者</td>
				<td><?php if (!empty($coreSettings)){ if (!empty($opeOpt[$coreSettings[0]['CoreSetting']['updated_user_id']])){ echo h($opeOpt[$coreSettings[0]['CoreSetting']['updated_user_id']]);}} ?>&nbsp;</td>
			</tr>
			<tr>
				<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">更新日時</td>
				<td><?php if (!empty($coreSettings)){echo h(substr($coreSettings[0]['CoreSetting']['updated'],0,16));} ?>&nbsp;</td>
			</tr>
			
			<?php //endforeach; ?>
		</table>	

		<?php
			$id = null;
			if (!empty($coreSettings)){
				$id = $coreSettings[0]['CoreSetting']['id'];
			}
		?>
		<div style="width:100%;margin-bottom:5px;margin-top:5px;" align="center" class="btn_margin">
			<button type="button" style="width:150px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/Settings/index/');?>';" class="btn-default btn-xs" >戻る</button>
			<?php if (empty($coreSettings)){?>
			<button style="width:150px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/CoreSettings/add/');?>';" class="btn-info btn-xs" >追加</button>
			<?php }?>
			<?php if (count($coreSettings)>0){?>
				<button style="width:150px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/CoreSettings/edit/'.$id );?>';" class="btn-warning btn-xs" >編集</button>
			<?php }?>
		</div>

	</div>