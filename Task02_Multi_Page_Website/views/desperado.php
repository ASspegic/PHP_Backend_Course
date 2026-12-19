<?php
/** @var string $url */
$is_image = $url == "/desperado/image";
$is_info = $url == "/desperado/info";
?>

<h1>Desperado</h1>

<ul class="nav nav-pills">
    <li class="nav-item">
        <a class="nav-link <?= $is_image ? "active" : "" ?>" href="/desperado/image">
            Picture
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?= $is_info ? "active" : "" ?>" href="/desperado/info">
            Description
        </a>
    </li>
</ul>

<div class="album-container">
    <?php
    if ($is_image) {
        require "desperado_image.php";
    } elseif ($is_info) {
        require "desperado_info.php";
    }
    ?>
</div>