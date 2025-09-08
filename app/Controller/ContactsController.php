<?php
App::uses('AppController', 'Controller');
/**
 * Contacts Controller
 *
 * @property Contact $Contact
 * @property PaginatorComponent $Paginator
 */
class ContactsController extends AppController {

/**
 * Components
 *
 * @var array
 */
	/*public $components = array(
		'Paginator',
		'Search.Prg' => array('commonProcess' => array('paramType' => 'querystring', 'filterEmpty' =>  true, )) );
	*/
	public $components = array('Paginator', 'Session', 'callbackNotification');
	public $uses = array('Contact','Customer','User','MtStatus','Callback','CoreSetting','MtQueue','MtProduct');
	public $presetVars = true;


/**
 * clearSession method
 *　
 * @return void
 */
 public function clearSession() {
	//クリアボタンクリック時
	//セッションを削除する
	$this->Session->delete('s_tel_only');
	$this->Session->delete('s_name_kj');
	$this->Session->delete('s_name_kn');
	//$this->Session->delete('s_sex');
	$this->Session->delete('s_addr');
	$this->Session->delete('s_created_user_id');
	$this->Session->delete('s_summary');
	$this->Session->delete('s_detail');
	$this->Session->delete('s_status');
	$this->Session->delete('s_date_from_create');
	$this->Session->delete('s_date_from_update');
	$this->Session->delete('s_date_to_create');
	$this->Session->delete('s_date_to_update');

	//indexへ戻る
	$this->redirect(array('action' => 'index'));
}

/**
 * index method
 *
 * @return void
 */
	public function index() {
/*
		$auth = $this->Auth->user('auth');
		$this->log($auth,LOG_DEBUG);
		if($auth == 9){
			//管理者ユーザログインの場合
			$this->paginate = array(
					'order' => array('updated'=>'desc','created'=>'desc'),
					'conditions'=> array('deleted is null'),
					'limit' => 20,
			);
		}else{
			//オペレータログインの場合
			$this->paginate = array(
					'order' => array('updated'=>'desc','created'=>'desc'),
					'conditions'=> array('deleted is null', 'created_user_id' =>$this->Auth->user('id') ),
					'limit' => 20,
			);

		}
*/
		//検索ボタン押下時
		$conditions = null;
		if(isset($this->request->data['searching'])) {
			//$this->log($this->request->data,LOG_DEBUG);
			//検索条件
			$conditions = $this->request->data['Contact'];

			//まとめてセッションに値を設定する
			$this->Session->write(array(
				's_tel_only'=> $conditions['s_tel_only'],
				's_name_kj'=> $conditions['s_name_kj'],
				's_name_kn'=> $conditions['s_name_kn'],
				//'s_sex'=> $conditions['s_sex'],
				's_addr'=> $conditions['s_addr'],
				's_created_user_id'=> $conditions['s_created_user_id'],
				's_summary'=> $conditions['s_summary'],
				's_detail'=> $conditions['s_detail'],
				's_status'=> $conditions['s_status'],
				's_date_from_create'=> $conditions['s_date_from_create'],
				's_date_from_update'=> $conditions['s_date_from_update'],
				's_date_to_create'=> $conditions['s_date_to_create'],
				's_date_to_update'=> $conditions['s_date_to_update'],
			));
			//ページング移動後に条件を変えて再検索するとNotFoundエラーになる問題の回避策
			$this->redirect(array('action' => 'index'));
		}
		//初期表示または検索クリックでのリダイレクト後
		//セッション情報を条件として設定
		$conditions['s_tel_only'] = $this->Session->read('s_tel_only');
		$conditions['s_name_kj'] = $this->Session->read('s_name_kj');
		$conditions['s_name_kn'] = $this->Session->read('s_name_kn');
		//$conditions['s_sex'] = $this->Session->read('s_sex');
		$conditions['s_addr'] = $this->Session->read('s_addr');
		$conditions['s_created_user_id'] = $this->Session->read('s_created_user_id');
		$conditions['s_summary'] = $this->Session->read('s_summary');
		$conditions['s_detail'] = $this->Session->read('s_detail');
		$conditions['s_status'] = $this->Session->read('s_status');
		$conditions['s_date_from_create'] = $this->Session->read('s_date_from_create');
		$conditions['s_date_from_update'] = $this->Session->read('s_date_from_update');
		$conditions['s_date_to_create'] = $this->Session->read('s_date_to_create');
		$conditions['s_date_to_update'] = $this->Session->read('s_date_to_update');
		//$this->log($conditions, 'debug');

		//検索結果取得
		$sql = $this->Contact->getQuery($conditions);
		// Paginateに渡すオプション
		$query = array(
	 		'limit' => 50,
			'extra' => array(
				'type' => $sql,
                                'conditions' => $conditions

			),
		);
		// ページ送り付きで取得
		$this->Paginator->settings = $query;
		$contacts = $this->Paginator->paginate('Contact');  // モデル名を指定

		//$sql = $this->Contact->getQuery($conditions);
		$this->set(compact('contacts'));

		//CSVダウンロードの場合
		if(isset($this->request->data['download'])) {
		$contacts_csv = $this->Contact->query($sql);
			$this->csv($contacts_csv);
		}

		//ameyo出力の場合
		/*if(isset($this->request->data['ameyo_download'])) {
			$this->csv($contacts);
		}*/

		//クリアボタンの場合
		if(isset($this->request->data['clear'])) {
			$this->clearSession();
			//$this->redirect(array('action' => 'index'));
		}

		//新規登録ボタンの場合
		if(isset($this->request->data['add'])) {
			$this->redirect(array('action' => 'add'));
		}

		$this->setListValue();
	}

/**
 * csv method
 *
 * @return void
 */
	public function csv($results = null){

		//ファイル名は、年-月-日.csv
		$filename = rawurlencode('対応履歴情報_'.date('Y-m-d H:i:s').'.csv');
		//$nameFile= mb_convert_encoding('対応履歴情報_', 'SJIS-win', 'UTF-8');
	//	$filename = $nameFile.date('Y-m-d H:i:s')."csv";
		//ＣＳＶの一行目
		$head = array(
						mb_convert_encoding('顧客ID', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('No', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('履歴番号', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('概要', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('キュー名', 'SJIS-win', 'UTF-8'), // キュー名追加 added by Ikeda on 2018/3/22
						mb_convert_encoding('対応内容', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('商品案内', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('メモ', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('ステータス', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('お名前', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('カナ', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('郵便番号', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('電話番号', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('電話番号（ハイフン無）', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('携帯番号', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('携帯番号（ハイフン無）', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('施主住所１', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('施主住所２', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('購入商品', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('店舗名', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('購入日', 'SJIS-win', 'UTF-8'),                         
						mb_convert_encoding('登録者', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('登録日', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('登録時間', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('更新者', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('更新日', 'SJIS-win', 'UTF-8'),
						mb_convert_encoding('更新時間', 'SJIS-win', 'UTF-8'),
					);


		$this->set(compact('filename','head','results'));
		$this->setListValue();
		//Ｖｉｅｗを表示
		$this->render('download');

	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {

		if (!$this->Contact->exists($id)) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}

		/*
		//選択された顧客の対応履歴最大値を取得
		$options = array('conditions' => array('Contact.customer_id' => $contact['Customer']['id'], 'Contact.deleted is null'),'order' => 'Contact.updated desc');
		$contact = $this->Contact->find('first', $options);

		$this->log(var_dump($contact));
*/

		//変更用対応履歴を取得
		$options = array('conditions' => array('Contact.id' => $id));
		$contact = $this->Contact->find('first', $options);
		$this->set('contact', $contact);

		//対応履歴リストを取得
		$options = array('conditions' => array('Contact.customer_id' => $contact['Customer']['id'], 'Contact.deleted is null'),'order' => 'Contact.updated desc');
		$contacts = $this->Contact->find('all', $options);
		$this->set('contacts', $contacts);

		//顧客情報を取得
		$options = array('conditions' => array('Customer.id' => $contact['Customer']['id']));
		$this->set('customer', $this->Customer->find('first', $options));
		
		$this->setListValue();
	}

/**
 * add method
 *
 * @return void
 */
	public function add($customer_id = null) {
		//echo $customer_id; exit;
		if (!$this->request->is('post')) {
			if (!$this->Customer->exists($customer_id)) {
				throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
			}
		}

		//Debug
		if ($this->Auth->user('loginid') == 'system'){
			$this->Session->write('queueName',"testIPS");
		}

		$this->log("Contact add start",LOG_DEBUG);

		if ($this->request->is('post')) {
			$this->Contact->create();

			$add_time = date('Y-m-d H:i:s');
			$this->request->data['Contact']['created']=$add_time;
			$this->request->data['Contact']['created_user_id']=$this->Auth->user('id');
			$this->request->data['Contact']['updated']=$add_time;
			$this->request->data['Contact']['updated_user_id']=$this->Auth->user('id');
			$customer_id = $this->request->data['Contact']['customer_id'];

			//項目「キュー名」を追加 by Ikeda on 2018/3/22
			$this->request->data['Contact']['queue_name'] = $this->Session->read('queueName');

			if ($this->Contact->save($this->request->data)) {

				$last_id = $this->Contact->getLastInsertID();
				$cb_result = null;
				if (!empty($this->request->data['Contact']['phone']) && !empty($this->request->data['Contact']['callback_datetime'])){
					//再コール予約の登録
					$cb_result = $this->callback_add($customer_id);
				}
				//DNC API対応　DNC登録・解除処理
				//------------------------------------------------
				$phone1 = $this->Customer->find('first',array('fields'=>array('tel_only'),'conditions'=>array('deleted is null','id'=>$this->request->data['Contact']['customer_id'])));
				$disp_id = $this->request->data['Contact']['status'];
				$status = $this->MtStatus->find('list',array('fields'=>array('item_name'),'conditions'=>array('deleted is null','id'=>$disp_id,'active_flg'=>'1'), 'order'=>array('disp_cd') ));
				$product = $this->MtProduct->find('list',array('fields'=>array('item_name'),'conditions'=>array('deleted is null','active_flg'=>'1'), 'order'=>array('id') ));
				$product = implode($product);
				$status = implode($status);
				

				//DNC API実行
				$dnc_result = $this->callDncAPI($phone1['Customer']['tel_only'],$status);
				$dnc_result = json_decode($dnc_result,true);

				$cb_msg = "";
				$class = "flash_success";
				if ($cb_result == "0"){
					$cb_msg = "再コール予約の登録が完了しました。";
				}else if($cb_result == "1"){
					$cb_msg = "再コール予約の登録に失敗しました。";
					$class = "flash_failure";
				}
				if ($dnc_result['result'] == "-1"){
					$class = "flash_failure";
				}

				//項目「キュー名」を追加 by Ikeda on 2018/3/22
				$this->Session->delete('queueName');

				$this->Session->setFlash(__('対応履歴情報の登録が完了しました。'.$cb_msg.$dnc_result['message']), 'default', array('class' => $class));
				return $this->redirect(array('controller'=>'contacts','action' => 'view',$last_id));
			} else {
				$this->Session->setFlash(__('対応履歴情報の登録に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
				$this->Session->write('errors.Contact', $this->Contact->validationErrors);
				$this->redirect( $this->referer() );
			}
		}


		//変更用対応履歴を取得
		$options = array('conditions' => array('Contact.id' => $customer_id));
		$contact = $this->Contact->find('first', $options);
		$this->set('contact', $contact);

		$this->log("変更対応履歴",LOG_DEBUG);

		//対応履歴リストを取得
		$options = array('conditions' => array('Contact.customer_id' => $customer_id, 'Contact.deleted is null'),'order' => 'Contact.updated desc');
		$contacts = $this->Contact->find('all', $options);
		$this->set('contacts', $contacts);

		$this->log("変更対応履歴一覧",LOG_DEBUG);

		//顧客情報を取得
		$options = array('conditions' => array('Customer.id' => $customer_id));
		$this->set('customer', $this->Customer->find('first', $options));

		$this->log("顧客情報",LOG_DEBUG);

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
		if (!$this->Contact->exists($id)) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}

		//削除ボタンの場合
		if(isset($this->request->data['delete'])) {
			$this->redirect(array('action' => 'delete',$id));
		}

		//新規登録ボタンの場合
		if(isset($this->request->data['add'])) {
			$this->redirect(array('controller'=>'contacts','action' => 'add',$this->request->data['Contact']['customer_id']));
		}

		if ($this->request->is(array('post', 'put'))) {

			$updated = date('Y-m-d H:i:s');
			$this->request->data['Contact']['updated']=$updated;
			$this->request->data['Contact']['updated_user_id']=$this->Auth->user('id');
			$customer_id = $this->Contact->find('first',array('fields'=>array('customer_id'), 'conditions'=>array('Contact.deleted is null','Contact.id'=>$id)));

			if ($this->Contact->save($this->request->data)) {

				$cb_result = null;
				if (!empty($this->request->data['Contact']['phone']) && !empty($this->request->data['Contact']['callback_datetime'])){
					//再コール予約の登録
					$cb_result = $this->callback_add($customer_id['Contact']['customer_id']);
				}

				//DNC API対応　DNC登録・解除処理
				//------------------------------------------------
				$phone1 = $this->Customer->find('first',array('fields'=>array('tel_only'),'conditions'=>array('deleted is null','id'=>$this->request->data['Contact']['customer_id'])));
				$disp_id = $this->request->data['Contact']['status'];
				$status = $this->MtStatus->find('list',array('fields'=>array('item_name'),'conditions'=>array('deleted is null','id'=>$disp_id,'active_flg'=>'1'), 'order'=>array('disp_cd') ));
				$product = $this->MtProduct->find('list',array('fields'=>array('item_name'),'conditions'=>array('deleted is null','active_flg'=>'1'), 'order'=>array('id') ));
				$product = implode($product);
				
				$status = implode($status);

				//DNC API実行
				$dnc_result = $this->callDncAPI($phone1['Customer']['tel_only'],$status);
				$dnc_result = json_decode($dnc_result,true);

				$cb_msg = "";
				$class = "flash_success";
				if ($cb_result == "0"){
					$cb_msg = "再コール予約の登録が完了しました。";
				}else if($cb_result == "1"){
					$cb_msg = "再コール予約の登録に失敗しました。";
					$class = "flash_failure";
				}
				if ($dnc_result['result'] == "-1"){
					$class = "flash_failure";
				}
				$this->Session->setFlash(__('対応履歴情報の登録が完了しました。'.$cb_msg.$dnc_result['message']), 'default', array('class' => $class));
				return $this->redirect(array('controller'=>'contacts','action' => 'view',$id));
			} else {
				$this->Session->write('errors.Contact', $this->Contact->validationErrors);
				$this->Session->setFlash(__('対応履歴情報の更新に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
				$this->redirect( $this->referer() );
			}
		} else {
			$options = array('conditions' => array('Contact.' . $this->Contact->primaryKey => $id));
			$this->request->data = $this->Contact->find('first', $options);
		}
	}

/**
 * callDncAPI method
 *　DNC登録・解除APIを実行
 */
 public function callDncAPI($phone1,$status) {

	//今回はこのAPIを使用したくないので
	return array('result' => 0, 'message'=>'');


	

	//API URL
	//$url="https://c027.ameyoj.com:8786/DNC_API/index.php";

	//「高度な設定」情報取得
	$cores = $this->CoreSetting->find('first', array('fields'=> array('*'),'conditions'=> array('deleted is null')));
	//API URL		
	$url = $cores['CoreSetting']['dnc_api_url'];
	$lead_id = $cores['CoreSetting']['dnc_lead_id'];

	//ステータスによって処理を変える
	if ($status == "DNC登録"){
		$mode = "add";//「受注」または「架電禁止（DNC）」または「未確認（SV用）」の時は、DNC登録
	}else{
		$mode = "del";//上記以外の時は、DNC解除
	}
	
	//パラメータ
	$data = array(
		'phone' => $phone1,
		'lead_id' => $lead_id,
		'mode' => $mode
	);
			
	App::uses('HttpSocket', 'Network/Http');
	$HttpSocket = new HttpSocket();
	$results = $HttpSocket->get($url, array($data));
	//debug($results);
	/*jsonの場合は$results->bodyに対してjson_decode()すると良いかも*/
	//$response = json_decode($results->body);
	$response = $results->body;
	
	//Debug
	//$this->log("result: ".$response->result,LOG_DEBUG);
	//$this->log("message: ".$response->message,LOG_DEBUG);
	$this->log("phone1: ".$phone1,LOG_DEBUG);
	$this->log("lead_id: ".$lead_id,LOG_DEBUG);
	$this->log("mode: ".$mode,LOG_DEBUG);
	$this->log("status: ".$status,LOG_DEBUG);
	$this->log("---------------------------",LOG_DEBUG);
	
	//return $response->message;
	return $response;
}

/**
 * delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function delete($id = null) {
		$this->Contact->id = $id;
		if (!$this->Contact->exists()) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}

		//論理削除にしておく
		$this->Contact->create();

		$deleted = date('Y-m-d H:i:s');

		// 登録する内容を設定
		$data = array('Contact' =>
					array(
						'id' => $id,
						'deleted' => $deleted,
						'deleted_user_id' => $this->Auth->User('id'),
					)
				);

		// 登録する項目（フィールド指定）
		$fields = array('id', 'deleted','deleted_user_id');

		if($this->Contact->save($data, false, $fields)){
			$this->Session->setFlash(__('対応履歴情報の削除が完了しました。'), 'default', array('class' => 'flash_success'));
		}else{
			$this->Session->setFlash(__('対応履歴情報の削除に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}
		$customer_id = $this->Contact->find('first',array('fields'=>array('customer_id'), 'conditions'=>array('Contact.id'=>$id)));
		return $this->redirect(array('action' => 'add',$customer_id['Contact']['customer_id']));
	}

/**
 * callback_add method
 *
 * @return void
 */
 public function callback_add($id = null) {

	//if ($this->request->is('post')) {
		$this->Callback->create();

		//日付・ユーザ情報をセット
		$add_time = date('Y-m-d H:i:s');
		$this->request->data['Callback']['created']=$add_time;
		$this->request->data['Callback']['created_user_id']=$this->Auth->user('id');
		$this->request->data['Callback']['updated']=$add_time;
		$this->request->data['Callback']['updated_user_id']=$this->Auth->user('id');

		//データをセット
		$this->request->data['Callback']['customer_id']=$id;
		$this->request->data['Callback']['callback_datetime']=$this->request->data['Contact']['callback_datetime'];
		$this->request->data['Callback']['phone']=$this->request->data['Contact']['phone'];
		$this->request->data['Callback']['remark']=$this->request->data['Contact']['memo'];
		$this->request->data['Callback']['is_done']=0;

		//登録処理
		if ($this->Callback->save($this->request->data)) {
			$msg = '0';
		} else {
			$msg = "1";
		}
		return $msg;
}
/**
 * callback_edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
 public function callback_edit($id = null) {

	if (!$this->request->is('post')) {
		if (!$this->Callback->exists($id)) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}
	}

	//if ($this->request->is(array('post', 'put'))) {
	if ($this->request->is('post')) {
		
		$updated = date('Y-m-d H:i:s');
		$this->request->data['Callback']['updated']=$updated;
		$this->request->data['Callback']['updated_user_id']=$this->Auth->user('id');

		//データをセット
		$this->request->data['Callback']['id']=$this->request->data['Contact']['id'];
		$this->request->data['Callback']['customer_id']=$this->request->data['Contact']['customer_id'];
		$this->request->data['Callback']['phone']=$this->request->data['Contact']['phone'];
		$this->request->data['Callback']['callback_datetime']=$this->request->data['Contact']['callback_datetime'];
		$this->request->data['Callback']['is_done']=$this->request->data['Contact']['is_done'];
		$this->request->data['Callback']['remark']=$this->request->data['Contact']['memo'];

		if ($this->Callback->save($this->request->data)) {
			$this->Session->setFlash(__('再コール予約の更新が完了しました。'), 'default', array('class' => 'flash_success'));
			return $this->redirect(array('controller'=>'homes','action' => 'index'));
		} else {
			$this->Session->write('errors.Callback', $this->Callback->validationErrors);
			$this->Session->setFlash(__('再コール予約の更新に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
			$this->redirect( $this->referer() );
		}
	} else {
		$options = array('conditions' => array('Callback.' . $this->Callback->primaryKey => $id));
		$this->request->data = $this->Callback->find('first', $options);

		$customer_id = $this->Callback->find('first',array('fields'=>array('customer_id'), 'conditions'=>array('deleted is null','id'=>$id)));
		$customer = $this->Customer->find('first',array('fields'=>array('*'), 'conditions'=>array('id'=>$customer_id['Callback']['customer_id'])));
		$this->set(compact('customer','id'));
		$this->setListValue();
	}
}
/**
 * callback_delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
 public function callback_delete($id = null) {
	$this->Callback->id = $id;
	if (!$this->Callback->exists()) {
		throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
	}

	//論理削除にしておく
	$this->Callback->create();

	$deleted = date('Y-m-d H:i:s');

	// 登録する内容を設定
	$data = array('Callback' =>
				array(
					'id' => $id,
					'deleted' => $deleted,
					'deleted_user_id' => $this->Auth->User('id'),
				)
			);

	// 登録する項目（フィールド指定）
	$fields = array('id', 'deleted','deleted_user_id');

	if($this->Callback->save($data, false, $fields)){
		$this->Session->setFlash(__('再コール予約の削除が完了しました。'), 'default', array('class' => 'flash_success'));
	}else{
		$this->Session->setFlash(__('再コール予約の削除に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
	}

	return $this->redirect(array('controller'=>'homes','action' => 'index'));
}

 	function setListValue(){
		//再コール日時チェック、警告表示
		$warning = $this->callbackNotification->getNumOfWarning();
		//有効無効リスト
		$activeOpt = array('0'=>'無効','1'=>'有効');
		//性別リスト
		$sexOpt = array('1'=>'男性','2'=>'女性');
		//作業者
		$opeOpt = $this->User->find('list',array('fields'=>array('id','user_name'), 'conditions'=>array('auth'=>'9'), 'order'=>array('deleted,disp_cd') ));
	//	print_r($opeOpt);
		$allUsersOpt = $this->User->find('list',array('fields'=>array('id','user_name'), 'order'=>array('deleted,disp_cd') ));
		//ステータス
		$statusOpt = $this->MtStatus->find('list',array('fields'=>array('id','item_name'),'conditions'=>array('active_flg'=>1), 'order'=>array('disp_cd') ));
		
		//再コールステータスリスト
		
		$productOpt = $this->MtProduct->find('list',array('fields'=>array('id','item_name'),'conditions'=>array('active_flg'=>1), 'order'=>array('id') ));
		
		$queueOpt = $this->MtQueue->find('list',array('fields'=>array('id','item_name'),'conditions'=>array('active_flg'=>1), 'order'=>array('disp_cd') ));
		
		$callbackStatusOpt = array('0'=>'未','1'=>'完了','2'=>'中止','3'=>'破棄','4'=>'登録誤り','99'=>'その他');

		$this->set(compact( 'warning','activeOpt','sexOpt','opeOpt','allUsersOpt','statusOpt','callbackStatusOpt', 'queueOpt','productOpt' ));

	}

	public function beforeFilter() {
		parent::beforeFilter();
		if($this->Session->read('errors')) {
			foreach($this->Session->read('errors') as $model => $errors) {
				$this->loadModel($model);
				$this->Contact->validationErrors = $errors;
			}
			$this->Session->delete('errors');
		}
	}

}
