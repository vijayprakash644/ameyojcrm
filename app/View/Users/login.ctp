
<br />
<br />
<br />
<br />
<br />
<div style="width:100%;" align="center" class="login">

	<img src="<?php echo $this->webroot; ?>img/logo.gif" />
	<br />
	<br />
	<div class="panel panel-info" style="width:50%;">
		<div class="panel-heading">
			<h3 class="panel-title">ログイン</h3>
		</div>
		<?php echo $this->Form->create('User');?>
		<table class="table">
			<tbody>
				<tr>
					<td width="25%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">ユーザＩＤ</td>
					<td width="25%"><?php echo $this->Form->input('loginid', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control')); ?></td>
					<td width="25%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">パスワード</td>
					<td width="25%"><?php echo $this->Form->input('password', array('label'=>false, 'div'=>false, 'type' => 'password', 'class'=>'form-control')); ?></td>
				</tr>
			</tbody>
		</table>
		<div style="width:95%;margin-bottom:5px;margin-top:5px;" align="center" class="btn_margin">
			<?php echo $this->Form->submit('ログイン', array('div'=>false, 'name' => 'login', 'type'=>'submit', 'style'=>'width:150px;height:30px;cursor:pointer')); ?>
		</div>
	<?php echo $this->Form->end(); ?>
	</div>


</div>
	<br />
	<br />
	<br />
	<br />
	<br />

