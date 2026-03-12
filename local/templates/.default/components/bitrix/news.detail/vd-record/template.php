<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
	die();
}

use Bitrix\Main\Localization\Loc;

$this->setFrameMode(true);
?>

<div class="vc-section" id="record">
    <div class="vc-center">
        <div class="vc-section__header">
            <div class="vc-section__title"><?= Loc::getMessage('VD_RECORD_TITLE'); ?></div>
        </div>
        <div class="vc-section__content">
            <div id="record-component" data-doctor-id="<?= $GLOBALS['VD_SETTINGS']['doctor']; ?>"></div>
            <?php foreach($arResult["PROPERTIES"]["OPENINGHOURS"]["VALUE"] AS $key=>$val): ?>
                <div><?= $val; ?>  —  <?= $arResult["PROPERTIES"]["OPENINGHOURS"]["DESCRIPTION"][$key]; ?></div>
            <?php endforeach;?>
        </div>
    </div>
</div>
