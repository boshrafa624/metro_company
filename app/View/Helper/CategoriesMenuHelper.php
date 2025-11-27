<?php
App::uses('AppHelper', 'View/Helper');
App::uses('HtmlHelper', 'View/Helper');

class CategoriesMenuHelper extends AppHelper {
    public $helpers = array('Html');
    
    public function generateDesktopMenu($categories, $currentLanguage = 'ar') {
        if (empty($categories)) return '';

        $tree = $this->_buildTree($categories);
        return $this->_renderMenu($tree, $currentLanguage);
    }
    
    public function generateMegaMenu($categories, $currentLanguage = 'ar',$categoryId = null) {
        if (empty($categories)) return '';

        $tree = $this->_buildTree($categories);
        return $this->_renderMegaMenu($tree, $currentLanguage);
    }
    
    public function generateMobileMenu($categories, $currentLanguage = 'ar',$categoryId = null) {
        if (empty($categories)) return '';

        $tree = $this->_buildTree($categories);
        return $this->_renderMobileMenu($tree, $currentLanguage, $categoryId);
    }

    protected function _buildTree($categories) {
        $tree = array();
        $currentParent = null;
        $currentChild = null;

        foreach ($categories as $id => $name) {
            // تحديد مستوى العنصر
            if (strpos($name, '__') === 0) {
                // مستوى 2 (حفيد)
                $name = substr($name, 2);
                $tree[$currentParent]['children'][$currentChild]['children'][$id] = array(
                    'name' => $name
                );
            } elseif (strpos($name, '_') === 0) {
                // مستوى 1 (ابن)
                $name = substr($name, 1);
                $currentChild = $id;
                $tree[$currentParent]['children'][$id] = array(
                    'name' => $name,
                    'children' => array()
                );
            } else {
                // مستوى 0 (أب)
                $currentParent = $id;
                $tree[$id] = array(
                    'name' => $name,
                    'children' => array()
                );
                $currentChild = null; // إعادة تعيين الابن الحالي
            }
        }

        return $tree;
    }

    protected function _renderMenu($tree, $currentLanguage) {
        $html = '';
        
        foreach ($tree as $id => $node) {
            $html .= '<li class="level0 nav-'.$id.' level-top parent">';
            $html .= '<a href="'.$this->_generateLink($currentLanguage, $id).'" class="level-top">';
            $html .= '<span>'.h($node['name']).'</span></a>';
            
            if (!empty($node['children'])) {
                $html .= '<div style="display: none;" class="level0-wrapper dropdown-6col">';
                $html .= '<div class="level0-wrapper2"><div class="nav-block nav-block-center">';
                $html .= '<ul class="level0">';
                
                foreach ($node['children'] as $childId => $child) {
                    $html .= '<li class="level1 nav-'.$id.'-'.$childId.' parent item">';
                    $html .= '<a href="'.$this->_generateLink($currentLanguage, $childId).'">';
                    $html .= '<span>'.h($child['name']).'</span></a>';
                    
                    if (!empty($child['children'])) {
                        $html .= '<ul class="level1">';
                        
                        foreach ($child['children'] as $grandChildId => $grandChild) {
                            $html .= '<li class="level2 nav-'.$id.'-'.$childId.'-'.$grandChildId.'">';
                            $html .= '<a href="'.$this->_generateLink($currentLanguage, $grandChildId).'">';
                            $html .= '<span>'.h($grandChild['name']).'</span></a>';
                            $html .= '</li>';
                        }
                        
                        $html .= '</ul>';
                    }
                    
                    $html .= '</li>';
                }
                
                $html .= '</ul></div></div></div>';
            }
            
            $html .= '</li>';
        }
        
        return $html;
    }

