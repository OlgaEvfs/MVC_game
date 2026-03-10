<?php
    ob_start();

    echo '<article class="articles-container">';
    echo '<h3 class="blue">'.$game['title'].'</h3>';
    echo '<img src = "public/images/'.$game['image'].'">';
    echo '<p><span class="blue">Developer(s):</span> '.$game['developer'].'</p>';
    echo '<p><span class="blue">Genre:</span> '.$game['genre'].'</p>';
    echo '<p><span class="blue">Release year:</span> '.$game['release_year'].'</p>';
    echo '<p><span class="blue">Price:</span> '.$game['price'].'</p>';
    echo '<p><span class="blue">Описание:</span> '.$game['description'].'</p>';
    echo '<p style="padding-top:10px;">';
    echo '<a href="games" role="button"> Back &raquo;</a>';
    echo '</p>';
    echo '</article>';


    echo '<div style="clear:both;"></div>';

    $content = ob_get_clean();

include 'view/templates/layout.php';