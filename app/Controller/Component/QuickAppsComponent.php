<?php
/**
 * Hook Component
 *
 * PHP version 5
 *
 * @package  QuickApps.Controller.Component
 * @version  1.0
 * @author   Christopher Castro <chris@quickapps.es>
 * @link	 http://www.quickappscms.org
 */
class QuickAppsComponent extends Component {
/**
 * Controller reference.
 *
 * @var Controller
 */
	public $Controller;

/**
 * Called before the Controller::beforeFilter().
 *
 * @param object $controller Controller with components to initialize
 * @return void
 */
	public function initialize(Controller $Controller) {
        $this->Controller = $Controller;
        $this->getAllSettings();
        $this->setLangauge();
        $this->getRoles();
        $this->getParentsOfCategories();
        
        if (isset($this->Controller->request->params['prefix'])
           && $this->Controller->request->params['prefix'] == 'admin'){ 
               $this->auth_admin();
               $this->Controller->theme = 'SyriaServeAdmin';
               $this->Controller->layout = 'admin';
               $this->getAllLanguage();
               Configure::write('Config.language','ara');//Configure::read('GlobalSettings.default_admin_lang'));
               $this->getNewOrders();      
        } else {
           // call to all tasks in user interface:
           $this->setCounterofvisit();
           $this->getAllLanguageInUserInterface();
           $this->getAllPages();
           $this->getAllPages('who_us');
           $this->getLastAdvertise();
           //$this->getAllPagesInSideMenu();
           //$this->getParentsOfCategories();
           $this->getParentsOfParts();
           //$this->getPhotoAlbum();
           //$this->getLastNews();
           if(strtolower($this->Controller->request->params['action']) == 'home'){ 
               $this->getLastProducts(); 
               $this->getPhotoSlider();
               $this->getLastNews();
               //$this->getLastServices();
               
           }
           $currentTheme = Configure::read('GlobalSettings.core_default_theme');
           if(!empty($currentTheme)) {
                $this->Controller->theme = $currentTheme;
                $this->Controller->set('currentTheme',$currentTheme);
           }
        }		
	}

    public function auth_admin(){
        $failed = false;
        if ($this->Controller->Session->check('admin_session')) {
            $userSession = $this->Controller->Session->read('admin_session');
            if ($userSession['role'] != 'admin') {
                $failed = true;
            }   
        }else{
            $failed = true; 
        }
        if ($failed){
            $this->Controller->Session->setFlash(__('Access Denide'),'default',array('class' => 'message error'));
            $this->Controller->redirect("/".Configure::read('Config.language'));
        }
   }
   
   public function auth_user(){
        $failed = false;
        if (!$this->Controller->Session->check('user_session')) {
            $failed = true; 
        }
        if ($failed){
            $this->Controller->Session->setFlash(__('Access Denide'),'default',array('class' => 'message error'));
            $this->Controller->redirect("/".Configure::read('Config.language'));
        }
   }
   public function auth_customer(){
        $failed = false;
        if (!$this->Controller->Session->check('person_session')) {
            $failed = true; 
        }
        if ($failed){
            $this->Controller->Session->setFlash(__('Access Denide'),'default',array('class' => 'message error'));
            $this->Controller->redirect("/".Configure::read('Config.language')."/Users/logincustomer");
        }
   }
   public function setCounterofvisit(){
        //$newcounter = Configure::read('GlobalSettings.core_counter_of_visit') + 1;
        $this->Controller->Setting->id = 77;
        $oldcounter = $this->Controller->Setting->read(array('value_actual'), 77);
        $newcounter = $oldcounter['Setting']['value_actual'] + 1;
        //print_r($oldcounter);  
        $this->Controller->Setting->saveField('value_actual',$newcounter);
   }
   public function setLangauge(){
        if(isset($this->Controller->request->params['lang'])){
            Configure::write('Config.language',$this->Controller->request->params['lang']);
            $this->Controller->set('currentLanguage',$this->Controller->request->params['lang']);
        }elseif(isset($this->Controller->request->params['pass'][0]) && in_array($this->Controller->request->params['pass'][0],array('ara','eng'))){
            Configure::write('Config.language',$this->Controller->request->params['pass'][0]);
            $this->Controller->set('currentLanguage',$this->Controller->request->params['pass'][0]);
        }else{
            Configure::write('Config.language',$this->Controller->_getDefaultLanguage());
            $this->Controller->set('currentLanguage',$this->Controller->_getDefaultLanguage());
        }
   }
   
