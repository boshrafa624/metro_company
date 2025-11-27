<?php
App::uses('AppController', 'Controller');
/**
 * Languages Controller
 *
 * @property Language $Language
 */
class LanguagesController extends AppController {

/**
 * admin_index method
 *
 * @return void
 */
	public function admin_index() {
		$this->Language->recursive = 0;
		$this->set('languages', $this->paginate());
	}

/**
 * admin_view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_view($id = null) {
		$this->Language->id = $id;
		if (!$this->Language->exists()) {
			throw new NotFoundException(__d('admin','Invalid language'));
		}
		$this->set('language', $this->Language->read(null, $id));
	}

/**
 * admin_add method
 *
 * @return void
 */
	public function admin_add() {
		if ($this->request->is('post')) {
            $imageReseved = $this->request->data['Language']['icon'];
            $this->request->data['Language']['icon'] = null;
            if($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                $SeperatorImage = explode('.',$imageReseved['name']);
                $ext = end($SeperatorImage);
                $PrefixName = uniqid('icon_language_');
                $changName = $PrefixName.'.'.$ext;
                $strlowe = strtolower($ext);
                $premission = explode(',',Configure::read('GlobalSettings.core_allow_images_ext'));
                if(in_array($ext,$premission)){
                    move_uploaded_file($imageReseved['tmp_name'],WWW_ROOT.'img'.DS.'languages'.DS.$changName);
                }else{
                    $this->Session->setFlash(__d('admin','dont allow this extension image:').$ext);
                    $this->redirect(array('action' => 'add'));
                }
                $this->request->data['Language']['icon'] = $changName;  
            }
			$this->Language->create();
			if ($this->Language->save($this->request->data)) {
				$this->Session->setFlash(__d('admin','The language has been saved'),'default',array('class' => 'message success'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__d('admin','The language could not be saved. Please, try again.'));
			}
		}
	}

/**
 * admin_edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_edit($id = null) {
		$this->Language->id = $id;
		if (!$this->Language->exists()) {
			throw new NotFoundException(__d('admin','Invalid language'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
		    $imageReseved = $this->request->data['Language']['icon'];
            unset($this->request->data['Language']['icon']);
            if($imageReseved['size'] > 0 && $imageReseved['error'] == 0){
                $SeperatorImage = explode('.',$imageReseved['name']);
                $ext = end($SeperatorImage);
                $PrefixName = uniqid('icon_language_');
                $changName = $PrefixName.'.'.$ext;
                $strlowe = strtolower($ext);
                $premission = explode(',',Configure::read('GlobalSettings.core_allow_images_ext'));
                if(in_array($ext,$premission)){
                    move_uploaded_file($imageReseved['tmp_name'],WWW_ROOT.'img'.DS.'languages'.DS.$changName);
                }else{
                    $this->Session->setFlash(__d('admin','dont allow this extension image:').$ext);
                    $this->redirect(array('action' => 'add'));
                }
                $this->request->data['Language']['icon'] = $changName;
                $lastIcon= $this->Language->read(array('icon'), $id);
                unlink(WWW_ROOT.'img'.DS.'languages'.DS.$lastIcon['Language']['icon']);
            }
			if ($this->Language->save($this->request->data)) {
				$this->Session->setFlash(__d('admin','The language has been saved'),'default',array('class' => 'message success'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__d('admin','The language could not be saved. Please, try again.'));
			}
		} else {
			$this->request->data = $this->Language->read(null, $id);
		}
	}
/**
 * admin_edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_setDefault($id = null) {
		if (!$this->request->is('post')) {
			throw new MethodNotAllowedException();
		}
        $this->Language->id = $id;
		if ($this->Language->saveField('is_default',1)) {
			$this->Session->setFlash(__d('admin','The language has been set default'),'default',array('class' => 'message success'));
			$this->redirect(array('action' => 'index'));
		} else {
			$this->Session->setFlash(__d('admin','The language could not be set default. Please, try again.'));
		}
	}

/**
 * admin_delete method
 *
 * @throws MethodNotAllowedException
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_delete($id = null) {
		if (!$this->request->is('post')) {
			throw new MethodNotAllowedException();
		}
		$this->Language->id = $id;
		if (!$this->Language->exists()) {
			throw new NotFoundException(__d('admin','Invalid language'));
		}
        if($this->Language->isMaster($id)){
      		$this->Session->setFlash(__d('admin','You can\'t delete master language'));
		    $this->redirect(array('action' => 'index'));  
        }
        if($this->Language->isDefault($id)){
      		$this->Session->setFlash(__d('admin','You can\'t delete default language'));
		    $this->redirect(array('action' => 'index'));  
        }
		if ($this->Language->delete()) {
			$this->Session->setFlash(__d('admin','Language deleted'),'default',array('class' => 'message success'));
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__d('admin','Language was not deleted'));
		$this->redirect(array('action' => 'index'));
	}
}
