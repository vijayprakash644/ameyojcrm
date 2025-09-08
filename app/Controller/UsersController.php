<?php
App::uses('AppController', 'Controller');
/**
 * Users Controller
 *
 * @property User $User
 * @property PaginatorComponent $Paginator
 */
class UsersController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator', 'callbackNotification');

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->User->recursive = 0;

		$this->paginate = array(
				'order' => array('updated'=>'desc','created'=>'desc'),
				'conditions'=> array('deleted is null'),
				'limit' => 100,
		);

		$this->set('users', $this->Paginator->paginate());

		//再コール日時チェック、警告表示
		$warning = $this->callbackNotification->getNumOfWarning();
		$this->set(compact('warning'));

		$this->setListValue();
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
		if (!$this->User->exists($id)) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}
		$options = array('conditions' => array('User.' . $this->User->primaryKey => $id));
		$this->set('user', $this->User->find('first', $options));

		$this->setListValue();
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->User->create();

			$add = date('Y-m-d H:i:s');
			$this->request->data['User']['created']=$add;
			$this->request->data['User']['created_user_id']=$this->Auth->user('id');
			$this->request->data['User']['updated']=$add;
			$this->request->data['User']['updated_user_id']=$this->Auth->user('id');

			if ($this->User->save($this->request->data)) {
				$this->Session->setFlash(__('ユーザの登録が完了しました。'), 'default', array('class' => 'flash_success'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('ユーザの登録に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
			}
		}
		//再コール日時チェック、警告表示
		$warning = $this->callbackNotification->getNumOfWarning();
		$this->set(compact('warning'));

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
			$this->redirect(array('action' => 'view',$id));
		}

		//削除ボタンの場合
		if(isset($this->request->data['delete'])) {
			$this->redirect(array('action' => 'delete',$id));
		}

		if (!$this->User->exists($id)) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}

		if ($this->request->is(array('post', 'put'))) {

			$updated = date('Y-m-d H:i:s');
			$this->request->data['User']['updated']=$updated;
			$this->request->data['User']['updated_user_id']=$this->Auth->user('id');

			if ($this->User->save($this->request->data)) {
				$this->Session->setFlash(__('ユーザの更新が完了しました。'), 'default', array('class' => 'flash_success'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('ユーザの更新に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
			}
		} else {
			$options = array('conditions' => array('User.' . $this->User->primaryKey => $id));
			$this->request->data = $this->User->find('first', $options);
		}

		//再コール日時チェック、警告表示
		$warning = $this->callbackNotification->getNumOfWarning();
		$this->set(compact('warning'));
		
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
		$this->User->id = $id;
		if (!$this->User->exists()) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}


		//$this->request->onlyAllow('post', 'delete');

		//論理削除にしておく
		$this->User->create();

		$deleted_at = date('Y-m-d H:i:s');

		//登録する内容を設定
		$data = array('User' =>
				array(
						'id' => $id,
						'deleted' => $deleted_at,
						'deleted_user_id' => $this->Auth->User('id'),
				)
		);

		//登録する項目（フィールド指定）
		$fields = array('id', 'deleted','deleted_user_id');

		if($this->User->save($data, false, $fields)){
			$this->Session->setFlash(__('ユーザの削除が完了しました。'), 'default', array('class' => 'flash_success'));
		} else {
			$this->Session->setFlash(__('ユーザの削除に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}
		return $this->redirect(array('action' => 'index'));
	}


	/**
	 * ログイン処理
	 */
	public function login() {
		// フォームに入力があった場合のみログイン処理を行い、ダッシュボードへ移動
			$this->log("going to login",LOG_DEBUG);
		if ($this->request->is('post')) {

			/*$sessionId = "d651-59dccc13-ses-tarui_op1-5934-1154";
			$campaign = "13";
			CakeSession::write(array('campaign'=> $campaign,'sessionId'=> $sessionId));*/
			$this->log("going post to login",LOG_DEBUG);
			if ($this->Auth->login()) {
				//return $this->redirect($this->Auth->redirectUrl());
				$this->redirect(array('controller' => 'homes', 'action' => 'index'));
			} else {
				$this->Session->setFlash(__('ユーザ名またはパスワードが誤っています。再度入力してください。'), 'default', array('class' => 'flash_failure'));
			}
		}
	}

	/**
	 * ログアウト処理
	 */
	public function logout() {
		//$this->redirect($this->Auth->logout());
		$this->Auth->logout();
		$this->Session->destroy();
		return $this->redirect('/');
	}

	public function sso($campaign=null,$userid=null,$sessionId=null) {

		$this->layout = 'default';

		//$this->log($lead_name,LOG_DEBUG);

		$this->log($campaign,LOG_DEBUG);
		$this->log($userid,LOG_DEBUG);
		$this->log($sessionId,LOG_DEBUG);


		$this->request->data =
		array('User' =>
				array(
						//'loginid' => $this->request->params['pass'][0],
						'loginid' => $userid,
						'password' => "123456"
				)
		);

		if (empty($campaign)){
			$this->Session->setFlash(__('AmeyoJからキャンペーン情報が取得できませんでした。操作をやり直してください。'), 'default', array('class' => 'flash_failure'));
			$this->redirect(array('controller' => 'users', 'action' => 'login'));
		}
		if (empty($userid)){
			$this->Session->setFlash(__('AmeyoJからユーザー情報が取得できませんでした。操作をやり直してください。'), 'default', array('class' => 'flash_failure'));
			$this->redirect(array('controller' => 'users', 'action' => 'login'));
		}
		if (empty($sessionId)){
			$this->Session->setFlash(__('AmeyoJからセッション情報が取得できませんでした。操作をやり直してください。'), 'default', array('class' => 'flash_failure'));
			$this->redirect(array('controller' => 'users', 'action' => 'login'));
		}
		
		//$this->log("sso".$this->request,LOG_DEBUG);

		if ($this->Auth->login()) {
			//return $this->redirect($this->Auth->redirectUrl());
			//CakeSession::write('lead_name', $lead_name);
			CakeSession::write(array('campaign'=> $campaign,'sessionId'=> $sessionId));
			$this->redirect(array('controller' => 'homes', 'action' => 'index'));

		} else {
			$this->Session->setFlash(__('ユーザ名またはパスワードが誤っています。再度入力してください。'), 'default', array('class' => 'flash_failure'));
			$this->redirect(array('controller' => 'users', 'action' => 'login'));
		}

		/*
		if ($this->Auth->login()) {
			//return $this->redirect($this->Auth->redirectUrl());
			//CakeSession::write('lead_name', $lead_name);
			$this->redirect(array('controller' => 'customers', 'action' => 'ameyo',$phone));

		} else {
			$this->Session->setFlash(__('ユーザ名またはパスワードが誤っています。再度入力してください。'), 'default', array('class' => 'flash_failure'));
			$this->redirect(array('controller' => 'users', 'action' => 'login'));
		}
		*/
	}




	function setListValue(){

		//権限
		$authOpt = array('0'=>'一般','9'=>'SV','99'=>'管理者');

		//作業者
		$opeOpt = $this->User->find('list',array('fields'=>array('id','user_name'),'conditions'=>array('deleted is null'), 'order'=>array('disp_cd') ));

		$this->set(compact( 'authOpt','opeOpt'));

	}


	public function beforeFilter() {

		parent::beforeFilter();

		$this->Auth->allow('sso');
		//$this->Auth->allow('add'); //ユーザ登録を制限しない場合はコメントをはずす
	 }


}
