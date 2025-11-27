<?php
App::uses('AppController', 'Controller');
/**
 * Parts Controller
 *
 * @property Part $Part
 */
class PartsController extends AppController {

    public $components = array('Paginator','UcenterUpload');
/**
 * index method
 *
 * @return void
 */    
    public function index($lang,$partId = null) {
        if(isset($lang) && !empty($lang)) {
	       Configure::write('Config.language',$lang);
	    } else {
	       $lang = Configure::read('Config.language');
	    }
        if (is_null($partId)) { //show all parts           
            $this->Part->recursive = -1;
            $sub_parts = $this->Part->find('all',array(
                    'conditions' => array('parent_id' => null,'visible' => 1),
                    'order' => 'lft ASC'
                )); 
            $this->paginate = array(
            'Image' => array(                
                'limit' => 4,//12,//Configure::read('GlobalSettings.product_per_page'),
                )
            );
            $images = $this->paginate('Image');
            $this->set(compact('sub_parts','images'));
            $this->set('title_for_layout',__('Main Parts')); 
        } else {
            $this->Part->id = $partId;
    		if (!$this->Part->exists()) {
    			throw new NotFoundException(__d('admin','Invalid part'));
    		}
            $current_part = $this->Part->find('first',array(
                    'conditions' => array('Part.id' => $partId,'Part.visible' => 1),
                    'order' => 'lft ASC',
                    'recursive' => -1
            ));
            $pathes = '';
            if(!empty($current_part['Part']['parent_id'])){
                $path = $this->Part->getPath($current_part['Part']['parent_id']);
                $this->set('path',$path);
                foreach($path as $node){
                    $pathes .= '::'.$node['Part']['name'];
                } 
                $pathes .= '::'.$current_part['Part']['name'];  
            } else {
                $pathes .= '::'.$current_part['Part']['name'];
            }          
                
            $sub_parts = $this->Part->find('all',array(
                    'conditions' => array('Part.parent_id' => $partId,'Part.visible' => 1),
                    'order' => 'lft ASC',
                    'recursive' => -1
                ));
            //$this->Part->Image->Behaviors->load('Containable');
            $this->paginate = array(
            'Image' => array(                
                'conditions' => array('Image.part_id' => $partId),
                'limit' => 12,//Configure::read('GlobalSettings.image_per_page'),
                )
            );
            $images = $this->paginate('Image');
            $this->set(compact('images','sub_parts','current_part'));
            $this->set('title_for_layout',__('Main Parts').$pathes);
        }
        $listParts = $this->Part->find('list',array('recursive' => -1));
        $this->set(compact('listParts'));
    }

/**
 * admin_index method
 *
 * @return void
 */
	public function admin_index($parentID = null) {
		$this->Part->recursive = 0;
        $this->paginate = array(
            'conditions' => array('parent_id' => $parentID),
            'order' => 'lft ASC'
        );
        if(!empty($parentID)){
            $this->Part->id = $parentID;
    		if (!$this->Part->exists()) {
    			throw new NotFoundException(__d('admin','Invalid part'));
    		}
            $parentPart = $this->Part->getPath($parentID,array('id','name'));
            $this->set('parentPart',$parentPart);
        }
		$this->set('parts', $this->paginate('Part'));
        $this->set('parentID', $parentID);
	}

/**
 * admin_add method
 *
 * @return void
 */
	public function admin_add($parentID = null) {
		if ($this->request->is('post')) {
		    $checkAdd = true;  
		    $allLanguage = $this->_getAllLanguage();
            foreach($allLanguage as $lang){
                if(empty($this->request->data['Part']['name_'.$lang['Language']['code']])){
                    $checkAdd = false;
                    break;
                }
            }
            $created = false;
			if ($checkAdd) {
			   foreach($allLanguage as $lang){
			        $this->Part->locale = $lang['Language']['code'];
                    $this->request->data['Part']['name']  = $this->request->data['Part']['name_'.$lang['Language']['code']];
                    if(!$created){
                        if (isset($this->request->data['Part']['image'])):
                            $imageReseved = $this->request->data['Part']['image'];
                            $this->request->data['Part']['image'] = null;
                            if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                                $uploadTo = WWW_ROOT.'img'.DS.'parts';
                                $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                                $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                                $newFolderName = intval(($this->Part->getLastInsertID() + 1) / (Configure::read('GlobalSettings.core_max_post_in_folder')));
                                if (!file_exists($uploadTo.DS.$newFolderName)) {
                                    mkdir($uploadTo.DS.$newFolderName,0777);
                                }
                                $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo.DS.$newFolderName.DS,$typeAllowed,$maxFileSize);
                                if (empty($result['error'])) { 
                                   $temp_name_img = array();
                                   $temp_name_img[] = $newFolderName;
                                   $temp_name_img[] = $result['imageName']; 
                                   $this->request->data['Part']['image'] = $temp_name_img;
                                   //resize operations:
                                   if(Configure::read('GlobalSettings.part_allow_resize_img')){
                                        $w_h = explode('*',Configure::read('GlobalSettings.part_resize_small')) ;
                                        $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                        $w_h = explode('*',Configure::read('GlobalSettings.part_resize_medium')) ;
                                        $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                        $w_h = explode('*',Configure::read('GlobalSettings.part_resize_larg')) ;
                                        $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h)); 
                                   }    
                                } else {
                                   $this->Session->setFlash($result['error']);
                                   $this->redirect(array('action' => 'add')); 
                                }
                            }
                        endif;
                        $this->Part->create(); 
                        if($this->Part->save($this->request->data)){
                            $created = true;
                            $lastId = $this->Part->getLastInsertID();  
                        }else{
                           $this->Session->setFlash(__d('admin','Error in save your part,choose unique name'));
                           $this->redirect(array('action' => 'add',$this->request->data['Part']['parent_id']));   
                        }
                   }else{
                        $this->request->data['Part']['id'] = $lastId;
                        if(!$this->Part->save($this->request->data)){
                           $this->Session->setFlash(__d('admin','Error in save your part'));
                           $this->redirect(array('action' => 'add',$this->request->data['Part']['parent_id']));   
                        }
                   }
               }
				$this->Session->setFlash(__d('admin','The part has been saved'),'default',array('class' => 'message success'));
				$this->redirect(array('action' => 'index',$this->request->data['Part']['parent_id']));
			} else {
				$this->Session->setFlash(__d('admin','The part could not be saved. Please, try again.'));
			}
		}
        $this->set('parents',$this->Part->generateTreeList());//find('list',array('conditions' => array('parent_id' => null),'feilds'=>array('id','name'),'recursive' => -1)));
        $this->set(compact('parentID'));
	}

