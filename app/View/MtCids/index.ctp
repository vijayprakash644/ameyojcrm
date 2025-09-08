<?php echo $this->Html->css('cdn.datatables.netbuttons_1.3.1_cssbuttons.bootstrap.min'); ?>
<?php echo $this->Html->css('cdn.datatables.net_1.10.16_cssdataTables.bootstrap.min'); ?>
<?php //echo $this->Html->css('maxcdn.bootstrapcdn.combootstrap_3.3.7_cssbootstrap.min'); ?>

<?php echo $this->Html->script('cdn.datatables.net_1.10.16_jsjquery.dataTables.min'); ?>
<?php echo $this->Html->script('cdn.datatables.net_1.10.16_jsdataTables.bootstrap.min'); ?>
<?php echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsdataTables.buttons.min'); ?>
<?php echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsbuttons.bootstrap.min'); ?>
<?php //echo $this->Html->script('cdnjs.cloudflare.com_ajax_libs_jszip_3.1.3_jszip.min'); ?>
<?php //echo $this->Html->script('cdn.rawgit.combpampuch_pdfmake_0.1.27_build_pdfmake.min'); ?>
<?php //echo $this->Html->script('cdn.rawgit.combpampuch_pdfmake_0.1.27_build_vfs_fonts'); ?>
<?php echo $this->Html->script('cdn.datatables.netbuttons_1.4.1_jsbuttons.html5.min'); ?>
<?php //echo $this->Html->script('cdn.datatables.netbuttons_1.4.1_jsbuttons.print.min.js'); ?>
<?php //echo $this->Html->script('cdn.datatables.net_buttons_1.4.1_jsbuttons.colVis.min'); ?>
<?php echo $this->Html->script('cdn.datatables.net_plug-ins_1.10.16_sorting_currency'); ?>

<!--<div class="container">-->
	<div class="panel panel-primary">
		<div class="panel-heading">
			<h3 class="panel-title">発信者番号一覧</h3>
		</div>
		<?php //var_dump($mtCuscons) ?>
		<table id="dt" class="table table-striped table-hover ">
			<thead>
				<tr height="35" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">
					<td width="4%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">ID</td>
					<td width="9%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">ｷｬﾝﾍﾟｰﾝID</td>
					<td width="20%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">名称</td>
					<td width="11%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">発信者番号</td>
					<td width="8%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">並び順</td>
					<td width="9%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">更新者</td>
					<td width="12%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">更新日時</td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">備考</td>
					<!--<td width="6%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa">Link</td>-->
					<td width="6%" style="vertical-align:middle;color:#ffffff;" bgcolor="#20b2aa" class="actions"><?php echo __('操作'); ?></td>
				</tr>
			</thead>
			<tbody>	
				<?php foreach ($mtCids as $row): ?>
				<tr>
					<td><?php echo h($row['MtCid']['id']); ?>&nbsp;</td>
					<td><?php echo h($row['MtCid']['campaign_id']); ?>&nbsp;</td>
					<td><?php echo h($row['MtCid']['item_name']); ?>&nbsp;</td>
					<td><?php echo h($row['MtCid']['cid']); ?>&nbsp;</td>
					<td><?php echo h($row['MtCid']['disp_cd']); ?>&nbsp;</td>
					<td><?php if (!empty($opeOpt[$row['MtCid']['updated_user_id']])){ echo h($opeOpt[$row['MtCid']['updated_user_id']]);} ?>&nbsp;</td>
					<td><?php echo h(substr($row['MtCid']['updated'],0,16)); ?>&nbsp;</td>
					<td><?php echo h($row['MtCid']['item_memo']); ?>&nbsp;</td>
					<?php
						//$url = "https://ipphone-selfpage.kddi.jp/cgi-bin/cust_h/daa_vologin.cgi";
						//$url = "https://deluxe-access.kddi.ne.jp/FC/customer";
						//$url = "https://www.freedialnavidial.jp/entrance.html";
					?>
					<!--<td bgcolor="#20b2aa"><a href="#" id="link" onClick="openUrl('<?php echo $url;?>','<?php echo $row['MtCid']['user_id'];?>','<?php echo $row['MtCid']['password'];?>')">参照</a></td>-->
					<td style="vertical-align:middle;color:#000000;" bgcolor="#20b2aa" class="actions">
						<?php echo $this->Html->link(__('編集'), array('action' => 'edit', $row['MtCid']['id'])); ?>
						<?php echo $this->Form->postLink(__('削除'), array('action' => 'delete', $row['MtCid']['id']), null, __('本当に削除してもよろしいですか?  ID:%s', $row['MtCid']['id'])); ?>
					</td>
				</tr>
				<?php endforeach; ?>
			</tbody>
			
		<?php //echo var_dump($MtCuscon);  ?>
		</table>
		<!--
		<div style="width:100%" align="center" class="paginateLinks btn_margin">
			<ul class="pagination pagination-sm">
				<li><?php echo $this->Paginator->first('<< ' . __('', true), array(), null, array('class'=>'disabled'));?></li>
				<li><?php echo $this->Paginator->prev('前へ ' . __('', true), array(), null, array('class'=>'disabled'));?></li>
				<li><?php echo $this->Paginator->numbers(array('separator'=>'')); ?></li>
				<li><?php echo $this->Paginator->next(__('次へ', true) . '', array(), null, array('class' => 'disabled'));?></li>
				<li><?php echo $this->Paginator->last(__('', true) . '>>', array(), null, array('class' => 'disabled'));?></li>
			</ul>
		</div>
		-->
		<br>
		<br>
		<div style="width:100%;margin-bottom:5px;margin-top:5px;" align="center" class="btn_margin">
			<button type="button" style="width:150px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/Settings/index/');?>';" class="btn-default btn-xs" >戻る</button>
			<button style="width:150px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/MtCids/add/' );?>';" class="btn-info btn-xs" >追加</button>
		</div>

	</div>
