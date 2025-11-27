<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Pages'), array('controller' => 'pages', 'action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title"><?php echo __d('admin','edit Image for Page').$currentPage['Page']['name']; ?></span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php echo $this->Session->flash(); ?>
<?php echo $this->Form->create('Pimage',array('type'=>'file','inputDefaults' => array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'))); ?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
        <?php
        $options = array(
            0 => __d('admin','image'),
            1 => __d('admin','vedio'),
            2 => __d('admin','sound file'),
            3 => __d('admin','swf file'),
            4 => __d('admin','zip file'),
            5 => __d('admin','pdf file')
        );
		echo $this->Form->input('type',array('value' => '0','type' => 'hidden'));
        ?>
        <?php foreach ($allLanguages as $lang) { ?>
    		<?php
        		echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Pimage']['name']));
        	?>
        <?php } ?>

        <tr><td></td>
        <td>
        <?php 
        if (!empty($translate_data[Configure::read('Config.language')]['Pimage']['path'])) {
            echo $this->Html->image('/img/pimages/'.$translate_data[Configure::read('Config.language')]['Pimage']['path'][0].'/medium_'.$translate_data[Configure::read('Config.language')]['Pimage']['path'][1]);
        }
        ?>
        </td></tr>
           
        <?php
            echo $this->Form->input('path',array('type' => 'file','before' => '<tr id="pathUrl"><td>','between' => '</td><td>','after' => '</td></tr>')); ?>    
        <?php
            echo $this->Form->input('vedio_url',array('before' => '<tr id="vedioUrl"><td>','between' => '</td><td>','after' => '</td></tr>'));
        ?>
        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','edit'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table></div>