<?php
App::uses('AppController', 'Controller');
/**
 * Pages Controller
 *
 * @property Page $Page
 */
class PagesController extends AppController {
    // public $helpers = array('Cache');
    // public $cacheAction = array(
            //'home'     => '1 hour', 
         //   'index'    => '+999 days',
          //  'view'     => '+999 days'
   // );
    
   public $components = array('Paginator','UcenterUpload'); 
    
/**
 * home method
 *
 * @return void
 */
	public function home() {     	
        $this->set('title_for_layout',__('Home'));
        $this->set('description',__('description_home'));
        $this->set('keywords',__('keywords_home'));
        //$this->QuickApps->getLastProducts();
        //$currentPage = $this->Page->findBySlug('who_us');
	    //$this->set('page_who_us', $currentPage);
	}


/**
 * index method
 *
 * @return void
 */
	public function index($lang) {
	    if(isset($lang) && !empty($lang)) {
	       Configure::write('Config.language',$lang);
	    } else {
	       $lang = Configure::read('Config.language');
	    }
	    $this->Page->recursive = 0;
        $this->Paginator->settings = array(
                'fields' => array('Page.id','Page.name','Page.description','Page.slug','Page.in_menu','Page.in_side_menu','Page.image'),
                'conditions'=>array('Page.name <>'=>'_UnTranslation'),
                'limit' => 3,
                'order' => 'Page.id DESC'
            );
		$this->set('pages', $this->Paginator->paginate('Page'));
        $this->set('title_for_layout',__('List Pages'));
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($slug = null) {
	    $currentPage = $this->Page->findBySlug($slug);
        if (empty($currentPage)){
            throw new NotFoundException(__d('admin','Invalid Page'));
        }
	    $this->set('page', $currentPage);
        $albums_page = $this->Page->Pimage->find('all',array('conditions' => array('Pimage.page_id' => $currentPage['Page']['id'])));
        $this->set('albums_page',$albums_page);
        $this->set('title_for_layout',$currentPage['Page']['name']);
        $this->set('description',$currentPage['Page']['name']);
        $this->set('keywords',$currentPage['Page']['keywords']); 
	}

/**
 * contact method
 * send message from any user to webmaster
 * 
 * @return void
 */
	public function contact() {
	    //$this->layout = 'contact'; 
        if ($this->request->is('post') || $this->request->is('ajax')){
            if (!empty($this->request->data['Page']['username']) &&
                !empty($this->request->data['Page']['email']) &&
                !empty($this->request->data['Page']['description']) 
                ){
                    $to  = Configure::read('GlobalSettings.core_webmaster_email');
                    $subject = __('رسالة من موقع جمال سينتر');
                    $message = "
                    <html>
                    <head>
                      <title>".__('رسالة من موقع جمال سينتر')."</title>
                    </head>
                    <body>
                      <h1>".__('رسالة من موقع جمال سينتر')."</h1>  
                      <p> From: ".$this->request->data['Page']['username']."</p>
                      <p> his email: ".$this->request->data['Page']['email']."</p>
                      <p>".$this->request->data['Page']['description']."</p>
                    </body>
                    </html>
                    ";
                    $headers  = 'MIME-Version: 1.0' . "\r\n";
                    $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
                    $headers .= 'From: '.$this->request->data['Page']['username'].' <'.$this->request->data['Page']['email'].'>' . "\r\n";
                    mail($to, $subject, $message, $headers);
                    //$this->Session->setFlash(__('Your message has been send'),'default',array('class' => 'message success'));
				    //$this->redirect("/".Configure::read('Config.language'));
                    $this->flash(__('Your message has been send'),"/".Configure::read('Config.language'));
                    //$this->layout = '';
                } else {
                    $this->flash(__d('admin','Please fill right data.'),array('controller' => 'pages','action' => 'view','contact_us','lang' => Configure::read('Config.language')));
                    //$this->Session->setFlash(__d('admin','Please fill right data.'),'default',array('class' => 'message error')); 
                }
        }
        //$this->set('contact',$this->Page->read(null,Configure::read('GlobalSettings.page_contact_us')));
        $this->set('title_for_layout',Configure::read('GlobalSettings.title_'.Configure::read('Config.language')).':'.__('Contact Us')); 
	}
/**
 * tour method
 * send message from any user to webmaster
 * 
 * @return void
 */
	public function tour() {
	   $this->layout = 'tour';
	   $this->QuickApps->getAllPages('tour'); 
	}   
 /**
 * management method
 * send message from any user to webmaster
 * 
 * @return void
 */
	public function management() {
	   //$this->layout = 'tour';
       //$this->QuickApps->getAllPages('Management');
	   $this->QuickApps->getAllPages('management'); 
       $this->set('title_for_layout',__('Management')); 
	}   
/**
 * admin_index method
 *
 * @return void
 */
	public function admin_index() {
		$this->Page->recursive = 0;
        $this->Paginator->settings = array('fields' => array('Page.id','Page.name','Page.slug','Page.in_menu','Page.in_side_menu'),
        'order' => 'Page.order ASC');
		$this->set('pages', $this->Paginator->paginate('Page'));
	}

/**
 * admin_add method
 *
 * @return void
 */
	public function admin_add() {
	    //$this->helpers[] = 'Tinymce';
		if ($this->request->is('post')){
		    $checkAdd=false;  
		    $allLanguage=$this->_getAllLanguage();
            foreach($allLanguage as $lang) {
                if(empty($this->request->data['Page']['name_'.$lang['Language']['code']])) {
                   $this->request->data['Page']['name_'.$lang['Language']['code']] = '_UnTranslation'; 
                }
                if(empty($this->request->data['Page']['description_'.$lang['Language']['code']])) {
                   $this->request->data['Page']['description_'.$lang['Language']['code']] = '_UnTranslation';  
                }    
                if(!$checkAdd) {
                    $imageReseved = $this->request->data['Page']['image'];
                    $this->request->data['Page']['image'] = null;
                    if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                        $uploadTo = WWW_ROOT.'img'.DS.'pages';
                        $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                        $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                        $newFolderName = intval(($this->Page->getLastInsertID() + 1) / (Configure::read('GlobalSettings.core_max_post_in_folder')));
                        if (!file_exists($uploadTo.DS.$newFolderName)) {
                            mkdir($uploadTo.DS.$newFolderName,0777);
                        }
                        $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo.DS.$newFolderName.DS,$typeAllowed,$maxFileSize);
                        if (empty($result['error'])) { 
                           $temp_name_img = array();
                           $temp_name_img[] = $newFolderName;
                           $temp_name_img[] = $result['imageName']; 
                           $this->request->data['Page']['image'] = $temp_name_img;
                           //resize operations:
                           if(Configure::read('GlobalSettings.page_allow_resize_img')){
                                $w_h = explode('*',Configure::read('GlobalSettings.page_resize_small')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.page_resize_medium')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.page_resize_larg')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h)); 
                           }    
                        } else {
                           $this->Session->setFlash($result['error']);
                           $this->redirect(array('action' => 'add')); 
                        }
                    }
                    $imageReseved = $this->request->data['Page']['cover'];
                    $this->request->data['Page']['cover'] = null;
                    if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                        $uploadTo = WWW_ROOT.'img'.DS.'pages';
                        $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                        $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                        $newFolderName = intval(($this->Page->getLastInsertID() + 1) / (Configure::read('GlobalSettings.core_max_post_in_folder')));
                        if (!file_exists($uploadTo.DS.$newFolderName)) {
                            mkdir($uploadTo.DS.$newFolderName,0777);
                        }
                        $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo.DS.$newFolderName.DS,$typeAllowed,$maxFileSize);
                        if (empty($result['error'])) { 
                           $temp_name_img = array();
                           $temp_name_img[] = $newFolderName;
                           $temp_name_img[] = $result['imageName']; 
                           $this->request->data['Page']['cover'] = $temp_name_img;
                           //resize operations:
                           if(Configure::read('GlobalSettings.page_allow_resize_img')){
                                $w_h = explode('*',Configure::read('GlobalSettings.page_resize_small')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.page_resize_medium')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.page_resize_larg')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h)); 
                           }    
                        } else {
                           $this->Session->setFlash($result['error']);
                           $this->redirect(array('action' => 'add')); 
                        }
                    }
                    $this->Page->locale = $lang['Language']['code'];
                    $this->request->data['Page']['name']  = $this->request->data['Page']['name_'.$lang['Language']['code']];
                    $this->request->data['Page']['description']  = $this->request->data['Page']['description_'.$lang['Language']['code']];
                    $this->Page->create(); 
                    if($this->Page->save($this->request->data)){
                        $checkAdd = true;
                        $lastId = $this->Page->getLastInsertID();  
                    } else {
                        unset($this->request->data['Page']['name_'.$lang['Language']['code']],$this->request->data['Page']['description_'.$lang['Language']['code']]);
                    }
               }else{
                    $this->request->data['Page']['id'] = $lastId;
                    $this->Page->locale = $lang['Language']['code'];
                    $this->request->data['Page']['name']  = $this->request->data['Page']['name_'.$lang['Language']['code']];
                    $this->request->data['Page']['description']  = $this->request->data['Page']['description_'.$lang['Language']['code']];
                    if(!$this->Page->save($this->request->data)){
                      $this->Session->setFlash(__d('admin','Error in save your page'));
                      $this->redirect(array('action' => 'add'));   
                    }
               }                         
            }  
			if ($checkAdd) {
				$this->Session->setFlash(__d('admin','The page has been saved'),'default',array('class' => 'message success'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__d('admin','The page could not be saved. Please, try again.'));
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
		$this->Page->id = $id;
		if (!$this->Page->exists()) {
			throw new NotFoundException(__d('admin','Invalid page'));
		}
        $old_page = $this->Page->read(array('image','cover'),$id);
        $allLanguage = $this->_getAllLanguage();
		if ($this->request->is('post') || $this->request->is('put')) {
		    $check_edit = false;
            foreach($allLanguage as $lang){
              if(empty($this->request->data['Page']['name_'.$lang['Language']['code']])) {
                   $this->request->data['Page']['name_'.$lang['Language']['code']] = '_UnTranslation'; 
              }
              if(empty($this->request->data['Page']['description_'.$lang['Language']['code']])) {
                   $this->request->data['Page']['description_'.$lang['Language']['code']] = '_UnTranslation';  
                }
              if(!$check_edit){
                $imageReseved = $this->request->data['Page']['image'];
                unset($this->request->data['Page']['image']);
                if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                    $uploadTo = WWW_ROOT.'img'.DS.'pages'.DS.$old_page['Page']['image'][0].DS;
                    $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                    $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                    $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo,$typeAllowed,$maxFileSize);
                    if (empty($result['error'])) { 
                       $temp_name_img = array();
                       $temp_name_img[] = $old_page['Page']['image'][0];
                       $temp_name_img[] = $result['imageName']; 
                       $this->request->data['Page']['image'] = $temp_name_img;
                       //resize operations:
                       if (Configure::read('GlobalSettings.page_allow_resize_img')) {
                                $w_h = explode('*',Configure::read('GlobalSettings.page_resize_small')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.page_resize_medium')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.page_resize_larg')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo,current($w_h),end($w_h)); 
                       } 
                       //delete old images:
                       unlink($uploadTo.$old_page['Page']['image'][1]);
                       if (file_exists($uploadTo.'small_'.$old_page['Page']['image'][1])) {
                            unlink($uploadTo.'small_'.$old_page['Page']['image'][1]);
                        }
                        if (file_exists($uploadTo.'medium_'.$old_page['Page']['image'][1])) {
                            unlink($uploadTo.'medium_'.$old_page['Page']['image'][1]);
                        }
                        if (file_exists($uploadTo.'larg_'.$old_page['Page']['image'][1])) {
                            unlink($uploadTo.'larg_'.$old_page['Page']['image'][1]);
                        }     
                    } else {
                       $this->Session->setFlash($result['error']);
                       $this->redirect(array('action' => 'edit',$id)); 
                    }
                }
                $imageReseved = $this->request->data['Page']['cover'];
                unset($this->request->data['Page']['cover']);
                if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                    $uploadTo = WWW_ROOT.'img'.DS.'pages'.DS.$old_page['Page']['cover'][0].DS;
                    $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                    $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                    $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo,$typeAllowed,$maxFileSize);
                    if (empty($result['error'])) { 
                       $temp_name_img = array();
                       $temp_name_img[] = $old_page['Page']['cover'][0];
                       $temp_name_img[] = $result['imageName']; 
                       $this->request->data['Page']['cover'] = $temp_name_img;
                       //resize operations:
                       if (Configure::read('GlobalSettings.page_allow_resize_img')) {
                                $w_h = explode('*',Configure::read('GlobalSettings.page_resize_small')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.page_resize_medium')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.page_resize_larg')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo,current($w_h),end($w_h)); 
                       } 
                       //delete old images:
                       if (!empty($old_page['Page']['cover']) && file_exists($uploadTo.$old_page['Page']['cover'][1])) {
                            unlink($uploadTo.$old_page['Page']['cover'][1]);
                       }
                       if (file_exists($uploadTo.'small_'.$old_page['Page']['cover'][1])) {
                            unlink($uploadTo.'small_'.$old_page['Page']['cover'][1]);
                        }
                        if (file_exists($uploadTo.'medium_'.$old_page['Page']['cover'][1])) {
                            unlink($uploadTo.'medium_'.$old_page['Page']['cover'][1]);
                        }
                        if (file_exists($uploadTo.'larg_'.$old_page['Page']['cover'][1])) {
                            unlink($uploadTo.'larg_'.$old_page['Page']['cover'][1]);
                        }     
                    } else {
                       $this->Session->setFlash($result['error']);
                       $this->redirect(array('action' => 'edit',$id)); 
                    }
                }
              }
              $this->request->data['Page']['id'] = $id; 
              $this->Page->locale = $lang['Language']['code']; 
              $this->request->data['Page']['name']  = $this->request->data['Page']['name_'.$lang['Language']['code']];
              $this->request->data['Page']['description']  = $this->request->data['Page']['description_'.$lang['Language']['code']];
              if($this->Page->save($this->request->data)){
                $check_edit = true;
              }                    
            }
			if ($check_edit) {
				$this->Session->setFlash(__d('admin','The page has been saved'),'default',array('class' => 'message success'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__d('admin','The page could not be saved. Please, try again.'));
			}
		} else {
          foreach ($allLanguage as $lang  ){
            $translate_data = array();
            foreach($allLanguage as $lang) {
                $this->Page->locale = $lang['Language']['code'];
                $translate_data[$lang['Language']['code']] = $this->Page->find('first',array('conditions' => array('Page.id' => $id)));
            }
            $this->set(compact('translate_data'));    
          }
          $this->set('data',$this->request->data);    	   
		}
	}

