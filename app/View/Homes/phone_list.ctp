<html>
	<head>
		<meta HTTP-EQUIV="Content-type" CONTENT="text/html; charset=euc-jp">
		<!-- CSS -->
		<?php echo $this->Html->css('bootstrap'); ?>
		<?php echo $this->Html->css('bootstrap.min'); ?>
		<?php echo $this->Html->css('style'); ?>
		<?php echo $this->Html->css('bootstrap-datepicker.css'); ?>
		<link rel="stylesheet" type="text/css" href="<?php echo $this->webroot; ?>css/south-street/jquery-ui-1.10.2.custom.min.css" />
		<?php echo $this->Html->css('jquery.timepicker.css'); ?>
		<?php echo $this->Html->css('jquery.datetimepicker.min'); ?>
		
		<!-- JS -->
		<?php echo $this->Html->script('jquery'); ?>
		<?php echo $this->Html->script('jquery-ui'); ?>
		<?php echo $this->Html->script('jquery.ui.datepicker-ja'); ?>
		<?php echo $this->Html->script('jquery.timepicker'); ?>
		<?php echo $this->Html->script('jquery.datetimepicker.full'); ?>
		<?php echo $this->Html->script('jquery.datetimepicker.full.min'); ?>
		<?php echo $this->Html->script('jquery.datetimepicker.min'); ?>


		<?php echo $this->Html->css('cdn.datatables.netbuttons_1.3.1_cssbuttons.bootstrap.min'); ?>
		<?php echo $this->Html->css('cdn.datatables.net_1.10.16_cssdataTables.bootstrap.min'); ?>
		<?php //echo $this->Html->css('maxcdn.bootstrapcdn.combootstrap_3.3.7_cssbootstrap.min'); ?>
		
		<?php echo $this->Html->script('cdn.datatables.net_1.10.16_jsjquery.dataTables.min'); ?>
		<?php echo $this->Html->script('cdn.datatables.net_1.10.16_jsdataTables.bootstrap.min'); ?>
		<?php echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsdataTables.buttons.min'); ?>
		<?php echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsbuttons.bootstrap.min'); ?>
		<?php echo $this->Html->script('cdnjs.cloudflare.com_ajax_libs_jszip_3.1.3_jszip.min'); ?>
		<?php //echo $this->Html->script('cdn.rawgit.combpampuch_pdfmake_0.1.27_build_pdfmake.min'); ?>
		<?php //echo $this->Html->script('cdn.rawgit.combpampuch_pdfmake_0.1.27_build_vfs_fonts'); ?>
		<?php echo $this->Html->script('cdn.datatables.netbuttons_1.4.1_jsbuttons.html5.min'); ?>
		<?php //echo $this->Html->script('cdn.datatables.netbuttons_1.4.1_jsbuttons.print.min.js'); ?>
		<?php echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsbuttons.colVis.min'); ?>
		<?php echo $this->Html->script('cdn.datatables.net_plug-ins_1.10.16_sorting_currency'); ?>

	</head>
	<body>
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h3 class="panel-title">電話帳一覧</h3>
			</div>
			<?php //var_dump($mtCuscons) ?>
			<table id="dt" class="table table-striped table-hover ">
				<thead>
					<tr height="35" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">
						<td width="10%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">ID</td>
						<td width="40%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">名称</td>
						<td width="35%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">電話番号</td>
						<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa" class="actions"><?php echo __('操作'); ?></td>
					</tr>
				</thead>
				<tbody>	
					<?php foreach ($mtPhonelists as $row): ?>
					<tr>
						<td><?php echo h($row['MtPhonelist']['id']); ?></td>
						<td><?php echo h($row['MtPhonelist']['item_name']); ?></td>
						<td><?php echo h($row['MtPhonelist']['phone']); ?></td>
						<td style="vertical-align:middle;color:#000000;" bgcolor="#20b2aa" class="actions">
							<?php //echo $this->Html->link(__('編集'), array('action' => 'edit', $row['MtPhonelist']['id'])); ?>
						</td>
					</tr>
					<?php endforeach; ?>
				</tbody>
				
			<?php //echo var_dump($MtCuscon);  ?>
			</table>
			<br><br>
		</div>

		<script>
			$(document).ready(function() {
				var table = $('#dt').DataTable({
					//"dom": '<"pull-left"f><"pull-right"Bl>ti<"pull-left"p>',
					"dom": '<"pull-left"f><"pull-right"l>ti<"pull-left"p>',
					"order": [[ 0,"asc"]],
					"language": {
					"url": "//cdn.datatables.net/plug-ins/3cfcc339e89/i18n/Japanese.json"
					},
					"columnDefs": [ {
						"targets": -1,
						"data": null,
						"defaultContent": "<button class=\"sel_btn\">選択</button>"
					}]
				});
				$('#dt tbody').on( 'click', 'button', function () {
					var data = table.row( $(this).parents('tr') ).data();
					//Debug
					//alert( data[0] +":"+ data[1] );
					//親画面へ受け渡す
					window.opener.$('#HomeTel').val(data[2].trim());
					//画面（子画面）を閉じる
					window.close();
				});
			});
		</script>

	</body>
</html>