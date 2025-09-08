
	<div class="panel panel-warning">
		<div class="panel-heading">
			<h3 class="panel-title">ユーザ情報更新</h3>
		</div>
	<?php echo $this->Form->create('User',array('controller' => 'users', 'action' => 'edit')); ?>
	<?php echo $this->Form->input('id',array('type'=>'hidden'));?>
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
					<td width="18%"><?php echo $opeOpt[$this->request->data['User']['created_user_id']]; ?></td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">登録日時</td>
					<td width="18%"><?php echo $this->request->data['User']['created']; ?></td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">更新者</td>
					<td width="18%"><?php echo $opeOpt[$this->request->data['User']['updated_user_id']]; ?></td>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#4169E1">更新日時</td>
					<td width="18%"><?php echo $this->request->data['User']['updated']; ?></td>
				</tr>
			</tbody>
		</table>
		<div style="width:95%;margin-bottom:5px;margin-top:5px;" align="center" class="btn_margin">
			<button type="button" style="width:150px;height:25px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/users/index/');?>';" class="btn-default btn-xs" >キャンセル</button>		
			<?php echo $this->Form->submit('削　除', array('div'=>false, 'name' => 'delete', 'type'=>'submit', 'style'=>'width:150px;cursor:pointer', 'class'=>'btn-danger btn-xs','onClick'=>'return confirm("削除します。よろしいですか？")')); ?>
			<?php echo $this->Form->submit('更　新', array('div'=>false, 'name' => 'edit', 'type'=>'submit', 'style'=>'width:150px;cursor:pointer', 'class'=>'btn-warning btn-xs')); ?>
		</div>
	<?php echo $this->Form->end(); ?>
	</div>

