<?php
App::uses('AppController', 'Controller');
/**
 * Callbacks Controller
 *
 * @property Callback $Callback
 * @property PaginatorComponent $Paginator
 */
class CallbacksController extends AppController {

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
	public $uses = array('Callback','Contact','Customer','User','MtStatus','CoreSetting','MtQueue');
	public $presetVars = true;


/**
 * clearSession method
 *　
 * @return void
 */


/**
 * index method
 *
 * @return void
 */
	public function index() {

		//検索ボタン押下時
		$conditions = null;
		//検索結果取得
		$sql = $this->Callback->getQuery($conditions);
		// Paginateに渡すオプション
		$query = array(
			'limit' => 50,
			'extra' => array(
				'type' => $sql
			),
		);
		// ページ送り付きで取得
		$this->Paginator->settings = $query;
		$callbacks = $this->Paginator->paginate('Callback');  // モデル名を指定
		$this->set(compact('callbacks'));



		$this->setListValue();
	}

public function view($id = null) {

		if (!$this->Callback->exists($id)) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}

		/*
		//選択された顧客の対応履歴最大値を取得
		$options = array('conditions' => array('Contact.customer_id' => $contact['Customer']['id'], 'Contact.deleted is null'),'order' => 'Contact.updated desc');
		$contact = $this->Contact->find('first', $options);

		$this->log(var_dump($contact));
*/

		//変更用対応履歴を取得
		$options = array('conditions' => array('Callback.id' => $id));
		$callback = $this->Callback->find('first', $options);
		$this->set('callback', $callback);

		//対応履歴リストを取得
	//	$options = array('conditions' => array('Contact.customer_id' => $contact['Customer']['id'], 'Contact.deleted is null'),'order' => 'Contact.updated desc');
		$callbacks = $this->Callback->find('all', $options);
		$this->set('callback', $callbacks);

		//顧客情報を取得
	//	$options = array('conditions' => array('Customer.id' => $contact['Customer']['id']));
	//	$this->set('customer', $this->Customer->find('first', $options));
		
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
		if (!$this->Callback->exists($id)) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}

		//削除ボタンの場合
		if(isset($this->request->data['delete'])) {
			$this->redirect(array('action' => 'delete',$id));
		}

	

		if ($this->request->is(array('post', 'put'))) {

			$updated = date('Y-m-d H:i:s');
			$this->request->data['Callback']['modified']=$updated;
			$this->request->data['Callback']['updated_user_id']=$this->Auth->user('id');
			$customer_id = $this->Callback->find('first',array('fields'=>array('id'), 'conditions'=>array('Callback.deleted' => 1,'Callback.id'=>$id)));

			if ($this->Callback->save($this->request->data)) {

				/*$cb_result = null;
				if (!empty($this->request->data['Callback']['phone']) && !empty($this->request->data['Callback']['callback_datetime'])){
					//再コール予約の登録
					$cb_result = $this->callback_add($customer_id['Callback']['customer_id']);
				}*/

				//DNC API対応　DNC登録・解除処理
				//------------------------------------------------
				//$phone1 = $this->Customer->find('first',array('fields'=>array('tel_only'),'conditions'=>array('deleted is null','id'=>$this->request->data['Callback']['customer_id'])));
				//$disp_id = $this->request->data['Callback']['status'];
				//$status = $this->MtStatus->find('list',array('fields'=>array('item_name'),'conditions'=>array('deleted is null','id'=>$disp_id,'active_flg'=>'1'), 'order'=>array('disp_cd') ));
				//$status = implode($status);

				//DNC API実行
				//$dnc_result = $this->callDncAPI($phone1['Customer']['tel_only'],$status);
				//$dnc_result = json_decode($dnc_result,true);

				//$cb_msg = "";
				//$class = "flash_success";
				/*if ($cb_result == "0"){
					$cb_msg = "再コール予約の登録が完了しました。";
				}else if($cb_result == "1"){
					$cb_msg = "再コール予約の登録に失敗しました。";
					$class = "flash_failure";
				}
				if ($dnc_result['result'] == "-1"){
					$class = "flash_failure";
				}
				$this->Session->setFlash(__('対応履歴情報の登録が完了しました。'.$cb_msg.$dnc_result['message']), 'default', array('class' => $class));*/
				//return $this->redirect(array('controller'=>'callbacks','action' => 'view',$id));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->write('errors.Callback', $this->Callback->validationErrors);
				$this->Session->setFlash(__('対応履歴情報の更新に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
				$this->redirect( $this->referer() );
			}
		} else {
			$options = array('conditions' => array('Callback.' . $this->Callback->primaryKey => $id));
			$this->request->data = $this->Callback->find('first', $options);
		}
	}

	public function delete($id = null) {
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
						'deleted' => 1,
						'updated_user_id' => $this->Auth->User('id'),
					)
				);

		// 登録する項目（フィールド指定）
		$fields = array('id', 'deleted','updated_user_id');

		if($this->Callback->save($data, false, $fields)){
			$this->Session->setFlash(__('対応履歴情報の削除が完了しました。'), 'default', array('class' => 'flash_success'));
		}else{
			$this->Session->setFlash(__('対応履歴情報の削除に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}
		$customer_id = $this->Callback->find('first',array('fields'=>array('id'), 'conditions'=>array('Callback.id'=>$id)));
		//return $this->redirect(array('action' => 'index',$customer_id['Callback']['id']));
		return $this->redirect(array('action' => 'index'));
	}

	function setListValue(){
		//再コール日時チェック、警告表示
		//$warning = $this->callbackNotification->getNumOfWarning();
		//有効無効リスト
		$activeOpt = array('0'=>'無効','1'=>'有効');
		//性別リスト
		$is_doneOpt = array('0'=>'未完了','1'=>'完了');
		
		//作業者
	//	$opeOpt = $this->User->find('list',array('fields'=>array('id','user_name'), 'conditions'=>array('auth'=>'9'), 'order'=>array('deleted,disp_cd') ));
	//	print_r($opeOpt);
		//$allUsersOpt = $this->User->find('list',array('fields'=>array('id','user_name'), 'order'=>array('deleted,disp_cd') ));
		//ステータス
	//	$statusOpt = $this->MtStatus->find('list',array('fields'=>array('id','item_name'),'conditions'=>array('active_flg'=>1), 'order'=>array('disp_cd') ));
		//再コールステータスリスト
	//	
	//	$queueOpt = $this->MtQueue->find('list',array('fields'=>array('id','item_name'),'conditions'=>array('active_flg'=>1), 'order'=>array('disp_cd') ));
		
	//	$callbackStatusOpt = array('0'=>'未','1'=>'完了','2'=>'中止','3'=>'破棄','4'=>'登録誤り','99'=>'その他');

		$this->set(compact( 'activeOpt','is_doneOpt' ));

	}

	public function beforeFilter() {
		parent::beforeFilter();
		if($this->Session->read('errors')) {
			foreach($this->Session->read('errors') as $model => $errors) {
				$this->loadModel($model);
				$this->Callback->validationErrors = $errors;
			}
			$this->Session->delete('errors');
		}
	}

}
