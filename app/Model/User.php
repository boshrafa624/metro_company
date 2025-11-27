<?php
App::uses('AppModel', 'Model');
/**
 * User Model
 *
 */
class User extends AppModel {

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
		'username' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				'message' => 'field required',
			),
            'unique' => array(
				'rule' => 'isUnique',
				'message' => 'This field must be unique.',
			)
		),
		'password' => array(
            'rule' => array('minLength', 6),
            'message' => 'كلمة المرور يبجب ان تتألف من ستة محارف على الأقل',
        ),
		'name' => array(
			'notBlank' => array (
				'rule' => array('notBlank'),
				'message' => 'field required',
			),
		),
		'email' => array(
			'email' => array(
				'rule' => array('email'),
				'message' => 'Please input valid email',
			),
		)
	);
}
