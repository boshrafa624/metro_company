<?php
App::uses('AppModel', 'Model');
/**
 * Attachment Model
 *
 * @property Product $Product
 */
class Attachment extends AppModel {

/**
 * Display field
 *
 * @var string
 */
	public $displayField = 'name';
    public $translateModel = 'AttachmentI18n';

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
		'Product' => array(
			'className' => 'Product',
			'foreignKey' => 'product_id',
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
/**
* Called after each successful save operation.
* set default language
*
* @param boolean $created True if this save created a new record
* @return void
* @link http://book.cakephp.org/2.0/en/models/callback-methods.html#aftersave
*/
	public function afterSave($created, $options = array()) {
	   $this->recursive = -1;
	   $last = $this->read();
       if($last[$this->alias]['is_main']){
           $this->updateAll(array('is_main'=>'0'),array($this->alias.'.id <>'=>$this->id,$this->alias.'.product_id' => $last[$this->alias]['product_id'])); 
       }
       parent::afterSave($created);
	}
}