<?php
App::uses('AppModel', 'Model');
class Setting extends AppModel {
	public $name = 'Setting';
	public $displayField = 'key';
	public $validate = array(
		'is_hidden' => array(
			'boolean' => array(
				'rule' => array('boolean'),
			),
		),
		'type' => array(
			'inList' => array(
                'rule' => array('inList', array('string', 'larg_string','password','boolean','integer','drop')),
                'message' => 'Invalid Setting Type',
            )
		),
		'key' => array(
			'alphaNumericDU' => array(
				'rule' => '|^[0-9a-zA-Z_-]*$|',
				'message' => 'Key can only be letters, numbers, dash and underscore',
				'allowEmpty' => false,
			),
            'unique' => array(
				'rule' => 'isUnique',
				'message' => 'This field must be unique.',
			),
		),
		'ordering' => array(
			'numeric' => array(
				'rule' => array('numeric'),
				'message' => 'must be numeric',
			),
		),
	);
    
    public $actsAs = array(
        'Serialized' => array('value_actual','value_default'),
        'Ordered' => array(
            'field' => 'ordering',
            'foreign_key' => null,
        ),
        'Translate' => array('title')
    );
}
