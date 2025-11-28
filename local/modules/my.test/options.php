<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\HttpApplication;
use Bitrix\Main\Loader;
use My\Test\OptionsService;

global $APPLICATION;

Loc::loadMessages(__FILE__);

$request = HttpApplication::getInstance()->getContext()->getRequest();
$moduleId = htmlspecialcharsbx($request['mid'] ? $request['mid'] : $request['id']);

Loader::includeModule($moduleId);

$service = new OptionsService($moduleId, [
    [
        'DIV'     => 'edit1',
        'TAB'     => 'My Test',
        'TITLE'   => 'My Test',
        'OPTIONS' => [
            [
                'agent-remove-n',
                'N',
                '10',
                ['text', 45, 50],
            ],
        ],
    ],
]);

if (!$service->isUserHavePermissions()) {
    $APPLICATION->AuthForm(Loc::getMessage('ACCESS_DENIED'));
}

if ($request->isPost() && check_bitrix_sessid()) {
    $service->saveOptions($request);
}

$service->renderOptionsForm($APPLICATION->GetCurPage());

?>
