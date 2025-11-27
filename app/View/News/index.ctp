<h1><?php echo __('Her you will find all answers about your questions, and how to contact with us') ?></h1>
<div class="content_page">
<?php foreach ($news as $n): ?>
    <div class="holder_page">
		<?php echo $this->Html->image('/img/news/'.$n['News']['image'],array('url'=>'/'.Configure::read('Config.language').'/news/view/'.$n['News']['slug']));?>
        <?php echo $this->Html->link($n['News']['name'],'/'.Configure::read('Config.language').'/news/view/'.$n['News']['slug'],array('class'=>'cuurent_page')) ?>
    </div>   
<?php endforeach; ?>
</div>