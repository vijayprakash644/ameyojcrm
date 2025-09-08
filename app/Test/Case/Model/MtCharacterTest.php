<?php
App::uses('MtCharacter', 'Model');

/**
 * MtCharacter Test Case
 *
 */
class MtCharacterTest extends CakeTestCase {

/**
 * Fixtures
 *
 * @var array
 */
	public $fixtures = array(
		'app.mt_character'
	);

/**
 * setUp method
 *
 * @return void
 */
	public function setUp() {
		parent::setUp();
		$this->MtCharacter = ClassRegistry::init('MtCharacter');
	}

/**
 * tearDown method
 *
 * @return void
 */
	public function tearDown() {
		unset($this->MtCharacter);

		parent::tearDown();
	}

}
