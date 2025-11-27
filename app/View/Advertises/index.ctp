<h1><?php echo __('Advertises') ?></h1>
<div class="content_page">
<?php foreach ($advertises as $n): ?>
    <div class="holder_page">
		<?php echo $this->Html->image('/img/advertises/'.$n['Advertise']['image'],array('url'=>'/'.Configure::read('Config.language').'/advertises/view/'.$n['Advertise']['slug']));?>
        <?php echo $this->Html->link($n['Advertise']['name'],'/'.Configure::read('Config.language').'/news/view/'.$n['Advertise']['slug'],array('class'=>'cuurent_page')) ?>
    </div>   
<?php endforeach; ?>
</div>