<?php
App::uses('AppController', 'Controller');
/**
 * Categories Controller
 *
 * @property Category $Category
 */
class CategoriesController extends AppController {
    // public $helpers = array('Cache');
    // public $cacheAction = array(
    //        'index'    => '+999 days',
   // );

    public $components = array('Paginator','UcenterUpload');
/**
 * index method
 *
 * @return void
 */    
    public function index($lang,$categoryId = null) {
        if(isset($lang) && !empty($lang)) {
	       Configure::write('Config.language',$lang);
	    } else {
	       $lang = Configure::read('Config.language');
	    }
        if (is_null($categoryId)) { //show all categories           
            $this->Category->recursive = -1;
            $sub_categories = $this->Category->find('all',array(
                    'conditions' => array('parent_id' => null,'visible' => 1),
                    'fields' => array('id','name','image','icone','cover','products_active'),
                    'order' => 'lft ASC'
                )); 
            
            $this->paginate = array(
            'Product' => array(                
                'conditions' => array('Product.active' => 1),
                'fields' => array('Product.id','Product.name','Product.description','Product.g_price','Product.s_price','Product.code','Product.hits','Product.visibility','Product.created','Product.category_id'),
                'order' => 'Product.id DESC',
                'limit' => Configure::read('GlobalSettings.product_per_page'),
                'contain' => array(
                    'Attachment' => array(
                            'conditions' => array('type' => 0,'is_main' => 1),
                            'fields' => array('Attachment.id','Attachment.name','Attachment.path'),
                            'limit' => 1
                        ),
                    'Category' => array(
                        'fields' => array('Category.id','Category.name'),
                    )
                    )
                )
            );
            $products = $this->paginate('Product');
            $this->set(compact('products','sub_categories')); 
            $this->set('title_for_layout',__('Main Categories'));
        } else {
            $this->Category->id = $categoryId;
    		if (!$this->Category->exists()) {
    			throw new NotFoundException(__d('admin','Invalid category'));
    		}
            $current_category = $this->Category->find('first',array(
                    'conditions' => array('Category.id' => $categoryId,'Category.visible' => 1),
                    'order' => 'lft ASC',
                    'recursive' => -1
            ));
            if(!empty($current_category['Category']['related_page_id'])) {
                 $this->loadModel('Page');
                 $this->set('relatedPage',$this->Page->find('first',array('conditions'=>array('Page.id' => $current_category['Category']['related_page_id'])))); 
            }
            $pathes = '';
            if(!empty($current_category['Category']['parent_id'])){
                $path = $this->Category->getPath($current_category['Category']['parent_id']);
                $this->set('path',$path);
                foreach($path as $node){
                    $pathes .= $node['Category']['name'].' :: ';
                } 
                $pathes .= $current_category['Category']['name'];  
            } else {
                $pathes .= $current_category['Category']['name'];
            }          
                
            $sub_categories = $this->Category->find('all',array(
                    'conditions' => array('Category.parent_id' => $categoryId,'Category.visible' => 1),
                    'fields' => array('id','name','image','icone','cover','products_active'),
                    'order' => 'lft ASC',
                    'recursive' => -1
                ));
            $idsSubCategory = array();
            $idsSubCategory[] = $categoryId;
            foreach($sub_categories as $sub){
                $idsSubCategory[] = $sub['Category']['id'];
            }
            //$this->Category->Product->Behaviors->load('Containable');
            $this->paginate = array(
            'Product' => array(                
                'conditions' => array('Product.active' => 1,'Product.category_id' => $idsSubCategory),
                'fields' => array('Product.id','Product.name','Product.description','Product.g_price','Product.s_price','Product.code','Product.hits','Product.visibility','Product.created','Product.category_id'),
                'limit' => Configure::read('GlobalSettings.product_per_page'),
                'order' => 'Product.id DESC',
                'contain' => array(
                    'Attachment' => array(
                            'conditions' => array('type' => 0,'is_main' => 1),
                            'fields' => array('Attachment.id','Attachment.name','Attachment.path'),
                            'limit' => 1
                        ),
                    'Category' => array(
                        'fields' => array('Category.id','Category.name'),
                    )
                    )
                )
            );
            $products = $this->paginate('Product');
            $this->set(compact('products','sub_categories','current_category'));
            $this->set('title_for_layout',$current_category['Category']['name']);
        }
        $listCategories = $this->Category->find('list',array('recursive' => -1));
        $this->set(compact('listCategories'));
    }

/**
 * admin_index method
 *
 * @return void
 */
	public function admin_index($parentID = null) {
		$this->Category->recursive = 0;
        $this->paginate = array(
            'conditions' => array('parent_id' => $parentID),
            'order' => 'lft ASC'
        );
        if(!empty($parentID)){
            $this->Category->id = $parentID;
    		if (!$this->Category->exists()) {
    			throw new NotFoundException(__d('admin','Invalid category'));
    		}
            $parentCategory = $this->Category->getPath($parentID,array('id','name'));
            $this->set('parentCategory',$parentCategory);
        }
		$this->set('categories', $this->paginate('Category'));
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
                if(empty($this->request->data['Category']['name_'.$lang['Language']['code']])){
                    $checkAdd = false;
                    break;
                }
            }
            $created = false;
			if ($checkAdd) {
			   foreach($allLanguage as $lang){
			        $this->Category->locale = $lang['Language']['code'];
                    $this->request->data['Category']['name']  = $this->request->data['Category']['name_'.$lang['Language']['code']];
                    if(!$created){
                        if (isset($this->request->data['Category']['image'])):
                            $imageReseved = $this->request->data['Category']['image'];
                            $this->request->data['Category']['image'] = null;
                            if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                                $uploadTo = WWW_ROOT.'img'.DS.'categories';
                                $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                                $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                                $newFolderName = intval(($this->Category->getLastInsertID() + 1) / (Configure::read('GlobalSettings.core_max_post_in_folder')));
                                if (!file_exists($uploadTo.DS.$newFolderName)) {
                                    mkdir($uploadTo.DS.$newFolderName,0777);
                                }
                                $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo.DS.$newFolderName.DS,$typeAllowed,$maxFileSize);
                                if (empty($result['error'])) { 
                                   $temp_name_img = array();
                                   $temp_name_img[] = $newFolderName;
                                   $temp_name_img[] = $result['imageName']; 
                                   $this->request->data['Category']['image'] = $temp_name_img;
                                   //resize operations:
                                   if(Configure::read('GlobalSettings.category_allow_resize_img')){
                                        $w_h = explode('*',Configure::read('GlobalSettings.category_resize_small')) ;
                                        $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                        $w_h = explode('*',Configure::read('GlobalSettings.category_resize_medium')) ;
                                        $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                        $w_h = explode('*',Configure::read('GlobalSettings.category_resize_larg')) ;
                                        $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h)); 
                                   }    
                                } else {
                                   $this->Session->setFlash($result['error']);
                                   $this->redirect(array('action' => 'add')); 
                                }
                            }
                        endif;
                        if (isset($this->request->data['Category']['cover'])):
                            $imageReseved = $this->request->data['Category']['cover'];
                            $this->request->data['Category']['cover'] = null;
                            if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                                $uploadTo = WWW_ROOT.'img'.DS.'categories';
                                $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                                $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                                $newFolderName = intval(($this->Category->getLastInsertID() + 1) / (Configure::read('GlobalSettings.core_max_post_in_folder')));
                                if (!file_exists($uploadTo.DS.$newFolderName)) {
                                    mkdir($uploadTo.DS.$newFolderName,0777);
                                }
                                $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo.DS.$newFolderName.DS,$typeAllowed,$maxFileSize);
                                if (empty($result['error'])) { 
                                   $temp_name_img = array();
                                   $temp_name_img[] = $newFolderName;
                                   $temp_name_img[] = $result['imageName']; 
                                   $this->request->data['Category']['cover'] = $temp_name_img;
                                   //resize operations:
                                   if(Configure::read('GlobalSettings.category_allow_resize_img')){
                                        $w_h = explode('*',Configure::read('GlobalSettings.category_resize_small')) ;
                                        $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                        $w_h = explode('*',Configure::read('GlobalSettings.category_resize_medium')) ;
                                        $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                        $w_h = explode('*',Configure::read('GlobalSettings.category_resize_larg')) ;
                                        $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h)); 
                                   }    
                                } else {
                                   $this->Session->setFlash($result['error']);
                                   $this->redirect(array('action' => 'add')); 
                                }
                            }
                        endif;
                        if (isset($this->request->data['Category']['icone'])):
                            $imageReseved = $this->request->data['Category']['icone'];
                            $this->request->data['Category']['icone'] = null;
                            if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                                $uploadTo = WWW_ROOT.'img'.DS.'categories';
                                $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                                $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                                $newFolderName = intval(($this->Category->getLastInsertID() + 1) / (Configure::read('GlobalSettings.core_max_post_in_folder')));
                                if (!file_exists($uploadTo.DS.$newFolderName)) {
                                    mkdir($uploadTo.DS.$newFolderName,0777);
                                }
                                $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo.DS.$newFolderName.DS,$typeAllowed,$maxFileSize);
                                if (empty($result['error'])) { 
                                   $temp_name_img = array();
                                   $temp_name_img[] = $newFolderName;
                                   $temp_name_img[] = $result['imageName']; 
                                   $this->request->data['Category']['icone'] = $temp_name_img;
                                    
                                } else {
                                   $this->Session->setFlash($result['error']);
                                   $this->redirect(array('action' => 'add')); 
                                }
                            }
                        endif;
                        $this->Category->create(); 
                        if($this->Category->save($this->request->data)){
                            $created = true;
                            $lastId = $this->Category->getLastInsertID();  
                        }else{
                           $this->Session->setFlash(__d('admin','Error in save your category,choose unique name'));
                           $this->redirect(array('action' => 'add',$this->request->data['Category']['parent_id']));   
                        }
                   }else{
                        $this->request->data['Category']['id'] = $lastId;
                        if(!$this->Category->save($this->request->data)){
                           $this->Session->setFlash(__d('admin','Error in save your category'));
                           $this->redirect(array('action' => 'add',$this->request->data['Category']['parent_id']));   
                        }
                   }
               }
				$this->Session->setFlash(__d('admin','The category has been saved'),'default',array('class' => 'message success'));
				$this->redirect(array('action' => 'index',$this->request->data['Category']['parent_id']));
			} else {
				$this->Session->setFlash(__d('admin','The category could not be saved. Please, try again.'),'default',array('class' => 'message error'));
			}
		}
        $this->set('parents',$this->Category->generateTreeList());//find('list',array('conditions' => array('parent_id' => null),'feilds'=>array('id','name'),'recursive' => -1)));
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
		$this->Category->id = $id;
		if (!$this->Category->exists()) {
			throw new NotFoundException(__d('admin','Invalid category'));
		}
        $old_category = $this->Category->read(array('image','cover','icone'),$id);
        $allLanguage = $this->_getAllLanguage();
		if ($this->request->is('post') || $this->request->is('put')) {
		    $checkAdd = true;  
            foreach($allLanguage as $lang){
                if(empty($this->request->data['Category']['name_'.$lang['Language']['code']])){
                    $checkAdd = false;
                    break;
                }
            }
			if ($checkAdd) {
			    $imageReseved = $this->request->data['Category']['image'];
                unset($this->request->data['Category']['image']);
                if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                    $uploadTo = WWW_ROOT.'img'.DS.'categories'.DS.$old_category['Category']['image'][0].DS;
                    $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                    $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                    $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo,$typeAllowed,$maxFileSize);
                    if (empty($result['error'])) { 
                       $temp_name_img = array();
                       $temp_name_img[] = $old_category['Category']['image'][0];
                       $temp_name_img[] = $result['imageName']; 
                       $this->request->data['Category']['image'] = $temp_name_img;
                       //resize operations:
                       if (Configure::read('GlobalSettings.category_allow_resize_img')) {
                                $w_h = explode('*',Configure::read('GlobalSettings.category_resize_small')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.category_resize_medium')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.category_resize_larg')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo,current($w_h),end($w_h)); 
                       } 
                       //delete old images:
                       unlink($uploadTo.$old_category['Category']['image'][1]);
                       if (file_exists($uploadTo.'small_'.$old_category['Category']['image'][1])) {
                            unlink($uploadTo.'small_'.$old_category['Category']['image'][1]);
                        }
                        if (file_exists($uploadTo.'medium_'.$old_category['Category']['image'][1])) {
                            unlink($uploadTo.'medium_'.$old_category['Category']['image'][1]);
                        }
                        if (file_exists($uploadTo.'larg_'.$old_category['Category']['image'][1])) {
                            unlink($uploadTo.'larg_'.$old_category['Category']['image'][1]);
                        }     
                    } else {
                       $this->Session->setFlash($result['error']);
                       $this->redirect(array('action' => 'edit',$id)); 
                    }
                }
                $imageReseved = $this->request->data['Category']['cover'];
                unset($this->request->data['Category']['cover']);
                if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                    $uploadTo = WWW_ROOT.'img'.DS.'categories'.DS.$old_category['Category']['cover'][0].DS;
                    $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                    $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                    $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo,$typeAllowed,$maxFileSize);
                    if (empty($result['error'])) { 
                       $temp_name_img = array();
                       $temp_name_img[] = $old_category['Category']['cover'][0];
                       $temp_name_img[] = $result['imageName']; 
                       $this->request->data['Category']['cover'] = $temp_name_img;
                       //resize operations:
                       if (Configure::read('GlobalSettings.category_allow_resize_img')) {
                                $w_h = explode('*',Configure::read('GlobalSettings.category_resize_small')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.category_resize_medium')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.category_resize_larg')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo,current($w_h),end($w_h)); 
                       } 
                       //delete old images:
                       unlink($uploadTo.$old_category['Category']['cover'][1]);
                       if (file_exists($uploadTo.'small_'.$old_category['Category']['cover'][1])) {
                            unlink($uploadTo.'small_'.$old_category['Category']['cover'][1]);
                        }
                        if (file_exists($uploadTo.'medium_'.$old_category['Category']['cover'][1])) {
                            unlink($uploadTo.'medium_'.$old_category['Category']['cover'][1]);
                        }
                        if (file_exists($uploadTo.'larg_'.$old_category['Category']['cover'][1])) {
                            unlink($uploadTo.'larg_'.$old_category['Category']['cover'][1]);
                        }     
                    } else {
                       $this->Session->setFlash($result['error']);
                       $this->redirect(array('action' => 'edit',$id)); 
                    }
                }
                $imageReseved = $this->request->data['Category']['icone'];
                unset($this->request->data['Category']['icone']);
                if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                    $uploadTo = WWW_ROOT.'img'.DS.'categories'.DS.$old_category['Category']['icone'][0].DS;
                    $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                    $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                    $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo,$typeAllowed,$maxFileSize);
                    if (empty($result['error'])) { 
                       $temp_name_img = array();
                       $temp_name_img[] = $old_category['Category']['cover'][0];
                       $temp_name_img[] = $result['imageName']; 
                       $this->request->data['Category']['icone'] = $temp_name_img;
                       //resize operations:
                       
                       //delete old images:
                       if (file_exists($uploadTo.$old_category['Category']['icone'][1])) {                       
                        unlink($uploadTo.$old_category['Category']['icone'][1]);
                       } 
                    } else {
                       $this->Session->setFlash($result['error']);
                       $this->redirect(array('action' => 'edit',$id)); 
                    }
                }
			   foreach($allLanguage as $lang){
			        $this->request->data['Category']['id'] = $id; 
			        $this->Category->locale = $lang['Language']['code'];
                    $this->request->data['Category']['name']  = $this->request->data['Category']['name_'.$lang['Language']['code']]; 
                    if(!$this->Category->save($this->request->data)){
                       $this->Session->setFlash(__d('admin','Error in save your category'));
                       $this->redirect(array('action' => 'add'));   
                    }else{  
                       unset($this->request->data['Category']['id'],$this->request->data['Category']['name']);  
                    }
               }
			   $this->Session->setFlash(__d('admin','The category has been saved'),'default',array('class' => 'message success'));
			   $this->redirect(array('action' => 'index',$this->request->data['Category']['parent_id']));
			} else {
			   $this->Session->setFlash(__d('admin','The category could not be saved. Please, try again.'));
			}
		}
        $this->Category->recursive = -1;
        foreach($allLanguage as $lang){
            $this->Category->locale = $lang['Language']['code'];
            $this->request->data[$lang['Language']['code']] = $this->Category->read(null, $id);
        }
        $this->set('data',$this->request->data);    
        //$this->set('parents',$this->Category->generateTreeList());//find('list',array('conditions' => array('parent_id' => null),'feilds'=>array('id','name'),'recursive' => -1)));
        //$this->set(compact('parentID'));            
        $this->set('parents',$this->Category->generateTreeList());//$this->Category->find('list',array('conditions' => array('parent_id' => null),'feilds'=>array('id','name'),'recursive' => -1)));
        $this->loadModel('Page');
        $this->set('listPages',$this->Page->find('list',array('feilds'=>array('id','slug'),'recursive' => -1)));      
	}

