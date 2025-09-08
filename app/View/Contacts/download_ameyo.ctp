<?php

	//echo "aaaaa";

	//$this->log($head, LOG_DEBUG);

	$this->Csv->addRow($head);	// 一行目データ

	// controllerから渡されたデータを追加
	foreach ( $results as $val ) {
		//$this->Csv->addRow();

		$this->Csv->addField2($val['Customer']['tel_only']);						// 携帯番号ハイフン無
		
		$this->Csv->endRow();
	}

	$filename = mb_convert_encoding($filename, 'SJIS-win', 'UTF-8');

	// ファイル名設定
	$this->Csv->setFilename( $filename );

	//$this->log($filename, LOG_DEBUG);

	// 文字コードをUTF-8からSJISに変換して出力。
	echo $this->Csv->render(true, 'SJIS-win', 'utf-8');
	exit;

?>