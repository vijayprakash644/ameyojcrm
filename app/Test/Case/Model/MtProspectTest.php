<?php
App::uses('MtProspect', 'Model');

/**
 * MtProspect Test Case
 *
 */
class MtProspectTest extends CakeTestCase {

/**
 * Fixtures
 *
 * @var array
 */
	public $fixtures = array(
		'app.mt_prospect'
	);

/**
 * setUp method
 *
 * @return void
 */
	public function setUp() {
		parent::setUp();
		$this->MtProspect = ClassRegistry::init('MtProspect');
	}

/**
 * tearDown method
 *
 * @return void
 */
	public function tearDown() {
		unset($this->MtProspect);

		parent::tearDown();
	}

}
