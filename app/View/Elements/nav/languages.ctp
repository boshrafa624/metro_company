<?php
	foreach ($allLanguages as $lang):
        if ($currentLanguage == $lang['Language']['code']) {
            echo $this->Html->link(__d('admin',$lang['Language']['native']),'/'.$lang['Language']['code'],array('class' => 'active'));
        } else {
            echo $this->Html->link(__d('admin',$lang['Language']['native']),'/'.$lang['Language']['code']);
        }
    endforeach;    
?>