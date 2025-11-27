<div id="header">
    <div id="shadow-mask">
        <div id="header-content">
            <div id="aw-logo">
                <img src="<?php echo $this->Html->url('/img/AdminCpanel/logo_light.png') ?>" height="60" alt="SyriaServ" />
            </div>
            <div id="acp">
                <?php echo __('لوحة تحكم الإدارة') ?>
            </div>
            <div id="user-area-container">
                <div id="user-area">
                    <div id="user-info-container">
                        <div id="user-photo-container">
                            <a href="<?php echo $this->Html->url(array('controller' => 'users','action' => 'edit',$this->Session->read('admin_session.id'),'admin' => true)) ?>" title="<?php echo __('اضغط للتغيير') ?>">
                                <div id="user-no-photo"><i id="user-no-photo-icon" class="icon-user"></i></div>
                            </a>
                        </div>
                        <div id="user-info">
                            <div id="user-info-col1">
                                <?php echo __('اهلا بك') ?>
                                <br />
                                <?php echo __('آخر دخول') ?>
                            </div>
                            <div id="user-info-col2">
                                <span id="user-name"><?php echo $this->Session->read('admin_session.username'); ?></span><br />
                                <?php echo $this->Session->read('admin_session.modified'); ?><br />
                                <span id="user-ip">
                                    <img id="user-flag" src="<?php echo $this->Html->url('/img/AdminCpanel/flags/sy.gif') ?>" width="16" height="11" /> 
                                    <?php echo $this->request->clientIp(); ?>
                                </span> 
                            </div>
                        </div>
                    </div>
                    <div id="user-action">
                        <a class="btn-dark" href="<?php echo $this->Html->url(array('controller' => 'users','action' => 'edit',$this->Session->read('admin_session.id'),'admin' => true)) ?>"><i class="icon-user"></i> <?php echo __('الملف الشخصي') ?></a><br />
                        <a class="btn-dark" href="<?php echo $this->Html->url(array('controller' => 'users','action' => 'logout','admin' => true)) ?>"><i class="icon-off red"></i> <?php echo __('logout') ?></a><br />
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>