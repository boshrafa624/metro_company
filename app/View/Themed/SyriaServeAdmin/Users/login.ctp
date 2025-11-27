<div id="form-bg">
    <img src="<?php echo $this->Html->url('/img/AdminCpanel/logo_dark.png') ?>" height="60" alt="Logo" />
    <div id="acp-text">
        <?php echo __('Sign up'); ?>
    </div>
    <?php echo $this->Session->flash(); ?>
    <?php echo $this->Form->create('User'); ?>
        <input type="hidden" name="login" value="1" />
        <div class="npt-container">
            <i class="icon-user"></i> <input type="text" class="npt-text" name="data[User][username]" placeholder="<?php echo __('username') ?>" />
        </div>
        <div class="npt-container">
            <i class="icon-key"></i> <input type="password" class="npt-text" name="data[User][password]" placeholder="<?php echo __('password') ?>" /><br />
        </div>
        <?php echo $this->Form->end(array('label' => __('Sign up'),'div' => false, 'class' => 'npt-submit')); ?>
    <script>
        $(".npt-text").focus(function() {
            $(this).parent(".npt-container").addClass('npt-container-focus');
        });
        $(".npt-text").blur(function() {
            $(this).parent(".npt-container").removeClass('npt-container-focus');
        });
    </script>
</div>