<div class="breadcrumbs">
  <div class="container">
    <div class="row">
      <div class="col-lg-12"><div class="inner">
        <ul>
          <li class="home"> <a title="<?php echo __('Home'); ?>" href="<?php echo $this->Html->url('/'.$currentLanguage); ?>"><?php echo __('Home'); ?></a><span>&mdash;&rsaquo;</span></li>
          <li class="category13"><strong><?php echo __('Contact Us') ?></strong></li>
        </ul>
      </div></div>
    </div>
  </div>
</div>

<section class="main-container col2-right-layout">
    <div class="main container">
        <div class="row">
            <section class="col-main col-sm-9">
                <div class="page-title">
                    <h2><?php echo __('Contact Us') ?></h2>
                </div>  
                <div class="static-contain">                   
                    <!-- نموذج الاتصال -->
                    <fieldset class="group-select">
                        <form method="post" action="<?php echo $this->Html->url(array('controller' => 'Pages', 'action' => 'contact','lang' => $currentLanguage)) ?>" id="contact_form">
                            <ul>
                                <li id="contact-form-section">
                                    <ul>
                                        <li>
                                            <div class="customer-name">
                                                <div class="input-box name-firstname">
                                                    <label for="name"><?php echo __('Your Name') ?> <span class="required">*</span></label>
                                                    <br>
                                                    <input type="text" name="data[Page][username]" id="name" class="input-text" pattern=".{3,100}" required>
                                                </div>
                                                <div class="input-box name-lastname">
                                                    <label for="email"><?php echo __('Your Email') ?> <span class="required">*</span></label>
                                                    <br>
                                                    <input type="email" name="data[Page][email]" id="email" class="input-text" pattern=".{5,100}" required>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <div class="input-box">
                                                <label for="message"><?php echo __('Description') ?> <span class="required">*</span></label>
                                                <br>
                                                <textarea name="data[Page][description]" id="message" class="input-text" rows="5" required></textarea>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                                <span class="require"><em class="required">* </em><?php echo __('All the fields are required'); ?></span>
                                <div class="buttons-set">
                                    <button type="submit" title="<?php echo __('Submit') ?>" class="button submit">
                                        <span><?php echo __('Submit') ?></span>
                                    </button>
                                </div>
                            </ul>
                        </form>
                    </fieldset>
                </div>
            </section>
            
            <aside class="col-lg-3 col-sm-3 col-md-3 col-xs-12">
                <div class="col-right sidebar">
                    <div class="block block-company">
                        <div class="block-title"><?php echo __('Contact Us') ?></div>
                        <div class="block-content">
                            <ol id="recently-viewed-items">
                                <li class="item last">☎️<strong><?php echo Configure::read('GlobalSettings.core_phone_number'); ?></strong></li>
                            </ol>                           
                            <ol id="recently-viewed-items">
                                <li class="item last">
                                    <i class="fa fa-envelope"></i>
                                    <a href="mailto:<?php echo Configure::read('GlobalSettings.core_webmaster_email'); ?>"><?php echo Configure::read('GlobalSettings.core_webmaster_email'); ?></a>
                                </li>
                            </ol>
                            <ol id="recently-viewed-items">
                                <li class="item last"><i class="fa fa-location-arrow"></i><strong><?php echo Configure::read('GlobalSettings.core_address_company'); ?></li>
                            </ol> 
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>