<!--</div>-->
	<script>
		var dt = new Date();
		var year = dt.getFullYear();//年
		var month = dt.getMonth()+1;//月　1月が0、12月が11。そのため+1をする。
		var date = dt.getDate();//日
		var hours = dt.getHours();//時
		var minutes = dt.getMinutes();//分
		var current_time = ""+year+month+date+hours+minutes;
		
		$(document).ready(function() {
			var dt = $('#dt').DataTable( {
					autoWidth: false,
					pageLength: 20,
					lengthChange: false,
					language: 
						{
							url: "//cdn.datatables.net/plug-ins/3cfcc339e89/i18n/Japanese.json"
						},
					//dom : "<'header_area'<'#header_left'B>f>t<'footer_area'<'#footer_left'i>p>",
					//dom : "<lBf<t>ip>",
					dom: '<"pull-left"f><"pull-right"Bl>ti<"pull-left"p>',
					order: [[1, "asc" ],[4, "asc"]], //「キャンペーンID」「並び順」の昇順
					columnDefs: [
						{ type: 'currency', targets: [0] }, // targetsにはCurrencyでソートしたい列のインデックスを渡します
						{ type: 'currency', targets: [1] },
						{ type: 'currency', targets: [4] },
					],
					buttons: [
						{
							extend: 'excelHtml5',
							text: 'Excel DL',
							className: 'green',
							title: '発信者番号'+'_'+current_time ,
							exportOptions: {
								columns: ':visible',
								/*format: {
									//電話番号の0落ち対策
									body: function (data, row, column, node) {
										return (column == 5 || column == 6) ? '\"'+data+'\"' : data;
									}
								}*/
							}
						},
						//{ extend: 'colvis', text: 'カラム選択', className: 'darkslategray'}
					]
				} )

			//dt.buttons().container()
			//.appendTo( '#dt_wrapper .col-md-6:eq(0)' );
			$('.dataTables_filter').addClass('pull-left');

		});
	</script>


