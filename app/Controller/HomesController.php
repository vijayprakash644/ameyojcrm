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
class HomesController extends AppController {

/**
 * Components
 *
 * @var array
 */
	//public $components = array('Paginator');
	public $uses = array('Customer','Contact','Callback','MtCid','MtPhonelist','User','CoreSetting');
	public $components = array('callbackNotification');

/**
 * index method
 *
 * @return void
 */
	public function index() {
		$this->Callback->recursive = 0;
		//$this->set('MtCids', $this->Paginator->paginate());

			$this->log("session=".print_r($_SESSION,1),LOG_DEBUG);
		$options = array(
			'conditions' => array('deleted is null'),
			'order' => array('callback_datetime'=>'desc')
		);
		$this->set('callbacks', $this->Callback->find('all', $options));

		//「高度な設定」情報取得
		$cores = $this->CoreSetting->find('first', array('fields'=> array('*'),'conditions'=> array('deleted is null')));
		$url = $cores['CoreSetting']['voicelog_url'];
		$ccid = $cores['CoreSetting']['ccid'];
		$limit = $cores['CoreSetting']['limit'];
		$callback_notice_time = $cores['CoreSetting']['callback_notice_time'];
		$userid = $this->Auth->user('id');

		//$userid = "san01op01";
		$campaign_id = $this->Session->read('campaign');
		//$campaign_id = "4";
		$date_from = date("Y-m-d", strtotime("-2 month"));;//2か月前
		$date_to = date("Y-m-d");//現在


		//コール履歴API実行
		$response = $this->callCallHistoryAPI($ccid,$campaign_id,$limit,$userid,$date_from,$date_to) ;
		//$response ='[{"row_number":"1","ccid":"3","campaign_id":"9","crt_object_id":"d538-5989b812-vce-daf-1702","call_id":"d538-5989b812-vcall-3448","call_leg_id":null,"campaign_name":"\u30a6\u30a9\u30c3\u30c1","agent_queue_id":"57","agent_queue_name":"L1_CAR WTC\uff08\u4ee3\u8868\uff09","result":"Allocated","phone":"0452617999","srcphone":"0452617999","dstphone":"0356397250","lead_id":null,"lead_name":null,"call_type":"\u30a4\u30f3\u30d0\u30a6\u30f3\u30c9/\u8ee2\u9001","system_disposition":"CONNECTED","disposition_code":"02.\u7d0d\u671f/\u72b6\u6cc1\u554f\u5408\u305b","transfer_to":null,"user_id":"ROsawa","user_name":"\u5927\u6ca2\u3000\u30eb\u30ea\u5b50","call_originate_time":"2017-08-14 10:03:25","call_end_time":"2017-08-14 10:06:50","ringing_time":"0","ivr_time":"23.88","talk_time":"191.305","hold_time":"0","wait_time":"0.008","wrap_time":"202.419","recording_file_url":"dacx://1@com-drishti-dacx-core-callmanager-asterisk-IAsteriskComponent:8008/dacx/var/ameyo/dacxdata/voicelogs/2017-08-14/ROsawa/0452617999_ROsawa_2017-08-14-10-03-25"},{"row_number":"2","ccid":"3","campaign_id":"9","crt_object_id":"d538-5989b812-vce-daf-1801","call_id":"d538-5989b812-vcall-3661","call_leg_id":null,"campaign_name":"\u30a6\u30a9\u30c3\u30c1","agent_queue_id":"57","agent_queue_name":"L1_CAR WTC\uff08\u4ee3\u8868\uff09","result":"Allocated","phone":"anonymous","srcphone":"anonymous","dstphone":"0356397250","lead_id":null,"lead_name":null,"call_type":"\u30a4\u30f3\u30d0\u30a6\u30f3\u30c9/\u8ee2\u9001","system_disposition":"CONNECTED","disposition_code":"OP RingTimeOut(failed.association)","transfer_to":null,"user_id":"ROsawa","user_name":"\u5927\u6ca2\u3000\u30eb\u30ea\u5b50","call_originate_time":"2017-08-14 11:17:23","call_end_time":"2017-08-14 11:20:02","ringing_time":"0","ivr_time":"31.907","talk_time":"0","hold_time":"0","wait_time":"0.01","wrap_time":"0","recording_file_url":"dacx://1@com-drishti-dacx-core-callmanager-asterisk-IAsteriskComponent:8008/dacx/var/ameyo/dacxdata/voicelogs/2017-08-14/KHaba/anonymous_KHaba_2017-08-14-11-17-23"},{"row_number":"3","ccid":"3","campaign_id":"9","crt_object_id":"d538-5989b812-vce-daf-1810","call_id":"d538-5989b812-vcall-3679","call_leg_id":null,"campaign_name":"\u30a6\u30a9\u30c3\u30c1","agent_queue_id":"57","agent_queue_name":"L1_CAR WTC\uff08\u4ee3\u8868\uff09","result":"Allocated","phone":"unknown","srcphone":"unknown","dstphone":"0356397250","lead_id":null,"lead_name":null,"call_type":"\u30a4\u30f3\u30d0\u30a6\u30f3\u30c9/\u8ee2\u9001","system_disposition":"CONNECTED","disposition_code":"01.\u898b\u7a4d\u308a\u5185\u5bb9\u554f\u5408\u305b","transfer_to":null,"user_id":"ROsawa","user_name":"\u5927\u6ca2\u3000\u30eb\u30ea\u5b50","call_originate_time":"2017-08-14 11:28:22","call_end_time":"2017-08-14 11:31:55","ringing_time":"0","ivr_time":"18.639","talk_time":"199.298","hold_time":"0","wait_time":"0.008","wrap_time":"50.812","recording_file_url":"dacx://1@com-drishti-dacx-core-callmanager-asterisk-IAsteriskComponent:8008/dacx/var/ameyo/dacxdata/voicelogs/2017-08-14/ROsawa/unknown_ROsawa_2017-08-14-11-28-22"},{"row_number":"4","ccid":"3","campaign_id":"9","crt_object_id":"d538-5989b812-vce-daf-1839","call_id":"d538-5989b812-vcall-3744","call_leg_id":null,"campaign_name":"\u30a6\u30a9\u30c3\u30c1","agent_queue_id":"57","agent_queue_name":"L1_CAR WTC\uff08\u4ee3\u8868\uff09","result":"Allocated","phone":"0752886541","srcphone":"0752886541","dstphone":"0356397250","lead_id":null,"lead_name":null,"call_type":"\u30a4\u30f3\u30d0\u30a6\u30f3\u30c9/\u8ee2\u9001","system_disposition":"CONNECTED","disposition_code":"01.\u898b\u7a4d\u308a\u5185\u5bb9\u554f\u5408\u305b","transfer_to":null,"user_id":"ROsawa","user_name":"\u5927\u6ca2\u3000\u30eb\u30ea\u5b50","call_originate_time":"2017-08-14 11:55:10","call_end_time":"2017-08-14 11:57:45","ringing_time":"0","ivr_time":"23.162","talk_time":"141.653","hold_time":"0","wait_time":"0.008","wrap_time":"435.075","recording_file_url":"dacx://1@com-drishti-dacx-core-callmanager-asterisk-IAsteriskComponent:8008/dacx/var/ameyo/dacxdata/voicelogs/2017-08-14/ROsawa/0752886541_ROsawa_2017-08-14-11-55-10"},{"row_number":"5","ccid":"3","campaign_id":"9","crt_object_id":"d538-5989b812-vce-daf-1947","call_id":"d538-5989b812-vcall-3993","call_leg_id":null,"campaign_name":"\u30a6\u30a9\u30c3\u30c1","agent_queue_id":"57","agent_queue_name":"L1_CAR WTC\uff08\u4ee3\u8868\uff09","result":"Allocated","phone":"0272261570","srcphone":"0272261570","dstphone":"0356397250","lead_id":null,"lead_name":null,"call_type":"\u30a4\u30f3\u30d0\u30a6\u30f3\u30c9/\u8ee2\u9001","system_disposition":"CONNECTED","disposition_code":"OP RingTimeOut(failed.association)","transfer_to":null,"user_id":"ROsawa","user_name":"\u5927\u6ca2\u3000\u30eb\u30ea\u5b50","call_originate_time":"2017-08-14 14:02:53","call_end_time":"2017-08-14 14:05:15","ringing_time":"0","ivr_time":"102.798","talk_time":"0","hold_time":"0","wait_time":"0.011","wrap_time":"0","recording_file_url":"dacx://1@com-drishti-dacx-core-callmanager-asterisk-IAsteriskComponent:8008/dacx/var/ameyo/dacxdata/voicelogs/2017-08-14/YHatagaki/0272261570_YHatagaki_2017-08-14-14-02-53"}]';
		//$response = mb_convert_encoding($response, 'sjis-win');
		$response = json_decode($response,true);

		$callback_notice_time = "+".$callback_notice_time." minute";

		//再コール日時チェック、警告表示
		$warning = $this->callbackNotification->getNumOfWarning();
		$this->set(compact('response','url','callback_notice_time','userid','warning','limit','campaign_id'));

		$this->setListValue();
	}

/**
 * play method
 *
 * @return void
 */
	public function play($id = null, $crt_object_id = null) {
		//通録ファイルURL
		$cores = $this->CoreSetting->find('first', array('fields'=> array('*'),'conditions'=> array('deleted is null')));
		$url = $cores['CoreSetting']['voicelog_url'];
		//$url = "https://c032.ameyoj.com:8443/ameyowebaccess/command?command=downloadVoiceLog&data=";

		$this->set(compact('url','id','crt_object_id'));
		$this->layout = false;
	}

/**
 * phoneList method
 *
 * @return void
 */
		public function phoneList() {
			//$this->MtPhonelist->recursive = 0;
			//$this->set('mtPhonelists', $this->Paginator->paginate());

			$options = array(
				'conditions' => array('deleted is null'),
				'order' => array('disp_cd')
			);
			$this->set('mtPhonelists', $this->MtPhonelist->find('all', $options));

			$this->layout = "";
			$this->setListValue();
		}

