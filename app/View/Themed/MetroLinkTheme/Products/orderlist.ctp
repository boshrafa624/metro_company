<div class="breadcrumbs">
  <div class="container">
    <div class="row">
      <div class="col-lg-12"><div class="inner">
        <ul>
          <li class="home"> <a title="<?php echo __('Home'); ?>" href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a><span>&mdash;&rsaquo;</span></li>          
          <li class="category13"><strong><?php echo $title_for_layout ?></strong></li>
        </ul>
      </div></div>
    </div>
  </div>
</div>
<section class="main-container col2-right-layout">
    <div class="main container">
        <div class="row">
            <div class="col-main col-sm-12">
                <div class="my-account">
                    <div class="page-title">
                        <h2><?php echo $title_for_layout ?></h2>
                    </div>
                    
                    <!-- Alert Message -->
                    <?php echo $this->Session->flash(); ?>
                    
                    <div class="dashboard">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th><?php echo $this->Paginator->sort('id', 'تس'); ?></th>
                                        <th><?php echo $this->Paginator->sort('created'); ?></th>
                                        <th><?php echo $this->Paginator->sort('state'); ?></th>
                                        <th class="actions">التحرير</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td><?php echo h($order['Order']['id']); ?></td>
                                        <td><?php echo h($order['User']['created']); ?></td>
                                        <td>
                                            <?php if($order['Order']['state'] == 1): ?>
                                                <span class="label label-danger"><?php echo __('منفذة'); ?></span>
                                            <?php else: ?>
                                                <span class="label label-success"><?php echo __('جديدة'); ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="actions">
                                            <?php echo $this->Html->link(
                                                '<i class="fa fa-eye"></i> '.__('Show Details'), 
                                                array(
                                                    'controller' => 'Products',
                                                    'action' => 'listdetail', 
                                                    $order['Order']['id']
                                                ),
                                                array(
                                                    'class' => 'btn btn-default btn-sm',
                                                    'escape' => false
                                                )
                                            ); ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="text-center">
                            <ul class="pagination">
                                <?php
                                    echo $this->Paginator->prev(
                                        '&laquo; '.__('previous'), 
                                        array(
                                            'tag' => 'li',
                                            'escape' => false
                                        ), 
                                        null, 
                                        array(
                                            'tag' => 'li',
                                            'class' => 'disabled',
                                            'disabledTag' => 'a'
                                        )
                                    );
                                    
                                    echo $this->Paginator->numbers(array(
                                        'separator' => '',
                                        'tag' => 'li',
                                        'currentClass' => 'active',
                                        'currentTag' => 'a'
                                    ));
                                    
                                    echo $this->Paginator->next(
                                        __('next').' &raquo;', 
                                        array(
                                            'tag' => 'li',
                                            'escape' => false
                                        ), 
                                        null, 
                                        array(
                                            'tag' => 'li',
                                            'class' => 'disabled',
                                            'disabledTag' => 'a'
                                        )
                                    );
                                ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>