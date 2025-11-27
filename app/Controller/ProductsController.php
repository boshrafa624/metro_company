<?php
App::uses('AppController', 'Controller');
/**
 * Products Controller
 *
 * @property Product $Product
 * @property PaginatorComponent $Paginator
 */
class ProductsController extends AppController {
     //public $helpers = array('Cache');
//     public $cacheAction = array(
//            'view'     => '+999 days'
//    );
//
/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator','UcenterUpload');
/**
 * person_addcart method
 *
 * @return void
 */
    public function addcart($productId = null){// Step 4
        if (!$this->Product->exists($productId)) {
			throw new NotFoundException(__('رابط خاطئ'));
		}
        $currentProduct = $this->Product->find('first',array(
            'conditions' => array('Product.id' => $productId),
            'fields' => array('Product.id','Product.name','Product.s_price'),
            'recursive' => -1
        ));
        $currentAttachment = $this->Product->Attachment->find('first',array(
            'conditions' => array('Attachment.product_id' => $productId,'Attachment.is_main' => 1),
            'recursive' => -1
        ));
        $currentProduct['image'] = $currentAttachment;
        $total_price = 0;
        if(!$this->Session->check('person_cart')){
            $total_price = $currentProduct['Product']['s_price'];
            $currentProduct['Product']['count'] = 1;
            $cart = array();
            $cart[] = $currentProduct;
            $this->Session->write('person_cart',$cart);     
        } else {
            $total_price = $currentProduct['Product']['s_price'] + $this->Session->read('person_total_price');
            $cart = $this->Session->read('person_cart');
            $is_repeater = false;
            $i = 0;
            foreach($cart as $p){
                if($productId == $p['Product']['id']){
                    $is_repeater = true;
                    $temp_cart = $this->Session->read('person_cart');
                    $temp_cart[$i]['Product']['count'] = $temp_cart[$i]['Product']['count'] + 1;
                    $this->Session->write('person_cart',$temp_cart);
                    break;
                }
                $i++;
            }
            if(!$is_repeater){
                $currentProduct['Product']['count'] = 1;
                $cart[] = $currentProduct;
                $this->Session->write('person_cart',$cart);
            }
        }
        $this->Session->write('person_total_price',$total_price);
        $this->redirect($this->referer('/'.Configure::read('Config.language')));
    }
/**
 * removecart method
 *
 * @return void
 */
    public function removecart($productId = null,$r = null){
        if(!$this->Session->check('person_cart')){
            $this->Session->setFlash(__('Cart is Empty'),'default',array('class' => 'alert error'));
	        $this->redirect($this->referer('/'.Configure::read('Config.language')));
        }
        $cart = $this->Session->read('person_cart');
        if(empty($cart)){
            $this->Session->setFlash(__('Cart is Empty'),'default',array('class' => 'alert error'));
	        $this->redirect($this->referer('/'.Configure::read('Config.language')));
        }
        if (!$this->Product->exists($productId)) {
			throw new NotFoundException(__('رابط خاطئ'));
		}
        $currentProduct = $this->Product->find('first',array(
            'conditions' => array('Product.id' => $productId),
            'fields' => array('Product.id','Product.name','Product.s_price'),
            'recursive' => -1
        ));
        $i = 0;
        foreach($cart as $k => $p){
            if($productId == $p['Product']['id']){
                $temp_cart = $this->Session->read('person_cart');
                $total_price = $this->Session->read('person_total_price') - $temp_cart[$k]['Product']['count'] * $currentProduct['Product']['s_price'];
                unset($temp_cart[$k]);  
                $this->Session->write('person_cart',$temp_cart); 
                $this->Session->write('person_total_price',$total_price);          
                break;
            } 
        }
       $this->redirect($this->referer('/'.Configure::read('Config.language')));
    } 
/**
 * totalcart method
 *
 * @return void
 */
    public function totalcart(){ //Step 6 
        if(!$this->Session->check('person_cart')){
            $this->Session->setFlash(__('Cart is Empty'),'default',array('class' => 'alert error'));
	        $this->redirect($this->referer('/'.Configure::read('Config.language')));
        }
        $cart = $this->Session->read('person_cart');
        if(empty($cart)){
            $this->Session->setFlash(__('Cart is Empty'),'default',array('class' => 'alert error'));
	        $this->redirect($this->referer('/'.Configure::read('Config.language')));
        }
        $this->set('title_for_layout',__('Cart'));
    }
/**
 * confirmcart method
 *
 * @return void
 */
    public function confirmcart(){ 
        if(!$this->Session->check('person_cart')){
            $this->Session->setFlash(__('Cart is Empty'),'default',array('class' => 'alert error'));
	        $this->redirect($this->referer('/'.Configure::read('Config.language')));
        }
        $cart = $this->Session->read('person_cart');
        if(empty($cart)){
            $this->Session->setFlash(__('Cart is Empty'),'default',array('class' => 'alert error'));
	        $this->redirect($this->referer('/'.Configure::read('Config.language')));
        }
        if ($this->request->is('post')) {
            $tempDetail = $this->request->data['Detail'];
            $total_price = 0;
            foreach($tempDetail as $key=>$node){
                $tempProduct = $this->Product->read(array('Product.id','Product.s_price'),$node['product_id']);
                $total_price += $tempProduct['Product']['s_price'] * $node['quantity'];
                $this->request->data['Detail'][$key]['single_price'] = $tempProduct['Product']['s_price'];
                $this->request->data['Detail'][$key]['total_price'] = $tempProduct['Product']['s_price'] * $node['quantity'];
            }
            //create odrder:
            $this->request->data['Order']['id'] = null;
            $this->request->data['Order']['user_id'] = $this->Session->read('person_session.id');
            $this->request->data['Order']['total_price'] = $total_price;
            $this->loadModel('Order');
            if ($this->Order->saveAll($this->request->data,array('atomic' => false))) {
                if($this->Session->check('person_cart')){
                    $this->Session->delete('person_cart');
                }
                if($this->Session->check('person_total_price')){
                    $this->Session->delete('person_total_price');
                }
                $this->flash(__('Your Order Sended successfuly'),'/'.Configure::read('Config.language').'/Products/orderlist');
                return;
            }else{
               $this->Session->setFlash(__('Error in save your order,please try again'),'default',array('class' => 'alert error'));
               $this->redirect(array('action' => 'totalcart','lang' => Configure::read('Config.language'))); 
            }
        } 
        $this->set('title_for_layout',__('Confirm Cart'));
        $this->redirect('/'.Configure::read('Config.language'));
    } 
 /**
 * person_addsuccess method
 *
 * @return void
 */
    public function cpaneluser(){
        $this->set('title_for_layout',__('Cpanel'));
    } 
/**
 * view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
    public function view($id = null) {
        $this->Product->id = $id;
        if (!$this->Product->exists()) {
			throw new NotFoundException(__('Invalid product'));
		}
        $options = array(
            'conditions' => array('Product.id' => $id,'Product.active' => 1),
            'contain' => false 
        );
        $product = $this->Product->find('first', $options);
		$category = $this->Product->Category->find('first',array(
            'conditions' => array('Category.id' => $product['Product']['category_id']),
            'fields' => array('Category.id','Category.name','Category.parent_id','Category.related_page_id'),
            'recursive' => -1
        ));
        if(!empty($category['Category']['related_page_id'])) {
             $this->loadModel('Page');
             $this->set('relatedPage',$this->Page->find('first',array('conditions'=>array('Page.id' => $category['Category']['related_page_id'])))); 
        }
        if(!empty($category['Category']['parent_id'])) {
            $path = $this->Product->Category->getPath($category['Category']['parent_id'],array('Category.id','Category.name'));
            $this->set('path',$path);
        }
        $photo_attachments = $this->Product->Attachment->find('all',array('conditions' => array('Attachment.product_id' => $id,'Attachment.type' => 0),'order' => 'Attachment.type ASC','recursive' => -1));
        //inc hits:
        $this->Product->id = $id;
        $this->Product->saveField('hits',$product['Product']['hits'] + 1);
        $this->set(compact('product','category','photo_attachments'));
        $this->set('title_for_layout',$product['Product']['name']);  
    }  
/**
 * search method
 *
 * @return void
 */
	public function search($categoryId = 'all',$searchName =null) {
	    if ($this->request->is('post')) {
	       $searchName = trim($this->request->data['Product']['search_name']);
           if (!empty($searchName)){
               return $this->redirect(array('action' => 'search',$categoryId,$searchName,'lang' => Configure::read('Config.language')));  
           } else {
               return $this->redirect(array('action' => 'search',$categoryId,'lang' => Configure::read('Config.language'))); 
           }
        }
        if (is_numeric($categoryId)) {
            if (!$this->Product->Category->exists($categoryId)) {
    			throw new NotFoundException(__('Category not found'));
    		}
            $curr_category = $this->Product->Category->find('first',array('conditions' => array('Category.id' => $categoryId),'fields' => array('id','name'),'recursive' => -1));
            $this->set(compact('curr_category'));
        }
        $fields = array('Product.id','Product.name','Product.active','Product.s_price','Product.g_price','Product.ordering','Product.visibility','Product.category_id');
        //$searchName = utf8_encode($searchName);
        if (!empty($searchName)) {
            if (is_numeric($categoryId)) {
                $conditions = array('Product.active' => 1,'Product.category_id' => $categoryId,
                "OR" => array(/**
 * 'I18n__name.content LIKE' => '%'.trim($searchName).'%',
 */'Product.code LIKE' => '%'.trim($searchName).'%'));
                $title = __d('admin','search in Products in category: ').$curr_category['Category']['name'].__d('admin',' about ').$searchName;
            } else {
                $conditions = array('Product.active' => 1,
                "OR" => array(/**
 * 'I18n__name.content LIKE' => '%'.trim($searchName).'%',
 */'Product.code LIKE' => '%'.trim($searchName).'%'));
                //$this->paginate = array('conditions' => $conditions,'fields' => $fields,'order' => 'Product.ordering ASC');
                $title = __d('admin','search in Products about: ').$searchName;
            } 
            $this->paginate = array(
                'Product' => array(                
                    'conditions' => $conditions,
                    'fields' => $fields,
                    'order' => 'Product.ordering ASC',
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
        } else {
            if (is_numeric($categoryId)) {
                $conditions = array('Product.active' => 1,'Product.category_id' => $categoryId);
                //$this->paginate = array('conditions' => $conditions,'fields' => $fields,'order' => 'Product.ordering ASC');
                $this->paginate = array(
                'Product' => array(                
                    'conditions' => $conditions,
                    'fields' => $fields,
                    'order' => 'Product.ordering ASC',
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
                $title = __d('admin','List Products for category:').$curr_category['Category']['name'];
            } else {
                $this->paginate = array('fields' => $fields,'order' => 'Product.ordering ASC');
                $title = __d('admin','List All Products');
            }  
        }
		$this->Product->recursive = 0;
		$this->set('products', $this->Paginator->paginate('Product'));
        //$roles = $this->QuickApps->getRoles();
        //$this->set('roles',$roles);
        $this->set('title_for_layout',$title);
	}
    public function allproducts(){
        $fields = array('Product.id','Product.name','Product.active','Product.s_price','Product.g_price','Product.ordering','Product.visibility','Product.category_id');
        $conditions = array('Product.active' => 1);
        $products = $this->Product->find('all',array(                
            'conditions' => $conditions,
            'fields' => $fields,
            'order' => 'Product.ordering ASC',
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
            ));
       $this->set('products', $products); 
       $this->set('title_for_layout',__('All Products'));
    }
/**
 * admin_index method
 *
 * @return void
 */
	public function admin_index($categoryId = 'all',$searchName =null) {
	    if ($this->request->is('post')) {
	       $searchName = trim($this->request->data['Product']['search_name']);
           if (!empty($searchName)){
               return $this->redirect(array('action' => 'index',$categoryId,$searchName));  
           } else {
               return $this->redirect(array('action' => 'index',$categoryId)); 
           }
        }
        if (is_numeric($categoryId)) {
            if (!$this->Product->Category->exists($categoryId)) {
    			throw new NotFoundException(__('Category not found'));
    		}
            $curr_category = $this->Product->Category->find('first',array('conditions' => array('Category.id' => $categoryId),'fields' => array('id','name'),'recursive' => -1));
            $this->set(compact('curr_category'));
        }
        $fields = array('Product.id','Product.name','Product.active','Product.ordering','Product.visibility','Product.hits','Product.category_id');
        if (!empty($searchName)) {
            if (is_numeric($categoryId)) {
                $conditions = array('Product.category_id' => $categoryId,'Product.code LIKE' => '%'.trim($searchName).'%');
                $this->paginate = array('conditions' => $conditions,'fields' => $fields,'order' => 'Product.ordering ASC');
                $title = __d('admin','search in Products in category: ').$curr_category['Category']['name'].__d('admin',' about ').$searchName;
            } else {
                $conditions = array('Product.code LIKE' => '%'.trim($searchName).'%');
                $this->paginate = array('conditions' => $conditions,'fields' => $fields,'order' => 'Product.ordering ASC');
                $title = __d('admin','search in Products about: ').$searchName;
            }
        } else {
            if (is_numeric($categoryId)) {
                $conditions = array('Product.category_id' => $categoryId);
                $this->paginate = array('conditions' => $conditions,'fields' => $fields,'order' => 'Product.ordering ASC');
                $title = __d('admin','List Products for category:').$curr_category['Category']['name'];
            } else {
                $this->paginate = array('fields' => $fields,'order' => 'Product.ordering ASC');
                $title = __d('admin','List All Products');
            }  
        }
		$this->Product->recursive = 0;
		$this->set('products', $this->Paginator->paginate('Product'));
        $roles = $this->QuickApps->getRoles();
        $this->set('roles',$roles);
        $this->set('title_for_layout',$title);
	}
/**
 * admin_index method
 *
 * @return void
 */
	public function admin_orderlist() {
	    $this->loadModel('Order');
        $this->paginate = array('order' => 'Order.id DESC');
        $title = __d('admin','List Orders');
		$this->Order->recursive = 1;
		$this->set('orders', $this->Paginator->paginate('Order'));
        $this->set('title_for_layout',$title);
	}
/**
 * admin_index method
 *
 * @return void
 */
	public function orderlist() {
	    $this->QuickApps->auth_customer();
	    $this->loadModel('Order');
        $this->paginate = array(
            'conditions' => array('Order.user_id' => $this->Session->read('person_session.id')),
            'order' => 'Order.id DESC');
        $title = __d('admin','List Orders');
		$this->Order->recursive = 1;
		$this->set('orders', $this->Paginator->paginate('Order'));
        $this->set('title_for_layout',$title);
	}
    public function listdetail($id = null) {
        $this->QuickApps->auth_customer();
	    $this->loadModel('Order');
	    if (!$this->Order->exists($id)) {
			throw new NotFoundException(__('رابط خاطئ'));
		}
        $title = __d('admin','تفاصيل طلبية');
		$this->set('order', $this->Order->find('first',array('conditions' => array('Order.id' => $id,'Order.user_id' => $this->Session->read('person_session.id')),'recursive' => 0)));
        $this->set('details', $this->Order->Detail->find('all',array('conditions' => array('Detail.order_id' => $id),'recursive' => 2)));
        $this->set('title_for_layout',$title);
	}
/**
 * admin_index method
 *
 * @return void
 */
	public function admin_listdetail($id = null) {
	    $this->loadModel('Order');
	    if (!$this->Order->exists($id)) {
			throw new NotFoundException(__('رابط خاطئ'));
		}
        $title = __d('admin','تفاصيل طلبية');
		$this->set('order', $this->Order->find('first',array('conditions' => array('Order.id' => $id),'recursive' => 0)));
        $this->set('details', $this->Order->Detail->find('all',array('conditions' => array('Detail.order_id' => $id),'recursive' => 2)));
        $this->set('title_for_layout',$title);
	}
    
/**
 * admin_view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_view($id = null) {
		if (!$this->Product->exists($id)) {
			throw new NotFoundException(__('Invalid product'));
		}
		$options = array('conditions' => array('Product.' . $this->Product->primaryKey => $id));
		$this->set('product', $this->Product->find('first', $options));
        $attachments = $this->Product->Attachment->find('all',array('conditions' => array('Attachment.product_id' => $id),'recursive' => -1));
        $this->set(compact('attachments'));
	}
/**
 * admin_add method
 *
 * @return void
 */
	public function admin_add($categoryId = null) {
		if ($this->request->is('post')) {
            $checkAdd = false; $addAttachment = true;$listLastAttachmentsId = array();
		    $allLanguage = $this->_getAllLanguage();
            foreach($allLanguage as $lang) {
                if (empty($this->request->data['Product']['name_'.$lang['Language']['code']])) {
                    continue;   
                }
                if (!$checkAdd) {//add one time
                //**************************************************
                    $uploadTo = WWW_ROOT.'img'.DS.'attachments'; 
        		    $newFolderName = intval(($this->Product->Attachment->getLastInsertID() + 1) / (Configure::read('GlobalSettings.core_max_post_in_folder')));
                    if (!file_exists($uploadTo.DS.$newFolderName)) {
                        mkdir($uploadTo.DS.$newFolderName,0777);
                    }
                    //upload image:
                    $tempAttach = $this->request->data['Attachment'];
                    unset($this->request->data['Attachment']);
                    $j = 0;
                    for($i = 0;$i <= 9;$i++){
                        $fileReseved = $tempAttach[$i]['path'];
                        //unset($this->request->data['Attachment'][$i]['path']);
                        if ($fileReseved['error'] == 0 && $fileReseved['size'] > 0 ) {  
                            $typeAllowed = Configure::read('GlobalSettings.core_allow_images_ext');
                            $maxFileSize = Configure::read('GlobalSettings.core_max_image_size');
                            $result = $this->UcenterUpload->uploadImage($fileReseved,$uploadTo.DS.$newFolderName.DS,$typeAllowed,$maxFileSize);
                            if (empty($result['error'])) { 
                               $temp_name_img = array();
                               $temp_name_img[] = $newFolderName;
                               $temp_name_img[] = $result['imageName']; 
                               $this->request->data['Attachment'][$j]['path'] = $temp_name_img;
                               $this->request->data['Attachment'][$j]['type'] = 0;//type = image
                               $this->request->data['Attachment'][$j]['name'] = $result['imageName'];
                               if($j == 0){
                                 $this->request->data['Attachment'][$j]['is_main'] = 1;
                               }
                               //resize operations:
                               if(Configure::read('GlobalSettings.attachment_allow_resize_img')){
                                    $w_h = explode('*',Configure::read('GlobalSettings.attachment_resize_small')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'small_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                    $w_h = explode('*',Configure::read('GlobalSettings.attachment_resize_medium')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'medium_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h));
                                    $w_h = explode('*',Configure::read('GlobalSettings.attachment_resize_larg')) ;
                                    $this->UcenterUpload->resizeImage($result['imageName'],'larg_'.$result['imageName'],$uploadTo.DS.$newFolderName.DS,current($w_h),end($w_h)); 
                               } 
                               $j++;   
                            } else {
                               $this->Session->setFlash($result['error'],'default',array('class' => 'message error'));
                               return $this->redirect(array('action' => 'add',$categoryId));
                            }
                        }
                    }                    
                    if(!isset($this->request->data['Attachment'])){
                        $addAttachment = false;
                    } 
                    $this->Product->locale = $lang['Language']['code'];
                    $this->request->data['Product']['name']  = $this->request->data['Product']['name_'.$lang['Language']['code']];
                    $this->request->data['Product']['description']  = $this->request->data['Product']['description_'.$lang['Language']['code']];
                    $this->Product->create(); 
                    if ($addAttachment){
                        if ($this->Product->saveAll($this->request->data,array('atomic' => false))) {
                            $checkAdd = true;
                            $lastId = $this->Product->getLastInsertID();
                            $lastAttachmentId = $this->Product->Attachment->getLastInsertID();
                            $sizeAttachment = count($this->request->data['Attachment']);
                            for($k = $sizeAttachment;$k > 0;$k--){
                                $listLastAttachmentsId[$k-1] = $lastAttachmentId;
                                $lastAttachmentId--;
                            }    
                        }
                    } else {
                        if ($this->Product->save($this->request->data)) {
                            $checkAdd = true;
                            $lastId = $this->Product->getLastInsertID();
                        }
                    }
                } else { //update for translation
                    $this->request->data['Product']['id'] = $lastId;
                    $this->request->data['Product']['ordering'] = $lastId;
                    if($addAttachment){
                        foreach($listLastAttachmentsId as $key=>$value){
                            $this->request->data['Attachment'][$key]['id'] = $value;
                        } 
                    }
                    $this->Product->locale = $lang['Language']['code'];
                    $this->Product->Attachment->locale = $lang['Language']['code'];
                    $this->request->data['Product']['name']  = $this->request->data['Product']['name_'.$lang['Language']['code']];
                    $this->request->data['Product']['description']  = $this->request->data['Product']['description_'.$lang['Language']['code']];
                    if ($addAttachment){
                        if (!$this->Product->saveAll($this->request->data,array('atomic' => false))) {
                          $this->Session->setFlash(__d('admin','Error in save your product'),'default',array('class' => 'message error'));
                          $this->redirect(array('action' => 'add',$categoryId));   
                        }
                    } else {
                        if (!$this->Product->save($this->request->data)) {
                          $this->Session->setFlash(__d('admin','Error in save your product'));
                          $this->redirect(array('action' => 'add',$categoryId));   
                        }
                    }
                }
            }
			if ($checkAdd) {
				$this->Session->setFlash(__d('admin','تمت إضافة النشاط بنجاح يمكنك هنا إضافة مرفقات متعدده له بكل سهولة'),'default',array('class' => 'message success'));
				return $this->redirect(array('controller' => 'Products','action' => 'index',$categoryId));
			} else {
				$this->Session->setFlash(__d('admin','The product could not be saved. Please, try again.'),'default',array('class' => 'message error'));
			}
		}
        $roles = $this->QuickApps->getRoles();
		$categories = $this->Product->Category->generateTreeList();
		$this->set(compact('categories','categoryId','roles'));
	}
/**
 * admin_edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_edit($id = null) {
		if (!$this->Product->exists($id)) {
			throw new NotFoundException(__('Invalid product'));
		}
        $allLanguage = $this->_getAllLanguage();
		if ($this->request->is(array('post', 'put'))) {
            $check_edit = false;
            foreach($allLanguage as $lang){
                if(empty($this->request->data['Product']['name_'.$lang['Language']['code']])) {
                    $this->request->data['Product']['name_'.$lang['Language']['code']] = '_UnTranslation'; 
                }
                $this->request->data['Product']['id'] = $id;
                $this->Product->locale = $lang['Language']['code'];
                $this->request->data['Product']['name']  = $this->request->data['Product']['name_'.$lang['Language']['code']];
                $this->request->data['Product']['description']  = $this->request->data['Product']['description_'.$lang['Language']['code']];
                if($this->Product->save($this->request->data)){
                    $check_edit = true;
                } 
            }           
			if ($check_edit) {
				$this->Session->setFlash(__d('admin','The product has been saved.'),'default',array('class' => 'message success'));
				return $this->redirect(array('action' => 'index',$this->request->data['Product']['category_id']));
			} else {
				$this->Session->setFlash(__d('admin','The product could not be saved. Please, try again.'),'default',array('class' => 'message error'));
			}
		} else {
            foreach ($allLanguage as $lang) {
                $translate_data = array();
                foreach($allLanguage as $lang) {
                    $this->Product->locale = $lang['Language']['code'];
                    $translate_data[$lang['Language']['code']] = $this->Product->find('first',array('conditions' => array('Product.id' => $id)));
                }
                $this->set(compact('translate_data'));    
            }
		}
		$categories = $this->Product->Category->generateTreeList();
        $roles = $this->QuickApps->getRoles();
		$this->set(compact('categories','roles'));
	}
/**
 * admin_toggle active  method
 * @throws MethodNotAllowedException
 * @throws NotFoundException
 * @param  $id
 * @return void
 */
 function admin_toggle_active($id){
    	$this->Product->id = $id;
		if (!$this->Product->exists()) {
			throw new NotFoundException(__d('admin','Invalid product'));
		}
        $this->Product->recursive = 0;
        $active = $this->Product->read(array('active'));
        if($active['Product']['active']){
            $this->Product->saveField('active',0);
        }else{
            $this->Product->saveField('active',1);
        }
    	$this->Session->setFlash(__d('admin','Product saved'),'default',array('class' => 'message success'));
		$this->redirect($this->referer(array('action' => 'index')));
 }
 function admin_firstorder($id){
    	$this->Product->id = $id;
		if (!$this->Product->exists()) {
			throw new NotFoundException(__d('admin','Invalid product'));
		}
        $this->Product->recursive = -1;
        $currentRow = $this->Product->read(array('id','ordering','category_id'));
        $searchRow = $this->Product->find('first',array(
            'conditions' => array('Product.category_id' => $currentRow['Product']['category_id']),
            'fields' => array('Product.id','Product.ordering'),
            'order' => 'Product.ordering ASC',
            'recursive' => -1
        ));
        if(!empty($searchRow) and $searchRow['Product']['id'] != $id){
            //current Row
            $this->Product->id = $id;
            $this->Product->saveField('ordering',$searchRow['Product']['ordering'] - 1);
            $this->Session->setFlash(__d('admin','تم ترتيب السجل بنجاح'),'default',array('class' => 'message success'));
        }else{
            $this->Session->setFlash('لا يمكن نقل السجل للاول','default',array('class' => 'message error'));
        }	
		return $this->redirect($this->referer(array('action' => 'index')));
 }
 function admin_lastorder($id){
    	$this->Product->id = $id;
		if (!$this->Product->exists()) {
			throw new NotFoundException(__d('admin','Invalid product'));
		}
        $this->Product->recursive = -1;
        $currentRow = $this->Product->read(array('id','ordering','category_id'));
        $searchRow = $this->Product->find('first',array(
            'conditions' => array('Product.category_id' => $currentRow['Product']['category_id']),
            'fields' => array('Product.id','Product.ordering'),
            'order' => 'Product.ordering DESC',
            'recursive' => -1
        ));
        if(!empty($searchRow) and $searchRow['Product']['id'] != $id){
            //current Row
            $this->Product->id = $id;
            $this->Product->saveField('ordering',$searchRow['Product']['ordering'] + 1);
            $this->Session->setFlash(__d('admin','تم ترتيب السجل بنجاح'),'default',array('class' => 'message success'));
        }else{
            $this->Session->setFlash('لا يمكن نقل السجل للأخير','default',array('class' => 'message error'));
        }	
		return $this->redirect($this->referer(array('action' => 'index')));
 }
 function admin_orderup($id){
    	$this->Product->id = $id;
		if (!$this->Product->exists()) {
			throw new NotFoundException(__d('admin','Invalid product'));
		}
        $this->Product->recursive = -1;
        $currentRow = $this->Product->read(array('id','ordering','category_id'));
        $searchRow = $this->Product->find('first',array(
            'conditions' => array('Product.ordering < ' => $currentRow['Product']['ordering'],'Product.category_id' => $currentRow['Product']['category_id']),
            'fields' => array('Product.id','Product.ordering'),
            'order' => 'Product.ordering DESC',
            'recursive' => -1
        ));
        if(!empty($searchRow)){
            //current Row
            $this->Product->id = $id;
            $this->Product->saveField('ordering',$searchRow['Product']['ordering']);
            //search row:
            $this->Product->id = $searchRow['Product']['id'];
            $this->Product->saveField('ordering',$currentRow['Product']['ordering']);
            $this->Session->setFlash(__d('admin','تم ترتيب السجل بنجاح'),'default',array('class' => 'message success'));
        }else{
            $this->Session->setFlash('لا يمكن نقل السجل للأعلى','default',array('class' => 'message error'));
        }	
		return $this->redirect($this->referer(array('action' => 'index')));
 }
 function admin_orderdown($id){
    	$this->Product->id = $id;
		if (!$this->Product->exists()) {
			throw new NotFoundException(__d('admin','Invalid product'));
		}
        $this->Product->recursive = -1;
        $currentRow = $this->Product->read(array('id','ordering','category_id'));
        $searchRow = $this->Product->find('first',array(
            'conditions' => array('Product.ordering > ' => $currentRow['Product']['ordering'],'Product.category_id' => $currentRow['Product']['category_id']),
            'fields' => array('Product.id','Product.ordering'),
            'order' => 'Product.ordering ASC',
            'recursive' => -1
        ));
        if(!empty($searchRow)){
            //current Row
            $this->Product->id = $id;
            $this->Product->saveField('ordering',$searchRow['Product']['ordering']);
            //search row:
            $this->Product->id = $searchRow['Product']['id'];
            $this->Product->saveField('ordering',$currentRow['Product']['ordering']);
            $this->Session->setFlash(__d('admin','تم ترتيب السجل بنجاح'),'default',array('class' => 'message success'));
        }else{
            $this->Session->setFlash('لا يمكن نقل السجل للاسفل','default',array('class' => 'message error'));
        }	
		return $this->redirect($this->referer(array('action' => 'index')));
 }
 function admin_endorder($id){
        $this->loadModel('Order');
    	$this->Order->id = $id;
		if (!$this->Order->exists()) {
			throw new NotFoundException(__d('admin','رابط خاطئ'));
		}
        $this->Order->recursive = -1;
        $active = $this->Order->read(array('state'));
        if($active['Order']['state']){
            $this->Order->saveField('state',0);
        }else{
            $this->Order->saveField('state',1);
        }
    	$this->Session->setFlash(__d('admin','تم حفظ حالة الطلبية الجديدة'),'default',array('class' => 'message success'));
		$this->redirect(array('action' => 'orderlist'));
 }
/**
 * admin_delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_deleteorder($id = null) {
	    $this->loadModel('Order');
		$this->Order->id = $id;
		if (!$this->Order->exists()) {
			throw new NotFoundException(__('رابط خاطئ'));
		}
		$this->request->onlyAllow('post', 'delete');
		if ($this->Order->delete()) {
			$this->Session->setFlash(__d('admin','تم الحذف بنجاح'),'default',array('class' => 'message success'));
		} else {
			$this->Session->setFlash(__d('admin','لم يتم الحذف الرجاء المحاولة ثانية'),'default',array('class' => 'message error'));
		}
		$this->redirect(array('action' => 'orderlist'));
	}
/**
 * admin_delete method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_delete($id = null) {
		$this->Product->id = $id;
		if (!$this->Product->exists()) {
			throw new NotFoundException(__('Invalid product'));
		}
		$this->request->onlyAllow('post', 'delete');
        $allAttachments = $this->Product->Attachment->find('all',array('conditions' => array('Attachment.product_id' => $id),'recursive' => -1));
		if ($this->Product->delete()) {
            foreach ($allAttachments as $attach) {
		        $uploadTo = WWW_ROOT.'img'.DS.'attachments'.DS.$attach['Attachment']['path'][0].DS;
                unlink($uploadTo.$attach['Attachment']['path'][1]);
                if (0 == $attach['Attachment']['type']){
                    if (file_exists($uploadTo.'small_'.$attach['Attachment']['path'][1])) {
                    unlink($uploadTo.'small_'.$attach['Attachment']['path'][1]);
                    }
                    if (file_exists($uploadTo.'medium_'.$attach['Attachment']['path'][1])) {
                        unlink($uploadTo.'medium_'.$attach['Attachment']['path'][1]);
                    }
                    if (file_exists($uploadTo.'larg_'.$attach['Attachment']['path'][1])) {
                        unlink($uploadTo.'larg_'.$attach['Attachment']['path'][1]);
                    }
                }
		    } 
			$this->Session->setFlash(__d('admin','The product has been deleted.'),'default',array('class' => 'message success'));
		} else {
			$this->Session->setFlash(__d('admin','The product could not be deleted. Please, try again.'),'default',array('class' => 'message error'));
		}
		return $this->redirect(array('action' => 'index'));
	}
}