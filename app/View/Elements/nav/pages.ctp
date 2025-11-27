<?php
	foreach($allPagesInMenu as $page):
        echo $this->Html->link($page['Page']['name'],array('controller' => 'Pages','action' => 'view',$page['Page']['slug'],'lang' => $currentLanguage));
    endforeach;
?>