<?php
App::uses('AppModel', 'Model');
/**
 * Attachment Model
 *
 * @property Product $Product
 */
class Album extends AppModel {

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
		'type' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				'message' => 'Please input integer number',
			),
		)
	);
    
/**
 * Load Behaviers
 * 
 * @var array
 */
    public $actsAs = array(
        'Serialized' => array('path'),
        'Translate' => array('name','discription')
    );
}
