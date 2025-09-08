<?php
/**
 * ContactFixture
 *
 */
class ContactFixture extends CakeTestFixture {

/**
 * Fields
 *
 * @var array
 */
	public $fields = array(
		'id' => array('type' => 'integer', 'null' => false, 'default' => null, 'length' => 4, 'key' => 'primary', 'comment' => '履歴ID'),
		'detail' => array('type' => 'string', 'null' => false, 'default' => null, 'length' => 1000, 'collate' => 'utf8_bin', 'comment' => '対応内容', 'charset' => 'utf8'),
		'salary' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 200, 'collate' => 'utf8_bin', 'comment' => '年収', 'charset' => 'utf8'),
		'year_num' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 200, 'collate' => 'utf8_bin', 'comment' => '勤続年数', 'charset' => 'utf8'),
		'age_about' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 200, 'collate' => 'utf8_bin', 'comment' => '年代', 'charset' => 'utf8'),
		'invest_div' => array('type' => 'integer', 'null' => true, 'default' => null, 'length' => 2, 'comment' => '投資不動産有無'),
		'family_div' => array('type' => 'integer', 'null' => true, 'default' => null, 'length' => 2, 'comment' => '家族構成'),
		'borrowing' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 200, 'collate' => 'utf8_bin', 'comment' => '借り入れ', 'charset' => 'utf8'),
		'home_div' => array('type' => 'integer', 'null' => true, 'default' => null, 'length' => 2, 'comment' => '住まい'),
		'prospect_div' => array('type' => 'integer', 'null' => true, 'default' => null, 'length' => 2, 'comment' => '見込み度合'),
		'char_div' => array('type' => 'integer', 'null' => true, 'default' => null, 'length' => 2, 'comment' => 'キャラクター'),
		'sales_about' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 200, 'collate' => 'utf8_bin', 'comment' => '営業に対して', 'charset' => 'utf8'),
		'remark' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 1000, 'collate' => 'utf8_bin', 'comment' => 'メモ', 'charset' => 'utf8'),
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
			'detail' => 'Lorem ipsum dolor sit amet',
			'salary' => 'Lorem ipsum dolor sit amet',
			'year_num' => 'Lorem ipsum dolor sit amet',
			'age_about' => 'Lorem ipsum dolor sit amet',
			'invest_div' => 1,
			'family_div' => 1,
			'borrowing' => 'Lorem ipsum dolor sit amet',
			'home_div' => 1,
			'prospect_div' => 1,
			'char_div' => 1,
			'sales_about' => 'Lorem ipsum dolor sit amet',
			'remark' => 'Lorem ipsum dolor sit amet',
			'created' => '2016-12-06 03:17:53',
			'created_user_id' => 1,
			'updated' => '2016-12-06 03:17:53',
			'updated_user_id' => 1,
			'deleted' => '2016-12-06 03:17:53',
			'deleted_user_id' => 1
		),
	);

}