/**
 * admin_edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_edit($id = null) {
		$this->Part->id = $id;
		if (!$this->Part->exists()) {
			throw new NotFoundException(__d('admin','Invalid part'));
		}
        $old_part = $this->Part->read('image',$id);
        $allLanguage = $this->_getAllLanguage();
		if ($this->request->is('post') || $this->request->is('put')) {
		    $checkAdd = true;  
            foreach($allLanguage as $lang){
                if(empty($this->request->data['Part']['name_'.$lang['Language']['code']])){
                    $checkAdd = false;
                    break;
                }
            }
			if ($checkAdd) {
			    $imageReseved = $this->request->data['Part']['image'];
                unset($this->request->data['Part']['image']);
                if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                    $uploadTo = WWW_ROOT.'img'.DS.'parts'.DS.$old_part['Part']['image'][0].DS;
                    $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                    $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                    $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo,$typeAllowed,$maxFileSize);
                    if (empty($result['error'])) { 
                       $temp_name_img = array();
                       $temp_name_img[] = $old_part['Part']['image'][0];
                       $temp_name_img[] = $result['imageName']; 
                       $this->request->data['Part']['image'] = $temp_name_img;
                       //resize operations:
                       if (Configure::read('GlobalSettings.part_allow_resize_img')) {
                                $w_h = explode('*',Configure::read('GlobalSettings.part_resize_small')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.part_resize_medium')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.part_resize_larg')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo,current($w_h),end($w_h)); 
                       } 
                       //delete old images:
                       if(file_exists($uploadTo.$old_part['Part']['image'][1])){
                            unlink($uploadTo.$old_part['Part']['image'][1]);
                       }
                       if (file_exists($uploadTo.'small_'.$old_part['Part']['image'][1])) {
                            unlink($uploadTo.'small_'.$old_part['Part']['image'][1]);
                        }
                        if (file_exists($uploadTo.'medium_'.$old_part['Part']['image'][1])) {
                            unlink($uploadTo.'medium_'.$old_part['Part']['image'][1]);
                        }
                        if (file_exists($uploadTo.'larg_'.$old_part['Part']['image'][1])) {
                            unlink($uploadTo.'larg_'.$old_part['Part']['image'][1]);
                        }     
                    } else {
                       $this->Session->setFlash($result['error']);
                       $this->redirect(array('action' => 'edit',$id)); 
                    }
                }
			   foreach($allLanguage as $lang){
			        $this->request->data['Part']['id'] = $id; 
			        $this->Part->locale = $lang['Language']['code'];
                    $this->request->data['Part']['name']  = $this->request->data['Part']['name_'.$lang['Language']['code']]; 
                    if(!$this->Part->save($this->request->data)){
                       $this->Session->setFlash(__d('admin','Error in save your part'));
                       $this->redirect(array('action' => 'add'));   
                    }else{  
                       unset($this->request->data['Part']['id'],$this->request->data['Part']['name']);  
                    }
               }
			   $this->Session->setFlash(__d('admin','The part has been saved'),'default',array('class' => 'message success'));
			   $this->redirect(array('action' => 'index',$this->request->data['Part']['parent_id']));
			} else {
			   $this->Session->setFlash(__d('admin','The part could not be saved. Please, try again.'));
			}
		}
        $this->Part->recursive = -1;
        foreach($allLanguage as $lang){
            $this->Part->locale = $lang['Language']['code'];
            $this->request->data[$lang['Language']['code']] = $this->Part->read(null, $id);
        }
        $this->set('data',$this->request->data);                
        $this->set('parents',$this->Part->find('list',array('conditions' => array('parent_id' => null),'feilds'=>array('id','name'),'recursive' => -1)));
	}

/**
 * admin_moveup method
 * @throws NotFoundException
 * @param  $id
 * @return void
 */
 
    public function admin_moveup($id){
    	$this->Part->id = $id;
		if (!$this->Part->exists()) {
			throw new NotFoundException(__d('admin','Invalid part'));
		}
        if ($this->Part->moveUp($id)) {
            $this->Session->setFlash(__d('admin','The part has been saved'),'default',array('class' => 'message success'));
        }else{
            $this->Session->setFlash(__d('admin','The part can not move'));
        }
		$this->redirect($this->referer(array('action' => 'index')));
    }

