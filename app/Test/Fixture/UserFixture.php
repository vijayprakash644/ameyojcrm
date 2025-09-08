<?php
/**
 * UserFixture
 *
 */
class UserFixture extends CakeTestFixture {

/**
 * Fields
 *
 * @var array
 */
	public $fields = array(
		'id' => array('type' => 'integer', 'null' => false, 'default' => null, 'key' => 'primary', 'comment' => 'ユーザID'),
		'name_kj' => array('type' => 'string', 'null' => false, 'default' => null, 'length' => 100, 'collate' => 'utf8_bin', 'comment' => '氏名', 'charset' => 'utf8'),
		'auth' => array('type' => 'integer', 'null' => true, 'default' => null, 'length' => 1, 'comment' => '権限'),
		'loginid' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 100, 'collate' => 'utf8_bin', 'comment' => 'ログインＩＤ', 'charset' => 'utf8'),
		'password' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 20, 'collate' => 'utf8_bin', 'comment' => 'パスワード', 'charset' => 'utf8'),
		'remark1' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 200, 'collate' => 'utf8_bin', 'comment' => '備考１', 'charset' => 'utf8'),
		'remark2' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 200, 'collate' => 'utf8_bin', 'comment' => '備考２', 'charset' => 'utf8'),
		'remark3' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 200, 'collate' => 'utf8_bin', 'comment' => '備考３', 'charset' => 'utf8'),
		'created' => array('type' => 'datetime', 'null' => true, 'default' => null),
		'created_user_id' => array('type' => 'integer', 'null' => false, 'default' => null, 'length' => 4),
		'updated' => array('type' => 'datetime', 'null' => true, 'default' => null),
		'updated_user_id' => array('type' => 'integer', 'null' => true, 'default' => null, 'length' => 4),
		'deleted' => array('type' => 'datetime', 'null' => true, 'default' => null),
		'deleted_user_id' => array('type' => 'integer', 'null' => true, 'default' => null, 'length' => 4),
		'indexes' => array(
			'PRIMARY' => array('column' => 'id', 'unique' => 1)
		),
		'tableParameters' => array('charset' => 'utf8', 'collate' => 'utf8_bin', 'engine' => 'MyISAM')
	);

/**
 * Records
 *
 * @var array
 */
	public $records = array(
		array(
			'id' => 1,
			'name_kj' => 'Lorem ipsum dolor sit amet',
			'auth' => 1,
			'loginid' => 'Lorem ipsum dolor sit amet',
			'password' => 'Lorem ipsum dolor ',
			'remark1' => 'Lorem ipsum dolor sit amet',
			'remark2' => 'Lorem ipsum dolor sit amet',
			'remark3' => 'Lorem ipsum dolor sit amet',
			'created' => '2016-12-06 03:18:37',
			'created_user_id' => 1,
			'updated' => '2016-12-06 03:18:37',
			'updated_user_id' => 1,
			'deleted' => '2016-12-06 03:18:37',
			'deleted_user_id' => 1
		),
	);

}
