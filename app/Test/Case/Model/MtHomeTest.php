<?php
App::uses('MtHome', 'Model');

/**
 * MtHome Test Case
 *
 */
class MtHomeTest extends CakeTestCase {

/**
 * Fixtures
 *
 * @var array
 */
	public $fixtures = array(
		'app.mt_home'
	);

/**
 * setUp method
 *
 * @return void
 */
	public function setUp() {
		parent::setUp();
		$this->MtHome = ClassRegistry::init('MtHome');
	}

/**
 * tearDown method
 *
 * @return void
 */
	public function tearDown() {
		unset($this->MtHome);

		parent::tearDown();
	}

}
