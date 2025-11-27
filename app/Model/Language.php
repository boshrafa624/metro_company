<?php
App::uses('AppModel', 'Model');
/**
 * Language Model
 *
 */
class Language extends AppModel {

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
		'code' => array(
			'len' => array(
                'rule' => '/^[a-z]{3,3}$/s', 
                'message' => 'Code must be 3 letters (lowercase) long.'
            ),
            'ISOLang' => array(
                'rule' => 'ISOLang', 
                'message' => 'language is not ISO 639-3.'
            ),
            'unique' => array(
                'rule' => 'isUnique', 
                'message' => 'Language code already exists.'
            ),
		),
		'name' => array(
			'notBlank' => array(
				'rule' => array('notBlank'),
				'message' => 'field required',
			),
		),
		'direction' => array(
			'allowedChoice' => array(
                'rule' => array('inList', array('ltr', 'rtl')),
                'message' => 'Invalid language direction.',
                )
		),
	);

/**
 * Checks that a code is ISO Lang
 *
 * Returns true if code is ISO 639-3 Lang
 *
 * $check can be passed as an array:
 * array('check' => 'valueToCheck');
 *
 * @param mixed $check Value to check
 * @return boolean Success
 * @access public
 */        
    public function ISOLang($check) {
        App::uses('L10n', 'I18n');
        $L10n = new L10n();
        if ($L10n->map($check['code'])) {
            return true;
        } 
        return false;
    }

/**
* check if this language is default.
*
* @param  id for query in this language.
* @return true if this language is default else false
*/
	public function isDefault($id) {
	   $currentLanguage=$this->read(array('is_default'),$id);
       return $currentLanguage[$this->alias]['is_default'] == 1;
	}
    
/**
* check if this language is master.
*
* @param  id for query in this language.
* @return true if this language is default else false
*/
	public function isMaster($id) {
	   $currentLanguage = $this->read(array('is_master'),$id);
       return $currentLanguage[$this->alias]['is_master'] == 1;
	}
   
/**
* Called after each successful save operation.
* set default language
*
* @param boolean $created True if this save created a new record
* @return void
* @link http://book.cakephp.org/2.0/en/models/callback-methods.html#aftersave
*/
	public function afterSave($created, $options = array()) {
	   $last = $this->read();
       if($last[$this->alias]['is_default']){
           $this->updateAll(array('is_default'=>'0'),array('id <>'=>$this->id)); 
       }
       parent::afterSave($created);
	}
 
}

