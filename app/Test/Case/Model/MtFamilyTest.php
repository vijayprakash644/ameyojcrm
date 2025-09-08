<?php
App::uses('MtFamily', 'Model');

/**
 * MtFamily Test Case
 *
 */
class MtFamilyTest extends CakeTestCase {

/**
 * Fixtures
 *
 * @var array
 */
	public $fixtures = array(
		'app.mt_family'
	);

/**
 * setUp method
 *
 * @return void
 */
	public function setUp() {
		parent::setUp();
		$this->MtFamily = ClassRegistry::init('MtFamily');
	}

/**
 * tearDown method
 *
 * @return void
 */
	public function tearDown() {
		unset($this->MtFamily);

		parent::tearDown();
	}

}
