<?php
ini_set('memory_limit', '2G');
ini_set("max_execution_time",1200);

require_once('../Vendor/phpexcel/Classes/PHPExcel.php');
require_once('../Vendor/phpexcel/Classes/PHPExcel/IOFactory.php');


App::uses('AppController', 'Controller');
/**
 * Settings Controller
 *
 * @property Setting $Setting
 * @property PaginatorComponent $Paginator
 */
class ImportsController extends AppController {

/**
 * Components
 *
 * @var array
 */
	//public $components = array('Paginator');
	public $uses = array('Customer');

/**
 * index method
 *
 * @return void
 */
	public function import($type = null) {

		if (empty($this->data)) {
			$this->Session->setFlash(__('不正なファイルです。'), 'default', array('class' => 'flash_failure'));
			$this->redirect(array('controller' => 'settings', 'action' => 'index'));
		}
		/*if (empty($this->data['Import']['result']['tmp_name'])) {
			$this->Session->setFlash(__('ファイルを選択してください。'), 'default', array('class' => 'flash_failure'));
			$this->redirect(array('controller' => 'settings', 'action' => 'index'));
		}*/
		
		$file = $this->data['Import']['result']['tmp_name'];
		$reader = PHPExcel_IOFactory::createReader('Excel2007');
		$xl = $reader->load($file);
		$xl->setActiveSheetIndex(0);
		$sheet = $xl->getActiveSheet();

		$rowMax = $sheet->getHighestRow();
		$colMax = $sheet->getHighestColumn();
		$colsno = PHPExcel_Cell::columnIndexFromString($colMax);
		$data = array();
		$bulkdata = array();

		$this->loadModel('Import');

		$insertCnt = 0;
		$updateCnt = 0;

		$import_time = date('Y-m-d H:i:s');


		$type = $this->request->data['Import']['pattern'];

		//$this->log($type,LOG_DEBUG);

		//名簿新規タイプの場合
		if($type == 1){

			$this->log("A",LOG_DEBUG);

			for ($i = 2; $i <= $rowMax; $i++) {
			//for ($i = 2; $i <= 10; $i++) {

				$colData = array();
				$this->Customer->create();

				for ($j = 0; $j < $colsno; $j++) {
					$colstr = PHPExcel_Cell::stringFromColumnIndex($j);
					$cell = $sheet->getCell($colstr.$i);
					$cellValue = $cell->getValue();
					$colData[] = $cellValue;

					//No（施行番号）
					if($j==0){
						$this->request->data['Customer']['disp_no']=$cellValue;
						$bulkdata[$i-2]['disp_no'] = $cellValue;
					}
					//お名前
					elseif($j==1){
						$this->request->data['Customer']['name_kj']=$cellValue;
						$bulkdata[$i-2]['name_kj'] = $cellValue;
					}
					//カナ
					elseif($j==2){
						$this->request->data['Customer']['name_kn']=$cellValue;
						$bulkdata[$i-2]['name_kn'] = $cellValue;
					}
					//生年月日
					/*elseif($j==3){
						//「'」を除去
						$serial = str_replace("'", '', $cellValue);
						//エクセル日付（シリアル値）を日付に変換
						$str = date('Y-m-d', ($serial - 25569) * 60 * 60 * 24);

						/*if(!preg_match('/^([1-9][0-9]{3})\-(0[1-9]{1}|1[0-2]{1})\-(0[1-9]{1}|[1-2]{1}[0-9]{1}|3[0-1]{1})$/', $str)){
							$this->Session->setFlash(__('生年月日の形式が正しくありません。: '.$str), 'default', array('class' => 'flash_failure'));
							$this->redirect(array('controller' => 'settings', 'action' => 'index'));
						}*/
					/*
						$this->request->data['Customer']['birth']=$str;
						$bulkdata[$i-2]['birth'] = $str;
					}*/
					//郵便番号
					elseif($j==3){
						$this->request->data['Customer']['zip_cd']=$cellValue;
						$bulkdata[$i-2]['zip_cd'] = $cellValue;
					}
					//施主住所１
					elseif($j==4){
						
						if(!empty($cellValue)){
							$str = mb_convert_kana($cellValue, "AKNRSV",'UTF-8');
							//改行を除去
							$str = str_replace(array("\r\n","\n","\r"), '', $str);
							//全角スペースを除去
							$str = str_replace(array("　"," "), '', $str);

							$this->request->data['Customer']['addr1']=$str;
							$bulkdata[$i-2]['addr1'] = $cellValue;
						}else{
							$this->request->data['Customer']['addr1']=$cellValue;
							$bulkdata[$i-2]['addr1'] = $cellValue;
						}
					}
					//施主住所２
					elseif($j==5){
						$str = $cellValue;
						//改行を除去
						$str = str_replace(array("\r\n","\n","\r"), '', $str);
						//全角スペースを除去
						$str = str_replace(array("　"," "), '', $str);

						$this->request->data['Customer']['addr2']=$str;
						$bulkdata[$i-2]['addr2'] = $cellValue;
					}
					//電話番号
					elseif($j==6){
						$this->request->data['Customer']['tel']=$cellValue;
						$bulkdata[$i-2]['tel'] = $cellValue;

						//電話番号（ハイフン無）
						$str = $cellValue;
						//ハイフンを除去
						$str = str_replace(array("-",""), '', $str);
						$this->request->data['Customer']['tel_only']=$str;
						$bulkdata[$i-2]['tel_only'] = $str;

					}
					//携帯電話
					elseif($j==7){
						$this->request->data['Customer']['phone']=$cellValue;
						$bulkdata[$i-2]['phone'] = $cellValue;

						//携帯電話（ハイフン無）
						$str = $cellValue;
						//ハイフンを除去
						$str = str_replace(array("-",""), '', $str);

						$this->request->data['Customer']['phone_only']=$str;
						$bulkdata[$i-2]['phone_only'] = $str;
					}
					//購入商品
					elseif($j==8){
						$this->request->data['Customer']['ex1']=$cellValue;
						$bulkdata[$i-2]['ex1'] = $cellValue;
					}
					//店舗名
					elseif($j==9){
						$this->request->data['Customer']['ex2']=$cellValue;
						$bulkdata[$i-2]['ex2'] = $cellValue;
					}
					//購入日
					elseif($j==10){
						$this->request->data['Customer']['ex3']=$cellValue;
						$bulkdata[$i-2]['ex3'] = $cellValue;

						//データの最後に追加
						$bulkdata[$i-2]['created'] = $import_time;
						$bulkdata[$i-2]['created_user_id'] = $this->Auth->user('id');
						$bulkdata[$i-2]['updated'] = $import_time;
						$bulkdata[$i-2]['updated_user_id'] = $this->Auth->user('id');
					}

					//住所３
					/*elseif($j==9){
						$str = $cellValue;
						//改行を除去
						$str = str_replace(array("\r\n","\n","\r"), '', $str);
						//全角スペースを除去
						$str = str_replace(array("　"," "), '', $str);
						//シングルクォーテーション変換
						$str = str_replace(array("'","\'"), '', $str);

						$this->request->data['Customer']['addr3']=$str;
						$bulkdata[$i-2]['addr3'] = $str;


					}*/
				}

				$this->log($i,LOG_DEBUG);

			}

			$this->log($bulkdata,LOG_DEBUG);

		}
		//名簿オーナーの場合
		elseif( $type == 2){

			//$this->log("B",LOG_DEBUG);

			for ($i = 2; $i <= $rowMax; $i++) {
			//for ($i = 2; $i <= 2; $i++) {

				$colData = array();
				$this->Customer->create();

				for ($j = 0; $j < $colsno; $j++) {
					$colstr = PHPExcel_Cell::stringFromColumnIndex($j);
					$cell = $sheet->getCell($colstr.$i);
					$cellValue = $cell->getValue();
					$colData[] = $cellValue;

					//名前
					if($j==0){
						$this->request->data['Customer']['name_kj']=$cellValue;
						$bulkdata[$i-2]['name_kj'] = $cellValue;
					}
					//住所１
					elseif($j==1){

						if(!empty($cellValue)){
							$str = mb_convert_kana($cellValue, "AKNRSV",'UTF-8');
							//改行を除去
							$str = str_replace(array("\r\n","\n","\r"), '', $str);
							//全角スペースを除去
							$str = str_replace(array("　"," "), '', $str);

							$this->request->data['Customer']['addr1']=$str;
							$bulkdata[$i-2]['addr1'] = $cellValue;
						}else{
							$this->request->data['Customer']['addr1']=$cellValue;
							$bulkdata[$i-2]['addr1'] = $cellValue;
						}
					}
					//住所３
					elseif($j==2){

						if(!empty($cellValue)){
							$str = mb_convert_kana($cellValue, "AKNRSV",'UTF-8');
							//改行を除去
							$str = str_replace(array("\r\n","\n","\r"), '', $str);
							//全角スペースを除去
							$str = str_replace(array("　"," "), '', $str);

							$this->request->data['Customer']['addr3']=$str;
							$bulkdata[$i-2]['addr3'] = $cellValue;
						}else{
							$this->request->data['Customer']['addr3']=$cellValue;
							$bulkdata[$i-2]['addr3'] = $cellValue;
						}
					}
					//築年数
					elseif($j==3){
						$this->request->data['Customer']['build']=$cellValue;
						$bulkdata[$i-2]['build'] = $cellValue;
					}
					//電話番号
					elseif($j==4){
						$this->request->data['Customer']['tel']=$cellValue;
						$bulkdata[$i-2]['tel'] = $cellValue;

						//電話番号（ハイフン無）
						$str = $cellValue;
						//ハイフンを除去
						$str = str_replace(array("-",""), '', $str);
						$this->request->data['Customer']['tel_only']=$str;
						$bulkdata[$i-2]['tel'] = $str;

					}
					//電話
					elseif($j==5){
						$this->request->data['Customer']['phone']=$cellValue;
						$bulkdata[$i-2]['phone'] = $cellValue;

						//電話（ハイフン無）
						$str = $cellValue;
						//ハイフンを除去
						$str = str_replace(array("-",""), '', $str);

						$this->request->data['Customer']['phone_only']=$str;
						$bulkdata[$i-2]['phone'] = $str;

						//データの最後に追加
						$bulkdata[$i-2]['created'] = $import_time;
						$bulkdata[$i-2]['created_user_id'] = $this->Auth->user('id');
						$bulkdata[$i-2]['updated'] = $import_time;
						$bulkdata[$i-2]['updated_user_id'] = $this->Auth->user('id');

					}
				}
			}
		}
		//名簿連番の場合
		elseif( $type == 3){

			//$this->log("C",LOG_DEBUG);

			for ($i = 2; $i <= $rowMax; $i++) {
			//for ($i = 2; $i <= 20; $i++) {

				$colData = array();
				$this->Customer->create();

				for ($j = 0; $j < $colsno; $j++) {
					$colstr = PHPExcel_Cell::stringFromColumnIndex($j);
					$cell = $sheet->getCell($colstr.$i);
					$cellValue = $cell->getValue();
					$colData[] = $cellValue;

					//勤務先
					if($j==0){
						$this->request->data['Customer']['']=$cellValue;
						$bulkdata[$i-2]['company_name'] = $cellValue;
					}
					//電話番号
					elseif($j==1){
						$this->request->data['Customer']['tel']=$cellValue;
						$bulkdata[$i-2]['tel'] = $cellValue;

						//電話番号（ハイフン無）
						$str = $cellValue;
						//ハイフンを除去
						$str = str_replace(array("-",""), '', $str);
						$this->request->data['Customer']['tel_only']=$str;
						$bulkdata[$i-2]['tel_only'] = $str;

						//データの最後に追加
						$bulkdata[$i-2]['created'] = $import_time;
						$bulkdata[$i-2]['created_user_id'] = $this->Auth->user('id');
						$bulkdata[$i-2]['updated'] = $import_time;
						$bulkdata[$i-2]['updated_user_id'] = $this->Auth->user('id');

					}
				}
			}
		}

		$this->log(count($bulkdata),LOG_DEBUG);

		$result = $this->Import->saveAllAtOnce($bulkdata,$type);
		$count = count($bulkdata);
		if ($result == true){
			$this->Session->setFlash(__($count.'件の登録＆更新が完了しました。'), 'default', array('class' => 'flash_success'));

			//$this->log($count,LOG_DEBUG);

		}else{
			$this->Session->setFlash(__('登録エラー'), 'default', array('class' => 'flash_failure'));
		}

		$this->redirect(array('controller' => 'settings', 'action' => 'index'));
	}


