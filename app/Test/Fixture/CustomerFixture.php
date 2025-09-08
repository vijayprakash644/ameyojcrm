<?php
/**
 * CustomerFixture
 *
 */
class CustomerFixture extends CakeTestFixture {

/**
 * Fields
 *
 * @var array
 */
	public $fields = array(
		'id' => array('type' => 'integer', 'null' => false, 'default' => null, 'length' => 4, 'key' => 'primary', 'comment' => '顧客ID'),
		'tel' => array('type' => 'string', 'null' => false, 'default' => null, 'length' => 200, 'collate' => 'utf8_bin', 'comment' => '電話番号', 'charset' => 'utf8'),
		'name_kj' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 100, 'collate' => 'utf8_bin', 'comment' => '氏名', 'charset' => 'utf8'),
		'name_kn' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 100, 'collate' => 'utf8_bin', 'comment' => 'カナ', 'charset' => 'utf8'),
		'sex' => array('type' => 'integer', 'null' => true, 'default' => null, 'length' => 1, 'comment' => '性別'),
		'birth' => array('type' => 'date', 'null' => true, 'default' => null, 'comment' => '生年月日'),
		'addr1' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 50, 'collate' => 'utf8_bin', 'comment' => '都道府県', 'charset' => 'utf8'),
		'family_div' => array('type' => 'integer', 'null' => true, 'default' => null, 'length' => 1, 'comment' => '家族構成'),
		'time_from' => array('type' => 'integer', 'null' => true, 'default' => null, 'length' => 3, 'comment' => '希望時間帯ＦＲＯＭ'),
		'time_to' => array('type' => 'integer', 'null' => true, 'default' => null, 'length' => 3, 'comment' => '希望時間帯ＴＯ'),
		'hope_day' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 100, 'collate' => 'utf8_bin', 'comment' => '希望曜日', 'charset' => 'utf8'),
		'lastEdu' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 200, 'collate' => 'utf8_bin', 'comment' => '最終学歴', 'charset' => 'utf8'),
		'bussiness' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 200, 'collate' => 'utf8_bin', 'comment' => '職業', 'charset' => 'utf8'),
		'remark' => array('type' => 'string', 'null' => true, 'default' => null, 'length' => 1000, 'collate' => 'utf8_bin', 'comment' => '備考', 'charset' => 'utf8'),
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
			'tel' => 'Lorem ipsum dolor sit amet',
			'name_kj' => 'Lorem ipsum dolor sit amet',
			'name_kn' => 'Lorem ipsum dolor sit amet',
			'sex' => 1,
			'birth' => '2016-12-06',
			'addr1' => 'Lorem ipsum dolor sit amet',
			'family_div' => 1,
			'time_from' => 1,
			'time_to' => 1,
			'hope_day' => 'Lorem ipsum dolor sit amet',
			'lastEdu' => 'Lorem ipsum dolor sit amet',
			'bussiness' => 'Lorem ipsum dolor sit amet',
			'remark' => 'Lorem ipsum dolor sit amet',
			'created' => '2016-12-06 03:17:58',
			'created_user_id' => 1,
			'updated' => '2016-12-06 03:17:58',
			'updated_user_id' => 1,
			'deleted' => '2016-12-06 03:17:58',
			'deleted_user_id' => 1
		),
	);

}
