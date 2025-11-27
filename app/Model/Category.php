<?php
App::uses('AppModel', 'Model');
/**
 * Category Model
 *
 * @property Product $Product
 */
class Category extends AppModel {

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
		'Product' => array(
			'className' => 'Product',
			'foreignKey' => 'category_id',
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
        'Serialized' => array('image','cover','icone'),
        'Tree',
        'Translate' => array('name' => 'nameTranslation')
    );
}
