<?php      
$this->Html->scriptStart(array('block' => 'scriptBottom'));   ?>
 $(document).ready(function () {
    $("#showHide").click(function () {
        if ($("#password").attr("type")=="password") {
            $("#password").attr("type", "text");
        }else {
            $("#password").attr("type", "password");
        }
    });
 });
<?php
       $this->Html->scriptEnd();        
       
?>
<section class="main-container col1-layout">
  <div class="main container">
    <div class="account-login p-2">
      <div class="page-title">
        <h2><?php echo __('login') ?></h2>
      </div>
        <div class="col-12">
          <div class="content">
             <?php
            $flashMessage = $this->Session->flash();
            if ($flashMessage): ?>
                <div class="alert alert-danger alert-dismissible fade in" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <strong> <?= __('Error in username or password') ?> </strong>
                </div>
            <?php endif; ?>
             <?php echo $this->Form->create('User',array('url' => array('controller' => 'Users','action' => 'logincustomer'),
                        'id' => 'contact_form','class' => 'form contact-form',
                        'inputDefaults' => array(
                        'class' => 'input-text',
                        'div' => false,
                        'format' => array('before', 'label', 'between', 'input', 'after'),
                        'between' => '<br />' 
                        ))); ?>
            <ul class="form-list">
              <li>
                <?php echo $this->Form->input('username',array('placeholder' => __('username'),'pattern' => '.{3,100}','id' => 'username')) ?>
              </li>
              <li>
                <?php echo $this->Form->input('password',array('placeholder' => __('password'),'id' => 'password','pattern' => '.{5,100}')) ?>
              </li>
              <li>
               <div class="form-tip pt-20">
                    <input type="checkbox" id="showHide"/> <?php echo __('Show/Hide Password?') ?>
                </div>
              </li>
            </ul>
            <div class="buttons-set">
              <button id="login-btn" name="send" type="submit" class="button login"><span><?php echo __('login') ?></span></button>
            </div>
            </form>
          </div>
          </div>
    </div>
    <br />
  </div>
</section>