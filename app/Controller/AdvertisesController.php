<?php
App::uses('AppController', 'Controller');
/**
 * Advertises Controller
 *
 * @property Advertise $Advertise
 */
class AdvertisesController extends AppController {
    public $helpers = array('Cache');
    public $cacheAction = array(
            'index'    => '+999 days',
            'view'     => '+999 days'
    );
    
   public $components = array('Paginator','UcenterUpload'); 
    
/**
 * index method
 *
 * @return void
 */
	public function index() {
        $this->Advertise->recursive = 0;
        $this->Paginator->settings = array(
                'fields' => array('Advertise.id','Advertise.name','Advertise.description','Advertise.slug','Advertise.image','Advertise.created'),
                'conditions'=>array('Advertise.name <>'=>'_UnTranslation'),
                'order' => 'Advertise.id DESC'
            );
		$this->set('advertises', $this->Paginator->paginate('Advertise'));
        $this->set('title_for_layout',__('List Advertise'));      	
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
	    $this->Advertise->id = $id;
		if (!$this->Advertise->exists()) {
			throw new NotFoundException(__d('admin','Invalid Advertise'));
		}
	    $currentAdvertise = $this->Advertise->read(null,$id);
	    $this->set('Advertise', $currentAdvertise);
        $this->set('title_for_layout',__('Advertise').' :: '.$currentAdvertise['Advertise']['name']);
        $this->set('description',$currentAdvertise['Advertise']['name']);
        $this->set('keywords',$currentAdvertise['Advertise']['keywords']); 
	}

/**
 * admin_index method
 *
 * @return void
 */
	public function admin_index() {
		$this->Advertise->recursive = 0;
        $this->Paginator->settings = array('fields' => array('Advertise.id','Advertise.name','Advertise.slug'));
		$this->set('advertises', $this->Paginator->paginate('Advertise'));
	}

/**
 * admin_add method
 *
 * @return void
 */
	public function admin_add() {
		if ($this->request->is('post')){
		    $checkAdd = false;  
		    $allLanguage = $this->_getAllLanguage();
            foreach($allLanguage as $lang){
                if(empty($this->request->data['Advertise']['name_'.$lang['Language']['code']])) {
                   $this->request->data['Advertise']['name_'.$lang['Language']['code']] = '_UnTranslation'; 
                }
                if(empty($this->request->data['Advertise']['description_'.$lang['Language']['code']])) {
                   $this->request->data['Advertise']['description_'.$lang['Language']['code']] = '_UnTranslation';  
                }    
                if(!$checkAdd) {
                    $imageReseved = $this->request->data['Advertise']['image'];
                    $this->request->data['Advertise']['image'] = null;
                    if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                        $uploadTo = WWW_ROOT.'img'.DS.'advertises';
                        $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                        $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                        $newFolderName = intval(($this->Advertise->getLastInsertID() + 1) / (Configure::read('GlobalSettings.core_max_post_in_folder')));
                        if (!file_exists($uploadTo.DS.$newFolderName)) {
                            mkdir($uploadTo.DS.$newFolderName,0755);
                        }
                        $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo.DS.$newFolderName.DS,$typeAllowed,$maxFileSize);
                        if (empty($result['error'])) { 
                           $temp_name_img = array();
                           $temp_name_img[] = $newFolderName;
                           $temp_name_img[] = $result['imageName']; 
                           $this->request->data['Advertise']['image'] = $temp_name_img;
                           //resize operations:
                           if(Configure::read('GlobalSettings.advertise_allow_resize_img')){
                                $w_h = explode('*',Configure::read('GlobalSettings.advertise_resize_small')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.advertise_resize_medium')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.advertise_resize_larg')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h)); 
                           }    
                        } else {
                           $this->Session->setFlash($result['error']);
                           $this->redirect(array('action' => 'add')); 
                        }
                    }
                    $this->Advertise->locale = $lang['Language']['code'];
                    $this->request->data['Advertise']['name']  = $this->request->data['Advertise']['name_'.$lang['Language']['code']];
                    $this->request->data['Advertise']['description']  = $this->request->data['Advertise']['description_'.$lang['Language']['code']];
                    $this->Advertise->create(); 
                    if($this->Advertise->save($this->request->data)){
                        $checkAdd = true;
                        $lastId = $this->Advertise->getLastInsertID();  
                    } else {
                        unset($this->request->data['Advertise']['name_'.$lang['Language']['code']],$this->request->data['Advertise']['description_'.$lang['Language']['code']]);
                    }
               }else{
                    $this->request->data['Advertise']['id'] = $lastId;
                    $this->Advertise->locale = $lang['Language']['code'];
                    $this->request->data['Advertise']['name']  = $this->request->data['Advertise']['name_'.$lang['Language']['code']];
                    $this->request->data['Advertise']['description']  = $this->request->data['Advertise']['description_'.$lang['Language']['code']];
                    if(!$this->Advertise->save($this->request->data)){
                      $this->Session->setFlash(__d('admin','Error in save your Advertise'));
                      $this->redirect(array('action' => 'add'));   
                    }
               }                         
            }  
			if ($checkAdd) {
				$this->Session->setFlash(__d('admin','The Advertise has been saved'),'default',array('class' => 'message success'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__d('admin','The Advertise could not be saved. Please, try again.'));
			}
		}
        $this->set('mapLocale',$this->_getLocaleMapping(Configure::read('Config.language')));
	}