	 public function storeList() {
			//$this->MtPhonelist->recursive = 0;
			//$this->set('mtPhonelists', $this->Paginator->paginate());

			$options = array(
				'conditions' => array('deleted is null'),
				'order' => array('disp_cd'),
                                'fields'=>array('item_name')
			);
			$this->set('mtPhonelists', $this->MtPhonelist->find('all', $options));

			$this->layout = "";
			$this->setListValue();
		}

	/**
	 * manualDialAPI method
	 *　手動発信APIを実行
	*/
	    public function manualDialAPI(){
			//パラメータ
			//$this->log("manual session=".print_r($_SESSION,1),LOG_DEBUG)
			$cmdreqId = 0;
			$campaignId = $this->Session->read('campaign');
			$sessionId = $this->Session->read('sessionId');
			$callerId = $this->request->data['Home']['cid'];
			$tel = $this->request->data['Home']['tel'];

			if (empty($campaignId)){
				$this->Session->setFlash(__('AmeyoJのセッションが正常に取得できませんでした。操作をやり直してください。'), 'default', array('class' => 'flash_failure'));
				$this->redirect(array('controller' => 'homes', 'action' => 'index'));
			}
			if (empty($sessionId)){
				$this->Session->setFlash(__('AmeyoJのセッションが正常に取得できませんでした。操作をやり直してください。'), 'default', array('class' => 'flash_failure'));
				$this->redirect(array('controller' => 'homes', 'action' => 'index'));
			}
			if (empty($callerId)){
				$this->Session->setFlash(__('通知番号が未選択です。'), 'default', array('class' => 'flash_failure'));
				$this->redirect(array('controller' => 'homes', 'action' => 'index'));
			}
			if (empty($tel)){
				$this->Session->setFlash(__('発信先TELが未入力です。'), 'default', array('class' => 'flash_failure'));
				$this->redirect(array('controller' => 'homes', 'action' => 'index'));
			}

			//API URL取得
			$cores = $this->CoreSetting->find('first', array('fields'=> array('*'),'conditions'=> array('deleted is null')));
			$url = $cores['CoreSetting']['dial_api_url'];
			$data = urlencode('{"campaignId":"'.$campaignId.'","sessionId":"'.$sessionId.'","command-request-id":"'.$cmdreqId.'","phone":"'.$tel.'","additionalParams":{"caller_id":"'.$callerId.'"}}');
			$url.=$data;

		//$url = 'https://c032.ameyoj.com:8443/ameyowebaccess/command/?command=manual-dial&data={"campaignId":"'.$campaignId.'","sessionId":"'.$sessionId.'","command-request-id":"'.$cmdreqId.'","phone":"'.$tel.'","additionalParams":{"caller_id":"'.$callerId.'"}}';;
			$ch = curl_init($url);
		       curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));	
			//実行結果の文字列を表示しない（デバッグする時はコメントしてください）
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

			//クリック＆ダイヤル実行
			$response = json_decode(curl_exec($ch), true);
			$this->log("manual dial: ".print_r(curl_getinfo($ch),1),LOG_DEBUG);
			$this->log("manual dial error: ".print_r(curl_error($ch),1),LOG_DEBUG);
			curl_close($ch);

			if ($response['reason'] <> "success"){
				$message = $response['reason'];

				//日本語訳の違和感を修正
				if(strpos($message,'業務を行っていません') !== false){
					$message = "ステータスを利用可能に変更してください。";
				}else if(strpos($message,'他のコールのために予約されています') !== false){
					$message = "内線セッションエラー：電話機が「Registered」となっていることを確認し、システムへ再ログインを行ってください。";
				}
				$this->Session->setFlash(__($message), 'default', array('class' => 'flash_failure'));
				$this->log("exec_time: ".date("Y-m-d h:i:s"),LOG_DEBUG);
				$this->log("reason: ".$response['reason'],LOG_DEBUG);
				$this->log("message: ".$message,LOG_DEBUG);
				$this->log("url: ".$url,LOG_DEBUG);
			}
			
			//debug($response);
			$this->redirect(array('controller' => 'homes', 'action' => 'index'));
		} 
		
	/**
	 * callCallHistoryAPI method
	 *　コール履歴取得APIを実行
	*/
		public function callCallHistoryAPI($ccid,$campaign_id,$limit,$userid,$date_from,$date_to) {
			//「高度な設定」情報取得
			$cores = $this->CoreSetting->find('first', array('fields'=> array('*'),'conditions'=> array('deleted is null')));
			//API URL		
			$url = $cores['CoreSetting']['ch_api_url'];

			$userid = "";//全ユーザを対象にする
			$campaign_id = "1";//13:受信業務、14:IVR Controller Tarui

			//パラメータ
			$data = array(
				'ccid' => $ccid,
				'campaign_id' => $campaign_id,
				'limit' => $limit,
				'userid' => $userid,
				'date_from' => $date_from,
				'date_to' => $date_to
			);
	  //              print_r($data);
					
			App::uses('HttpSocket', 'Network/Http');
			$HttpSocket = new HttpSocket();
			$results = $HttpSocket->get($url, array($data));
			//debug($results);
			/*jsonの場合は$results->bodyに対してjson_decode()すると良いかも*/
			//$response = json_decode($results->body);
			$response = $results->body;
			
			//Debug
	//		 echo "$url?$data";
			//$this->log("result: ".$response->result,LOG_DEBUG);
			//$this->log("message: ".$response->message,LOG_DEBUG);
			$this->log("ccid: ".$ccid,LOG_DEBUG);
			$this->log("campaign_id: ".$campaign_id,LOG_DEBUG);
			$this->log("limit: ".$limit,LOG_DEBUG);
			$this->log("userid: ".$userid,LOG_DEBUG);
			$this->log("date_from: ".$date_from,LOG_DEBUG);
			$this->log("date_to: ".$date_to,LOG_DEBUG);
			$this->log("---------------------------",LOG_DEBUG);
			
			//return $response->message;
			return $response;
		}

		function setListValue(){

			//有効無効リスト
			$activeOpt = array('0'=>'無効','1'=>'有効');
			//再コールステータスリスト
			$callbackStatusOpt = array('0'=>'未','1'=>'完了','2'=>'中止','3'=>'破棄','4'=>'登録誤り','99'=>'その他');
			//作業者
			$opeOpt = $this->User->find('list',array('fields'=>array('id','user_name'),'conditions'=>array('deleted is null'), 'order'=>array('id') ));
			//発信通知番号リスト
			$cidOpt = $this->MtCid->find('list',array('fields'=>array('cid','item_name'),'conditions'=>array('deleted is null','campaign_id'=>$this->Session->read('campaign')), 'order'=>array('disp_cd') ));

			$this->set(compact( 'activeOpt','callbackStatusOpt','opeOpt','cidOpt'  ));

		}
}
