<?php
App::uses('AppController', 'Controller');

ini_set ( 'memory_limit', '-1' );
ini_set ( "max_execution_time", 1200 );


/**
 * Customers Controller
 *
 * @property Customer $Customer
 * @property PaginatorComponent $Paginator
 */
class CustomersController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $uses = array('Customer','Contact','User','MtStatus');
	/*public $components = array(
		'Paginator',
		'Search.Prg' => array('commonProcess' => array('paramType' => 'querystring', 'filterEmpty' =>  true, )) );
	*/
	public $components = array('Paginator', 'Session', 'callbackNotification');
	public $presetVars = true;
	public $helpers = array( 'Html', 'Form', 'Csv');

/**
 * clearSession method
 *　
 * @return void
 */
 public function clearSession() {
	//クリアボタンクリック時
	//セッションを削除する
	$this->Session->delete('s_tel_only_cu');
	$this->Session->delete('s_name_kj_cu');
	$this->Session->delete('s_name_kn_cu');
	$this->Session->delete('s_addr_cu');
	//$this->Session->delete('s_sex_cu');
	//$this->Session->delete('s_birth_cu');
	$this->Session->delete('s_id_cu');
	$this->Session->delete('s_no_cu');
	$this->Session->delete('s_date_from_create_cu');
	$this->Session->delete('s_date_from_update_cu');
	$this->Session->delete('s_date_to_create_cu');
	$this->Session->delete('s_date_to_update_cu');
	$this->Session->delete('s_ex1');
	$this->Session->delete('s_ex2');
	$this->Session->delete('s_ex3');

	//indexへ戻る
	$this->redirect(array('action' => 'index'));
}
/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->setListValue();
		
		//検索ボタン押下時
		$conditions = null;
		if(isset($this->request->data['searching'])) {
			//$this->log($this->request->data,LOG_DEBUG);
			//検索条件
			$conditions = $this->request->data['Customer'];

			//まとめてセッションに値を設定する
			$this->Session->write(array(
				's_tel_only_cu'=> $conditions['s_tel_only_cu'],
				's_name_kj_cu'=> $conditions['s_name_kj_cu'],
				's_name_kn_cu'=> $conditions['s_name_kn_cu'],
				's_addr_cu'=> $conditions['s_addr_cu'],
				//'s_sex_cu'=> $conditions['s_sex_cu'],
				//'s_birth_cu'=> $conditions['s_birth_cu'],
				's_id_cu'=> $conditions['s_id_cu'],
				's_no_cu'=> $conditions['s_no_cu'],
				's_date_from_create_cu'=> $conditions['s_date_from_create_cu'],
				's_date_to_create_cu'=> $conditions['s_date_to_create_cu'],
				//'s_date_from_update_cu'=> $conditions['s_date_from_update_cu'],
				//'s_date_to_update_cu'=> $conditions['s_date_to_update_cu'],
				's_ex1'=> $conditions['s_ex1'],
				's_ex2'=> $conditions['s_ex2'],
				's_ex3'=> $conditions['s_ex3'],
			));
			//ページング移動後に条件を変えて再検索するとNotFoundエラーになる問題の回避策
			$this->redirect(array('action' => 'index'));
		}
		//初期表示または検索クリックでのリダイレクト後
		//セッション情報を条件として設定
		$conditions['s_tel_only_cu'] = $this->Session->read('s_tel_only_cu');
		$conditions['s_name_kj_cu'] = $this->Session->read('s_name_kj_cu');
		$conditions['s_name_kn_cu'] = $this->Session->read('s_name_kn_cu');
		$conditions['s_addr_cu'] = $this->Session->read('s_addr_cu');
		//$conditions['s_sex_cu'] = $this->Session->read('s_sex_cu');
		//$conditions['s_birth_cu'] = $this->Session->read('s_birth_cu');
		$conditions['s_id_cu'] = $this->Session->read('s_id_cu');
		$conditions['s_no_cu'] = $this->Session->read('s_no_cu');
		$conditions['s_date_from_create_cu'] = $this->Session->read('s_date_from_create_cu');
		$conditions['s_date_to_create_cu'] = $this->Session->read('s_date_to_create_cu');
		//$conditions['s_date_from_update_cu'] = $this->Session->read('s_date_from_update_cu');
		//$conditions['s_date_to_update_cu'] = $this->Session->read('s_date_to_update_cu');
		$conditions['s_ex1'] = $this->Session->read('s_ex1');
		$conditions['s_ex2'] = $this->Session->read('s_ex2');
		$conditions['s_ex3'] = $this->Session->read('s_ex3');
		//$this->log($conditions, 'debug');
		
		//検索結果取得
		$sql = $this->Customer->getQuery($conditions);
		// Paginateに渡すオプション
		$query = array(
			'order' => array('disp_no' => 'asc'),
			'limit' => 50,
			'extra' => array(
				'type' => $sql
			),
		);
		// ページ送り付きで取得
		$this->Paginator->settings = $query;
		$customers = $this->Paginator->paginate('Customer');  // モデル名を指定
		//$customers = $this->Customer->query($sql);
		$this->set(compact('customers'));

		//CSVダウンロードの場合
		if(isset($this->request->data['download'])) {
			$this->csv($customers);
		}

		//クリアボタンの場合
		if(isset($this->request->data['clear'])) {
			$this->clearSession();
			//$this->redirect(array('action' => 'index'));
		}

		//新規登録ボタンの場合
		if(isset($this->request->data['add'])) {
			$this->redirect(array('action' => 'add'));
		}

	}
	/**
	 * csv method
	 *
	 * @return void
	 */
	public function csv($results = null){

		//ファイル名は、年-月-日.csv
		$filename = '顧客情報_'.date('Y-m-d H:i:s').'.csv';
		//ＣＳＶの一行目
		$head = array(
						mb_convert_encoding('顧客ID', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('No', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('氏名', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('カナ', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('郵便番号', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('電話番号', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('電話番号（ハイフン無）', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('携帯番号', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('携帯番号（ハイフン無）', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('住所１', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('住所２', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('購入商品', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('店舗名', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('購入日', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('登録者', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('登録日時', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('更新者', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('更新日時', 'SJIS-win', 'UTF-8'),
					);

		$this->set(compact('filename','head','results'));

		//Ｖｉｅｗを表示
		$this->render('download');

	}
	/**
	 * jump method
	 *
	 * @return integer
	 */
	public function jump($phone = null){
		
		if (empty($phone)) {
			$this->redirect(array('action' => 'index'));
			//error
		}else{
			$this->setListValue();

			//検索実行
			$options = array('conditions' => array('deleted is null',
								'OR' => array(
									'tel_only' => $phone,
									'phone_only' => $phone,
							)));
			$results = $this->Customer->find('all', $options);
			$this->set('phone', $phone);
			
			if(count($results) == 0){//0件だったら、新規登録
				$this->auto_add($phone);
				$results = $this->Customer->find('all', $options);//再取得
			}

			//検索結果が1件だったら、該当顧客を表示
			if(count($results) == 1){
				$id = $results[0]['Customer']['id'];
				$this->redirect(array('controller'=> 'contacts', 'action' => 'add',$id));

			//1件以上の場合は、検索結果画面を表示
			}elseif(count($results) > 1) {

				$sql = "SELECT 
							`Customer`.*
						FROM `customers` AS `Customer` 
						WHERE `Customer`.`deleted` is null 
						and (`Customer`.`tel_only` like '%".$phone."%' 
						or `Customer`.`phone_only` like '%".$phone."%') ";

				// Paginateに渡すオプション
				$query = array(
					'limit' => 50,
					'extra' => array(
						'type' => $sql
					),
				);
				// ページ送り付きで取得
				$this->Paginator->settings = $query;
				$customers = $this->Paginator->paginate('Customer');  // モデル名を指定
				$this->set(compact('customers'));
				$this->render('index');
			
			//0件だったら、初期表示
			}else{
				$this->Session->setFlash(__('顧客情報が見つかりませんでした。電話番号：'.$phone), 'default', array('class' => 'flash_failure'));
				$this->redirect(array('action' => 'index'));
			}
		}
	}

	/**
	 * auto_add method
	 *
	 * @return integer
	 */
	public function auto_add($phone = null){
		//Homeのコール履歴の電話番号クリック時、顧客を自動登録する
		$latest_id = 0;
		if (empty($phone)){
			$this->log("エラーコード002;".$phone,LOG_DEBUG);
		}else{
			$this->Customer->create();
			
			$add = date('Y-m-d H:i:s');

			//2018/01/09 disp_no重複問題対応　⇒　桁数を増やす（ミリ秒3桁を追加）
			//$disp_no = date('ymdHis');
			$a=explode(".", (microtime(true) . ""));
			
			$disp_no = date('ymdHis').substr($a[1], 0, 3);

			$this->request->data['Customer']['created']=$add;
			$this->request->data['Customer']['created_user_id']=$this->Auth->user('id');
			$this->request->data['Customer']['updated']=$add;
			$this->request->data['Customer']['updated_user_id']=$this->Auth->user('id');
			$this->request->data['Customer']['disp_no']=$disp_no;//YYMMDDHHMMSS
			$this->request->data['Customer']['tel_only']=$phone;
	
			if ($this->Customer->save($this->request->data)) {
				$arr = $this->Customer->find('first',array('fields'=>array('id'),'conditions'=>array('deleted is null','disp_no'=>$disp_no)));
				$latest_id = $arr['Customer']['id'];
			}else{
				$this->log("エラーコード003;".$this->request->data,LOG_DEBUG);
			}
		}
		return $latest_id;
	}
	/**
	 * ameyo method
	 *
	 * @return void
	 */
	public function ameyo($campaign=null,$sessionId=null,$queueId=null,$queueName=null,$phone=null,$dstPhone=null,$customerId=null) {
		
		//初期化
		$this->Session->delete('campaign');
		$this->Session->delete('sessionId');
		$this->Session->delete('queueId');
		$this->Session->delete('queueName');
		$this->Session->delete('phone');
		$this->Session->delete('dstPhone');
		$this->Session->delete('customerId');

		//まとめてセッションに値を設定する
		$this->Session->write(array(
			'campaign'=> $campaign,
			'sessionId'=> $sessionId,
			'queueId'=> $queueId,
			'queueName'=> $queueName,
			'phone'=> $phone,
			'dstPhone'=> $dstPhone,
			'customerId'=> $customerId,
		));
		$this->log("campaign;".$campaign,LOG_DEBUG);
		$this->log("sessionId;".$sessionId,LOG_DEBUG);
		$this->log("queueId;".$queueId,LOG_DEBUG);
		$this->log("queueName;".$queueName,LOG_DEBUG);
		$this->log("phone;".$phone,LOG_DEBUG);
		$this->log("dstPhone;".$dstPhone,LOG_DEBUG);
		$this->log("customerId;".$customerId,LOG_DEBUG);

		///// 2017/12/18 池田追記 /////
		//非通知の場合、常に新規登録
		if ($phone == "unknown" || $phone == "anonymous"){
			//新規登録
			$id = $this->auto_add($phone);
			//Contacts/addへ遷移
			$this->Session->setFlash(__('新規顧客（非通知の電話番号）の自動登録を行いました。:'.$id), 'default', array('class' => 'flash_success'));
			$this->redirect(array('controller'=> 'contacts', 'action' => 'add',$id));
		}
		//電話番号存在チェック
		$options = array('conditions' => array('deleted is null','OR' => array('tel_only' => $phone,'phone_only' => $phone)));
		$results = $this->Customer->find('all', $options);
		if(count($results) == 0){//電話番号が存在しなければ新規登録
			//新規登録
			$id = $this->auto_add($phone);
			//Contacts/addへ遷移
			$this->Session->setFlash(__('新規顧客（未登録の電話番号）の自動登録を行いました。:'.$id), 'default', array('class' => 'flash_success'));
			$this->redirect(array('controller'=> 'contacts', 'action' => 'add',$id));
		}
		///// END /////

		if (empty($phone)) {
			$this->redirect(array('action' => 'index'));
			//error
		}else{

			$this->setListValue();

			//検索実行
			$options = array('conditions' => array('deleted is null',
								'OR' => array(
									'tel_only' => $phone,
									'phone_only' => $phone,
							)));
			
			$results = $this->Customer->find('all', $options);

			//$this->log(count($results),LOG_DEBUG);
			//$this->log($results,LOG_DEBUG);

			$this->set('phone', $phone);
			//$this->set('lead_name', $lead_name);
			//$this->log($lead_name,LOG_DEBUG);

			//検索結果が1件だったら、該当顧客を表示
			if( count($results) == 1 ){
				$id = $results[0]['Customer']['id'];
				$this->redirect(array('controller'=> 'contacts', 'action' => 'add',$id));
			}
			//1件以上の場合は、検索結果画面を表示
			elseif( count($results) > 1 ) {

				$sql = "SELECT 
							`Customer`.*
						FROM `customers` AS `Customer` 
						WHERE `Customer`.`deleted` is null 
						and (`Customer`.`tel_only` like '%".$phone."%' 
						or `Customer`.`phone_only` like '%".$phone."%') ";

				// Paginateに渡すオプション
				$query = array(
					'limit' => 50,
					'extra' => array(
						'type' => $sql
					),
				);
				// ページ送り付きで取得
				$this->Paginator->settings = $query;
				$customers = $this->Paginator->paginate('Customer');  // モデル名を指定
				//$customers = $this->Customer->query($sql);
				$this->set(compact('customers'));
				$this->render('index');
			}
			//0件だったら、初期表示
			else{
				$this->redirect(array('action' => 'index'));
				//$this->log("エラーコード001;".$phone.":".$lead_name,LOG_ERROR);
				$this->log("エラーコード001;".$phone,LOG_DEBUG);
			}
		}
	}



/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->Customer->exists($id)) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}

		//指定された顧客情報を取得
		$options = array('conditions' => array('Customer.' . $this->Customer->primaryKey => $id));
		$this->set('customer', $this->Customer->find('first', $options));

		//指定された顧客情報に紐づく対応履歴情報を取得
		$options = array('conditions' => array('customer_id = '. $id, 'Contact.deleted is null'),'order' => 'Contact.updated desc');
		$this->set('contacts', $this->Contact->find('all', $options));

		$this->setListValue();
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {

		//戻るボタンの場合
		if(isset($this->request->data['back'])) {
			$this->redirect(array('action' => 'index'));
		}

		if ($this->request->is('post')) {
			$this->Customer->create();

			$add = date('Y-m-d H:i:s');
			$this->request->data['Customer']['created']=$add;
			$this->request->data['Customer']['created_user_id']=$this->Auth->user('id');
			$this->request->data['Customer']['updated']=$add;
			$this->request->data['Customer']['updated_user_id']=$this->Auth->user('id');

			if ($this->Customer->save($this->request->data)) {
				$this->Session->setFlash(__('顧客情報の登録が完了しました。'), 'default', array('class' => 'flash_success'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('顧客情報の登録に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
			}
		}

		$this->setListValue();
	}

/**
 * edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function edit($id = null) {

		//戻るボタンの場合
		if(isset($this->request->data['back'])) {
			//$this->redirect(array('action' => 'view',$id));
			$this->redirect(array('controller'=>'contacts','action' => 'add',$id));
		}

		//削除ボタンの場合
		if(isset($this->request->data['delete'])) {
			$this->redirect(array('action' => 'delete',$id));
		}

		if (!$this->Customer->exists($id)) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}
		if ($this->request->is(array('post', 'put'))) {

			$updated = date('Y-m-d H:i:s');
			$this->request->data['Customer']['updated']=$updated;
			$this->request->data['Customer']['updated_user_id']=$this->Auth->user('id');

			if ($this->Customer->save($this->request->data)) {
				$this->Session->setFlash(__('顧客情報の更新が完了しました。'), 'default', array('class' => 'flash_success'));
				//return $this->redirect(array('action' => 'view',$this->request->data['Customer']['id']));
				$this->redirect(array('controller'=>'contacts','action' => 'add',$id));
			} else {
				$this->Session->setFlash(__('顧客情報の更新に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
			}
		} else {
			$options = array('conditions' => array('Customer.' . $this->Customer->primaryKey => $id));
			$this->request->data = $this->Customer->find('first', $options);
		}

		$this->setListValue();
	}

/**
 * delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function delete($id = null) {
		$this->Customer->id = $id;
		if (!$this->Customer->exists()) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}
		//論理削除にしておく
		$this->Customer->create();

		$deleted = date('Y-m-d H:i:s');

		// 登録する内容を設定
		$data = array('Customer' =>
					array(
						'id' => $id,
						'deleted' => $deleted,
						'deleted_user_id' => $this->Auth->User('id'),
					)
				);

		// 登録する項目（フィールド指定）
		$fields = array('id', 'deleted','deleted_user_id');

		if($this->Customer->save($data, false, $fields)){

			//紐づく対応履歴を削除する(論理削除)
			$sql = "update contacts 
						set deleted = '".$deleted."', 
							deleted_user_id = ".$this->Auth->User('id')."
							where customer_id = '".$id."'";
			//クエリ実行
			$this->Customer->query($sql);
			$affected = $this->Customer->getAffectedRows();

			$this->Session->setFlash(__('顧客情報と'.$affected.'件の対応履歴の削除が完了しました。'), 'default', array('class' => 'flash_success'));
		}else{
			$this->Session->setFlash(__('顧客情報の削除に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}

		return $this->redirect(array('action' => 'index'));
	}


	function setListValue(){

		//再コール日時チェック、警告表示
		$warning = $this->callbackNotification->getNumOfWarning();

		//有効無効リスト
		$activeOpt = array('0'=>'無効','1'=>'有効');
		//性別リスト
		$sexOpt = array('1'=>'男性','2'=>'女性');
		//作業者
		$opeOpt = $this->User->find('list',array('fields'=>array('id','user_name'),'conditions'=>array('deleted is null'), 'order'=>array('disp_cd') ));
		$allUsersOpt = $this->User->find('list',array('fields'=>array('id','user_name'), 'order'=>array('deleted,disp_cd') ));
		//ステータス
		$statusOpt = $this->MtStatus->find('list',array('fields'=>array('id','item_name'),'conditions'=>array('active_flg'=>1), 'order'=>array('disp_cd') ));
		
		$this->set(compact( 'warning','activeOpt','sexOpt','opeOpt','allUsersOpt','statusOpt'  ));

	}

}
