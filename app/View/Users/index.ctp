
	<div class="panel panel-primary">
		<div class="panel-heading">
			<h3 class="panel-title">ユーザ一覧</h3><span style="float:right;margin-top:-20px"><?php echo count($users); ?>件</span>
		</div>
		<table class="table table-striped table-hover ">
			<tbody>
				<tr>
					<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">ID</td>
					<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">氏名</td>
					<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">権限</td>
					<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">ログインＩＤ</td>
					<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">パスワード</td>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">登録日</td>
				</tr>
			</tbody>

<?php //echo var_dump($authOpt); ?>

			<?php foreach ($users as $row): ?>
			<tbody>
				<tr onDblClick="location.href='<?php echo $this->webroot; ?>users/edit/<?php echo $row['User']['id']; ?> '">
					<td style="vertical-align:middle;"><?php echo h($row['User']['disp_cd']); ?></td>
					<td style="vertical-align:middle;"><?php echo h($row['User']['user_name']); ?></td>
					<td style="vertical-align:middle;"><?php echo h($authOpt[$row['User']['auth']]); ?></td>
					<td style="vertical-align:middle;"><?php echo h($row['User']['loginid']); ?></td>
					<td style="vertical-align:middle;"><?php echo h($row['User']['password']); ?></td>
					<td style="vertical-align:middle;"><?php echo h($row['User']['created']); ?></td>
				</tr>
			</tbody>
			<?php endforeach; ?>
		<?php //echo var_dump($contacts);  ?>
		</table>
		<div style="width:95%;margin-bottom:5px;margin-top:5px;" align="center" class="btn_margin">
			<button style="width:150px;height:30px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/users/add/');?>';" class="btn-info btn-xs" >新規作成</button>
		</div>

	</div>


