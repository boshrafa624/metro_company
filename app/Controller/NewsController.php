<?php
App::uses('AppController', 'Controller');
/**
 * Newss Controller
 *
 * @property News $News
 */
class NewsController extends AppController {
 //    public $helpers = array('Cache');
//     public $cacheAction = array(
//            'index'    => '+999 days',
//            'view'     => '+999 days'
//    );
    
   public $components = array('Paginator','UcenterUpload'); 
    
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
        $this->News->recursive = 0;
        $this->Paginator->settings = array(
                'fields' => array('News.id','News.name','News.description','News.slug','News.image','News.created'),
                'conditions'=>array('News.name <>'=>'_UnTranslation'),
                'limit' => 3,
                'order' => 'News.id DESC'
            );          
		$this->set('news', $this->Paginator->paginate('News'));
        $this->set('title_for_layout',__('List News'));      	
	}

/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function view($id = null) {
	    $this->News->id = $id;
		if (!$this->News->exists()) {
			throw new NotFoundException(__d('admin','Invalid news'));
		}
        $pathway = array();
        $pathway[0]['href'] = '/Nwes/index';
        $pathway[0]['text'] = __('News');
        $this->set('pathway',$pathway);
	    $currentNews = $this->News->read(null,$id);
	    $this->set('news', $currentNews);
        $this->set('title_for_layout',__('News').' :: '.$currentNews['News']['name']);
        $this->set('description',$currentNews['News']['name']);
        $this->set('keywords',$currentNews['News']['keywords']); 
	}