    protected function _renderMobileMenu($tree, $currentLanguage,$categoryId = null) {
        $html = '';
        
        foreach ($tree as $id => $node) {
            if(!empty($categoryId) && $id == $categoryId){
                $html .= '<li class="level0 nav-'.$id.' level-top parent">';
                $html .= '<a href="'.$this->_generateLink($currentLanguage, $id).'" class="level-top active">';
            } else {
                $html .= '<li class="level0 nav-'.$id.' level-top parent">';
                $html .= '<a href="'.$this->_generateLink($currentLanguage, $id).'" class="level-top">';
            }       
            $html .= '<span>'.h($node['name']).'</span></a>';
            
            if (!empty($node['children'])) {
                $html .= '<ul class="level0">';
                
                foreach ($node['children'] as $childId => $child) {
                    if(!empty($categoryId) && $childId == $categoryId){
                        $html .= '<li class="level1 nav-'.$id.'-'.$childId.' parent item">';
                        $html .= '<a class="active" href="'.$this->_generateLink($currentLanguage, $childId).'">';
                    } else {
                        $html .= '<li class="level1 nav-'.$id.'-'.$childId.' parent item">';
                        $html .= '<a href="'.$this->_generateLink($currentLanguage, $childId).'">';
                    }
                    
                    $html .= '<span>'.h($child['name']).'</span></a>';
                    
                    if (!empty($child['children'])) {
                        $html .= '<ul class="level1">';
                        
                        foreach ($child['children'] as $grandChildId => $grandChild) {
                            if(!empty($categoryId) && $grandChildId == $categoryId){
                                $html .= '<li class="level2 nav-'.$id.'-'.$childId.'-'.$grandChildId.'">';
                                $html .= '<a href="'.$this->_generateLink($currentLanguage, $grandChildId).'">';
                            } else {
                                $html .= '<li class="level2 nav-'.$id.'-'.$childId.'-'.$grandChildId.'">';
                                $html .= '<a class="active" href="'.$this->_generateLink($currentLanguage, $grandChildId).'">';
                            }
                            
                            $html .= '<span>'.h($grandChild['name']).'</span></a>';
                            $html .= '</li>';
                        }
                        
                        $html .= '</ul>';
                    }
                    
                    $html .= '</li>';
                }
                
                $html .= '</ul>';
            }
            
            $html .= '</li>';
        }
        
        return $html;
    }  
    
    protected function _renderMegaMenu($tree, $currentLanguage) {
        $html = '';
        
        foreach ($tree as $id => $node) {
            if (!empty($node['children'])) {
                // العنصر لديه أبناء - ننشئ القائمة الممتدة
                $html .= '<li class="parent dropdown">';
                $html .= '<a href="'.$this->_generateLink($currentLanguage, $id).'" class="dropdown-toggle" data-toggle="dropdown">';
                $html .= '<span class="menu-title">'.h($node['name']).'</span><b class="round-arrow"></b></a>';
                
                $html .= '<div class="dropdown-menu" style="width:580px">';
                $html .= '<div class="dropdown-menu-inner">';
                $html .= '<div class="row">';
                
                // تقسيم الأبناء إلى أعمدة (4 أعمدة كحد أقصى كمثال)
                $childrenChunks = array_chunk($node['children'], 4, true);
                
                foreach ($childrenChunks as $chunk) {
                    $html .= '<div class="mega-col" data-colwidth="6" data-widgets="wid-7">';
                    $html .= '<div class="mega-col-inner">';
                    
                    foreach ($chunk as $childId => $child) {
                        $html .= '<div class="magik-widget">';
                        $html .= '<div class="menu-title"><a href="'.$this->_generateLink($currentLanguage, $childId).'">'.h($child['name']).'</a></div>';
                        $html .= '<div class="widget-html">';
                        $html .= '<div class="widget-inner">';
                        
                        if (!empty($child['children'])) {
                            $html .= '<ul>';
                            $isFirst = true;
                            
                            foreach ($child['children'] as $grandChildId => $grandChild) {
                                $class = $isFirst ? 'first' : '';
                                $isFirst = false;
                                
                                $html .= '<li class="'.$class.'">';
                                $html .= '<a href="'.$this->_generateLink($currentLanguage, $grandChildId).'">';
                                $html .= '<span>'.h($grandChild['name']).'</span></a>';
                                $html .= '</li>';
                            }
                            
                            $html .= '</ul>';
                        }
                        // else {
                            // إذا لم يكن لدى الطفل أبناء، نضيف رابطًا فارغًا أو نتعامل معه حسب احتياجاتك
                            //$html .= '<ul><li><a href="#"><span>No items</span></a></li></ul>';
                        //}
                        
                        $html .= '</div></div></div>';
                    }
                    
                    $html .= '</div></div>';
                }
                
                $html .= '</div>'; // إغلاق row
                $html .= '</div>'; // إغلاق dropdown-menu-inner
                $html .= '</div>'; // إغلاق dropdown-menu
                $html .= '</li>';
            } else {
                // العنصر ليس لديه أبناء - ننشئ عنصر قائمة بسيط
                $html .= '<li class="">';
                $html .= '<a href="'.$this->_generateLink($currentLanguage, $id).'">';
                $html .= '<span class="menu-title">'.h($node['name']).'</span></a>';
                $html .= '</li>';
            }
        }
        
        return $html;
    }
    
    
    /**
     * Generate URL with language parameter
     * 
     * @param string $currentLanguage
     * @param int $categoryId
     * @return string URL
     */
    protected function _generateLink($currentLanguage, $categoryId) {
        return $this->Html->url(array(
            'controller' => 'categories',
            'action' => 'index',
            $currentLanguage,
            $categoryId,
            'lang' => $currentLanguage
        ));
    }
}
?>