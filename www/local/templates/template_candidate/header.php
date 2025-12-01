<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <?php $APPLICATION->ShowHead(); ?>
    <title><?php $APPLICATION->ShowTitle(); ?></title>
    <link rel="stylesheet" href="<?= SITE_TEMPLATE_PATH ?>/template_styles.css" />
</head>
<body>
<div id="panel"><?php $APPLICATION->ShowPanel(); ?></div>
<header class="site-header">
    <div class="wrap">
        <a href="<?= SITE_DIR ?>" class="logo">Кандидат</a>
        <?php
        // Место для верхнего меню при необходимости
        ?>
    </div>
</header>
<main class="site-content wrap">