/**
 * admin_index method
 *
 * @return void
 */
	public function admin_index() {
		$this->News->recursive = 0;
        $this->Paginator->settings = array('fields' => array('News.id','News.name','News.slug'));
		$this->set('news', $this->Paginator->paginate('News'));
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
            if(isset($this->request->data['News']['slug'])){
                $this->request->data['News']['slug'] = Inflector::slug($this->request->data['News']['slug']);    
            }
            foreach($allLanguage as $lang){
                if(empty($this->request->data['News']['name_'.$lang['Language']['code']])) {
                   $this->request->data['News']['name_'.$lang['Language']['code']] = '_UnTranslation'; 
                }
                if(empty($this->request->data['News']['description_'.$lang['Language']['code']])) {
                   $this->request->data['News']['description_'.$lang['Language']['code']] = '_UnTranslation';  
                }    
                if(!$checkAdd) {
                    $imageReseved = $this->request->data['News']['image'];
                    $this->request->data['News']['image'] = null;
                    if (isset($imageReseved['size']) && $imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                        $uploadTo = WWW_ROOT.'img'.DS.'news';
                        $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                        $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                        $newFolderName = intval(($this->News->getLastInsertID() + 1) / (Configure::read('GlobalSettings.core_max_post_in_folder')));
                        if (!file_exists($uploadTo.DS.$newFolderName)) {
                            mkdir($uploadTo.DS.$newFolderName,0777);
                        }
                        $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo.DS.$newFolderName.DS,$typeAllowed,$maxFileSize);
                        if (empty($result['error'])) { 
                           $temp_name_img = array();
                           $temp_name_img[] = $newFolderName;
                           $temp_name_img[] = $result['imageName']; 
                           $this->request->data['News']['image'] = $temp_name_img;
                           //resize operations:
                           if(Configure::read('GlobalSettings.news_allow_resize_img')){
                                $w_h = explode('*',Configure::read('GlobalSettings.news_resize_small')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.news_resize_medium')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.news_resize_larg')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h)); 
                           }    
                        } else {
                           $this->Session->setFlash($result['error']);
                           $this->redirect(array('action' => 'add')); 
                        }
                    }
                    $this->News->locale = $lang['Language']['code'];
                    $this->request->data['News']['name']  = $this->request->data['News']['name_'.$lang['Language']['code']];
                    $this->request->data['News']['description']  = $this->request->data['News']['description_'.$lang['Language']['code']];
                    $this->News->create(); 
                    if($this->News->save($this->request->data)){
                        $checkAdd = true;
                        $lastId = $this->News->getLastInsertID();  
                    } else {
                        unset($this->request->data['News']['name_'.$lang['Language']['code']],$this->request->data['News']['description_'.$lang['Language']['code']]);
                    }
               }else{
                    $this->request->data['News']['id'] = $lastId;
                    $this->News->locale = $lang['Language']['code'];
                    $this->request->data['News']['name']  = $this->request->data['News']['name_'.$lang['Language']['code']];
                    $this->request->data['News']['description']  = $this->request->data['News']['description_'.$lang['Language']['code']];
                    if(!$this->News->save($this->request->data)){
                      $this->Session->setFlash(__d('admin','Error in save your news'));
                      $this->redirect(array('action' => 'add'));   
                    }
               }                         
            }  
			if ($checkAdd) {
				$this->Session->setFlash(__d('admin','The news has been saved'),'default',array('class' => 'message success'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__d('admin','The news could not be saved. Please, try again.'));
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
		$this->News->id = $id;
		if (!$this->News->exists()) {
			throw new NotFoundException(__d('admin','Invalid news'));
		}
        $old_news = $this->News->read('image',$id);
        $allLanguage = $this->_getAllLanguage();
		if ($this->request->is('post') || $this->request->is('put')) {
		    $check_edit = false;
            foreach($allLanguage as $lang){
              if(empty($this->request->data['News']['name_'.$lang['Language']['code']])) {
                   $this->request->data['News']['name_'.$lang['Language']['code']] = $lang['Language']['code'].'_UnTranslation'; 
                }
              if(empty($this->request->data['News']['description_'.$lang['Language']['code']])) {
                   $this->request->data['News']['description_'.$lang['Language']['code']] = $lang['Language']['code'].'_UnTranslation';  
                }
              if(!$check_edit){
                $imageReseved = $this->request->data['News']['image'];
                unset($this->request->data['News']['image']);
                if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                    $uploadTo = WWW_ROOT.'img'.DS.'news'.DS.$old_news['News']['image'][0].DS;
                    $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                    $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                    $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo,$typeAllowed,$maxFileSize);
                    if (empty($result['error'])) { 
                       $temp_name_img = array();
                       $temp_name_img[] = $old_news['News']['image'][0];
                       $temp_name_img[] = $result['imageName']; 
                       $this->request->data['News']['image'] = $temp_name_img;
                       //resize operations:
                       if (Configure::read('GlobalSettings.news_allow_resize_img')) {
                                $w_h = explode('*',Configure::read('GlobalSettings.news_resize_small')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.news_resize_medium')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.news_resize_larg')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo,current($w_h),end($w_h)); 
                       } 
                       //delete old images:
                       unlink($uploadTo.$old_news['News']['image'][1]);
                       if (file_exists($uploadTo.'small_'.$old_news['News']['image'][1])) {
                            unlink($uploadTo.'small_'.$old_news['News']['image'][1]);
                        }
                        if (file_exists($uploadTo.'medium_'.$old_news['News']['image'][1])) {
                            unlink($uploadTo.'medium_'.$old_news['News']['image'][1]);
                        }
                        if (file_exists($uploadTo.'larg_'.$old_news['News']['image'][1])) {
                            unlink($uploadTo.'larg_'.$old_news['News']['image'][1]);
                        }     
                    } else {
                       $this->Session->setFlash($result['error']);
                       $this->redirect(array('action' => 'edit',$id)); 
                    }
                }
              }
              $this->request->data['News']['id'] = $id; 
              $this->News->locale = $lang['Language']['code']; 
              $this->request->data['News']['name']  = $this->request->data['News']['name_'.$lang['Language']['code']];
              $this->request->data['News']['description']  = $this->request->data['News']['description_'.$lang['Language']['code']];
              if($this->News->save($this->request->data)){
                $check_edit = true;
              }  
                  
            }
			if ($check_edit) {
				$this->Session->setFlash(__d('admin','The news has been saved'),'default',array('class' => 'message success'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__d('admin','The news could not be saved. Please, try again.'));
			}
		} else {
          foreach ($allLanguage as $lang  ){
                $translate_data = array();
                foreach($allLanguage as $lang) {
                    $this->News->locale = $lang['Language']['code'];
                    $translate_data[$lang['Language']['code']] = $this->News->find('first',array('conditions' => array('News.id' => $id)));
                }
                $this->set(compact('translate_data'));    
              }
          $this->set('data',$this->request->data);    	   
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
		$this->News->id = $id;
		if (!$this->News->exists()) {
			throw new NotFoundException(__d('admin','Invalid news'));
		}
        $old_news = $this->News->read('image', $id);
		if ($this->News->delete()) {
		    $uploadTo = WWW_ROOT.'img'.DS.'news'.DS.$old_news['News']['image'][0].DS;
            unlink($uploadTo.$old_news['News']['image'][1]);
            if (file_exists($uploadTo.'small_'.$old_news['News']['image'][1])) {
                unlink($uploadTo.'small_'.$old_news['News']['image'][1]);
            }
            if (file_exists($uploadTo.'medium_'.$old_news['News']['image'][1])) {
                unlink($uploadTo.'medium_'.$old_news['News']['image'][1]);
            }
            if (file_exists($uploadTo.'larg_'.$old_news['News']['image'][1])) {
                unlink($uploadTo.'larg_'.$old_news['News']['image'][1]);
            }
			$this->Session->setFlash(__d('admin','News deleted'),'default',array('class' => 'message success'));
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__d('admin','News was not deleted'));
		$this->redirect(array('action' => 'index'));
	}
}
