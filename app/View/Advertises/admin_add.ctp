<?php
    echo $this->Html->css(array('ui/jquery.ui.core','ui/jquery.ui.core','ui/jquery.ui.tabs_'.__d('admin','diriction'),'ui/jquery.ui.theme'),array('inline' => false));
	echo $this->Html->script(array('jquery-1.9.0.min','jquery.ui.core','jquery.ui.widget','jquery.ui.tabs','ckeditor/ckeditor'),array('inline' => false));
?>
<?php $this->Html->scriptStart(array('inline' => false)); ?>
    $(function(){
        $( "#tabs" ).tabs();
    });
<?php $this->Html->scriptEnd(); ?>
<script> 
var roxyFileman = 'http://127.0.0.1/<?php echo $this->Html->url('/js/ckeditor/fileman/index.html'); ?>'; 
$(function(){
   CKEDITOR.replace( 'AdvertiseDescriptionAra',{filebrowserBrowseUrl:roxyFileman,
                                filebrowserImageBrowseUrl:roxyFileman+'?type=image',
                                removeDialogTabs: 'link:upload;image:upload'});
   CKEDITOR.replace( 'AdvertiseDescriptionEng',{filebrowserBrowseUrl:roxyFileman,
                                filebrowserImageBrowseUrl:roxyFileman+'?type=image',
                                removeDialogTabs: 'link:upload;image:upload'}); 
});
 </script>
 
<div class="pages form">
<?php echo $this->Form->create('Advertise',array('type'=>'file')); ?>
	<fieldset>
		<legend><?php echo __d('admin','New Advertise'); ?></legend>
        <?php echo $this->Form->input('slug'); ?>
        <div id="tabs">
        	<ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        		<li><a href="#tabs-<?php echo $i ?>"><?php echo __d('admin',$lang['Language']['native']) ?></a></li>
            <?php } ?>
        	</ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        	<div id="tabs-<?php echo $i ?>">
        		<?php
            		echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code'])));
                    echo $this->Form->input('description_'.$lang['Language']['code'],array('label'=>__d('admin','description_'.$lang['Language']['code']),'type'=>'textarea','class' => 'ckeditor'));
            	?>
        	</div>
            <?php } ?>
        </div>
        <?php
    		echo $this->Form->input('keywords');
    		echo $this->Form->input('image',array('type'=>'file'));
        ?>
	</fieldset>
<?php echo $this->Form->end(__d('admin','Add')); ?>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__d('admin','List Advertises'), array('action' => 'index')); ?></li>
        <br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>