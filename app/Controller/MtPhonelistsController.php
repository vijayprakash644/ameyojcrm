<?php
App::uses('AppController', 'Controller');
/**
 * MtPhonelists Controller
 *
 * @property MtPhonelist $MtPhonelist
 * @property PaginatorComponent $Paginator
 */
class MtPhonelistsController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator', 'callbackNotification');
	public $uses = array('MtPhonelist','User');

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->MtPhonelist->recursive = 0;
		//$this->set('mtPhonelists', $this->Paginator->paginate());

		$options = array(
			'conditions' => array('deleted is null'),
			'order' => array('disp_cd')
		);
		$this->set('mtPhonelists', $this->MtPhonelist->find('all', $options));


		$this->setListValue();
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->MtPhonelist->create();

			$add = date('Y-m-d H:i:s');
			$this->request->data['MtPhonelist']['created']=$add;
			$this->request->data['MtPhonelist']['created_user_id']=$this->Auth->user('id');
			$this->request->data['MtPhonelist']['updated']=$add;
			$this->request->data['MtPhonelist']['updated_user_id']=$this->Auth->user('id');

			if ($this->MtPhonelist->save($this->request->data)) {
				$this->Session->setFlash(__('電話帳データの登録が完了しました。'), 'default', array('class' => 'flash_success'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('電話帳データの登録に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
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
		if (!$this->MtPhonelist->exists($id)) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->MtPhonelist->save($this->request->data)) {
				$this->Session->setFlash(__('電話帳データの更新が完了しました。'), 'default', array('class' => 'flash_success'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('電話帳データの更新に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
			}
		} else {
			$options = array('conditions' => array('MtPhonelist.' . $this->MtPhonelist->primaryKey => $id));
			$this->request->data = $this->MtPhonelist->find('first', $options);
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
		$this->MtPhonelist->id = $id;
		if (!$this->MtPhonelist->exists()) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}

		//論理削除にしておく
		$this->MtPhonelist->create();

		$deleted_at = date('Y-m-d H:i:s');

		//登録する内容を設定
		$data = array('MtPhonelist' =>
					array(
						'id' => $id,
						'deleted' => $deleted_at,
						'deleted_user_id' => $this->Auth->User('id'),
					)
					);

		//登録する項目（フィールド指定）
		$fields = array('id', 'deleted','deleted_user_id');

		if($this->MtPhonelist->save($data, false, $fields)){
			$this->Session->setFlash(__('電話帳データの削除が完了しました。'), 'default', array('class' => 'flash_success'));
		}else{
			$this->Session->setFlash(__('電話帳データの削除に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}

		return $this->redirect(array('action' => 'index'));
	}


	/**
	 * sortupdate method
	 *
	 * @throws NotFoundException
	 * @param string $id
	 * @return void
	 */
	public function sortupdate($id = null) {

		//設定されたソート順を配列へ
		$sort_array = split('-', $id);

		for($num = 0;$num < count($sort_array);$num++){

			if(!empty($sort_array[$num])){
				$this->MtPhonelist->create();
				$this->request->data['id'] = $sort_array[$num];
				$this->request->data['disp_cd'] = $num+1;
				$this->MtPhonelist->save($this->request->data);
			}
		}
		return $this->redirect(array('action' => 'index'));
	}


	function setListValue(){
		
		//再コール日時チェック、警告表示
		$warning = $this->callbackNotification->getNumOfWarning();
		
		//有効無効リスト
		$activeOpt = array('0'=>'無効','1'=>'有効');

		//作業者
		$opeOpt = $this->User->find('list',array('fields'=>array('id','user_name'),'conditions'=>array('deleted is null'), 'order'=>array('id') ));

		$this->set(compact( 'warning','activeOpt','opeOpt'  ));
	}
}
