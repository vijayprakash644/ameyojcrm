<?php
App::uses('MtInvestment', 'Model');

/**
 * MtInvestment Test Case
 *
 */
class MtInvestmentTest extends CakeTestCase {

/**
 * Fixtures
 *
 * @var array
 */
	public $fixtures = array(
		'app.mt_investment'
	);

/**
 * setUp method
 *
 * @return void
 */
	public function setUp() {
		parent::setUp();
		$this->MtInvestment = ClassRegistry::init('MtInvestment');
	}

/**
 * tearDown method
 *
 * @return void
 */
	public function tearDown() {
		unset($this->MtInvestment);

		parent::tearDown();
	}

}
