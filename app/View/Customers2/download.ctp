<?php

	//$this->log($head, LOG_DEBUG);

	$this->Csv->addRow($head);	// 一行目データ

	// controllerから渡されたデータを追加
	foreach ( $results as $val ) {
		//$this->Csv->addRow();

		$this->Csv->addField($val['Customer']['id']);							// ID
		$this->Csv->addField($val['Customer']['disp_no']);						// No.
		$this->Csv->addField($val['Customer']['name_kj']);						// 氏名
		$this->Csv->addField($val['Customer']['name_kn']);						// カナ
		$this->Csv->addField($val['Customer']['zip_cd']);						// 郵便番号
		$this->Csv->addField($val['Customer']['tel']);							// 電話番号
		$this->Csv->addField("'".$val['Customer']['tel_only']);					// 電話番号ハイフン無
		$this->Csv->addField($val['Customer']['phone']);						// 携帯番号
		$this->Csv->addField("'".$val['Customer']['phone_only']);				// 携帯番号ハイフン無
		$this->Csv->addField($val['Customer']['addr1']);						// 住所１
		$this->Csv->addField("'".$val['Customer']['addr2']);					// 住所２
		$this->Csv->addField($val['Customer']['ex1']);							// 商品名
		$this->Csv->addField($val['Customer']['ex2']);							// 店舗名
		$this->Csv->addField($val['Customer']['ex3']);							// 購入日

		//$this->Csv->addField($val['Customer']['birth']);						// 生年月日
		/*if(empty($val['Customer']['sex']) ){
			$this->Csv->addField("");											// 性別
		}else{
			$this->Csv->addField($sexOpt[$val['Customer']['sex']]);				// 性別
		}*/
		
		
		if(empty($val['Customer']['created_user_id']) ){
			$this->Csv->addField("");											// 登録者
		}else{
			$this->Csv->addField($opeOpt[$val['Customer']['created_user_id']]);	// 登録者
		}
		$this->Csv->addField($val['Customer']['created']);						// 登録日

		if(empty($val['Customer']['updated_user_id'])){
			$this->Csv->addField("");											// 登録者
		}else{
			$this->Csv->addField($opeOpt[$val['Customer']['updated_user_id']]);	// 更新者
		}
		$this->Csv->addField($val['Customer']['updated']);						// 更新日

		/*if(empty($val['Customer']['deleted_user_id'])){
			$this->Csv->addField("");											// 登録者
		}else{
			$this->Csv->addField($opeOpt[$val['Customer']['deleted_user_id']]);	// 削除者
		}
		$this->Csv->addField($val['Customer']['deleted']);*/

		$this->Csv->endRow();
	}

	$filename = mb_convert_encoding($filename, 'SJIS-win', 'UTF-8');

	// ファイル名設定
	$this->Csv->setFilename( $filename );

	//$this->log($filename, LOG_DEBUG);

	// 文字コードをUTF-8からSJISに変換して出力。
	//echo $this->Csv->render(true, 'sjis-win', 'utf-8');
	echo $this->Csv->render(true, 'SJIS-win', 'utf-8');

	exit;

?>