<?php
	echo $this->Html->script(array('ckeditor/ckeditor'),array('inline' => false));
?>
<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Fixed Pages'), array('controller'=>'Pages','action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title">تعديل</span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
    </div>
    <div id="content">
    <?php echo $this->Session->flash(); ?>
<?php echo $this->Form->create('Page',array('type'=>'file')); ?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
        <?php echo $this->Form->input('slug',array('value'=>$translate_data[Configure::read('Config.language')]['Page']['slug'],'before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>')); ?>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        		<?php
                    if (!empty($translate_data[$lang['Language']['code']]['Page']['name'])){
                        echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Page']['name'],'before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
                    } else {
                        echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'value'=>'','before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
                    }
                    if (!empty($translate_data[$lang['Language']['code']]['Page']['description'])){
                         echo $this->Form->input('description_'.$lang['Language']['code'],array('label'=>__d('admin','description_'.$lang['Language']['code']),'value'=>$translate_data[$lang['Language']['code']]['Page']['description'],'type'=>'textarea','class' => 'ckeditor','before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
                    } else {
                         echo $this->Form->input('description_'.$lang['Language']['code'],array('label'=>__d('admin','description_'.$lang['Language']['code']),'value'=>'','type'=>'textarea','class' => 'ckeditor','before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
                    }     
            	?>
                <tr><td>
                    <hr style="width: 100%;margin-top:10px ;"/>
                </td>
                <td><hr style="width: 100%;margin-top:10px ;"/></td></tr>
            <?php } ?>
        <?php
            echo $this->Form->input('url',array('label'=>__d('admin','url'),'type' => 'text','before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
            //echo $this->Form->input('in_menu',array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
            //echo $this->Form->input('in_side_menu',array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
            echo $this->Form->input('order',array('label'=>__d('admin','order'),'value'=>$translate_data[Configure::read('Config.language')]['Page']['order'],'before' => '<tr><td><br/><br/>','between' => '</td><td>','after' => '</td></tr>'));
    		echo $this->Form->input('keywords',array('value'=>$translate_data[Configure::read('Config.language')]['Page']['keywords'],'before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
            ?>
            <!--<tr><td></td>
            <td>
            <?php 
            if (!empty($translate_data[Configure::read('Config.language')]['Page']['image'])) {
                echo $this->Html->image('/img/pages/'.$translate_data[Configure::read('Config.language')]['Page']['image'][0].'/medium_'.$translate_data[Configure::read('Config.language')]['Page']['image'][1]);
            }
            ?>
            </td></tr>-->
            <?php
    		//echo $this->Form->input('image',array('type'=>'file','before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
        ?>
        <tr><td></td>
            <td>
            <?php 
            if (!empty($translate_data[Configure::read('Config.language')]['Page']['cover'])) {
                echo $this->Html->image('/img/pages/'.$translate_data[Configure::read('Config.language')]['Page']['cover'][0].'/medium_'.$translate_data[Configure::read('Config.language')]['Page']['cover'][1]);
            }
            ?>
            </td></tr>
            <?php
    		echo $this->Form->input('cover',array('type'=>'file','before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
        ?>
        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Edit'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table></div>