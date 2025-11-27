<?php if(isset($allPages_feautures) && !empty($allPages_feautures)){ ?> 
<div class="bg_content testimonials">
      <div class="row">
        <div class="col-md-offset-1 col-md-10">
            <div class="carousel slide" data-ride="carousel" id="quote-carousel">
                <!-- Bottom Carousel Indicators -->
                <ol class="carousel-indicators">
                <?php 
                  $i = 0;  
                  foreach($allPages_testimonials as $page):
                        if($i==0){
                            echo '<li data-target="#quote-carousel" data-slide-to="0" class="active"></li>';
                        } else { ?>
                            <li data-target="#quote-carousel" data-slide-to="<?php echo $i; ?>"></li>
                  <?php
                        }
                  ?>
                        
                  <?php 
                  $i++;
                  endforeach; ?>
                </ol><!-- Carousel Slides / Quotes -->
                <div class="carousel-inner">
                    <?php 
                      $i = 0;  
                      foreach($allPages_testimonials as $page): ?>
                    <div class="item <?php if($i==0){echo 'active';} ?>">
                        <blockquote>
                            <p><?php echo $page['Page']['description'] ?></p>
                        </blockquote>
                       <small><?php
                        if (!empty($page['Page']['image'])) {
                            echo $this->Html->image('/img/pages/'.$page['Page']['image'][0].'/small_'.$page['Page']['image'][1],array('alt' => $page['Page']['name'],'class' => 'img-circle'));
                        }
                        ?><?php echo $page['Page']['name'] ?></small>
                    </div>
                    <?php 
                    $i++;
                    endforeach; ?>
                </div>
            </div>
        </div>
    </div><!-- End row -->
</div><!-- End bg_content -->
<?php } ?>