/**
 * admin_movedown method
 * @throws NotFoundException
 * @param  $id
 * @return void
 */
 
    public function admin_movedown($id){
    	$this->Part->id = $id;
		if (!$this->Part->exists()) {
			throw new NotFoundException(__d('admin','Invalid part'));
		}
        if ($this->Part->moveDown($id)) {
            $this->Session->setFlash(__d('admin','The part has been saved'),'default',array('class' => 'message success'));
        }else{
            $this->Session->setFlash(__d('admin','The part can not move'));
        }
		$this->redirect($this->referer(array('action' => 'index')));
    }

/**
 * admin_toggle visible  method
 * @throws NotFoundException
 * @param  $id
 * @return void
 */
 
    public function admin_toggle_visible($id){
    	$this->Part->id = $id;
		if (!$this->Part->exists()) {
			throw new NotFoundException(__d('admin','Invalid part'));
		}
        $this->Part->recursive = -1;
        $visible = $this->Part->read(array('visible'));
        if($visible['Part']['visible']){
            $this->Part->saveField('visible',0);
        }else{
            $this->Part->saveField('visible',1);
        }
    	$this->Session->setFlash(__d('admin','The part has been saved'),'default',array('class' => 'message success'));
		$this->redirect($this->referer(array('action' => 'index')));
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
		$this->Part->id = $id;
		if (!$this->Part->exists()) {
			throw new NotFoundException(__d('admin','Invalid part'));
		}
        $this->request->onlyAllow('post', 'delete');
        $old_part = $this->Part->read('image', $id);
		if ($this->Part->delete($id)) {
            $uploadTo = WWW_ROOT.'img'.DS.'parts'.DS.$old_part['Part']['image'][0].DS;
            unlink($uploadTo.$old_part['Part']['image'][1]);
            if (file_exists($uploadTo.'small_'.$old_part['Part']['image'][1])) {
                unlink($uploadTo.'small_'.$old_part['Part']['image'][1]);
            }
            if (file_exists($uploadTo.'medium_'.$old_part['Part']['image'][1])) {
                unlink($uploadTo.'medium_'.$old_part['Part']['image'][1]);
            }
            if (file_exists($uploadTo.'larg_'.$old_part['Part']['image'][1])) {
                unlink($uploadTo.'larg_'.$old_part['Part']['image'][1]);
            }
			$this->Session->setFlash(__d('admin','Part deleted'),'default',array('class' => 'message success'));
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__d('admin','Part was not deleted'));
		$this->redirect(array('action' => 'index'));
	}
}
