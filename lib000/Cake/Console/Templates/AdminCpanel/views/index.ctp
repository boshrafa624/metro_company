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
    <h4><?php echo "<?php echo __('{$pluralHumanName}'); ?>"; ?></h4>
</div>
<div class="panel-body">
   <?php echo "<?php echo \$this->Session->flash(); ?>"; ?> 
   <div class="table-responsive">
        <div id="dataTables-example_wrapper" class="dataTables_wrapper form-inline" role="grid">
        <table class="table table-striped table-bordered table-hover dataTable no-footer" id="dataTables-example" aria-describedby="dataTables-example_info">
            <thead>
                <tr role="row">
				<?php foreach ($fields as $field): ?>
				<th class="sorting"   rowspan="1"><?php echo "<?php echo \$this->Paginator->sort('{$field}'); ?>"; ?></th>
				<?php endforeach; ?>
                <th class="sorting"   rowspan="1" colspan="1"  >التحرير</th>
                </tr>
            </thead>
            <tbody>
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
        <div class="row">
            <div class="col-sm-12">
                <div class="dataTables_info" id="dataTables-example_info" role="alert" aria-live="polite" aria-relevant="all">
                <?php echo "<?php
				echo \$this->Paginator->counter(array(
					'format' => __('الصفحة {:page} من {:pages}, تشاهد {:current} سجل من أصل {:count} كلي,  البدء من السجل {:start}, وانتهاء بـ {:end}')
				));
				?>"; ?>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="dataTables_paginate paging_simple_numbers" id="dataTables-example_paginate">
                <ul class="pagination">
				<?php
					echo "<?php\n";
					echo "\t\techo \$this->Paginator->prev(__('previous'), array('tag' => 'li'), null, array('style' => 'display:none'));\n";
					echo "\t\techo \$this->Paginator->numbers(array('separator' => '','tag' => 'li','currentClass' => 'active','currentTag' => 'a'));\n";
					echo "\t\techo \$this->Paginator->next(__('next'),  array('tag' => 'li'), null, array('style' => 'display:none'));\n";
					echo "\t?>\n";
				?>
                </ul>
                </div>
            </div>
        </div>
        </div>
    </div>
</div>
</div>
</div>