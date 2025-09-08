<div class="mtQueuees view">
<h2><?php echo __('Mt Queue'); ?></h2>
	<dl>
		<dt><?php echo __('Id'); ?></dt>
		<dd>
			<?php echo h($mtQueue['MtQueue']['id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Item Name'); ?></dt>
		<dd>
			<?php echo h($mtQueue['MtQueue']['item_name']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Item Memo'); ?></dt>
		<dd>
			<?php echo h($mtQueue['MtQueue']['item_memo']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created'); ?></dt>
		<dd>
			<?php echo h($mtQueue['MtQueue']['created']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Created User Id'); ?></dt>
		<dd>
			<?php echo h($mtQueue['MtQueue']['created_user_id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Updated'); ?></dt>
		<dd>
			<?php echo h($mtQueue['MtQueue']['updated']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Updated User Id'); ?></dt>
		<dd>
			<?php echo h($mtQueue['MtQueue']['updated_user_id']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Deleted'); ?></dt>
		<dd>
			<?php echo h($mtQueue['MtQueue']['deleted']); ?>
			&nbsp;
		</dd>
		<dt><?php echo __('Deleted User Id'); ?></dt>
		<dd>
			<?php echo h($mtQueue['MtQueue']['deleted_user_id']); ?>
			&nbsp;
		</dd>
	</dl>
</div>
<div class="actions">
	<h3><?php echo __('Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__('Edit Mt Queue'), array('action' => 'edit', $mtQueue['MtQueue']['id'])); ?> </li>
		<li><?php echo $this->Form->postLink(__('Delete Mt Queue'), array('action' => 'delete', $mtQueue['MtQueue']['id']), null, __('Are you sure you want to delete # %s?', $mtQueue['MtQueue']['id'])); ?> </li>
		<li><?php echo $this->Html->link(__('List Mt Queuees'), array('action' => 'index')); ?> </li>
		<li><?php echo $this->Html->link(__('New Mt Queue'), array('action' => 'add')); ?> </li>
	</ul>
</div>
