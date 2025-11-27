<?php
/**
 * Application level Controller
 *
 * This file is application-wide controller file. You can put all
 * application-wide controller-related methods here.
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
 * @package       app.Controller
 * @since         CakePHP(tm) v 0.2.9
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */

App::uses('Controller', 'Controller');

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @package		app.Controller
 * @link		http://book.cakephp.org/2.0/en/controllers.html#the-app-controller
 */
class AppController extends Controller {
    public $uses = array('Setting','Language');
    public $components = array('Session','QuickApps');
    public $helpers = array('Text','CategoriesMenu');


    function _getLocaleMapping($locale) {
        App::uses('L10n', 'I18n');
        $L10n = new L10n();
        return $L10n->map($locale);            
    }
      
/**
 * _getDefaultLanguage method
 *   
 * @return default language code.
 */    
    public function _getDefaultLanguage() {
         $defaultLanguage = $this->Language->find('first',array('conditions'=>array('is_default'=>1),'fields'=>array('code')));
         if(!empty($defaultLanguage)){
             return $defaultLanguage['Language']['code'];   
         }else{
             $masterLanguage = $this->Language->find('first',array('conditions'=>array('is_master'=>1),'fields'=>array('code')));
             if (!empty($masterLanguage)) {
                return $masterLanguage['Language']['code'];
             } else {
                return 'eng';
             }   
         } 
    } 
    
/**
 * _getAllLanguage method
 *   
 * @return all languages.
 */     
    public function _getAllLanguage(){
        return $this->Language->find('all',array('order' => 'is_default DESC'));    
    }
    
    public function beforeRender() {
        parent::beforeRender();
    
        $controllerName = strtolower($this->request->params['controller']);
        $currentCategoryId = null;
    
        if ($controllerName === 'categories') {
            if (!empty($this->request->params['pass'][1]) && is_numeric($this->request->params['pass'][1])) {
                $currentCategoryId = (int)$this->request->params['pass'][1];
            }
    
        } elseif ($controllerName === 'products') {
            if (!empty($category['Category']['id'])) {
                $currentCategoryId = (int)$category['Category']['id'];
            }
        }
    
        $this->set('currentCategoryId', $currentCategoryId);
    }

}
