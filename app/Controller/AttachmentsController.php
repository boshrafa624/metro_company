<?php
App::uses('AppController', 'Controller');
/**
 * Attachments Controller
 *
 * @property Attachment $Attachment
 * @property PaginatorComponent $Paginator
 */
class AttachmentsController extends AppController {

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
	public function admin_index($productId = null) {
	    if (!$this->Attachment->Product->exists($productId)) {
			throw new NotFoundException(__('Invalid product'));
		}
        $conditions = array('Attachment.product_id' => $productId);
        $this->paginate = array('conditions' => $conditions,'recursive' => -1);
		$this->set('attachments', $this->Paginator->paginate('Attachment'));
        
        $currentProduct = $this->Attachment->Product->find('first',array(
                'conditions' => array('Product.id' => $productId),
                'fields' => array('Product.id','Product.name','Product.category_id'),
                'recursive' => -1     
            ));
        $currentCategory = $this->Attachment->Product->Category->find('first',array(
                'conditions' => array('Category.id' => $currentProduct['Product']['category_id']),
                'fields' => array('Category.id','Category.name')
            ));
        $this->set(compact('currentProduct','currentCategory'));
	}

/**
 * admin_view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_view($id = null) {
		if (!$this->Attachment->exists($id)) {
			throw new NotFoundException(__('Invalid attachment'));
		}
		$options = array('conditions' => array('Attachment.' . $this->Attachment->primaryKey => $id));
		$this->set('attachment', $this->Attachment->find('first', $options));
	}

/**
 * admin_add method
 *
 * @return void
 */
	public function admin_add($productId = null) {
	    if (!$this->Attachment->Product->exists($productId)) {
			throw new NotFoundException(__('Invalid Product'));
		}
        $currentProduct = $this->Attachment->Product->find('first',array(
                'conditions' => array('Product.id' => $productId),
                'fields' => array('Product.id','Product.name','Product.category_id'),
                'recursive' => -1     
            ));
        $currentCategory = $this->Attachment->Product->Category->find('first',array(
                'conditions' => array('Category.id' => $currentProduct['Product']['category_id']),
                'fields' => array('Category.id','Category.name')
            ));
        $this->set(compact('currentProduct','currentCategory'));
        
		if ($this->request->is('post')) {
		    $this->request->data['Attachment']['product_id'] = $productId;
            $checkAdd = false;
            $allLanguage = $this->_getAllLanguage();
            foreach($allLanguage as $lang) {
                if(empty($this->request->data['Attachment']['name_'.$lang['Language']['code']])) {
                   $this->request->data['Attachment']['name_'.$lang['Language']['code']] = '_UnTranslation'; 
                }
                if (!$checkAdd) {
                    //**********************************
                    $fileReseved = $this->request->data['Attachment']['path'];
                    unset($this->request->data['Attachment']['path']); 
                    if ($fileReseved['size'] > 0 && $fileReseved['error'] == 0) {
                        $uploadTo = WWW_ROOT.'img'.DS.'attachments';
                        $newFolderName = intval(($this->Attachment->getLastInsertID() + 1) / (Configure::read('GlobalSettings.core_max_post_in_folder')));
                        if (!file_exists($uploadTo.DS.$newFolderName)) {
                            mkdir($uploadTo.DS.$newFolderName,0777);
                        }
                        if (0 == $this->request->data['Attachment']['type']) {//image file ############
                            $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                            $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                            $result = $this->UcenterUpload->uploadImage($fileReseved,$uploadTo.DS.$newFolderName.DS,$typeAllowed,$maxFileSize);
                            if (empty($result['error'])) { 
                               $temp_name_img = array();
                               $temp_name_img[] = $newFolderName;
                               $temp_name_img[] = $result['imageName']; 
                               $this->request->data['Attachment']['path'] = $temp_name_img;
                               //resize operations:
                               if(Configure::read('GlobalSettings.attachment_allow_resize_img')){
                                    $w_h = explode('*',Configure::read('GlobalSettings.attachment_resize_small')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                    $w_h = explode('*',Configure::read('GlobalSettings.attachment_resize_medium')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                    $w_h = explode('*',Configure::read('GlobalSettings.attachment_resize_larg')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h)); 
                               }    
                            } else {
                               $this->Session->setFlash($result['error']);
                               return $this->redirect(array('action' => 'add',$productId)); 
                            }
                        } else { // other files ###########################
                            $maxFileSize = Configure::read('GlobalSettings.attachment_max_file_size');
                            if ($fileReseved['size'] > $maxFileSize*1024*1024) {
                                $this->Session->setFlash(__d('admin','invalid file size'));
                                return $this->redirect(array('action' => 'add',$productId)); 
                            }
                            switch ($this->request->data['Attachment']['type']){ 
                            	case 1:// vedio file
                                    $typeAllowed = Configure::read('GlobalSettings.attachment_allow_vedio_ext');
                            	break;
                            
                            	case 2:// sound file
                                    $typeAllowed = Configure::read('GlobalSettings.attachment_allow_sound_ext');
                            	break;
                            
                            	case 3:// flash file
                                    $typeAllowed = Configure::read('GlobalSettings.attachment_allow_flash_ext');
                            	break;
                                
                                case 4:// zip file
                                    $typeAllowed = Configure::read('GlobalSettings.attachment_allow_zip_ext');
                            	break;
                                
                                case 5:
                                    $typeAllowed = Configure::read('GlobalSettings.attachment_allow_pdf_ext');
                            	break;
                            }
                            $typeAllowed =  explode(',', strtolower($typeAllowed));
                            $extFile = $this->UcenterUpload->getFileExtension($fileReseved['name']);
                            if (!in_array(strtolower($extFile), $typeAllowed))
                            {
                                $this->Session->setFlash(__d('admin','invalid extension file'));
                                return $this->redirect(array('action' => 'add',$productId)); 
                            }
                            $id_unic = String::uuid();
                            $filename = $id_unic.'.'.$extFile;
                            $temp_name_file = array();
                            $temp_name_file[] = $newFolderName;
                            $temp_name_file[] = $filename;
                            $this->request->data['Attachment']['path'] = $temp_name_file;
                            if(!move_uploaded_file($fileReseved['tmp_name'],$uploadTo.DS.$newFolderName.DS.$filename)) {
                                $this->Session->setFlash(__d('admin','error in uploading file'));
                                return $this->redirect(array('action' => 'add',$productId));
                            }
                        }
                    } else {
                        $this->Session->setFlash(__d('admin','please upload valid attachment'));
                        return $this->redirect(array('action' => 'add',$productId));
                    }
                    $this->Attachment->locale = $lang['Language']['code'];
                    $this->request->data['Attachment']['name']  = $this->request->data['Attachment']['name_'.$lang['Language']['code']];
                    $this->Attachment->create(); 
                    if($this->Attachment->save($this->request->data)){
                        $checkAdd = true;
                        $lastId = $this->Attachment->getLastInsertID();  
                    } else {
                        unset($this->request->data['Attachment']['name_'.$lang['Language']['code']]);
                    }
                    //*********************************
                } else {
                    $this->request->data['Attachment']['id'] = $lastId;
                    $this->Attachment->locale = $lang['Language']['code'];
                    $this->request->data['Attachment']['name']  = $this->request->data['Attachment']['name_'.$lang['Language']['code']];
                    if(!$this->Attachment->save($this->request->data)){
                      $this->Session->setFlash(__d('admin','Error in save your attachment'));
                      $this->redirect(array('action' => 'add',$productId));   
                    } 
                }
            }
			if ($checkAdd) {
				$this->Session->setFlash(__d('admin','The attachment has been saved.'),'default',array('class' => 'message success'));
				return $this->redirect(array('action' => 'index',$productId));
			} else {
				$this->Session->setFlash(__('The attachment could not be saved. Please, try again.'));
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
        $this->Attachment->id = $id;
		if (!$this->Attachment->exists()) {
			throw new NotFoundException(__('Invalid attachment'));
		}
        $currentAttachment = $this->Attachment->read(null,$id);
                
        $this->viewClass = 'Media';
        // Download app/outside_webroot_dir/example.zip
        $params = array(
            'id' => $currentAttachment['Attachment']['path'][1],
            'name' => $currentAttachment['Attachment']['name'],
            'download' => true,
            'extension' => end(explode('.',$currentAttachment['Attachment']['path'][1])),
            'path' => 'webroot'. DS .'img'.DS. 'attachments' . DS .$currentAttachment['Attachment']['path'][0].DS
        );
        $this->set($params);
    }
/**
 * admin_toggle visible  method
 * @throws NotFoundException
 * @param  $id
 * @return void
 */
 
    public function admin_setmain($id){
    	$this->Attachment->id = $id;
		if (!$this->Attachment->exists()) {
			throw new NotFoundException(__('Invalid attachment'));
		}
        $this->Attachment->recursive = -1;
        $visible = $this->Attachment->read();
        $this->Attachment->saveField('is_main',1);
    	$this->Session->setFlash(__d('admin','تم تعيين الصورة المحددة كصورة أساسية'),'default',array('class' => 'message success'));
		return $this->redirect($this->referer(array('action' => 'index',$visible['Attachment']['product_id'])));
    }
/**
 * admin_delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_delete($id = null) {
		$this->Attachment->id = $id;
		if (!$this->Attachment->exists()) {
			throw new NotFoundException(__('Invalid attachment'));
		}
		$this->request->onlyAllow('post', 'delete');
        $oldAttachment = $this->Attachment->read(null,$id);
		if ($this->Attachment->delete()) {
		    $uploadTo = WWW_ROOT.'img'.DS.'attachments'.DS.$oldAttachment['Attachment']['path'][0].DS;
            unlink($uploadTo.$oldAttachment['Attachment']['path'][1]);
            if (0 == $oldAttachment['Attachment']['type']){
                if (file_exists($uploadTo.'small_'.$oldAttachment['Attachment']['path'][1])) {
                unlink($uploadTo.'small_'.$oldAttachment['Attachment']['path'][1]);
                }
                if (file_exists($uploadTo.'medium_'.$oldAttachment['Attachment']['path'][1])) {
                    unlink($uploadTo.'medium_'.$oldAttachment['Attachment']['path'][1]);
                }
                if (file_exists($uploadTo.'larg_'.$oldAttachment['Attachment']['path'][1])) {
                    unlink($uploadTo.'larg_'.$oldAttachment['Attachment']['path'][1]);
                }
            }
			$this->Session->setFlash(__d('admin','The attachment has been deleted.'),'default',array('class' => 'message success'));
		} else {
			$this->Session->setFlash(__d('admin','The attachment could not be deleted. Please, try again.'));
		}
		return $this->redirect($this->referer(array('action' => 'index')));
	}
}