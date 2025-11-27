<h1 class="cuurent_pa" style="margin-bottom: 10px;"><?php echo __('Contact with ').$currenUser['User']['username'] ?></h1>
<div class="products form" style="clear: both;">
<?php echo $this->Form->create('User'); ?>
	<fieldset>	
	<?php
        if(!$this->Session->check('user_session')){
            echo $this->Form->input('username',array('label'=>array('text'=>__('Your Name'),'class'=>'labelName'),'div'=>'divinput','class'=>'inputsName'));
            echo $this->Form->input('email',array('label'=>array('text'=>__('Your Email'),'class'=>'labelName'),'div'=>'divinput','class'=>'inputsName'));   
        }else{
            $currentUser = $this->Session->read('user_session');    
            echo $this->Form->input('username',array('label'=>array('text'=>__('Your Name'),'class'=>'labelName'),'div'=>'divinput','class'=>'inputsName','value' => $currentUser['username']));
            echo $this->Form->input('email',array('label'=>array('text'=>__('Your Email'),'class'=>'labelName'),'div'=>'divinput','class'=>'inputsName','value' => $currentUser['email']));   
        }
		echo $this->Form->input('description',array('label'=>array('text'=>__('Description'),'class'=>'labelName'),'type'=>'textarea','div'=>'divinput','class'=>'inputsName'));
	?>
	</fieldset>
<?php echo $this->Form->end(__('Send Your Message'),array('div'=>false,'class'=>'')); ?>
</div>