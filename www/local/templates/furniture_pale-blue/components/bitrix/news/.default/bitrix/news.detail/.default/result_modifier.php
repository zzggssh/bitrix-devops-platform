<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

if (!empty($arParams['CANONICAL_IBLOCK_ID']) && (int)$arParams['CANONICAL_IBLOCK_ID'] > 0 && !empty($arResult['ID'])) {
    if (CModule::IncludeModule('iblock')) {
        $propCode = trim((string)($arParams['CANONICAL_PROP_CODE'] ?? 'NEWS'));
        $filter = array(
            'IBLOCK_ID' => (int)$arParams['CANONICAL_IBLOCK_ID'],
            'ACTIVE' => 'Y',
            'PROPERTY_'.$propCode => $arResult['ID'],
        );
        $res = CIBlockElement::GetList(
            array(),
            $filter,
            false,
            array('nTopCount' => 1),
            array('ID','NAME')
        );
        if ($el = $res->Fetch()) {
            $arResult['CANONICAL_LINK'] = $el['NAME'];
        }
    }
}
