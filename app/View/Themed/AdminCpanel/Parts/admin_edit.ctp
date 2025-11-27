<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Parts'), array('controller' => 'Parts','action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title"><?php echo __d('admin','Admin Edit Part'); ?></span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
</div>
<div id="content">
    <?php echo $this->Session->flash(); ?>
<?php echo $this->Form->create('Part',array('type'=>'file','inputDefaults' => array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'))); ?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
        <?php echo $this->Form->input('id',array('value'=>$data[Configure::read('Config.language')]['Part']['id'])); ?>
        <?php echo $this->Form->input('parent_id',array('label'=>__d('admin','Select parent category, leave blank for main'),'empty' => true,'value'=>$data[Configure::read('Config.language')]['Part']['parent_id'])); ?>
            <?php foreach ($allLanguages as $lang) {  ?>
        		<?php
            		echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>$data[$lang['Language']['code']]['Part']['name']));
            	?>
            <?php } ?>
        <?php
            if (Configure::read('GlobalSettings.category_allow_upload_img')) {
                if (!empty($data[Configure::read('Config.language')]['Part']['image'])) { ?>
                <tr><td></td><td>
                <?php
                    echo $this->Html->image('/img/parts/'.$data[Configure::read('Config.language')]['Part']['image'][0].'/medium_'.$data[Configure::read('Config.language')]['Part']['image'][1]);
                ?>
                </td></tr>
                <?php
                }
        		echo $this->Form->input('image',array('type'=>'file','label'=>__d('admin','Edit this image')));
            }  
            echo $this->Form->input('visible',array('checked' => $data[Configure::read('Config.language')]['Part']['visible']));
        ?>
        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Edit'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table></div>