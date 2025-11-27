<form action="search" method="get">                           
    <button id="search-button" class="icon-search" type="submit"></button>
    <input id="search-text" type="text" name="q" placeholder="<?= at::search_for ?>..." />
    <select id="search-select" name="section">
        <?php
        foreach ($sections as $key => $section) {
            if ($section['search']) {
                echo '<option value="' . $key . '"';
                if ($key == Filter::$get['section']) {
                    echo ' selected';
                }
                echo '>' . $section['title'] . '</option>';
            }
        }
        ?>
    </select>                            
</form>