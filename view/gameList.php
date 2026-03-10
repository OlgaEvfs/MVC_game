<?php
    ob_start();
?>
<h2 class="homepage-title">Список игр</h2>
<?php
foreach ($gameList as $gameOne) {
    echo '<article class="articles-container">';
    echo '<h3>';
    echo '<a href="game?title='.$gameOne['title'].'">'.$gameOne['title'].'</a>';
    echo '</h3>';
    echo '<img src = "public/images/'.$gameOne['image'].'">';
    echo '<p><span class="blue">Developer(s):</span> '.$gameOne['developer'].'</p>';
    echo '<p><span class="blue">Genre:</span> '.$gameOne['genre'].'</p>';
    echo '<p><span class="blue">Release year:</span> '.$gameOne['release_year'].'</p>';
    echo '<p><span class="blue">Price:</span> '.$gameOne['price'].'</p>';
    echo '<p style="padding-top:10px;">';
    echo '<a href="game?title='.$gameOne['title'].'" role="button"> Подробнее &raquo;</a>';
    echo '</article>';
    echo '<div style="clear:both;"></div>';
}

?>

<?php
$content = ob_get_clean();
include 'view/templates/layout.php';
?>