<?php
App::uses('AppModel', 'Model');
/**
 * MtProduct Model
 *
 */
class MtProduct extends AppModel {

	public $validate = array(
			'item_name' => array(
					'notEmpty' => array(
							'rule' => array('notEmpty'),
							'message' => '名称は必須です。入力してください。',
							//'allowEmpty' => false,
							//'required' => false,
							//'last' => false, // Stop validation after this rule
							//'on' => 'create', // Limit validation to 'create' or 'update' operations
					),
			),
			'active_flg' => array(
					'notEmpty' => array(
							'rule' => array('notEmpty'),
							'message' => '有効無効は必須です。選択してください。',
							//'allowEmpty' => false,
							//'required' => false,
							//'last' => false, // Stop validation after this rule
							//'on' => 'create', // Limit validation to 'create' or 'update' operations
					),
			),
	);


}
