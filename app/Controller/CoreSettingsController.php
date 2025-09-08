<?php
App::uses('AppController', 'Controller');
/**
 * CoreSettings Controller
 *
 * @property CoreSetting $CoreSetting
 * @property PaginatorComponent $Paginator
 */
class CoreSettingsController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator', 'callbackNotification');
	public $uses = array('CoreSetting','User');

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->CoreSetting->recursive = 0;
		//$this->set('CoreSettings', $this->Paginator->paginate());
		$options = array(
			'conditions' => array('deleted is null')
		);
		$this->set('coreSettings', $this->CoreSetting->find('all', $options));
		$this->setListValue();
	}

/**
 * add method
 *
 * @return void
 */
	public function add() {
		if ($this->request->is('post')) {
			$this->CoreSetting->create();

			$add = date('Y-m-d H:i:s');
			$this->request->data['CoreSetting']['created']=$add;
			$this->request->data['CoreSetting']['created_user_id']=$this->Auth->user('id');
			$this->request->data['CoreSetting']['updated']=$add;
			$this->request->data['CoreSetting']['updated_user_id']=$this->Auth->user('id');

			if ($this->CoreSetting->save($this->request->data)) {
				$this->Session->setFlash(__('設定の登録が完了しました。'), 'default', array('class' => 'flash_success'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('設定の登録に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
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
		if (!$this->CoreSetting->exists($id)) {
			throw new NotFoundException(__('不正なアクセスです。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
		}
		if ($this->request->is(array('post', 'put'))) {
			if ($this->CoreSetting->save($this->request->data)) {
				$this->Session->setFlash(__('設定の更新が完了しました。'), 'default', array('class' => 'flash_success'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__('設定の更新に失敗しました。もう一度操作してください。'), 'default', array('class' => 'flash_failure'));
			}
		} else {
			$options = array('conditions' => array('CoreSetting.' . $this->CoreSetting->primaryKey => $id));
			$this->request->data = $this->CoreSetting->find('first', $options);
		}
		$this->setListValue();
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
