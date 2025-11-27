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
<div id="navbar">
    <div id="navbar-path">
        <?php echo "<?php echo \$this->Html->link('لوحة التحكم',array('controller' => 'Dashboard','action' => 'index')) ?>"; ?> 
        <span class="path-icon"></span>
        <span id="navbar-path-title"><?php echo "<?php echo __('{$pluralHumanName}'); ?>"; ?></span>
    </div>
    <div id="navbar-search"> 
        <?php echo "<?php //echo \$this->element('navbar_search'); ?>"; ?> 
    </div>
</div>
<div id="content">
    <?php echo "<?php echo \$this->Session->flash(); ?>"; ?> 
<div class="centering-container">
    <div class="centering-content"> 
    <p style="margin-bottom: 10px;">
    <?php echo "<?php
	echo \$this->Paginator->counter(array(
		'format' => __('الصفحة {:page} من {:pages}, تشاهد {:current} سجل من أصل {:count} كلي,  البدء من السجل {:start}, وانتهاء بـ {:end}')
	));
	?>"; ?>
    </p>
     <div class="clear"></div>   
	<table class="tbl-data"><tbody>
	<tr class="tbl-data-labels">
    <?php foreach ($fields as $field): ?>
		<td><?php echo "<?php echo \$this->Paginator->sort('{$field}'); ?>"; ?></td>
	<?php endforeach; ?>
		<td width="210px"><?php echo "<?php echo __('الخيارات'); ?>"; ?></td>
    </tr>
    <?php
	echo "<?php foreach (\${$pluralVar} as \${$singularVar}): ?>\n";
	echo "\t<tr>\n";
		foreach ($fields as $field) {
			$isKey = false;
			if (!empty($associations['belongsTo'])) {
				foreach ($associations['belongsTo'] as $alias => $details) {
					if ($field === $details['foreignKey']) {
						$isKey = true;
						echo "\t\t<td>\n\t\t\t<?php echo \$this->Html->link(\${$singularVar}['{$alias}']['{$details['displayField']}'], array('controller' => '{$details['controller']}', 'action' => 'view', \${$singularVar}['{$alias}']['{$details['primaryKey']}'])); ?>\n\t\t</td>\n";
						break;
					}
				}
			}
			if ($isKey !== true) {
				echo "\t\t<td><?php echo h(\${$singularVar}['{$modelClass}']['{$field}']); ?>&nbsp;</td>\n";
			}
		}

		echo "\t\t<td>\n";
		echo "\t\t\t<?php echo \$this->Html->link(__('عرض'), array('action' => 'view', \${$singularVar}['{$modelClass}']['{$primaryKey}'])); ?> | \n";
		echo "\t\t\t<?php echo \$this->Html->link(__('تعديل'), array('action' => 'edit', \${$singularVar}['{$modelClass}']['{$primaryKey}'])); ?> | \n";
		echo "\t\t\t<?php echo \$this->Form->postLink(__('حذف'), array('action' => 'delete', \${$singularVar}['{$modelClass}']['{$primaryKey}']), array('confirm' => __('Are you sure you want to delete # %s?', \${$singularVar}['{$modelClass}']['{$primaryKey}']))); ?>\n";
		echo "\t\t</td>\n";
	echo "\t</tr>\n";

	echo "<?php endforeach; ?>\n";
	?>
	</tbody>
	</table>
    <div class="clear"></div>
    <br /><br />
    <div class="paging">
    <?php
		echo "<?php\n";
		echo "\t\techo \$this->Paginator->prev('< ' . __('previous'), array(), null, array('class' => 'prev disabled'));\n";
		echo "\t\techo \$this->Paginator->numbers(array('separator' => ' | '));\n";
		echo "\t\techo \$this->Paginator->next(__('next') . ' >', array(), null, array('class' => 'next disabled'));\n";
		echo "\t?>\n";
	?>
 </div>
</div></div></div>