<div class="content_page">
<?php foreach ($pages as $page): ?>
    <div class="holder_page">
		<?php echo $this->Html->image('/img/pages/'.$page['Page']['image'],array('url'=>'/'.Configure::read('Config.language').'/pages/view/'.$page['Page']['slug']));?>
        <?php echo $this->Html->link($page['Page']['name'],'/'.Configure::read('Config.language').'/pages/view/'.$page['Page']['slug'],array('class'=>'cuurent_page')) ?>
    </div>   
<?php endforeach; ?>
</div>