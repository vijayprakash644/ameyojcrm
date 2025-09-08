
	<div class="panel panel-info">
		<div class="panel-heading">
			<h3 class="panel-title">ユーザ新規追加</h3>
		</div>
	<?php echo $this->Form->create('User',array('controller' => 'users', 'action' => 'add')); ?>
		<table class="table">
			<tbody>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*ID</td>
					<td><?php echo $this->Form->input('disp_cd', array('label'=>false, 'div'=>false, 'required' => 'true', 'type' => 'text', 'class'=>'form-control' )); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*氏名</td>
					<td><?php echo $this->Form->input('user_name', array('label'=>false, 'div'=>false, 'required' => 'true', 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%'  )); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*権限</td>
					<td><?php echo $this->Form->input('auth', array('label'=>false, 'div'=>false, 'required' => 'true', 'type' => 'select', 'class'=>'form-control', "style"=>"width:100%", 'options' => $authOpt, 'empty'=>'-----'  )); ?></td>
				</tr>
				<tr>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*ログインID</td>
					<td><?php echo $this->Form->input('loginid', array('label'=>false, 'div'=>false, 'required' => 'true', 'type' => 'text', 'class'=>'form-control', 'style'=>'width:100%', 'value'=>'' )); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">*パスワード</td>
					<td><?php echo $this->Form->input('password', array('label'=>false, 'div'=>false, 'required' => 'true', 'type' => 'password', 'class'=>'form-control', 'style'=>'width:100%', 'value'=>''  )); ?></td>
				</tr>
				<tr>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">登録者</td>
					<td width="18%"></td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">登録日時</td>
					<td width="18%"></td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">更新者</td>
					<td width="18%"></td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">更新日時</td>
					<td width="18%"></td>
				</tr>
			</tbody>
		</table>
		<div style="width:95%;margin-bottom:5px;margin-top:5px;" align="center" class="btn_margin">
			<button type="button" style="width:150px;height:25px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/users/index/');?>';" class="btn-default btn-xs" >キャンセル</button>	
			<?php echo $this->Form->submit('登　録', array('div'=>false, 'name' => 'add', 'type'=>'submit', 'style'=>'width:150px;height:25px;cursor:pointer', 'class'=>'btn-info btn-xs')); ?>
		</div>
	<?php echo $this->Form->end(); ?>
	</div>

