<?php
/**
 * Application level Controller
 *
 * This file is application-wide controller file. You can put all
 * application-wide controller-related methods here.
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       app.Controller
 * @since         CakePHP(tm) v 0.2.9
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */

App::uses('Controller', 'Controller');

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @package		app.Controller
 * @link		http://book.cakephp.org/2.0/en/controllers.html#the-app-controller
 */
class AppController extends Controller {

	public $components = array(
			'Session',
			'Cookie',
			'Security',
			'Auth' => array(
					'loginAction' => array('controller' => 'users', 'action' => 'login'),
					'loginRedirect' => array('controller' => 'customers', 'action' => 'index'),
					'logoutRedirect' => array('controller' => 'users', 'action' => 'login'),
					'authenticate' => array('Form' => array(
							'userModel' => 'User',
							'passwordHasher'=> Array(
									'className'=>'None'
									),
							'fields' => Array(
									'username' => 'loginid',
									'password' => 'password'
									),
							'scope' => Array('User.deleted is null')
					))
			)
	);

	public function beforeFilter() {

		parent::beforeFilter();

		// httpリクエストのときに実行するメソッド
		$this->Security->blackHoleCallback = 'forceSecure';
		// httpsを強制したいアクション

		// requireSecureメソッドに引数がない場合は全てのアクションでhttpsを強制する
		$this->Security->requireSecure();

		$this->Security->validatePost = false;
		$this->Security->csrfCheck = false;

		//キャッシュさせない
		$this->response->disableCache();

		CakeSession::$requestCountdown = 1;

	}

	public function forceSecure() {
		//echo "hello"; exit;
		/*
			if(is_null(env('HTTP_X_SAKURA_FORWARDED_FOR'))) {
			//$this->redirect('https://'.env('SERVER_NAME').$this->here);
			}
			*/
		//$this->log("force", LOG_DEBUG);

//		$this->redirect("https://".env('SERVER_NAME').$this->here);
	}

}
