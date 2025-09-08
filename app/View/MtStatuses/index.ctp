<script>
$(function() {
    $( "#jquery-ui-sortable" ) . sortable();
    $( "#jquery-ui-sortable" ) . disableSelection();
    jQuery( '#submitSortable' ) . click( function() {
        var itemNames = '';
        var itemIDs = '';
        jQuery( '#jquery-ui-sortable li' ) . map( function() {
            itemNames += jQuery( this ) . text() + '\n';
            itemIDs += jQuery( this ) .children( 'span' ) . text() + '-';
        } );
        if( confirm( 'この順番で更新します。よろしいですか？' ) ){
            location . href = '<?php echo $this->webroot; ?>mt_statuses/sortupdate/' + itemIDs;
        }
    } );    
    
});
</script>

<style>
<!--
#jquery-ui-sortable {
	list-style-type: none;
	margin: 0;
	padding: 0;
	width: 50%;
}
#jquery-ui-sortable li {
	margin: 0 3px 3px 3px;
	padding: 0.3em;
	padding-left: 1em;
	font-size: 15px;
	font-weight: bold;
	cursor: move;
	border-radius: 4px;
}
-->
</style>

	<div class="panel panel-primary filterable">
		<div class="panel-heading">
			<h3 class="panel-title">ステータス一覧</h3>
		</div>
		<br />
		<ul id="jquery-ui-sortable">

			<?php foreach ($mtStatuses as $row): ?>

				<?php if( $row['MtStatus']['active_flg'] == 1 ){ ?>
					<li class="ui-state-default">
					<span><?php echo h($row['MtStatus']['id']); ?></span>&nbsp;&nbsp;&nbsp;<?php echo h($row['MtStatus']['item_name']); ?>&nbsp;&nbsp;&nbsp;(<?php echo h($activeOpt[$row['MtStatus']['active_flg']]); ?>)
					<button onclick="location.href='<?php echo $this->Html->url('/mt_statuses/edit/'. $row['MtStatus']['id'] );?>';" class="btn-success btn-xs" style="float:right;margin-top:-2px;">編集</button>
					</li>
				<?php }else{ ?>
					<li style="background-color:#dcdcdc;" >
					<span><?php echo h($row['MtStatus']['id']); ?></span>&nbsp;&nbsp;&nbsp;<?php echo h($row['MtStatus']['item_name']); ?>&nbsp;&nbsp;&nbsp;(<?php echo h($activeOpt[$row['MtStatus']['active_flg']]); ?>)
					<button onclick="location.href='<?php echo $this->Html->url('/mt_statuses/edit/'. $row['MtStatus']['id'] );?>';" class="btn-success btn-xs" style="float:right;margin-top:-2px;">編集</button>
					</li>
				<?php } ?>


			<?php endforeach; ?>
		</ul>
		<div style="width:50%;" align="center" class="btn_margin">
			<button type="button" style="height:30px;width:150px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/Settings/index/');?>';" class="btn-default btn-xs" >戻る</button>
			<button onclick="location.href='<?php echo $this->Html->url('/mt_statuses/add/');?>';" class="btn-info btn-xs" style="width:150px;height:30px;cursor:pointer">新規登録</button>
			<input type="button" id="submitSortable" value="表示順序を変更" class="btn-default btn-xs" style="width:150px;height:30px;">
		</div>
	</div>
</div>


