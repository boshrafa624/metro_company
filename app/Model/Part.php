<?php
App::uses('AppModel', 'Model');
/**
 * Part Model
 *
 * @property Product $Product
 */
class Part extends AppModel {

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
				'message' => 'field required'
			),
            'isUniqueInSameLevel' =>array(
                'rule' => 'isUniqueInSameLevel',
                'message' => 'This field must be unique in the same level.',
                'on' => 'create'
            ),
		)
	);


/**
 * hasMany associations
 *
 * @var array
 */
	public $hasMany = array(
		'Image' => array(
			'className' => 'Image',
			'foreignKey' => 'part_id',
			'dependent' => false,
		)
	);

    
/**
 * Load Behaviers
 * 
 * @var array
 */
    var $actsAs = array(
        'Containable',
        'Serialized' => array('image'),
        'Tree',
        'Translate' => array('name' => 'nameTranslation')
    );
    


}