/**
 * admin_moveup method
 * @throws NotFoundException
 * @param  $id
 * @return void
 */
 
    public function admin_moveup($id){
    	$this->Category->id = $id;
		if (!$this->Category->exists()) {
			throw new NotFoundException(__d('admin','Invalid category'));
		}
        if ($this->Category->moveUp($id)) {
            $this->Session->setFlash(__d('admin','The category has been saved'),'default',array('class' => 'message success'));
        }else{
            $this->Session->setFlash(__d('admin','The category can not move'));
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
    	$this->Category->id = $id;
		if (!$this->Category->exists()) {
			throw new NotFoundException(__d('admin','Invalid category'));
		}
        if ($this->Category->moveDown($id)) {
            $this->Session->setFlash(__d('admin','The category has been saved'),'default',array('class' => 'message success'));
        }else{
            $this->Session->setFlash(__d('admin','The category can not move'));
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
    	$this->Category->id = $id;
		if (!$this->Category->exists()) {
			throw new NotFoundException(__d('admin','Invalid category'));
		}
        $this->Category->recursive = -1;
        $visible = $this->Category->read(array('visible'));
        if($visible['Category']['visible']){
            $this->Category->saveField('visible',0);
        }else{
            $this->Category->saveField('visible',1);
        }
    	$this->Session->setFlash(__d('admin','The category has been saved'),'default',array('class' => 'message success'));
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
		$this->Category->id = $id;
		if (!$this->Category->exists()) {
			throw new NotFoundException(__d('admin','Invalid category'));
		}
        $this->request->onlyAllow('post', 'delete');
        $old_category = $this->Category->read(array('image','cover','icone'), $id);
        $child_category = $this->Category->children($id,false,'image');
		if ($this->Category->delete($id)) {
            $uploadTo = WWW_ROOT.'img'.DS.'categories'.DS.$old_category['Category']['image'][0].DS;
            if (file_exists($uploadTo.$old_category['Category']['image'][1])) {
                unlink($uploadTo.$old_category['Category']['image'][1]);
            }
            if (file_exists($uploadTo.'small_'.$old_category['Category']['image'][1])) {
                unlink($uploadTo.'small_'.$old_category['Category']['image'][1]);
            }
            if (file_exists($uploadTo.'medium_'.$old_category['Category']['image'][1])) {
                unlink($uploadTo.'medium_'.$old_category['Category']['image'][1]);
            }
            if (file_exists($uploadTo.'larg_'.$old_category['Category']['image'][1])) {
                unlink($uploadTo.'larg_'.$old_category['Category']['image'][1]);
            }
            $uploadTo = WWW_ROOT.'img'.DS.'categories'.DS.$old_category['Category']['cover'][0].DS;
            if (file_exists($uploadTo.$old_category['Category']['cover'][1])) {
                unlink($uploadTo.$old_category['Category']['cover'][1]);
            }
            if (file_exists($uploadTo.'small_'.$old_category['Category']['cover'][1])) {
                unlink($uploadTo.'small_'.$old_category['Category']['cover'][1]);
            }
            if (file_exists($uploadTo.'medium_'.$old_category['Category']['cover'][1])) {
                unlink($uploadTo.'medium_'.$old_category['Category']['cover'][1]);
            }
            if (file_exists($uploadTo.'larg_'.$old_category['Category']['cover'][1])) {
                unlink($uploadTo.'larg_'.$old_category['Category']['cover'][1]);
            }
            $uploadTo = WWW_ROOT.'img'.DS.'categories'.DS.$old_category['Category']['icone'][0].DS;
            if (file_exists($uploadTo.$old_category['Category']['icone'][1])) {
                unlink($uploadTo.$old_category['Category']['icone'][1]);
            }
            foreach ($child_category as $node){
                $uploadTo = WWW_ROOT.'img'.DS.'categories'.DS.$node['Category']['image'][0].DS;
                if (file_exists($uploadTo.$node['Category']['image'][1])) {
                    unlink($uploadTo.$node['Category']['image'][1]);
                }
                if (file_exists($uploadTo.'small_'.$node['Category']['image'][1])) {
                    unlink($uploadTo.'small_'.$node['Category']['image'][1]);
                }
                if (file_exists($uploadTo.'medium_'.$node['Category']['image'][1])) {
                    unlink($uploadTo.'medium_'.$node['Category']['image'][1]);
                }
                if (file_exists($uploadTo.'larg_'.$node['Category']['image'][1])) {
                    unlink($uploadTo.'larg_'.$node['Category']['image'][1]);
                }
                $uploadTo = WWW_ROOT.'img'.DS.'categories'.DS.$node['Category']['cover'][0].DS;
                if (file_exists($uploadTo.$node['Category']['cover'][1])) {
                    unlink($uploadTo.$node['Category']['cover'][1]);
                }
                if (file_exists($uploadTo.'small_'.$node['Category']['cover'][1])) {
                    unlink($uploadTo.'small_'.$node['Category']['cover'][1]);
                }
                if (file_exists($uploadTo.'medium_'.$node['Category']['cover'][1])) {
                    unlink($uploadTo.'medium_'.$node['Category']['cover'][1]);
                }
                if (file_exists($uploadTo.'larg_'.$node['Category']['cover'][1])) {
                    unlink($uploadTo.'larg_'.$node['Category']['cover'][1]);
                }
            }
			$this->Session->setFlash(__d('admin','Category deleted'),'default',array('class' => 'message success'));
			$this->redirect($this->referer(array('action' => 'index')));
		}
		$this->Session->setFlash(__d('admin','Category was not deleted'));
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
	public function admin_deleteimage($type = 'image',$id = null) {
		$this->Category->id = $id;
		if (!$this->Category->exists()) {
			throw new NotFoundException(__d('admin','Invalid category'));
		}
        $old_category = $this->Category->read(array($type), $id);
        $uploadTo = WWW_ROOT.'img'.DS.'categories'.DS.$old_category['Category'][$type][0].DS;
        if (file_exists($uploadTo.$old_category['Category'][$type][1])) {
            unlink($uploadTo.$old_category['Category'][$type][1]);
        }
        if (file_exists($uploadTo.'small_'.$old_category['Category'][$type][1])) {
            unlink($uploadTo.'small_'.$old_category['Category'][$type][1]);
        }
        if (file_exists($uploadTo.'medium_'.$old_category['Category'][$type][1])) {
            unlink($uploadTo.'medium_'.$old_category['Category'][$type][1]);
        }
        if (file_exists($uploadTo.'larg_'.$old_category['Category'][$type][1])) {
            unlink($uploadTo.'larg_'.$old_category['Category'][$type][1]);
        }
        
		if ($this->Category->saveField($type,null)) {
			$this->Session->setFlash(__d('admin','تم الحذف بنجاح'),'default',array('class' => 'message success'));
			$this->redirect($this->referer(array('action' => 'index')));
		}
		$this->Session->setFlash(__d('admin','Category was not deleted'));
		$this->redirect($this->referer(array('action' => 'index')));
	}
}
