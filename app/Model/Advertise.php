<?php
App::uses('AppModel', 'Model');
/**
 * Page Model
 *
 */
class Advertise extends AppModel {

/**
 * Display field
 *
 * @var string
 */
	public $displayField = 'name';

/**
 * Validation rules
 *
 * @var array
 */
	public $validate = array(
		'name' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				'message' => 'field required',
			),
		),
		'slug' => array(
			'alphaNumericDU' => array(
				'rule' => '|^[0-9a-zA-Z_-]*$|',
				'message' => 'Slug can only be letters, numbers, dash and underscore',
				'allowEmpty' => false,
			),
            'isUnique' =>array(
                'rule' => 'isUnique',
                'message' => 'This field must be unique.',
            ),
		),
		'description' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
                'message' => 'field required',	
			),
		),
	);
      
 /**
 * Load Behaviers
 * 
 * @var array
 */
    var $actsAs = array(
        'Serialized' => array('image'),
        'Translate' => array('name','description')
    );
}