	//define( '_CHARSET', 'UTF-8' );

	function setPref( $mode ){
		$pref = array(
				1 => '北海道',
				2 => '青森県',
				3 => '岩手県',
				4 => '宮城県',
				5 => '秋田県',
				6 => '山形県',
				7 => '福島県',
				8 => '茨城県',
				9 => '栃木県',
				10 => '群馬県',
				11 => '埼玉県',
				12 => '千葉県',
				13 => '東京都',
				14 => '神奈川県',
				15 => '新潟県',
				16 => '富山県',
				17 => '石川県',
				18 => '福井県',
				19 => '山梨県',
				20 => '長野県',
				21 => '岐阜県',
				22 => '静岡県',
				23 => '愛知県',
				24 => '三重県',
				25 => '滋賀県',
				26 => '京都府',
				27 => '大阪府',
				28 => '兵庫県',
				29 => '奈良県',
				30 => '和歌山県',
				31 => '鳥取県',
				32 => '島根県',
				33 => '岡山県',
				34 => '広島県',
				35 => '山口県',
				36 => '徳島県',
				37 => '香川県',
				38 => '愛媛県',
				39 => '高知県',
				40 => '福岡県',
				41 => '佐賀県',
				42 => '長崎県',
				43 => '熊本県',
				44 => '大分県',
				45 => '宮崎県',
				46 => '鹿児島県',
				47 => '沖縄県'
		);

		if( $mode == 1 ){
			$pref[14] = '神奈川';
			$pref[30] = '和歌山';
			$pref[46] = '鹿児島';
		}
		return( $pref );
	}

	function prefFormat( $str = '' ){
		$address = '';
		if( strlen( $str ) > 0 ){
			$add         = $str;
			$prefListAll = setPref( 0 );
			$prefList3tx = setPref( 1 );
			$cutFirstAdd = mb_substr( $str, 0, 3, _CHARSET );
			$prefNo      = array_search( $cutFirstAdd, $prefList3tx );

			if( $prefNo > 0 && $prefNo <= count( $prefList3tx ) ){
				$prefLen = mb_strlen( $prefListAll[$prefNo], _CHARSET );
				$cutStr  = mb_substr( $str, 0, $prefLen, _CHARSET );

				if( $prefListAll[$prefNo] == $cutStr ){
					$add = mb_substr( $str, mb_strlen( $prefListAll[$prefNo], _CHARSET ), mb_strlen( $str, _CHARSET ), _CHARSET );
				}
			}

			$address = mb_convert_kana( $add, 'KVas', _CHARSET );
		}
		return( $address );
	}

}
