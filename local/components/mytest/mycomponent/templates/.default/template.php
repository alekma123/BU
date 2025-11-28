<?php

$APPLICATION->IncludeComponent(
    'bitrix:main.ui.grid',
    '',
    [
        'GRID_ID'                   => $arResult['GRID_ID'],
        'COLUMNS'                   => $arResult['COLUMNS'],
        'ROWS'                      => $arResult['ROWS'],
        'NAV_OBJECT'                => $arResult['NAV'],
        'TOTAL_ROWS_COUNT'          => $arResult['NAV']->getRecordCount(),
        'CURRENT_PAGE'              => $arResult['NAV']->getCurrentPage(),
        'AJAX_MODE'                 => 'Y',
        'AJAX_ID'                   => \CAjax::getComponentID('bitrix:main.ui.grid', '', ''),
        'PAGE_SIZES'                => [
            ['NAME' => '5', 'VALUE' => '5'],
            ['NAME' => '10', 'VALUE' => '10'],
            ['NAME' => '20', 'VALUE' => '20'],
            ['NAME' => '50', 'VALUE' => '50'],
            ['NAME' => '100', 'VALUE' => '100']
        ],
        'AJAX_OPTION_JUMP'          => 'N',
        'SHOW_ROW_CHECKBOXES'       => false,
        'SHOW_CHECK_ALL_CHECKBOXES' => false,
        'SHOW_ROW_ACTIONS_MENU'     => false,
        'SHOW_GRID_SETTINGS_MENU'   => false,
        'SHOW_NAVIGATION_PANEL'     => true,
        'SHOW_TOP_NAVIGATION_PANEL' => false,
        'SHOW_PAGINATION'           => true,
        'SHOW_SELECTED_COUNTER'     => false,
        'SHOW_TOTAL_COUNTER'        => true,
        'SHOW_PAGESIZE'             => true,
        'SHOW_ACTION_PANEL'         => true,
        'ALLOW_COLUMNS_SORT'        => false,
        'ALLOW_COLUMNS_RESIZE'      => false,
        'ALLOW_HORIZONTAL_SCROLL'   => true,
        'ALLOW_SORT'                => true,
        'ALLOW_PIN_HEADER'          => false
    ]
);
