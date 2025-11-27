<script type="text/javascript">
	$(function(){
	     $('#PimageType').change(function(){
	         var op_val = $(this).val();
             if(op_val == 0){
                $('#vedioUrl').hide();
                $('#pathUrl').show();
                return false;
             } else {
                $('#vedioUrl').show();
                $('#pathUrl').hide();
                return false;
             }
         });
	});   
</script>
<div id="navbar">
    <div id="navbar-path">
        <?php echo $this->Html->link('áæÍÉ ÇáÊÍßã',array('controller' => 'Dashboard','action' => 'index')) ?> 
        <span class="path-icon"></span>
        <?php echo $this->Html->link(__d('admin','List Pages'), array('controller' => 'pages', 'action' => 'index')); ?>
        <span class="path-icon"></span>
        <span id="navbar-path-title"><?php echo __d('admin','Add New Image for Page: ').$currentPage['Page']['name']; ?></span>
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
		echo $this->Form->input('type',array('value' => '0','options' => $options));
        ?>
        <?php foreach ($allLanguages as $lang) { ?>
    		<?php
        		echo $this->Form->input('name_'.$lang['Language']['code'],array('label'=>__d('admin','name_'.$lang['Language']['code'])));
        	?>
        <?php } ?>
        <?php
            echo $this->Form->input('path',array('type' => 'file','before' => '<tr id="pathUrl"><td>','between' => '</td><td>','after' => '</td></tr>')); ?>    
        <?php
            echo $this->Form->input('vedio_url',array('before' => '<tr id="vedioUrl" style = "display:none"><td>','between' => '</td><td>','after' => '</td></tr>'));
        ?>
        <tr><td></td>
        <td>
        <?php echo $this->Form->end(array('label' => __d('admin','Add'),'div' => false, 'class' => 'btn_light btn btn-default')); ?>
        </td></tr>
</tbody></table></div>