/**
 * admin_edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_edit($id = null) {
		$this->Advertise->id = $id;
		if (!$this->Advertise->exists()) {
			throw new NotFoundException(__d('admin','Invalid Advertise'));
		}
        $old_advertise = $this->Advertise->read('image',$id);
        $allLanguage = $this->_getAllLanguage();
		if ($this->request->is('post') || $this->request->is('put')) {
		    $check_edit = false;
            foreach($allLanguage as $lang){
              if(empty($this->request->data['Advertise']['name_'.$lang['Language']['code']])) {
                   $this->request->data['Advertise']['name_'.$lang['Language']['code']] = $lang['Language']['code'].'_UnTranslation'; 
                }
              if(empty($this->request->data['Advertise']['description_'.$lang['Language']['code']])) {
                   $this->request->data['Advertise']['description_'.$lang['Language']['code']] = $lang['Language']['code'].'_UnTranslation';  
                }
              if(!$check_edit){
                if(!empty($this->request->data['Advertise']['image'])){
                $imageReseved = $this->request->data['Advertise']['image'];
                unset($this->request->data['Advertise']['image']);
                if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                    $uploadTo = WWW_ROOT.'img'.DS.'advertises'.DS.$old_advertise['Advertise']['image'][0].DS;
                    $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                    $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                    $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo,$typeAllowed,$maxFileSize);
                    if (empty($result['error'])) { 
                       $temp_name_img = array();
                       $temp_name_img[] = $old_advertise['Advertise']['image'][0];
                       $temp_name_img[] = $result['imageName']; 
                       $this->request->data['Advertise']['image'] = $temp_name_img;
                       //resize operations:
                       if (Configure::read('GlobalSettings.advertise_allow_resize_img')) {
                                $w_h = explode('*',Configure::read('GlobalSettings.advertise_resize_small')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.advertise_resize_medium')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.advertise_resize_larg')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo,current($w_h),end($w_h)); 
                       } 
                       //delete old images:
                       unlink($uploadTo.$old_advertise['Advertise']['image'][1]);
                       if (file_exists($uploadTo.'small_'.$old_advertise['Advertise']['image'][1])) {
                            unlink($uploadTo.'small_'.$old_advertise['Advertise']['image'][1]);
                        }
                        if (file_exists($uploadTo.'medium_'.$old_advertise['Advertise']['image'][1])) {
                            unlink($uploadTo.'medium_'.$old_advertise['Advertise']['image'][1]);
                        }
                        if (file_exists($uploadTo.'larg_'.$old_advertise['Advertise']['image'][1])) {
                            unlink($uploadTo.'larg_'.$old_advertise['Advertise']['image'][1]);
                        }     
                    } else {
                       $this->Session->setFlash($result['error']);
                       $this->redirect(array('action' => 'edit',$id)); 
                    }
                  }
                }
              }
              $this->request->data['Advertise']['id'] = $id; 
              $this->Advertise->locale = $lang['Language']['code']; 
              $this->request->data['Advertise']['name']  = $this->request->data['Advertise']['name_'.$lang['Language']['code']];
              $this->request->data['Advertise']['description']  = $this->request->data['Advertise']['description_'.$lang['Language']['code']];
              if($this->Advertise->save($this->request->data)){
                $check_edit = true;
              }  
                  
            }
			if ($check_edit) {
				$this->Session->setFlash(__d('admin','The Advertise has been saved'),'default',array('class' => 'message success'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__d('admin','The Advertise could not be saved. Please, try again.'));
			}
		} else { 
          $this->set('data',$this->request->data);    	   
		}
        foreach ($allLanguage as $lang  ){
            $translate_data = array();
            foreach($allLanguage as $lang) {
                $this->Advertise->locale = $lang['Language']['code'];
                $translate_data[$lang['Language']['code']] = $this->Advertise->find('first',array('conditions' => array('Advertise.id' => $id)));
            }
            $this->set(compact('translate_data'));    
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
		$this->Advertise->id = $id;
		if (!$this->Advertise->exists()) {
			throw new NotFoundException(__d('admin','Invalid advertise'));
		}
        $old_advertise = $this->Advertise->read('image', $id);
		if ($this->Advertise->delete()) {
		    $uploadTo = WWW_ROOT.'img'.DS.'advertises'.DS.$old_advertise['Advertise']['image'][0].DS;
            unlink($uploadTo.$old_advertise['Advertise']['image'][1]);
            if (file_exists($uploadTo.'small_'.$old_advertise['Advertise']['image'][1])) {
                unlink($uploadTo.'small_'.$old_advertise['Advertise']['image'][1]);
            }
            if (file_exists($uploadTo.'medium_'.$old_advertise['Advertise']['image'][1])) {
                unlink($uploadTo.'medium_'.$old_advertise['Advertise']['image'][1]);
            }
            if (file_exists($uploadTo.'larg_'.$old_advertise['Advertise']['image'][1])) {
                unlink($uploadTo.'larg_'.$old_advertise['Advertise']['image'][1]);
            }
			$this->Session->setFlash(__d('admin','Advertise deleted'),'default',array('class' => 'message success'));
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__d('admin','Advertise was not deleted'));
		$this->redirect(array('action' => 'index'));
	}
}
