<?php
App::uses('AppController', 'Controller');
/**
 * Pimages Controller
 *
 * @property Ppimage $Ppimage
 * @property PaginatorComponent $Paginator
 */
class PimagesController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator','UcenterUpload');

/**
 * admin_index method
 *
 * @return void
 */
	public function admin_index($pageId = null) {
	    if (!$this->Pimage->Page->exists($pageId)) {
			throw new NotFoundException(__('Invalid page'));
		}
        $conditions = array('Pimage.page_id' => $pageId);
        $this->paginate = array('conditions' => $conditions,'recursive' => -1);
		$this->set('pimages', $this->Paginator->paginate('Pimage'));
        
        $currentPage = $this->Pimage->Page->find('first',array(
                'conditions' => array('Page.id' => $pageId),
                'fields' => array('Page.id','Page.name'),
                'recursive' => -1     
            ));
        $this->set(compact('currentPage'));
	}

/**
 * admin_view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_view($id = null) {
		if (!$this->Pimage->exists($id)) {
			throw new NotFoundException(__('Invalid image'));
		}
		$options = array('conditions' => array('Pimage.' . $this->Pimage->primaryKey => $id));
		$this->set('image', $this->Pimage->find('first', $options));
	}

/**
 * admin_add method
 *
 * @return void
 */
	public function admin_add($pageId = null) {
	    if (!$this->Pimage->Page->exists($pageId)) {
			throw new NotFoundException(__('Invalid Page'));
		}
        $currentPage = $this->Pimage->Page->find('first',array(
                'conditions' => array('Page.id' => $pageId),
                'fields' => array('Page.id','Page.name'),
                'recursive' => -1     
            ));
        $this->set(compact('currentPage'));
        
		if ($this->request->is('post')) {
		    $this->request->data['Pimage']['page_id'] = $pageId;
            $checkAdd = false;
            $allLanguage = $this->_getAllLanguage();
            foreach($allLanguage as $lang) {
                if(empty($this->request->data['Pimage']['name_'.$lang['Language']['code']])) {
                   $this->request->data['Pimage']['name_'.$lang['Language']['code']] = '_UnTranslation'; 
                }
                if (!$checkAdd) {
                    //**********************************
                    $fileReseved = $this->request->data['Pimage']['path'];
                    unset($this->request->data['Pimage']['path']); 
                    if ($fileReseved['size'] > 0 && $fileReseved['error'] == 0) {
                        $uploadTo = WWW_ROOT.'img'.DS.'pimages';
                        $newFolderName = intval(($this->Pimage->getLastInsertID() + 1) / (Configure::read('GlobalSettings.core_max_post_in_folder')));
                        if (!file_exists($uploadTo.DS.$newFolderName)) {
                            mkdir($uploadTo.DS.$newFolderName,0777);
                        }
                        if (0 == $this->request->data['Pimage']['type']) {//image file ############
                            $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                            $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                            $result = $this->UcenterUpload->uploadImage($fileReseved,$uploadTo.DS.$newFolderName.DS,$typeAllowed,$maxFileSize);
                            if (empty($result['error'])) { 
                               $temp_name_img = array();
                               $temp_name_img[] = $newFolderName;
                               $temp_name_img[] = $result['imageName']; 
                               $this->request->data['Pimage']['path'] = $temp_name_img;
                               //resize operations:
                               if(Configure::read('GlobalSettings.image_allow_resize_img')){
                                    $w_h = explode('*',Configure::read('GlobalSettings.image_resize_small')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                    $w_h = explode('*',Configure::read('GlobalSettings.image_resize_medium')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                    $w_h = explode('*',Configure::read('GlobalSettings.image_resize_larg')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h)); 
                               }    
                            } else {
                               $this->Session->setFlash($result['error']);
                               return $this->redirect(array('action' => 'add',$pageId)); 
                            }
                        } else { // other files ###########################
                            $maxFileSize = Configure::read('GlobalSettings.image_max_file_size');
                            if ($fileReseved['size'] > $maxFileSize*1024*1024) {
                                $this->Session->setFlash(__d('admin','invalid file size'));
                                return $this->redirect(array('action' => 'add',$pageId)); 
                            }
                            switch ($this->request->data['Pimage']['type']){ 
                            	case 1:// vedio file
                                    $typeAllowed = Configure::read('GlobalSettings.image_allow_vedio_ext');
                            	break;
                            
                            	case 2:// sound file
                                    $typeAllowed = Configure::read('GlobalSettings.image_allow_sound_ext');
                            	break;
                            
                            	case 3:// flash file
                                    $typeAllowed = Configure::read('GlobalSettings.image_allow_flash_ext');
                            	break;
                                
                                case 4:// zip file
                                    $typeAllowed = Configure::read('GlobalSettings.image_allow_zip_ext');
                            	break;
                                
                                case 5:
                                    $typeAllowed = Configure::read('GlobalSettings.image_allow_pdf_ext');
                            	break;
                            }
                            $typeAllowed =  explode(',', strtolower($typeAllowed));
                            $extFile = $this->UcenterUpload->getFileExtension($fileReseved['name']);
                            if (!in_array(strtolower($extFile), $typeAllowed))
                            {
                                $this->Session->setFlash(__d('admin','invalid extension file'));
                                return $this->redirect(array('action' => 'add',$pageId)); 
                            }
                            $id_unic = String::uuid();
                            $filename = $id_unic.'.'.$extFile;
                            $temp_name_file = array();
                            $temp_name_file[] = $newFolderName;
                            $temp_name_file[] = $filename;
                            $this->request->data['Pimage']['path'] = $temp_name_file;
                            if(!move_uploaded_file($fileReseved['tmp_name'],$uploadTo.DS.$newFolderName.DS.$filename)) {
                                $this->Session->setFlash(__d('admin','error in uploading file'));
                                return $this->redirect(array('action' => 'add',$pageId));
                            }
                        }
                    } else {
                        $this->Session->setFlash(__d('admin','please upload valid image'));
                        return $this->redirect(array('action' => 'add',$pageId));
                    }
                    $this->Pimage->locale = $lang['Language']['code'];
                    $this->request->data['Pimage']['name']  = $this->request->data['Pimage']['name_'.$lang['Language']['code']];
                    $this->Pimage->create(); 
                    if($this->Pimage->save($this->request->data)){
                        $checkAdd = true;
                        $lastId = $this->Pimage->getLastInsertID();  
                    } else {
                        unset($this->request->data['Pimage']['name_'.$lang['Language']['code']]);
                    }
                    //*********************************
                } else {
                    $this->request->data['Pimage']['id'] = $lastId;
                    $this->Pimage->locale = $lang['Language']['code'];
                    $this->request->data['Pimage']['name']  = $this->request->data['Pimage']['name_'.$lang['Language']['code']];
                    if(!$this->Pimage->save($this->request->data)){
                      $this->Session->setFlash(__d('admin','Error in save your image'));
                      $this->redirect(array('action' => 'add',$pageId));   
                    } 
                }
            }
			if ($checkAdd) {
				$this->Session->setFlash(__d('admin','The image has been saved.'),'default',array('class' => 'message success'));
				return $this->redirect(array('action' => 'index',$pageId));
			} else {
				$this->Session->setFlash(__('The image could not be saved. Please, try again.'));
			}
		}
	}

/**
 * admin_edit method
 *
 * @return void
 */
	public function admin_edit($pimageId = null) {
	    $this->Pimage->id = $pimageId;
		if (!$this->Pimage->exists()) {
			throw new NotFoundException(__d('admin','Invalid page'));
		}
        $old_pimage = $this->Pimage->read(null,$pimageId);
        $currentPage = $this->Pimage->Page->find('first',array(
                'conditions' => array('Page.id' => $old_pimage['Pimage']['page_id']),
                'fields' => array('Page.id','Page.name'),
                'recursive' => -1     
            ));
        $this->set(compact('currentPage'));
        $allLanguage = $this->_getAllLanguage();
		if ($this->request->is('post')) {
            $checkAdd = false;
            foreach($allLanguage as $lang) {
                if(empty($this->request->data['Pimage']['name_'.$lang['Language']['code']])) {
                   $this->request->data['Pimage']['name_'.$lang['Language']['code']] = '_UnTranslation'; 
                }
                if (!$checkAdd) {
                    //**********************************
                    $fileReseved = $this->request->data['Pimage']['path'];
                    unset($this->request->data['Pimage']['path']); 
                    if ($fileReseved['size'] > 0 && $fileReseved['error'] == 0) {
                        $uploadTo = WWW_ROOT.'img'.DS.'pimages'.DS.$old_pimage['Pimage']['path'][0].DS;
                        if (0 == $this->request->data['Pimage']['type']) {//image file ############
                            $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                            $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                            $result = $this->UcenterUpload->uploadImage($fileReseved,$uploadTo,$typeAllowed,$maxFileSize);
                            if (empty($result['error'])) { 
                               $temp_name_img = array();
                               $temp_name_img[] = $old_pimage['Pimage']['path'][0];
                               $temp_name_img[] = $result['imageName']; 
                               $this->request->data['Pimage']['path'] = $temp_name_img;
                               //resize operations:
                               if(Configure::read('GlobalSettings.image_allow_resize_img')){
                                    $w_h = explode('*',Configure::read('GlobalSettings.image_resize_small')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                    $w_h = explode('*',Configure::read('GlobalSettings.image_resize_medium')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                    $w_h = explode('*',Configure::read('GlobalSettings.image_resize_larg')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h)); 
                               }
                               //delete old images:
                               if (file_exists($uploadTo.$old_pimage['Pimage']['path'][1])) {
                                    unlink($uploadTo.$old_pimage['Pimage']['path'][1]);
                               }
                               if (file_exists($uploadTo.'small_'.$old_pimage['Pimage']['path'][1])) {
                                    unlink($uploadTo.'small_'.$old_pimage['Pimage']['path'][1]);
                                }
                                if (file_exists($uploadTo.'medium_'.$old_pimage['Pimage']['path'][1])) {
                                    unlink($uploadTo.'medium_'.$old_pimage['Pimage']['path'][1]);
                                }
                                if (file_exists($uploadTo.'larg_'.$old_pimage['Pimage']['path'][1])) {
                                    unlink($uploadTo.'larg_'.$old_pimage['Pimage']['path'][1]);
                                }     
                            } else {
                               $this->Session->setFlash($result['error']);
                               return $this->redirect(array('action' => 'edit',$pimageId)); 
                            }
                        } else { // other files ###########################
                            $maxFileSize = Configure::read('GlobalSettings.image_max_file_size');
                            if ($fileReseved['size'] > $maxFileSize*1024*1024) {
                                $this->Session->setFlash(__d('admin','invalid file size'));
                                return $this->redirect(array('action' => 'edit',$pimageId)); 
                            }
                            switch ($this->request->data['Pimage']['type']){ 
                            	case 1:// vedio file
                                    $typeAllowed = Configure::read('GlobalSettings.image_allow_vedio_ext');
                            	break;
                            
                            	case 2:// sound file
                                    $typeAllowed = Configure::read('GlobalSettings.image_allow_sound_ext');
                            	break;
                            
                            	case 3:// flash file
                                    $typeAllowed = Configure::read('GlobalSettings.image_allow_flash_ext');
                            	break;
                                
                                case 4:// zip file
                                    $typeAllowed = Configure::read('GlobalSettings.image_allow_zip_ext');
                            	break;
                                
                                case 5:
                                    $typeAllowed = Configure::read('GlobalSettings.image_allow_pdf_ext');
                            	break;
                            }
                            $typeAllowed =  explode(',', strtolower($typeAllowed));
                            $extFile = $this->UcenterUpload->getFileExtension($fileReseved['name']);
                            if (!in_array(strtolower($extFile), $typeAllowed))
                            {
                                $this->Session->setFlash(__d('admin','invalid extension file'));
                                return $this->redirect(array('action' => 'edit',$pimageId)); 
                            }
                            $id_unic = String::uuid();
                            $filename = $id_unic.'.'.$extFile;
                            $temp_name_file = array();
                            $temp_name_file[] = $old_pimage['Pimage']['path'][0];
                            $temp_name_file[] = $filename;
                            $this->request->data['Pimage']['path'] = $temp_name_file;
                            if(!move_uploaded_file($fileReseved['tmp_name'],$uploadTo.$filename)) {
                                $this->Session->setFlash(__d('admin','error in uploading file'));
                                return $this->redirect(array('action' => 'edit',$pimageId));
                            } 
                            if (file_exists($uploadTo.$old_pimage['Pimage']['path'][1])) {
                                unlink($uploadTo.$old_pimage['Pimage']['path'][1]);
                            }
                            if (file_exists($uploadTo.'small_'.$old_pimage['Pimage']['path'][1])) {
                                unlink($uploadTo.'small_'.$old_pimage['Pimage']['path'][1]);
                            }
                            if (file_exists($uploadTo.'medium_'.$old_pimage['Pimage']['path'][1])) {
                                unlink($uploadTo.'medium_'.$old_pimage['Pimage']['path'][1]);
                            }
                            if (file_exists($uploadTo.'larg_'.$old_pimage['Pimage']['path'][1])) {
                                unlink($uploadTo.'larg_'.$old_pimage['Pimage']['path'][1]);
                            } 
                        }
                    } 
                } 
                $this->request->data['Pimage']['id'] = $pimageId; 
                $this->Pimage->locale = $lang['Language']['code'];
                $this->request->data['Pimage']['name']  = $this->request->data['Pimage']['name_'.$lang['Language']['code']];
                $this->Pimage->create(); 
                if($this->Pimage->save($this->request->data)){
                    $checkAdd = true;
                } 
            }
			if ($checkAdd) {
				$this->Session->setFlash(__d('admin','The image has been saved.'),'default',array('class' => 'message success'));
				return $this->redirect(array('action' => 'index',$old_pimage['Pimage']['page_id']));
			} else {
				$this->Session->setFlash(__('The image could not be saved. Please, try again.'));
			}
		} else {
          foreach ($allLanguage as $lang  ){
            $translate_data = array();
            foreach($allLanguage as $lang) {
                $this->Pimage->locale = $lang['Language']['code'];
                $translate_data[$lang['Language']['code']] = $this->Pimage->find('first',array('conditions' => array('Pimage.id' => $pimageId)));
            }
            $this->set(compact('translate_data'));    
          }
          $this->set('data',$this->request->data);    	   
		}
	}
   
/**
 * admin_download method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
    public function admin_download($id = null) {
        $this->Pimage->id = $id;
		if (!$this->Pimage->exists()) {
			throw new NotFoundException(__('Invalid image'));
		}
        $currentPimage = $this->Pimage->read(null,$id);
                
        $this->viewClass = 'Media';
        // Download app/outside_webroot_dir/example.zip
        $params = array(
            'id' => $currentPimage['Pimage']['path'][1],
            'name' => $currentPimage['Pimage']['name'],
            'download' => true,
            'extension' => end(explode('.',$currentPimage['Pimage']['path'][1])),
            'path' => 'webroot'. DS .'img'.DS. 'pimages' . DS .$currentPimage['Pimage']['path'][0].DS
        );
        $this->set($params);
    }

/**
 * admin_delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_delete($id = null) {
		$this->Pimage->id = $id;
		if (!$this->Pimage->exists()) {
			throw new NotFoundException(__('Invalid image'));
		}
		$this->request->onlyAllow('post', 'delete');
        $oldPimage = $this->Pimage->read(null,$id);
		if ($this->Pimage->delete()) {
		    $uploadTo = WWW_ROOT.'img'.DS.'pimages'.DS.$oldPimage['Pimage']['path'][0].DS;
            unlink($uploadTo.$oldPimage['Pimage']['path'][1]);
            if (0 == $oldPimage['Pimage']['type']){
                if (file_exists($uploadTo.'small_'.$oldPimage['Pimage']['path'][1])) {
                unlink($uploadTo.'small_'.$oldPimage['Pimage']['path'][1]);
                }
                if (file_exists($uploadTo.'medium_'.$oldPimage['Pimage']['path'][1])) {
                    unlink($uploadTo.'medium_'.$oldPimage['Pimage']['path'][1]);
                }
                if (file_exists($uploadTo.'larg_'.$oldPimage['Pimage']['path'][1])) {
                    unlink($uploadTo.'larg_'.$oldPimage['Pimage']['path'][1]);
                }
            }
			$this->Session->setFlash(__d('admin','The image has been deleted.'),'default',array('class' => 'message success'));
		} else {
			$this->Session->setFlash(__d('admin','The image could not be deleted. Please, try again.'));
		}
		return $this->redirect($this->referer(array('action' => 'index')));
	}}
