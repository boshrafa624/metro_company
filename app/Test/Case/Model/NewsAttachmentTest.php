<?php
App::uses('NewsAttachment', 'Model');

/**
 * NewsAttachment Test Case
 *
 */
class NewsAttachmentTest extends CakeTestCase {

/**
 * Fixtures
 *
 * @var array
 */
	public $fixtures = array(
		'app.news_attachment',
		'app.news',
		'app.attachment'
	);

/**
 * setUp method
 *
 * @return void
 */
	public function setUp() {
		parent::setUp();
		$this->NewsAttachment = ClassRegistry::init('NewsAttachment');
	}

/**
 * tearDown method
 *
 * @return void
 */
	public function tearDown() {
		unset($this->NewsAttachment);

		parent::tearDown();
	}

}
