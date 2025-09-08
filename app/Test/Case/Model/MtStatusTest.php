<?php
App::uses('MtStatus', 'Model');

/**
 * MtStatus Test Case
 *
 */
class MtStatusTest extends CakeTestCase {

/**
 * Fixtures
 *
 * @var array
 */
	public $fixtures = array(
		'app.mt_status'
	);

/**
 * setUp method
 *
 * @return void
 */
	public function setUp() {
		parent::setUp();
		$this->MtStatus = ClassRegistry::init('MtStatus');
	}

/**
 * tearDown method
 *
 * @return void
 */
	public function tearDown() {
		unset($this->MtStatus);

		parent::tearDown();
	}

}
