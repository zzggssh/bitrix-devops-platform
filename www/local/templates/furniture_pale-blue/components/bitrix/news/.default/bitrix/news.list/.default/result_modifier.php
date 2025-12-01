<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

if ($arParams['SET_SPECIALDATE'] === 'Y' && !empty($arResult['ITEMS'])) {
    $first = reset($arResult['ITEMS']);
    if (!empty($first['ACTIVE_FROM'])) {
        $arResult['SPECIALDATE'] = $first['ACTIVE_FROM'];
    } elseif (!empty($first['DISPLAY_ACTIVE_FROM'])) {
        $arResult['SPECIALDATE'] = $first['DISPLAY_ACTIVE_FROM'];
    }
}





