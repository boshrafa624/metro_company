<?php
App::uses('RulesRole', 'Model');

/**
 * RulesRole Test Case
 *
 */
class RulesRoleTest extends CakeTestCase {

/**
 * Fixtures
 *
 * @var array
 */
	public $fixtures = array(
		'app.rules_role',
		'app.rule',
		'app.rule_role',
		'app.role',
		'app.w',
		'app.user'
	);

/**
 * setUp method
 *
 * @return void
 */
	public function setUp() {
		parent::setUp();
		$this->RulesRole = ClassRegistry::init('RulesRole');
	}

/**
 * tearDown method
 *
 * @return void
 */
	public function tearDown() {
		unset($this->RulesRole);

		parent::tearDown();
	}

}
