<?php
/**
 * Application model for CakePHP.
 *
 * This file is application-wide model file. You can put all
 * application-wide model-related methods here.
 *
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       app.Model
 * @since         CakePHP(tm) v 0.2.9
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */

App::uses('Model', 'Model');

/**
 * Application model for Cake.
 *
 * Add your application-wide methods in the class below, your models
 * will inherit them.
 *
 * @package       app.Model
 */
class AppModel extends Model {
    function invalidate($field, $value = true) {
	   return parent::invalidate($field, __d('validation',$value));
    }

/**
 * Checks that a name is unique in the same level ( same parent_id )
 *
 * Returns true if name is unique
 *
 * $check can be passed as an array:
 * array('check' => 'valueToCheck');
 *
 * @param mixed $check Value to check
 * @return boolean Success
 * @access public
 */        
    function isUniqueInSameLevel($check){
        
        if(!isset($this->data[$this->alias]['parent_id']) || empty($this->data[$this->alias]['parent_id'])){
            $check = array_merge($check,array($this->alias.'.parent_id' => null));
        }else{
            $check = array_merge($check,array($this->alias.'.parent_id' => $this->data[$this->alias]['parent_id']));
        }
        if($this->id){
           $check = array_merge($check,array($this->alias.'.id <>' => $this->id)); 
        }
        $existing_name = $this->find('count',array('conditions' => $check,'recursive' => -1));
        return $existing_name == 0;
    }
    
/**
 * Called after each successful save operation.
 *
 * @param boolean $created True if this save created a new record
 * @param array $options Options passed from Model::save().
 * @return void
 * @link http://book.cakephp.org/2.0/en/models/callback-methods.html#aftersave
 * @see Model::save()
 */
	public function afterSave($created, $options = array()) {
	   Cache::clear();
	}
 
 /**
 * Called after every deletion operation.
 *
 * @return void
 * @link http://book.cakephp.org/2.0/en/models/callback-methods.html#afterdelete
 */
	public function afterDelete() {
	   Cache::clear();
	}
    
}
