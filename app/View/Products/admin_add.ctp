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
   CKEDITOR.replace( 'ProductDescriptionAra',{filebrowserBrowseUrl:roxyFileman,
                                filebrowserImageBrowseUrl:roxyFileman+'?type=image',
                                removeDialogTabs: 'link:upload;image:upload'});
   CKEDITOR.replace( 'ProductDescriptionEng',{filebrowserBrowseUrl:roxyFileman,
                                filebrowserImageBrowseUrl:roxyFileman+'?type=image',
                                removeDialogTabs: 'link:upload;image:upload'}); 
});
 </script>

<div class="products form">
<?php echo $this->Form->create('Product',array('type' => 'file')); ?>
	<fieldset>
		<legend><?php echo __d('admin','Admin Add Product'); ?></legend>
        <?php 
            if (isset($categoryId) && !is_null($categoryId)) {
                echo $this->Form->input('category_id',array('value' => $categoryId)); 
            } else {
                echo $this->Form->input('category_id'); 
            }  
        ?>
        <div id="tabs">
        	<ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        		<li><a href="#tabs-<?php echo $i ?>"><?php echo __d('admin',$lang['Language']['native']) ?></a></li>
            <?php } ?>
        	</ul>
            <?php $i = 0; foreach ($allLanguages as $lang) { $i++; ?>
        	<div id="tabs-<?php echo $i ?>">
        		<?php 
                    echo $this->Form->input('name_'.$lang['Language']['code'],array('label' => __d('admin','name_'.$lang['Language']['code']))); 
                    echo $this->Form->input('description_'.$lang['Language']['code'],array('label' => __d('admin','description_'.$lang['Language']['code']),'type' => 'textarea','class' => 'ckeditor'));
                ?>
        	</div>
            <?php } ?>
        </div>
	<?php
		echo $this->Form->input('Attachment.0.path',array('type' => 'file'));
        //echo $this->Form->hidden('Attachment.type',array('value' => 0));
		echo $this->Form->input('code');
		echo $this->Form->input('visibility',array('options' => $roles,'empty' => __d('admin','-- Please Select --')));
        echo $this->Form->input('active');
	?>
	</fieldset>
<?php echo $this->Form->end(__d('admin','Submit')); ?>
</div>
<div class="actions">
	<h3><?php echo __d('admin','Actions'); ?></h3>
	<ul>
		<li><?php echo $this->Html->link(__d('admin','List Products'), array('action' => 'index')); ?></li>
		<br />
        <?php echo $this->element('admin/main_menu') ?>
	</ul>
</div>