   public function getAllSettings(){
        $allSettings = $this->Controller->Setting->find('list',array('fields'=>array('key','value_actual')));
        Configure::write('GlobalSettings',$allSettings);
   }
   
   public function getAllPages($slug = null){
        $this->Controller->loadModel('Page');
        if(is_null($slug)){
            $allPages = $this->Controller->Page->find('all',array('fields'=>array('id','name','slug','description','Page.icon'),'order' => 'Page.order ASC'));
            $this->Controller->set('allPages',$allPages);
        } else {
            $allPages = $this->Controller->Page->find('all',array(
                'conditions' => array('Page.slug LIKE' => $slug.'%'),
                'fields'=>array('Page.id','Page.name','Page.slug','Page.description','Page.icon','Page.image','Page.url'),'order' => 'Page.order ASC'));
            $this->Controller->set('allPages_'.$slug,$allPages);
        }   
   }
   
   public function getAllPagesInMenu(){
        $this->Controller->loadModel('Page');
        $allPagesInMenu = $this->Controller->Page->find('all',array('conditions'=>array('in_menu'=>1),'order' => 'Page.order ASC'));
        $this->Controller->set('allPagesInMenu',$allPagesInMenu);
   }
   public function getNewOrders(){
        $this->Controller->loadModel('Order');
        $NewOrders = $this->Controller->Order->find('count',array('conditions'=>array('state'=>0)));
        $this->Controller->set('NewOrders',$NewOrders);
   }
   public function getAllPagesInSideMenu(){
        $this->Controller->loadModel('Page');
        $allPagesInSideMenu = $this->Controller->Page->find('all',array('conditions'=>array('in_side_menu'=>1),'order' => 'Page.order ASC'));
        $this->Controller->set('allPagesInSideMenu',$allPagesInSideMenu);
   }
   
   public function getLastProducts(){
        $this->Controller->loadModel('Product');
        $lastProducts = $this->Controller->Product->find('all',array(
            'conditions' => array('Product.active' => 1),// our projects and all children
            'fields' => array('Product.id','Product.name','Product.description','Product.g_price','Product.s_price','Product.code','Product.visibility','Product.created'),
            'order' => 'Product.hits DESC',
            'limit' => Configure::read('GlobalSettings.product_count_last'),
            'contain' => array(
                'Category' => array(
                    'fields' => array('Category.id','Category.name'),
                    'order' => 'Category.id ASC'
                ),
                'Attachment' => array(
                    'conditions' => array('Attachment.type' => 0,'is_main' => 1),
                    'fields' => array('Attachment.path'),
                    'limit' => 1
                )
            )
        ));
        $listCategories = $this->Controller->Category->find('list',array('recursive' => -1));
        $this->Controller->set(compact('lastProducts','listCategories'));
   }
   
   public function getLastServices(){
        $this->Controller->loadModel('Product');
        //get all childeren ids for our projects category:
        $this->Controller->Category->recursive = -1;
        $sub_categories = $this->Controller->Category->children(Configure::read('GlobalSettings.category_our_services_id'));
        $cat_ids = array();
        $cat_ids[] = Configure::read('GlobalSettings.category_our_services_id');
        foreach($sub_categories as $child){
            $cat_ids[] = $child['Category']['id'];
        }
        $lastServices = $this->Controller->Product->find('all',array(
            'conditions' => array('Product.active' => 1,'Product.category_id' => $cat_ids),// our projects and all children
            'fields' => array('Product.id','Product.name','Product.description','Product.g_price','Product.s_price','Product.created'),
            'order' => 'Product.ordering ASC',
            'limit' => 2,//Configure::read('GlobalSettings.product_count_last'),
            'contain' => array(
                'Category' => array(
                    'fields' => array('Category.id','Category.name'),
                    'order' => 'Category.id ASC'
                ),
                'Attachment' => array(
                    'conditions' => array('Attachment.type' => 0),
                    'fields' => array('Attachment.path'),
                    'limit' => 1
                )
            )
        ));
        //$listCategories = $this->Controller->Category->find('list',array('recursive' => -1));
        $this->Controller->set(compact('lastServices'));
   }
   
