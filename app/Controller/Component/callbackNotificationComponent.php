<?php

//読み込み忘れずに
App::uses('Component', 'Controller');

class callbackNotificationComponent extends Component {

	public $components = array('Auth');


     public function getNumOfWarning() {

		$CoreSetting = ClassRegistry::init('CoreSetting');
		

		//「高度な設定」情報取得
		$cores = $CoreSetting->find('first', array('fields'=> array('*'),'conditions'=> array('deleted is null')));
		$url = $cores['CoreSetting']['voicelog_url'];
		$callback_notice_time = $cores['CoreSetting']['callback_notice_time'];
		$userid = $this->Auth->user('id');
		
		//再コール日時チェック、警告表示
		$callback_notice_time = "+".$callback_notice_time." minute";
		$notice_datetime = date('Y-m-d H:i:s', strtotime($callback_notice_time));
		$sql = "select count(*) as warning from callbacks 
				where is_done = '0' 
				and callback_datetime < '".$notice_datetime."'
				and deleted is null 
				and updated_user_id = '".$this->Auth->user('id')."'";

		$result = $CoreSetting->query($sql);
		$warning = $result[0][0]['warning'];
		return $warning;
     }
}
