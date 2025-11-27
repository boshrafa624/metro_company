<?php
App::uses('AppModel', 'Model');
/**
 * Image Model
 *
 * @property Product $Product
 */
class Image extends AppModel {

/**
 * Display field
 *
 * @var string
 */
	public $displayField = 'name';
    public $translateModel = 'ImageI18n';

/**
 * Validation rules
 *
 * @var array
 */
	public $validate = array(
		'type' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				'message' => 'Please input integer number',
			),
		),
		'name' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				'message' => 'field required',
			),
		),
	);

	//The Associations below have been created with all possible keys, those that are not needed can be removed

/**
 * belongsTo associations
 *
 * @var array
 */
	public $belongsTo = array(
		'Part' => array(
			'className' => 'Part',
			'foreignKey' => 'part_id',
			'conditions' => '',
			'fields' => '',
			'order' => ''
		)
	);
    
/**
 * Load Behaviers
 * 
 * @var array
 */
    public $actsAs = array(
        'Serialized' => array('path'),
        'Translate' => array('name')
    );
}
