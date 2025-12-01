<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

if (!empty($arResult['CANONICAL_LINK'])) {
    global $APPLICATION;
    $APPLICATION->SetPageProperty('canonical', '<link rel="canonical" href="'.htmlspecialcharsbx($arResult['CANONICAL_LINK']).'">');
}





