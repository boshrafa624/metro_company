<div id="side-menu">
    <ul id="side-menu-ul">
        <li>
            <a href="javascript:void(0)"> &nbsp; <?php echo __('Home') ?></a>
            <ul> 
                <li><?php echo $this->Html->link(__d('admin','Dashboard'), array('controller'=>'Dashboard','action' => 'index')); ?></li>
                <li><?php echo $this->Html->link(__d('admin','List Settings'), array('controller'=>'Settings','action' => 'edit_all')); ?></li>
            </ul>
        </li>
         <li>
            <a href="javascript:void(0)"> &nbsp; <?php echo __d('admin','إدارة السلايدر ') ?></a>
            <ul> 
                <li><?php echo $this->Html->link(__d('admin','List Albums'), array('controller' => 'Albums','action' => 'index')); ?></li>
                <li><?php echo $this->Html->link(__d('admin','New Album'), array('controller' => 'Albums','action' => 'add')); ?></li>
            </ul>
        </li>
         <li>
            <a href="javascript:void(0)"> &nbsp; <?php echo __d('admin','List Categories') ?></a>
            <ul> 
                <li><?php echo $this->Html->link(__d('admin','List Categories'), array('controller' => 'Categories','action' => 'index')); ?></li>
                <li><?php echo $this->Html->link(__d('admin','New Category'), array('controller' => 'Categories','action' => 'add')); ?></li>
            </ul>
        </li>
         <li>
            <a href="javascript:void(0)"> &nbsp; <?php echo __d('admin','List Products') ?></a>
            <ul> 
                <li><?php echo $this->Html->link(__d('admin','List Products'), array('controller' => 'Products','action' => 'index')); ?> </li>
                <li><?php echo $this->Html->link(__d('admin','New Product'), array('controller' => 'Products','action' => 'add')); ?> </li>
            </ul>
        </li>
        <li>
            <a href="javascript:void(0)"> &nbsp; <?php echo __d('admin','List Fixed Pages') ?></a>
            <ul> 
                <li><?php echo $this->Html->link(__d('admin','List Fixed Pages'), array('controller'=>'Pages','action' => 'index')); ?></li>
                <li><?php echo $this->Html->link(__d('admin','New Page'), array('controller' => 'Pages','action' => 'add')); ?> </li>
            </ul>
        </li>
        <li>
            <a href="javascript:void(0)"> &nbsp; <?php echo __d('admin','إدارة الأخبار') ?></a>
            <ul> 
                <li><?php echo $this->Html->link(__d('admin','List News'), array('controller' => 'News','action' => 'index')); ?> </li>
                <li><?php echo $this->Html->link(__d('admin','New News'), array('controller' => 'News','action' => 'add')); ?> </li>
            </ul>
        </li>
        <li>
            <a href="javascript:void(0)"> &nbsp; <?php echo __d('admin','ألبومات الصور') ?></a>
            <ul> 
                <li><?php echo $this->Html->link(__d('admin','قائمة الألبومات'), array('controller' => 'Parts','action' => 'index')); ?></li>
                <li><?php echo $this->Html->link(__d('admin','إضافة ألبوم جديد'), array('controller' => 'Parts','action' => 'add')); ?></li>
            </ul>
        </li>
        <li>
            <a href="javascript:void(0)"> &nbsp; <?php echo __d('admin','إدارة المشرفين') ?></a>
            <ul> 
                <li><?php echo $this->Html->link(__d('admin','List Users'), array('controller' => 'Users','action' => 'index')); ?> </li>
                <li><?php echo $this->Html->link(__d('admin','New User'), array('controller' => 'Users','action' => 'add')); ?> </li>
            </ul>
        </li>
    </ul>
    <div id="footer">
         <?php echo __('جميع الحقوق محفوظة لشركة البراق تك') ?>
                &copy; <?php echo date("Y"); ?>
    </div>
</div>
<script>
    $('#side-menu-ul').children().each(function (index) {
        $(this).attr('itemindex', index);
    });

    var re = new RegExp("sideMenu=[^;]+", "i");
    if (document.cookie.match(re)) {
        var expandedItem = document.cookie.match(re)[0].split("=")[1];
        $('#side-menu-ul').find($('#side-menu-ul > li > ul')[expandedItem]).slideToggle('fast').parent().addClass('active');
    }

    $('#side-menu-ul > li > a').click(function () {
        $(this).parent().parent().find('ul:visible').slideToggle('fast').parent().removeClass('active');
        if ($(this).next().is(':hidden')) {
            $(this).next().slideToggle('fast').parent().addClass('active');
            document.cookie = "sideMenu=" + parseInt($(this).parent().attr('itemindex')) + "; path=/";
        }
    });
</script>