   public function getLastNews(){
        $this->Controller->loadModel('News');
        $lastNews = $this->Controller->News->find('all',array(
            'order' => 'News.id DESC',
            'limit' => Configure::read('GlobalSettings.product_count_last')
        ));
        $this->Controller->set(compact('lastNews'));
   }
   
   public function getLastAdvertise(){
        $this->Controller->loadModel('Advertise');
        $lastAdvertise = $this->Controller->Advertise->find('all',array(
            'order' => 'Advertise.id DESC',
            'limit' => Configure::read('GlobalSettings.product_count_last')
        ));
        $this->Controller->set(compact('lastAdvertise'));
   }
   
   public function getParentsOfCategories(){
        $this->Controller->loadModel('Category');
        $allParentsCategories = $this->Controller->Category->find('all',array(
            'conditions' => array('visible' => 1),
            'order' => 'Category.lft ASC',
            'recursive' => -1    
        ));
        $this->Controller->set('allParentsCategories',$allParentsCategories);
        $allParentsAtenaCategories = $this->Controller->Category->generateTreeList(
             array('Category.visible' => 1));
        $this->Controller->set('allParentsAtenaCategories',$allParentsAtenaCategories);
   } 
   
   public function getParentsOfParts(){
        $this->Controller->loadModel('Part');
        $allParentsParts = $this->Controller->Part->find('all',array(
            'conditions' => array('parent_id' => null ,'visible' => 1),
            'recursive' => -1    
        ));
        $this->Controller->set('allParentsParts',$allParentsParts);
        $allParentsAtenaParts = $this->Controller->Part->generateTreeList(
             array('Part.visible' => 1));
        $this->Controller->set('allParentsAtenaParts',$allParentsAtenaParts);
   }
   
   public function getAllLanguage(){
        $allLanguages = $this->Controller->_getAllLanguage();
        $this->Controller->set('allLanguages',$allLanguages);
   }
   
   public function getAllLanguageInUserInterface(){
        $allLanguages = $this->Controller->Language->find('all',array(
            'conditions' => array('in_user_interface' => 1),
            'order' => 'is_default DESC'));
        $this->Controller->set('allLanguages',$allLanguages);
   }
   
   public function getPhotoSlider(){
        $this->Controller->loadModel('Album');
        $photoSlider = $this->Controller->Album->find('all',array(
            'conditions' => array('type' => 0),
            'order' => 'Album.order ASC',
            'recursive' => -1
        ));
        $this->Controller->set('photoSlider',$photoSlider);
   }
   
   public function getPhotoAlbum(){
        $this->Controller->loadModel('Image');
        $photoAlbum = $this->Controller->Image->find('all',array(
            'conditions' => array('type' => 0),
            'recursive' => -1,
            'limit' => 8
        ));
        $this->Controller->set('photoAlbum',$photoAlbum);
   }
   
   public function getRoles() {
        $roles = array(
                   0 => __d('admin','Public'),
                   1 => __d('admin','Administrators'),
                   2 => __d('admin','Register Users')
                );
        Configure::write('GlobalSettings.roles',$roles);
        return $roles;
   }
   
   public function getAllZones(){
        $findAllZone = $this->Controller->Zone->find('all',array('conditions'=>array('active'=>'1')));
        foreach($findAllZone as $zone){
            if($zone['Zone']['type'] == 'serise'){
                $bannerserise = $this->Controller->Banner->find('all',array('conditions'=>array('zone_id'=>$zone['Zone']['id']),'recursive'=>'-1'));
                $bannerserise['type'] = $zone['Zone']['type'];
                $name = $zone['Zone']['name'];
                $this->Controller->set($name,$bannerserise);
        }elseif($zone['Zone']['type']=='rand'){
                    $bannerrand = $this->Controller->Banner->find('first',array('conditions'=>array('zone_id'=>$zone['Zone']['id']),'order'=>'rand()','recursive'=>'-1'));
                    $bannerrand['type'] = $zone['Zone']['type'];
                    $name = $zone['Zone']['name'];
                    $this->Controller->set($name,$bannerrand);
          
        }
        }    
    }
}