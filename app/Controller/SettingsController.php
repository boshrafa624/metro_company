<?php
App::uses('AppController', 'Controller');
/**
 * Settings Controller
 *
 * @property Setting $Setting
 */
class SettingsController extends AppController {
    
    public $components = array('Paginator');
/**
 * admin_index method
 *
 * @return void
 */
	public function admin_index() {
        if (Configure::read('debug') >=2 ) {
            $this->Setting->recursive = 0;
            $this->Setting->Behaviors->detach('Translate');
            $this->set('settings', $this->Paginator->paginate());
        }
        $this->set('title_for_layout',__d('admin','List Settings'));
	}
/**
 * admin_edit_all method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_edit_all($prefix = null) {
		if ($this->request->is('post') || $this->request->is('put')) {
           if($this->Setting->saveMany($this->request->data,array('atomic' => false))) {
                $this->Session->setFlash(__d('admin','The Settings have been saved'),'default',array('class' => 'message success'));
			    //$this->redirect(array('action' => 'index'));    
            } else {
                $this->Session->setFlash(__d('admin','The Settings coud not be saved. please, try again.'));
            }
		} 
        $this->Setting->locale = Configure::read('Config.language');
        if (is_null($prefix)) {
            $options = array('conditions' => array('Setting.is_hidden' => 0),
                             'order' => 'key ASC');
            $title = 'Edit All Settings';    
        } else {
            $options = array('conditions' => array('Setting.is_hidden' => 0,'Setting.key LIKE' => $prefix.'_%'),
                             'order' => 'key ASC');
            $title = Inflector::camelize($prefix).' Settings';
        }
        $this->set('settings', $this->Setting->find('all', $options));
        $this->set('title_for_layout',__d('admin',$title));
	}
/**
 * admin_add method
 *
 * @return void
 */
	public function admin_add() {
		$type = 'string';
		if ($this->request->is('post')) {
		    $error = 0;   
            if(isset($this->request->data['Setting']['type'])) { 
                $type = $this->request->data['Setting']['type'];
                switch ($this->request->data['Setting']['type']){ 
                	case 'drop':
                        $value_actual = explode(',',trim($this->request->data['Setting']['value_actual'],','));
                        $value_actual = array_combine($value_actual,$value_actual);
                        $value_actual_default = current($value_actual);
                        $value_actual = am(array('default' => current($value_actual)),$value_actual);                           
                	break;                
                	case 'integer':
                        if(!is_numeric($this->request->data['Setting']['value_actual'])){
                            $error = 'please input valid integer';
                        }         
                	break;
                }  
            }
            $translate_error = false;
            $allLanguage = $this->_getAllLanguage();
            foreach($allLanguage as $lang) {
                if (empty($this->request->data['Setting']['title_'.$lang['Language']['code']])) {
                    $translate_error = true;
                    break;
                }
            }
            if (!$this->Setting->validateAssociated($this->request->data,array('validate' => 'first')) || $error || $translate_error) {
                if ($error) {
                    $this->Session->setFlash(__d('admin',$error));
                } elseif($translate_error) {
                    $this->Session->setFlash(__d('admin','***Please input valid data'));
                } else {
                    $this->Session->setFlash(__d('admin','Please input valid data'));
                }
            } else {  
                if ($this->request->data['Setting']['type'] == 'drop') {
                    $this->request->data['Setting']['value_actual'] = $value_actual_default;
                    $this->request->data['Setting']['value_default'] = $value_actual;
                } else {
                    $this->request->data['Setting']['value_default'] = $this->request->data['Setting']['value_actual'];
                }
                $checkAdd = false;
                foreach($allLanguage as $lang){
                    if (!$checkAdd) {
                        $this->Setting->locale = $lang['Language']['code'];
                        $this->request->data['Setting']['title'] = $this->request->data['Setting']['title_'.$lang['Language']['code']];
                        $this->Setting->create(); 
                        if($this->Setting->save($this->request->data)){
                            $checkAdd = true;
                            $lastId = $this->Setting->getLastInsertID();  
                        }
                    } else {
                        $this->request->data['Setting']['id'] = $lastId;
                        $this->Setting->locale = $lang['Language']['code'];
                        $this->request->data['Setting']['title'] = $this->request->data['Setting']['title_'.$lang['Language']['code']];
                        $this->Setting->save($this->request->data);
                    }    
                }
                if($checkAdd) {
                    $this->Session->setFlash(__d('admin','The setting has been saved'),'default',array('class' => 'message success'));
		            $this->redirect(array('action' => 'index'));  
                } else {
                   $this->Session->setFlash(__d('admin','The setting could not be saved. Please, try again.'));
                   //$this->redirect(array('action' => 'add'));   
                }
            }	
		}
		$this->set(compact('type'));
        $this->set('title_for_layout',__d('admin','Add New Setting'));
	}
/**
 * admin_edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_edit($id = null) {
        $this->Setting->id = $id;
		if (!$this->Setting->exists()) {
			throw new NotFoundException(__('Invalid setting'));
		}
        $allLanguage = $this->_getAllLanguage();
		if ($this->request->is('post') || $this->request->is('put')) {
		    $error = 0; 
            $type = $this->Setting->read(array('type'), $id);  
            if ($type['Setting']['type'] == 'integer' && !is_numeric($this->request->data['Setting']['value_actual'])){                 
                    $error = 'please input valid integer';        
            }
            $translate_error = false;
            $allLanguage = $this->_getAllLanguage();
            foreach($allLanguage as $lang) {
                if (empty($this->request->data['Setting']['title_'.$lang['Language']['code']])) {
                    $translate_error = true;
                    break;
                }
            }  
            if (!$this->Setting->validateAssociated($this->request->data,array('validate' => 'first')) || $error || $translate_error) {
                if ($error) {
                    $this->Session->setFlash(__d('admin',$error));
                } else {
                    $this->Session->setFlash(__d('admin','Please input valid data'));
                }
            } else {
                $check_edit = false;
                foreach($allLanguage as $lang){
                    $this->request->data['Setting']['id'] = $id; 
                    $this->Setting->locale = $lang['Language']['code'];
                    $this->request->data['Setting']['title'] = $this->request->data['Setting']['title_'.$lang['Language']['code']];
                    if($this->Setting->save($this->request->data)){
                        $check_edit = true;
                    }    
                }
                if($check_edit){
                    $this->Session->setFlash(__d('admin','The setting has been saved'),'default',array('class' => 'message success'));
				    $this->redirect(array('action' => 'index'));    
                } else {
                    $this->Session->setFlash(__d('admin','The setting could not be saved. Please, try again.'));
                }
            }
		} else {
		    $this->Setting->locale = Configure::read('Config.language');
			$options = array('conditions' => array('Setting.' . $this->Setting->primaryKey => $id));
			$this->request->data = $this->Setting->find('first', $options);
            $translate_data = array();
            foreach($allLanguage as $lang) {
                $this->Setting->locale = $lang['Language']['code'];
                $translate_data[$lang['Language']['code']] = $this->Setting->read(array('title'), $id);
            }
            $this->set(compact('translate_data'));
		}
        $this->set('title_for_layout',__d('admin','Edit Setting'));
	}

/**
 * admin_toggle visible  method
 * @throws MethodNotAllowedException
 * @throws NotFoundException
 * @param  $id
 * @return void
 */
 
   public function admin_toggle_visible($id){
    	$this->Setting->id = $id;
		if (!$this->Setting->exists()) {
			throw new NotFoundException(__d('admin','Invalid setting'));
		}
        $this->Setting->recursive = 0;
        $visible = $this->Setting->read(array('is_hidden'));
        if($visible['Setting']['is_hidden']){
            $this->Setting->saveField('is_hidden',0);
        }else{
            $this->Setting->saveField('is_hidden',1);
        }
    	$this->Session->setFlash(__d('admin','The setting has been saved'),'default',array('class' => 'message success'));
		$this->redirect($this->referer(array('action' => 'index')));
    }

/**
 * admin_delete method
 *
 * @throws NotFoundException
 * @throws MethodNotAllowedException
 * @param string $id
 * @return void
 */
	public function admin_delete($id = null) {
		$this->Setting->id = $id;
		if (!$this->Setting->exists()) {
			throw new NotFoundException(__d('admin','Invalid setting'));
		}
		$this->request->onlyAllow('post', 'delete');
		if ($this->Setting->delete()) {
			$this->Session->setFlash(__d('admin','Setting deleted'),'default',array('class' => 'message success'));
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__d('admin','Setting was not deleted'));
		$this->redirect(array('action' => 'index'));
	}
}