<?php
App::uses('AppController', 'Controller');
/**
 * Images Controller
 *
 * @property Image $Image
 * @property PaginatorComponent $Paginator
 */
class ImagesController extends AppController {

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
	public function admin_index($partId = null) {
	    if (!$this->Image->Part->exists($partId)) {
			throw new NotFoundException(__('Invalid part'));
		}
        $conditions = array('Image.part_id' => $partId);
        $this->paginate = array('conditions' => $conditions,'recursive' => -1);
		$this->set('images', $this->Paginator->paginate('Image'));
        
        $currentPart = $this->Image->Part->find('first',array(
                'conditions' => array('Part.id' => $partId),
                'fields' => array('Part.id','Part.name'),
                'recursive' => -1     
            ));
        $this->set(compact('currentPart'));
	}

/**
 * admin_view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_view($id = null) {
		if (!$this->Image->exists($id)) {
			throw new NotFoundException(__('Invalid image'));
		}
		$options = array('conditions' => array('Image.' . $this->Image->primaryKey => $id));
		$this->set('image', $this->Image->find('first', $options));
	}

/**
 * admin_add method
 *
 * @return void
 */
	public function admin_add($partId = null) {
	    if (!$this->Image->Part->exists($partId)) {
			throw new NotFoundException(__('Invalid Part'));
		}
        $currentPart = $this->Image->Part->find('first',array(
                'conditions' => array('Part.id' => $partId),
                'fields' => array('Part.id','Part.name'),
                'recursive' => -1     
            ));
        $this->set(compact('currentPart'));
        
		if ($this->request->is('post')) {
		    $this->request->data['Image']['part_id'] = $partId;
            $checkAdd = false;
            $allLanguage = $this->_getAllLanguage();
            foreach($allLanguage as $lang) {
                if(empty($this->request->data['Image']['name_'.$lang['Language']['code']])) {
                   $this->request->data['Image']['name_'.$lang['Language']['code']] = '_UnTranslation'; 
                }
                if (!$checkAdd) {
                    //**********************************
                    $fileReseved = $this->request->data['Image']['path'];
                    unset($this->request->data['Image']['path']); 
                    if ($fileReseved['size'] > 0 && $fileReseved['error'] == 0) {
                        $uploadTo = WWW_ROOT.'img'.DS.'images';
                        $newFolderName = intval(($this->Image->getLastInsertID() + 1) / (Configure::read('GlobalSettings.core_max_post_in_folder')));
                        if (!file_exists($uploadTo.DS.$newFolderName)) {
                            mkdir($uploadTo.DS.$newFolderName,0777);
                        }
                        if (0 == $this->request->data['Image']['type']) {//image file ############
                            $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                            $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                            $result = $this->UcenterUpload->uploadImage($fileReseved,$uploadTo.DS.$newFolderName.DS,$typeAllowed,$maxFileSize);
                            if (empty($result['error'])) { 
                               $temp_name_img = array();
                               $temp_name_img[] = $newFolderName;
                               $temp_name_img[] = $result['imageName']; 
                               $this->request->data['Image']['path'] = $temp_name_img;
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
                               return $this->redirect(array('action' => 'add',$partId)); 
                            }
                        } else { // other files ###########################
                            $maxFileSize = Configure::read('GlobalSettings.image_max_file_size');
                            if ($fileReseved['size'] > $maxFileSize*1024*1024) {
                                $this->Session->setFlash(__d('admin','invalid file size'));
                                return $this->redirect(array('action' => 'add',$partId)); 
                            }
                            switch ($this->request->data['Image']['type']){ 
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
                                return $this->redirect(array('action' => 'add',$partId)); 
                            }
                            $id_unic = String::uuid();
                            $filename = $id_unic.'.'.$extFile;
                            $temp_name_file = array();
                            $temp_name_file[] = $newFolderName;
                            $temp_name_file[] = $filename;
                            $this->request->data['Image']['path'] = $temp_name_file;
                            if(!move_uploaded_file($fileReseved['tmp_name'],$uploadTo.DS.$newFolderName.DS.$filename)) {
                                $this->Session->setFlash(__d('admin','error in uploading file'));
                                return $this->redirect(array('action' => 'add',$partId));
                            }
                        }
                    } else {
                        $this->Session->setFlash(__d('admin','please upload valid image'));
                        return $this->redirect(array('action' => 'add',$partId));
                    }
                    $this->Image->locale = $lang['Language']['code'];
                    $this->request->data['Image']['name']  = $this->request->data['Image']['name_'.$lang['Language']['code']];
                    $this->Image->create(); 
                    if($this->Image->save($this->request->data)){
                        $checkAdd = true;
                        $lastId = $this->Image->getLastInsertID();  
                    } else {
                        unset($this->request->data['Image']['name_'.$lang['Language']['code']]);
                    }
                    //*********************************
                } else {
                    $this->request->data['Image']['id'] = $lastId;
                    $this->Image->locale = $lang['Language']['code'];
                    $this->request->data['Image']['name']  = $this->request->data['Image']['name_'.$lang['Language']['code']];
                    if(!$this->Image->save($this->request->data)){
                      $this->Session->setFlash(__d('admin','Error in save your image'));
                      $this->redirect(array('action' => 'add',$partId));   
                    } 
                }
            }
			if ($checkAdd) {
				$this->Session->setFlash(__d('admin','The image has been saved.'),'default',array('class' => 'message success'));
				return $this->redirect(array('action' => 'index',$partId));
			} else {
				$this->Session->setFlash(__('The image could not be saved. Please, try again.'));
			}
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
        $this->Image->id = $id;
		if (!$this->Image->exists()) {
			throw new NotFoundException(__('Invalid image'));
		}
        $currentImage = $this->Image->read(null,$id);
                
        $this->viewClass = 'Media';
        // Download app/outside_webroot_dir/example.zip
        $params = array(
            'id' => $currentImage['Image']['path'][1],
            'name' => $currentImage['Image']['name'],
            'download' => true,
            'extension' => end(explode('.',$currentImage['Image']['path'][1])),
            'path' => 'webroot'. DS .'img'.DS. 'images' . DS .$currentImage['Image']['path'][0].DS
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
		$this->Image->id = $id;
		if (!$this->Image->exists()) {
			throw new NotFoundException(__('Invalid image'));
		}
		$this->request->onlyAllow('post', 'delete');
        $oldImage = $this->Image->read(null,$id);
		if ($this->Image->delete()) {
		    $uploadTo = WWW_ROOT.'img'.DS.'images'.DS.$oldImage['Image']['path'][0].DS;
            if(file_exists($uploadTo.$oldImage['Image']['path'][1])){
                unlink($uploadTo.$oldImage['Image']['path'][1]);
            }
            if (0 == $oldImage['Image']['type']){
                if (file_exists($uploadTo.'small_'.$oldImage['Image']['path'][1])) {
                unlink($uploadTo.'small_'.$oldImage['Image']['path'][1]);
                }
                if (file_exists($uploadTo.'medium_'.$oldImage['Image']['path'][1])) {
                    unlink($uploadTo.'medium_'.$oldImage['Image']['path'][1]);
                }
                if (file_exists($uploadTo.'larg_'.$oldImage['Image']['path'][1])) {
                    unlink($uploadTo.'larg_'.$oldImage['Image']['path'][1]);
                }
            }
			$this->Session->setFlash(__d('admin','The image has been deleted.'),'default',array('class' => 'message success'));
		} else {
			$this->Session->setFlash(__d('admin','The image could not be deleted. Please, try again.'));
		}
		return $this->redirect($this->referer(array('action' => 'index')));
	}}
