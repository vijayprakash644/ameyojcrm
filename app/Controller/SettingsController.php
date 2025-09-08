<?php


App::uses('AppController', 'Controller');
/**
 * Settings Controller
 *
 * @property Setting $Setting
 * @property PaginatorComponent $Paginator
 */
class SettingsController extends AppController {

/**
 * Components
 *
 * @var array
 */
	//public $components = array('Paginator');
	public $uses = array('Customer','User');
	public $components = array('callbackNotification');

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->setListValue();
	}


	function setListValue(){

		//再コール日時チェック、警告表示
		$warning = $this->callbackNotification->getNumOfWarning();
		$this->set(compact('warning'));

		//有効無効リスト
		$activeOpt = array('0'=>'無効','1'=>'有効');

		//作業者
		$opeOpt = $this->User->find('list',array('fields'=>array('id','user_name'),'conditions'=>array('deleted is null'), 'order'=>array('id') ));

		$this->set(compact( 'activeOpt','typeOpt'  ));

	}


}
