<?php
/**
 * Dashboard Controller
 *
 * PHP version 5
 * 
 */
class DashboardController extends AppController {
	public $name = 'Dashboard';
	//public $uses = array('Language','Page','Category','Product','User','Country');

	public function admin_index() {
        $this->set('title_for_layout',__d('admin','Adminstration controll panel'));
	}
}
?>