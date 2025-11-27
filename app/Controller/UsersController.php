<?php
App::uses('AppController', 'Controller');
/**
 * Users Controller
 *
 * @property User $User
 */
class UsersController extends AppController {

/**
 * Components
 *
 * @var array
 */
	public $components = array('Paginator');
/**
 * logincustomer method admin
 *
 * @return void
 */
	public function logincustomer() {
        //Configure::write('Config.language','ara'); 
	    if($this->Session->check('person_session')){
	       $this->Session->setFlash(__('You are already logged in'),'default',array('class' => 'alert success'));
           $this->redirect('/'.Configure::read('Config.language'));
	    }
		if ($this->request->is('post')) {
              App::uses('Sanitize', 'Utility');
		      $userName = $this->request->data['User']['username'];
              $userName = Sanitize::clean($userName); 
              $passWord = md5($this->request->data['User']['password'].Configure::read('Security.salt'));
              $user=$this->User->find('first',array(
                    'conditions'=>array('username'=>$userName,'password'=>$passWord,'role' => 'user','active' => 1),
                    'recursive' => -1
                ));
              if(!empty($user)){
                    $this->Session->write('person_session',$user['User']);
                    $this->Session->setFlash(__('Welcom ').$user['User']['username'],'default',array('class' => 'alert success'));
                    $this->redirect('/'.Configure::read('Config.language'));
              }else{
                $this->Session->setFlash(__('Error in username or password'));
              }
        }
	}
/**
 * login method admin
 *
 * @return void
 */
	public function login() {
      //echo md5("123456".Configure::read('Security.salt'));
	    $this->theme = 'AdminCpanel'; 
        $this->layout = 'login';
        //Configure::write('Config.language','ara'); 
	    if($this->Session->check('admin_session')){
	       $this->Session->setFlash(__('You are already logged in'),'default',array('class' => 'message success'));
           $this->redirect($this->referer('/admin/Dashboard/index'));
	    }
		if ($this->request->is('post')) {
              App::uses('Sanitize', 'Utility');
		      $userName = $this->request->data['User']['username'];
              $userName = Sanitize::clean($userName); 
              $passWord = md5($this->request->data['User']['password'].Configure::read('Security.salt'));
              $user=$this->User->find('first',array(
                    'conditions'=>array('username'=>$userName,'password'=>$passWord),
                    'recursive' => -1
                ));
              if(!empty($user)){
                if($user['User']['role'] == 'admin'){
                    $this->Session->write('admin_session',$user['User']);
                    $this->Session->setFlash(__d('admin','Welcom in your Dashboard'),'default',array('class' => 'message success'));
                    $this->redirect(array('controller' => 'Dashboard', 'action' => 'index','admin' => true));
                }else{
                    $this->Session->setFlash(__('Error in username or password'));
                }
              }else{
                $this->Session->setFlash(__('Error in username or password'));
              }
        }
	}
    
/**
 * admin_index method
 *
 * @return void
 */
	public function admin_index() {
		$this->User->recursive = 0;
		$this->set('users', $this->Paginator->paginate());
	}

/**
 * admin_view method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_view($id = null) {
		$this->User->id = $id;
		if (!$this->User->exists()) {
			throw new NotFoundException(__d('admin','Invalid user'));
		}
		$this->set('user', $this->User->read(null, $id));
	}

/**
 * admin_add method
 *
 * @return void
 */
	public function admin_add() {
		if ($this->request->is('post')) {
            $password = $this->request->data['User']['password'];
            if($password != $this->request->data['User']['confirm_password']) {
                $this->Session->setFlash(__d('admin','Please Confirm your password.'));
				$this->redirect(array('action' => 'add'));
            }
		    $this->request->data['User']['password'] = md5($password.Configure::read('Security.salt')); 
			$this->User->create();
			if ($this->User->save($this->request->data)) {
                // Send email to user:
                $to  = $this->request->data['User']['email'];
                $subject = Configure::read('GlobalSettings.webmaster_subject');
                $message = "
                <html>
                <head>
                  <title>".Configure::read('GlobalSettings.webmaster_subject')."</title>
                </head>
                <body>
                  <p>You are registerd in our site</p>
                  <table>
                    <tr>
                      <td>your name is: </td><td>".$this->request->data['User']['username']."</td>
                    </tr>
                    <tr>
                      <td>your password is: </td><td>".$password."</td>
                    </tr>
                  </table>
                  <p>you can login to our site ".Configure::read('GlobalSettings.site_name')." with this information<br/>
                  thank you
                  </p>
                </body>
                </html>
                ";
                $headers  = 'MIME-Version: 1.0' . "\r\n";
                $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
                $headers .= 'From: '.Configure::read('GlobalSettings.webmaster.name').' <'.Configure::read('GlobalSettings.webmaster_email').'>' . "\r\n";
                mail($to, $subject, $message, $headers);
				$this->Session->setFlash(__d('admin','The user has been saved'),'default',array('class' => 'message success'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__d('admin','The user could not be saved. Please, try again.'));
			}
		}
	}
    /**
 * contact method
 * send message from any user to webmaster
 * 
 * @return void
 */
	public function contact($id = null) {
	    $this->User->id = $id;
		if (!$this->User->exists()) {
			throw new NotFoundException(__('Invalid user'));
		}
        $currenUser = $this->User->read(array('username','email'),$id);
        if ($this->request->is('post')){
            if (!empty($this->request->data['User']['username']) &&
                !empty($this->request->data['User']['email']) &&
                !empty($this->request->data['User']['description'])){
                    $to  = $currenUser['User']['email'];
                    $subject = __('Contact Us');
                    $message = "
                    <html>
                    <head>
                      <title>".__('Contact Us')."</title>
                    </head>
                    <body>
                      <p>".$this->request->data['User']['description']."</p>
                    </body>
                    </html>
                    ";
                    $headers  = 'MIME-Version: 1.0' . "\r\n";
                    $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
                    $headers .= 'From: '.$this->request->data['User']['username'].' <'.$this->request->data['User']['email'].'>' . "\r\n";
                    mail($to, $subject, $message, $headers);
                    $this->Session->setFlash(__('Your message has been send'),'default',array('class' => 'message success'));
				    $this->redirect("/".Configure::read('Config.language'));
                } else {
                    $this->Session->setFlash(__('Please fill right data.')); 
                }
        } 
        $this->set('currenUser',$currenUser);
        $this->set('title_for_layout',Configure::read('GlobalSettings.title_'.Configure::read('Config.language')).':'.__('Contact with ').$currenUser['User']['username']);
	}
/**
 * admin_edit method
 *
 * @throws NotFoundException
 * @param string $id
 * @return void
 */
	public function admin_edit($id = null) {
		$this->User->id = $id;
		if (!$this->User->exists()) {
			throw new NotFoundException(__d('admin','Invalid user'));
		}
		if ($this->request->is('post') || $this->request->is('put')) {
		    $passWord = $this->request->data['User']['password'];
            if (empty($this->request->data['User']['password']) && empty($this->request->data['User']['confirm_password'])){
                unset($this->request->data['User']['password']);
            }elseif($this->request->data['User']['password'] != $this->request->data['User']['confirm_password'] ){
                   $this->Session->setFlash(__d('admin','Please Confirm your password.'));
				   $this->redirect(array('action' => 'edit',$id));
            }else{
                $this->request->data['User']['password'] = md5($passWord.Configure::read('Security.salt'));
            }
            if ($id == 1){
                $this->request->data['User']['role'] = 'admin';
                $this->request->data['User']['active'] = 1;
            }      
			if ($this->User->save($this->request->data)) {
			    $nameUser = $this->User->read(array('username'),$id);
                $to  = $this->request->data['User']['email'];
                $subject = Configure::read('GlobalSettings.webmaster_subject');
                $message = "
                <html>
                <head>
                  <title>".Configure::read('GlobalSettings.webmaster_subject')."</title>
                </head>
                <body>
                  <p>You are updated your info in our site</p>
                  <table>
                    <tr>
                      <td>your name is: </td><td>".$nameUser['User']['username']."</td>
                    </tr>
                    <tr>
                      <td>your password is: </td><td>".$passWord."</td>
                    </tr>
                  </table>
                  <p>you can login to our site ".Configure::read('GlobalSettings.site_name')." with this information<br/>
                  thank you
                  </p>
                </body>
                </html>
                ";
                $headers  = 'MIME-Version: 1.0' . "\r\n";
                $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
                $headers .= 'From: '.Configure::read('GlobalSettings.webmaster.name').' <'.Configure::read('GlobalSettings.webmaster_email').'>' . "\r\n";
                mail($to, $subject, $message, $headers);
				$this->Session->setFlash(__d('admin','The user has been saved'),'default',array('class' => 'message success'));
				$this->redirect(array('action' => 'index'));
			} else {
				$this->Session->setFlash(__d('admin','The user could not be saved. Please, try again.'));
			}
		} else {
			$this->request->data = $this->User->read(null, $id);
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
		$this->User->id = $id;
		if (!$this->User->exists()) {
			throw new NotFoundException(__d('admin','Invalid user'));
		}
        if ($id == 1){
            $this->Session->setFlash(__d('admin','Admin User was not deleted'));
            $this->redirect(array('action' => 'index'));
        }
		if ($this->User->delete()) {
			$this->Session->setFlash(__d('admin','User deleted'),'default',array('class' => 'message success'));
			$this->redirect(array('action' => 'index'));
		}
		$this->Session->setFlash(__d('admin','User was not deleted'));
		$this->redirect(array('action' => 'index'));
	}
    
/**
 * logoutcustomer method
 *
 * @return void
 */
    public function logoutcustomer(){
        $this->Session->delete('person_session');
        if($this->Session->check('person_cart')){
            $this->Session->delete('person_cart');
        }
        if($this->Session->check('person_total_price')){
            $this->Session->delete('person_total_price');
        }
        $this->Session->setFlash(__d('admin','Admin Logout'),'default',array('class' => 'alert success'));
	    $this->redirect('/'.Configure::read('Config.language'));
    }
/**
 * admin_logout method
 *
 * @return void
 */
    public function admin_logout(){
        $this->Session->delete('admin_session');
        $this->Session->setFlash(__d('admin','Admin Logout'),'default',array('class' => 'message success'));
	    $this->redirect('/'.Configure::read('Config.language'));
    }
    
}
