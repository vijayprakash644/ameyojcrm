<?php
App::uses('AppController', 'Controller');
/**
 * MtCids Controller
 *
 * @property MtCid $MtCid
 * @property PaginatorComponent $Paginator
 */
class MtCidsController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator', 'callbackNotification');
	public $uses = array('MtCid','User');

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->MtCid->recursive = 0;
		//$this->set('MtCids', $this->Paginator->paginate());

		$options = array(
			'conditions' => array('deleted is null'),
			'order' => array('disp_cd')
		);
		$this->set('mtCids', $this->MtCid->find('all', $options));


		$this->setListValue();
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->MtCid->create();

			$add = date('Y-m-d H:i:s');
			$this->request->data['MtCid']['created']=$add;
			$this->request->data['MtCid']['created_user_id']=$this->Auth->user('id');
			$this->request->data['MtCid']['updated']=$add;
			$this->request->data['MtCid']['updated_user_id']=$this->Auth->user('id');

			if ($this->MtCid->save($this->request->data)) {
				$this->Session->setFlash(__('発信者番号の登録が完了しました。'), 'default', array('class' => 'flash_success'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('発信者番号の登録に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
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
		if (!$this->MtCid->exists($id)) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->MtCid->save($this->request->data)) {
				$this->Session->setFlash(__('発信者番号の更新が完了しました。'), 'default', array('class' => 'flash_success'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('発信者番号の更新に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
			}
		} else {
			$options = array('conditions' => array('MtCid.' . $this->MtCid->primaryKey => $id));
			$this->request->data = $this->MtCid->find('first', $options);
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
		$this->MtCid->id = $id;
		if (!$this->MtCid->exists()) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}

		//論理削除にしておく
		$this->MtCid->create();

		$deleted_at = date('Y-m-d H:i:s');

		//登録する内容を設定
		$data = array('MtCid' =>
					array(
						'id' => $id,
						'deleted' => $deleted_at,
						'deleted_user_id' => $this->Auth->User('id'),
					)
					);

		//登録する項目（フィールド指定）
		$fields = array('id', 'deleted','deleted_user_id');

		if($this->MtCid->save($data, false, $fields)){
			$this->Session->setFlash(__('発信者番号の削除が完了しました。'), 'default', array('class' => 'flash_success'));
		}else{
			$this->Session->setFlash(__('発信者番号の削除に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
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
				$this->MtCid->create();
				$this->request->data['id'] = $sort_array[$num];
				$this->request->data['disp_cd'] = $num+1;
				$this->MtCid->save($this->request->data);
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
