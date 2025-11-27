<?php
/**
 * CakePHP(tm) : Rapid Development Framework (http://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (http://cakefoundation.org)
 * @link          http://cakephp.org CakePHP(tm) Project
 * @package       Cake.Console.Templates.default.views
 * @since         CakePHP(tm) v 1.2.0.5234
 * @license       http://www.opensource.org/licenses/mit-license.php MIT License
 */
?>
<div class="panel panel-default">
    <div class="panel-heading">
	<?php echo "<?php echo \$this->Html->link(__('List " . $pluralHumanName . "'), array('action' => 'index')); ?>"; ?>
	||
	<?php printf("<?php echo __('%s %s'); ?>", Inflector::humanize($action), $singularHumanName); ?>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-lg-12">
			<?php echo "<?php echo \$this->Session->flash(); ?>"; ?> 
			<?php echo "<?php echo \$this->Form->create('{$modelClass}',array('inputDefaults' => array('div' => array('class' => 'form-group'),'class' => 'form-control'))); ?>\n"; ?>
            <?php
					echo "\t<?php\n";
					foreach ($fields as $field) {
						if (strpos($action, 'add') !== false && $field === $primaryKey) {
							continue;
						} elseif (!in_array($field, array('created', 'modified', 'updated'))) {
							echo "\t\techo \$this->Form->input('{$field}');\n";
						}
					}
					if (!empty($associations['hasAndBelongsToMany'])) {
						foreach ($associations['hasAndBelongsToMany'] as $assocName => $assocData) {
							echo "\t\techo \$this->Form->input('{$assocName}');\n";
						}
					}
					echo "\t?>\n";
			?>
			<?php
				echo "<?php echo \$this->Form->end(array('label' => __('Submit'),'div' => false, 'class' => 'btn btn-default')); ?>\n";
			?>
            </div>
        </div>
    </div>
</div>