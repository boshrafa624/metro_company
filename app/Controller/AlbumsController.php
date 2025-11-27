<?php
App::uses('AppController', 'Controller');
/**
 * Albums Controller
 *
 * @property Album $Album
 * @property PaginatorComponent $Paginator
 */
class AlbumsController extends AppController {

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
	public function admin_index() {
        $this->Album->recursive = 0;
		$this->set('albums', $this->Paginator->paginate('Album'));
	}

/**
 * admin_add method
 *
 * @return void
 */
	public function admin_add() { 
	    $countAlbums = $this->Album->find('count');
        if ($countAlbums >= Configure::read('GlobalSettings.album_max_images')) {
            $this->Session->setFlash(__d('admin','you can not add more albums'));
	        return $this->redirect(array('action' => 'index'));
        }
		if ($this->request->is('post')) {
            $checkAdd = false;
            $allLanguage = $this->_getAllLanguage();
            foreach($allLanguage as $lang) {
                if(empty($this->request->data['Album']['name_'.$lang['Language']['code']])) {
                   $this->request->data['Album']['name_'.$lang['Language']['code']] = ' '; 
                }
                if (!$checkAdd) {
                    //**********************************
                    $fileReseved = $this->request->data['Album']['path']; 
                    if ($fileReseved['size'] > 0 && $fileReseved['error'] == 0) {
                        $uploadTo = WWW_ROOT.'img'.DS.'albums';
                        $newFolderName = intval(($this->Album->getLastInsertID() + 1) / (Configure::read('GlobalSettings.core_max_post_in_folder')));
                        if (!file_exists($uploadTo.DS.$newFolderName)) {
                            mkdir($uploadTo.DS.$newFolderName,0777);
                        }
                        $this->request->data['Album']['type'] = 0;
                        if (0 == $this->request->data['Album']['type']) {//image file ############
                            $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                            $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                            $result = $this->UcenterUpload->uploadImage($fileReseved,$uploadTo.DS.$newFolderName.DS,$typeAllowed,$maxFileSize);
                            if (empty($result['error'])) { 
                               $temp_name_img = array();
                               $temp_name_img[] = $newFolderName;
                               $temp_name_img[] = $result['imageName']; 
                               $this->request->data['Album']['path'] = $temp_name_img;
                               //resize operations:
                               if(Configure::read('GlobalSettings.album_allow_resize_img')){
                                    $w_h = explode('*',Configure::read('GlobalSettings.album_resize_small')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                    $w_h = explode('*',Configure::read('GlobalSettings.album_resize_medium')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                    $w_h = explode('*',Configure::read('GlobalSettings.album_resize_larg')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h)); 
                               }    
                            } else {
                               $this->Session->setFlash($result['error']);
                               return $this->redirect(array('action' => 'add')); 
                            }
                        }
                    } else {
                        $this->Session->setFlash(__d('admin','please upload valid album'));
                        return $this->redirect(array('action' => 'add'));
                    }
                    $this->Album->locale = $lang['Language']['code'];
                    $this->request->data['Album']['name']  = $this->request->data['Album']['name_'.$lang['Language']['code']];
                    $this->request->data['Album']['discription']  = $this->request->data['Album']['discription_'.$lang['Language']['code']];
                    $this->Album->create(); 
                    if($this->Album->save($this->request->data)){
                        $checkAdd = true;
                        $lastId = $this->Album->getLastInsertID();  
                    } else {
                        unset($this->request->data['Album']['name_'.$lang['Language']['code']],$this->request->data['Album']['discription_'.$lang['Language']['code']]);
                    }
                    //*********************************
                } else {
                    $this->request->data['Album']['id'] = $lastId;
                    $this->Album->locale = $lang['Language']['code'];
                    $this->request->data['Album']['name']  = $this->request->data['Album']['name_'.$lang['Language']['code']];
                    $this->request->data['Album']['discription']  = $this->request->data['Album']['discription_'.$lang['Language']['code']];
                    if(!$this->Album->save($this->request->data)){
                      $this->Session->setFlash(__d('admin','Error in save your album'));
                      $this->redirect(array('action' => 'add'));   
                    } 
                }
            }
			if ($checkAdd) {
				$this->Session->setFlash(__d('admin','The album has been saved.'),'default',array('class' => 'message success'));
				return $this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__d('admin','The album could not be saved. Please, try again.'));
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
		$this->Album->id = $id;
		if (!$this->Album->exists()) {
			throw new NotFoundException(__d('admin','Invalid album'));
		}
        $old_album = $this->Album->read('path',$id);
        $allLanguage = $this->_getAllLanguage();
		if ($this->request->is('post') || $this->request->is('put')) {
		    $check_edit = false;
            foreach($allLanguage as $lang){
              if(empty($this->request->data['Album']['name_'.$lang['Language']['code']])) {
                   $this->request->data['Album']['name_'.$lang['Language']['code']] = ' '; 
              }
              if(!$check_edit){
                $imageReseved = $this->request->data['Album']['path'];
                unset($this->request->data['Album']['path']);
                if ($imageReseved['size'] > 0 && $imageReseved['error'] == 0) {
                    $uploadTo = WWW_ROOT.'img'.DS.'albums'.DS.$old_album['Album']['path'][0].DS;
                    $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                    $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                    $result = $this->UcenterUpload->uploadImage($imageReseved,$uploadTo,$typeAllowed,$maxFileSize);
                    if (empty($result['error'])) { 
                       $temp_name_img = array();
                       $temp_name_img[] = $old_album['Album']['path'][0];
                       $temp_name_img[] = $result['imageName']; 
                       $this->request->data['Album']['path'] = $temp_name_img;
                       //resize operations:
                       if (Configure::read('GlobalSettings.album_allow_resize_img')) {
                                $w_h = explode('*',Configure::read('GlobalSettings.album_resize_small')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.album_resize_medium')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo,current($w_h),end($w_h));
                                $w_h = explode('*',Configure::read('GlobalSettings.album_resize_larg')) ;
                                $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo,current($w_h),end($w_h)); 
                       } 
                       //delete old images:
                       unlink($uploadTo.$old_album['Album']['path'][1]);
                       if (file_exists($uploadTo.'small_'.$old_album['Album']['path'][1])) {
                            unlink($uploadTo.'small_'.$old_album['Album']['path'][1]);
                        }
                        if (file_exists($uploadTo.'medium_'.$old_album['Album']['path'][1])) {
                            unlink($uploadTo.'medium_'.$old_album['Album']['path'][1]);
                        }
                        if (file_exists($uploadTo.'larg_'.$old_album['Album']['path'][1])) {
                            unlink($uploadTo.'larg_'.$old_album['Album']['path'][1]);
                        }     
                    } else {
                       $this->Session->setFlash($result['error']);
                       $this->redirect(array('action' => 'edit',$id)); 
                    }
                }
              }
              $this->request->data['Album']['id'] = $id; 
              $this->Album->locale = $lang['Language']['code']; 
              $this->request->data['Album']['name']  = $this->request->data['Album']['name_'.$lang['Language']['code']];
              $this->request->data['Album']['discription']  = $this->request->data['Album']['discription_'.$lang['Language']['code']];
              if($this->Album->save($this->request->data)){
                $check_edit = true;
              }                    
            }
			if ($check_edit) {
				$this->Session->setFlash(__d('admin','The album has been saved'),'default',array('class' => 'message success'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__d('admin','The album could not be saved. Please, try again.'));
			}
		} else {
          foreach ($allLanguage as $lang  ){
            $translate_data = array();
            foreach($allLanguage as $lang) {
                $this->Album->locale = $lang['Language']['code'];
                $translate_data[$lang['Language']['code']] = $this->Album->find('first',array('conditions' => array('Album.id' => $id)));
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
        $this->Album->id = $id;
		if (!$this->Album->exists()) {
			throw new NotFoundException(__d('admin','Invalid Album'));
		}
        $currentAlbum = $this->Album->read(null,$id);
                
        $this->viewClass = 'Media';
        // Download app/outside_webroot_dir/example.zip
        $params = array(
            'id' => $currentAlbum['Album']['path'][1],
            'name' => $currentAlbum['Album']['name'],
            'download' => true,
            'extension' => end(explode('.',$currentAlbum['Album']['path'][1])),
            'path' => 'webroot'. DS .'img'.DS. 'albums' . DS .$currentAlbum['Album']['path'][0].DS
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
		$this->Album->id = $id;
		if (!$this->Album->exists()) {
			throw new NotFoundException(__d('admin','Invalid album'));
		}
		$this->request->onlyAllow('post', 'delete');
        $oldAlbum = $this->Album->read(null,$id);
		if ($this->Album->delete()) {
		    $uploadTo = WWW_ROOT.'img'.DS.'albums'.DS.$oldAlbum['Album']['path'][0].DS;
            unlink($uploadTo.$oldAlbum['Album']['path'][1]);
            if (0 == $oldAlbum['Album']['type']){
                if (file_exists($uploadTo.'small_'.$oldAlbum['Album']['path'][1])) {
                unlink($uploadTo.'small_'.$oldAlbum['Album']['path'][1]);
                }
                if (file_exists($uploadTo.'medium_'.$oldAlbum['Album']['path'][1])) {
                    unlink($uploadTo.'medium_'.$oldAlbum['Album']['path'][1]);
                }
                if (file_exists($uploadTo.'larg_'.$oldAlbum['Album']['path'][1])) {
                    unlink($uploadTo.'larg_'.$oldAlbum['Album']['path'][1]);
                }
            }
			$this->Session->setFlash(__d('admin','The album has been deleted.'),'default',array('class' => 'message success'));
		} else {
			$this->Session->setFlash(__d('admin','The album could not be deleted. Please, try again.'));
		}
		return $this->redirect($this->referer(array('action' => 'index')));
	}}
