<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

if ($arParams['SET_SPECIALDATE'] === 'Y') {
    global $APPLICATION;
    $value = isset($arResult['SPECIALDATE']) && $arResult['SPECIALDATE'] !== '' ? $arResult['SPECIALDATE'] : '100';
    $APPLICATION->SetPageProperty('specialdate', $value);
}





