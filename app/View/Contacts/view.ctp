<script>
	$(function() {
		$.datetimepicker.setLocale('ja');
		$( ".datetimepicker" ).datetimepicker({
			format: 'Y-m-d H:i',
			defaultTime: '<?php echo date("H:00");?>',
			step: 30
		});
		var dateFormat = 'yy-mm-dd';
		$( ".datepicker" ).datepicker({
			changeMonth: true,
			changeYear: true,
			dateFormat: dateFormat,
		});
		//更新ボタンクリック時
		$('.EditButton').click(function(){validate();});

		//未入力チェック
		function validate(){
			var validate_code;
			var phone = $("#ContactPhone option:selected").val();
			var date = $("#ContactCallbackDatetime").val();
			var memo = $("#ContactMemo").val();

			var status = $("#ContactStatus option:selected").val();
			if (!status){
				alert('ステータスは必須項目です');
				return false;
			}

			if (!phone){validate_code = "1";}else{validate_code = "0";}
			if (!date){validate_code += "1";}else{validate_code += "0";}
			if (!memo){validate_code += "1";}else{validate_code += "0";}

			//入力チェック
			switch (validate_code) {
				case "000": break;
				case "111": break;
				case "001": break;
				case "110":
					alert('電話番号、再コール日時は必須項目です');
					return false;
				case "100":
					alert('電話番号は必須項目です');
					return false;
				case "101":
					alert('電話番号は必須項目です');
					return false;
				case "010":
					alert('再コール日時は必須項目です');
					return false;
				case "011":
					alert('再コール日時は必須項目です');
					return false;
			}

			if(window.confirm('対応履歴を登録します。よろしいですか？')){
				$('.form').submit();
			}else{
				return false;
			}
		}
	});
	 function openStoreList(){
                //var param = "openStoreList();
                window.open('../../homes/storeList/','','width=500,height=700');
        }
