<?php
	echo $this->Html->script(array('ckeditor/ckeditor'),array('inline' => false));
?>
<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Fixed Pages'), array('controller'=>'Pages','action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title">إضافة صفحة جديدة</span>
    </div>
    <div id="navbar-search"> 
        <?php //echo $this->element('navbar_search'); ?> 
    </div>
    </div>
    <div id="content">
    <?php echo $this->Session->flash(); ?>
<?php echo $this->Form->create('Page',array('type'=>'file')); ?>
    <table cellpadding="7" border="0" id="form-table"><tbody>
        <?php echo $this->Form->input('slug',array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>')); ?>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        		<?php
            		echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code']),'before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
                    
                    echo $this->Form->input('description_'.$lang['Language']['code'],array('label'=>__d('admin','description_'.$lang['Language']['code']),'type'=>'textarea','class' => 'ckeditor','before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>')); 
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
            echo $this->Form->input('order',array('label'=>__d('admin','order'),'value' => 1,'before' => '<tr><td><br/><br/>','between' => '</td><td>','after' => '</td></tr>'));
    		echo $this->Form->input('keywords',array('before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
    		//echo $this->Form->input('image',array('type'=>'file','before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
            echo $this->Form->input('cover',array('type'=>'file','before' => '<tr><td>','between' => '</td><td>','after' => '</td></tr>'));
        ?>
        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table></div>