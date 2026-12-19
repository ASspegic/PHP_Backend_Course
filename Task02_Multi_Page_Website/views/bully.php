<?php
/** @var string $url */
$is_image = $url == "/bully/image";
$is_info = $url == "/bully/info";
?>

<h1>BULLY</h1>

<ul class="nav nav-pills">
    <li class="nav-item">
        <a class="nav-link <?= $is_image ? "active" : "" ?>" href="/bully/image">
            Picture
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link <?= $is_info ? "active" : "" ?>" href="/bully/info">
            Description
        </a>
    </li>
</ul>

<div class="album-container">
    <?php
    if ($is_image) {
        require "bully_image.php";
    } elseif ($is_info) {
        require "bully_info.php";
    }
    ?>
</div>