</script>


	<div class="panel panel-primary">
		<div class="panel-heading">
			<h3 class="panel-title">顧客詳細情報</h3><span style="float:right;margin-top:-20px"><button style="width:150px;cursor:pointer;" onclick="location.href='<?php echo $this->Html->url('/customers/edit/' . $customer['Customer']['id']);?>';" class="btn-warning btn-xs" >修　正</button></span>
		</div>
		<table class="table">
			<tbody>
				<tr>
					<td width="8%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">No.</td>
					<td width="20%"><?php echo h($customer['Customer']['disp_no']); ?></td>
					<td width="8%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">顧客ID</td>
					<td colspan="3"><?php echo h($customer['Customer']['id']); ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">お名前</td>
					<td><?php echo h($customer['Customer']['name_kj']); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">カナ</td>
					<td colspan="3"><?php echo h($customer['Customer']['name_kn']); ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">電話番号</td>
					<td><?php echo h($customer['Customer']['tel']); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">電話番号（-無）</td>
					<td><?php echo h($customer['Customer']['tel_only']); ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">携帯番号</td>
					<td><?php echo h($customer['Customer']['phone']); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">携帯番号（-無）</td>
					<td><?php echo h($customer['Customer']['phone_only']); ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">郵便番号</td>
					<td><?php echo h($customer['Customer']['zip_cd']); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">住所１</td>
					<td width="20%"><?php echo h($customer['Customer']['addr1']); ?></td>
					<td width="8%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">住所２</td>
					<td><?php echo h($customer['Customer']['addr2']); ?></td>
					<!--<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">住所３</td>
					<td><?php echo h($customer['Customer']['addr3']); ?></td>-->
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">商品名</td>
					<td><?php echo h($customer['Customer']['ex1']); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">店舗名</td>
					<td><?php echo h($customer['Customer']['ex2']); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">購入日</td>
					<td><?php echo h($customer['Customer']['ex3']); ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">備考</td>
					<td colspan="5"><?php echo h($customer['Customer']['remark']); ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">登録日</td>
					<td><?php echo h($customer['Customer']['created']); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">登録者</td>
					<td colspan="3"><?php if(!empty($allUsersOpt[$customer['Customer']['created_user_id']]) ) echo h($allUsersOpt[$customer['Customer']['created_user_id']]);  ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">更新日</td>
					<td><?php echo h($customer['Customer']['updated']); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">更新者</td>
					<td colspan="3"><?php if(!empty($allUsersOpt[$customer['Customer']['updated_user_id']]) ) echo h($allUsersOpt[$customer['Customer']['updated_user_id']]);  ?></td>
				</tr>
			</tbody>
		</table>
	</div>

	<a name="anc"></a>
	<div class="panel panel-primary">
		<div class="panel-heading">
			<h3 class="panel-title">履歴一覧</h3><span style="float:right;margin-top:-20px">検索結果<?php echo count($contacts); ?>件</span>
		</div>
		<table class="table table-striped table-hover ">
			<tbody>
				<tr>
					<td width="7%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">履歴番号</td>
					<td width="12%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">登録日時</td>
					<td width="25%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">ステータス</td>
					<td width="12%" style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">担当OP</td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#149c82">概要</td>
				</tr>
				<?php foreach ($contacts as $row): ?>
				<tr onDblClick="location.href='<?php echo $this->webroot; ?>contacts/view/<?php echo $row['Contact']['id']; ?> '" >
					<td style="vertical-align:middle;"><?php echo h($row['Contact']['id']); ?></td>
					<td style="vertical-align:middle;"><?php echo h(substr($row['Contact']['created'],0,16)); ?></td>
					<td style="vertical-align:middle;"><?php if(!empty($row['Contact']['status']) ) echo h($statusOpt[$row['Contact']['status']]); ?></td>
					<td style="vertical-align:middle;"><?php if(!empty($allUsersOpt[$row['Contact']['created_user_id']]) ) echo h($allUsersOpt[$row['Contact']['created_user_id']]); ?></td>
					<td style="vertical-align:middle;">
					<?php 
						if (mb_strlen($row['Contact']['summary']) > 30){
							echo h(mb_substr($row['Contact']['summary'],0,30))."..."; 
						}else{
							echo h($row['Contact']['summary']);
						}
					?>
					</td>
					<!--<td style="vertical-align:middle;">-->
					<?php 
						/*if (mb_strlen($row['Contact']['detail']) > 20){
							echo h(mb_substr($row['Contact']['detail'],0,20))."..."; 
						}else{
							echo h($row['Contact']['detail']);
						}*/
					?>
					</td>
					<!--<td style="vertical-align:middle;">-->
					<?php 
						/*
						if (mb_strlen($row['Contact']['remark']) > 15){
							echo h(mb_substr($row['Contact']['remark'],0,15))."..."; 
						}else{
							echo h($row['Contact']['remark']);
						}*/
					?>
					</td>
				</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

	<?php echo $this->Form->create('Contact',array('class' => 'form','controller' => 'contact', 'action' => 'edit'.'/'.$contact['Contact']['id'] ,'novalidate' => true)  ); ?>
	<?php //echo $this->Form->create('Contact',array('controller' => 'contact', 'action' => 'edit'.'/'.$contact['Contact']['id'])  ); ?>
	<?php echo $this->Form->input('id',array('type'=>'hidden','value'=>$contact['Contact']['id']));?>
	<?php echo $this->Form->input('customer_id',array('type'=>'hidden','value'=>$contact['Contact']['customer_id']));?>
	
	<div class="panel panel-warning">
		<div class="panel-heading">
			<h3 class="panel-title">対応履歴更新</h3>
		</div>

		<table class="table">
			<tbody>
				<tr>
					<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">概要 <button style="height:34px;width:80px;cursor:pointer;float:right" type="button" id="storelist" onClick="openStoreList()" class="btn-success btn-xs">店舗リスト</button></td>
					<td><?php echo $this->Form->input('summary', array('label'=>false, 'div'=>false, 'type' => 'text', 'class'=>'form-control if100', 'value'=>$contact['Contact']['summary'])); ?></td>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">ステータス</td>
					<td><?php echo $this->Form->input('status', array('label'=>false, 'div'=>false, 'type' => 'select', 'class'=>'form-control if100', 'value'=>$contact['Contact']['status'], 'options' => $statusOpt, 'empty'=>'-----' )); ?>
					<b><?php echo $this->Form->error('contact.statsu'); ?></b>
					</td>
				</tr>
				<!-- 項目「キュー名」を追加 by Ikeda on 2018/3/22 -->
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">年齢・性別</td>
					<td><?php echo $this->Form->input('queue_name', array('label'=>false, 'div'=>false, 'required' => false,'type' => 'select', 'value'=>$contact['Contact']['queue_name'], 'options' => $queueOpt, 'empty'=>'-----','class'=>'form-control if100')); ?></td>
					
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">商品案内</td>
					<td><?php echo $this->Form->input('product', array('label'=>false, 'div'=>false, 'required' => false,'type' => 'select', 'value'=>$contact['Contact']['product'], 'options' => $productOpt, 'empty'=>'-----','class'=>'form-control if100')); ?></td>
					
				</tr>
				<!-- End -->
				<tr>
					<td rowspan="12" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">対応内容</td>
					<td rowspan="12">
					<?php echo $this->Form->textarea("detail", array("cols"=>20, "rows"=>20, "class"=>"form-control if100",  "style"=>"width:100%", 'value'=>$contact['Contact']['detail'])); ?>
					<b><?php echo $this->Form->error('contact.detail'); ?></b>
					</td>
					<td rowspan="12" style="vertical-align:middle;color:#ffffff;" bgcolor="#ff8c00">メモ</td>
					<td rowspan="12">
					<?php echo $this->Form->textarea("remark", array("cols"=>20, "rows"=>20, "class"=>"form-control if100",  "style"=>"width:100%", 'value'=>$contact['Contact']['remark'])); ?>
					<b><?php echo $this->Form->error('contact.remark'); ?></b>
					</td>
				</tr>
				
			</tbody>
		</table>
		<?php 
			//再コール先電話番号プルダウンリスト作成
			/*$tel = $customer['Customer']['tel'];
			if (empty($tel)){
				$tel = $customer['Customer']['tel_only'];
			}
			$phone = $customer['Customer']['phone'];
			if (empty($tel)){
				$phone = $customer['Customer']['phone_only'];
			}
			$phoneNumberOpt = array($tel=>$tel,$phone=>$phone);*/
		?>
		<!--
		<div class="panel-heading">
			<h3 class="panel-title">再コール予約登録</h3>
		</div>
		<table class="table">
			<tbody>
				<tr>
					<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#dc143c">電話番号＊</td>
					<td><?php echo $this->Form->input('phone', array('label'=>false, 'div'=>false, 'type' => 'select', 'required' => true, 'options'=> $phoneNumberOpt, 'class'=>'if100 form-control', 'empty'=>'------')); ?></td>
					<td width="15%" style="vertical-align:middle;color:#ffffff;" bgcolor="#dc143c">再コール日時＊</td>
					<td><?php echo $this->Form->input('callback_datetime', array('label'=>false, 'div'=>false, 'type' => 'text', 'required' => true, 'class'=>'if100 form-control datetimepicker')); ?></td>
				</tr>
				<tr>
					<td style="vertical-align:middle;color:#ffffff;" bgcolor="#dc143c">再コールに関する<br>伝達事項</td>
					<td colspan="3">
						<?php echo $this->Form->textarea("memo", array("cols"=>40, "rows"=>3, "class"=>"form-control if100",  "style"=>"width:100%")); ?>
					</td>
				</tr>
			</tbody>
		</table>
		-->
		<div style="width:95%;margin-bottom:5px;margin-top:5px;" align="center" class="btn_margin">
			<?php 
			if ($_SESSION['Auth']['User']['auth'] != "0" ){
				echo $this->Form->submit('削　除', array('div'=>false, 'name' => 'delete', 'type'=>'submit', 'style'=>'width:150px;height:30px;cursor:pointer', 'class'=>'btn-danger btn-xs','onClick'=>'return confirm("対応履歴を削除します。よろしいですか？")'));
			}?>
			<?php //echo $this->Form->submit('更　新', array('div'=>false, 'name' => 'edit', 'type'=>'submit', 'style'=>'width:150px;height:30px;cursor:pointer', 'class'=>'btn-warning btn-xs','onClick'=>'return confirm("対応履歴を更新します。よろしいですか？")')); ?>
			<?php //echo $this->Form->submit('更　新', array('div'=>false, 'name' => 'edit', 'type'=>'submit', 'style'=>'width:150px;height:30px;cursor:pointer', 'class'=>'btn-warning btn-xs')); ?>
			<button style="width:150px;height:30px;cursor:pointer" type="button" class="btn-warning btn-xs EditButton" >更　新</button>
			<?php echo $this->Form->submit('新規登録', array('div'=>false, 'name' => 'add', 'type'=>'submit', 'style'=>'width:150px;height:30px;cursor:pointer', 'class'=>'btn-info btn-xs')); ?>
		</div>
	</div>
	<?php echo $this->Form->end(); ?>
</div>
<br><br>