/**
 * home method
 *
 * @return void
 */
	public function admin_toggle_show_in_menu($id = null,$position = 'in_main') {
        $this->Page->id = $id;
        if (!$this->Page->exists()) {
        	throw new NotFoundException(__d('admin','Invalid page'));
        }
        $currentPage = $this->Page->read(array($position));
        if ($this->Page->saveField($position,!$currentPage['Page'][$position])) {
            $this->Session->setFlash(__d('admin','The page has been saved'),'default',array('class' => 'message success'));
        } else {
            $this->Session->setFlash(__d('admin','The page could not be saved. Please, try again.'));
        } 
        $this->redirect(array('action' => 'index'));    	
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
		$this->Page->id = $id;
		if (!$this->Page->exists()) {
			throw new NotFoundException(__d('admin','Invalid page'));
		}
        $is_master = $this->Page->read(array('is_master','image'),$id);
        if($is_master['Page']['is_master']){
            $this->Session->setFlash(__d('admin','Page was not deleted Because it is master page'));
		    $this->redirect(array('action' => 'index')); 
        }
		if ($this->Page->delete()) {
		    $uploadTo = WWW_ROOT.'img'.DS.'pages'.DS.$is_master['Page']['image'][0].DS;
            if (file_exists($uploadTo.$is_master['Page']['image'][1])) {
                unlink($uploadTo.$is_master['Page']['image'][1]);
            }
            if (file_exists($uploadTo.'small_'.$is_master['Page']['image'][1])) {
                unlink($uploadTo.'small_'.$is_master['Page']['image'][1]);
            }
            if (file_exists($uploadTo.'medium_'.$is_master['Page']['image'][1])) {
                unlink($uploadTo.'medium_'.$is_master['Page']['image'][1]);
            }
            if (file_exists($uploadTo.'larg_'.$is_master['Page']['image'][1])) {
                unlink($uploadTo.'larg_'.$is_master['Page']['image'][1]);
            }
            
            $uploadTo = WWW_ROOT.'img'.DS.'pages'.DS.$is_master['Page']['cover'][0].DS;
            if (file_exists($uploadTo.$is_master['Page']['cover'][1])) {
                unlink($uploadTo.$is_master['Page']['cover'][1]);
            }
            if (file_exists($uploadTo.'small_'.$is_master['Page']['cover'][1])) {
                unlink($uploadTo.'small_'.$is_master['Page']['cover'][1]);
            }
            if (file_exists($uploadTo.'medium_'.$is_master['Page']['cover'][1])) {
                unlink($uploadTo.'medium_'.$is_master['Page']['cover'][1]);
            }
            if (file_exists($uploadTo.'larg_'.$is_master['Page']['cover'][1])) {
                unlink($uploadTo.'larg_'.$is_master['Page']['cover'][1]);
            }
			$this->Session->setFlash(__d('admin','Page deleted'),'default',array('class' => 'message success'));
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__d('admin','Page was not deleted'));
		$this->redirect(array('action' => 'index'));
	}
}
