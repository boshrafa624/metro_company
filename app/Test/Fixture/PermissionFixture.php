<?php
/**
 * PermissionFixture
 *
 */
class PermissionFixture extends CakeTestFixture {

/**
 * Fields
 *
 * @var array
 */
	public $fields = array(
		'id' => array('type' => 'integer', 'null' => false, 'default' => null, 'key' => 'primary'),
		'user_id' => array('type' => 'integer', 'null' => false, 'default' => null, 'length' => 10),
		'category_id' => array('type' => 'integer', 'null' => false, 'default' => null),
		'read' => array('type' => 'integer', 'null' => false, 'default' => '0', 'length' => 2),
		'create' => array('type' => 'integer', 'null' => false, 'default' => '0', 'length' => 2),
		'update' => array('type' => 'integer', 'null' => false, 'default' => '0', 'length' => 2),
		'delete' => array('type' => 'integer', 'null' => false, 'default' => '0', 'length' => 2),
		'indexes' => array(
			'PRIMARY' => array('column' => 'id', 'unique' => 1)
		),
		'tableParameters' => array('charset' => 'latin1', 'collate' => 'latin1_swedish_ci', 'engine' => 'MyISAM')
	);

/**
 * Records
 *
 * @var array
 */
	public $records = array(
		array(
			'id' => 1,
			'user_id' => 1,
			'category_id' => 1,
			'read' => 1,
			'create' => 1,
			'update' => 1,
			'delete' => 1
		),
	);

}
