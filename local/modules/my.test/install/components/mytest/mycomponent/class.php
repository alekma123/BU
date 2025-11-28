<?php

use Bitrix\Main\ErrorCollection;
use Bitrix\Main\Grid\Options as GridOptions;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\UI\PageNavigation;
use My\Test\LeadListTable;

class Items extends CBitrixComponent
{
    const GRID_ID = 'my_component';
    protected $errors;

    public function __construct ($component = null)
    {
        $this->errors = new ErrorCollection();

        parent::__construct($component);
    }

    public function executeComponent ()
    {
        Loader::includeModule("my.test");

        [$sort, $navigationParams] = $this->setupGrid();
        $pageNavigation = $this->setupNavigation($navigationParams);

        $this->arResult['GRID_ID'] = self::GRID_ID;
        $this->arResult['ROWS'] = $this->getData($pageNavigation);
        $this->arResult['COLUMNS'] = self::getGridColumns();
        $this->arResult['NAV'] = $pageNavigation;

        $this->includeComponentTemplate();
    }

    public function onIncludeComponentLang ()
    {
        $this->includeComponentLang(basename(__FILE__));
        Loc::loadMessages(__FILE__);
    }

    static function getGridColumns (): array
    {
        return [
            ['id' => 'ID', 'name' => Loc::getMessage('ID'), 'default' => true, 'width' => '24'],
            ['id' => 'TITLE', 'name' => Loc::getMessage('TITLE'), 'default' => true, 'width' => '224'],
        ];
    }

    private function getData ($pageNavigation): array
    {
        $arData = LeadListTable::getList([
            'select'      => ['LEAD_TITLE' => 'LEAD.TITLE', 'ID'],
            'offset'      => $pageNavigation->getOffset(),
            'limit'       => $pageNavigation->getLimit(),
            'count_total' => true,
        ]);

        $pageNavigation->setRecordCount($arData->getCount());
        $list = [];

        while ($elem = $arData->fetch()) {
            $data['ID'] = $elem['ID'];
            $data['TITLE'] = $elem['LEAD_TITLE'];

            $list[] = ['data' => $data];
        }

        return $list;
    }

    private function setupGrid (): array
    {
        $gridOptions = new GridOptions(self::GRID_ID);

        return [
            $gridOptions->GetSorting(['sort' => ['ID' => 'DESC']]),
            $gridOptions->GetNavParams(),
        ];
    }

    private function setupNavigation ($navigationParams): object
    {
        $pageNavigation = new PageNavigation(self::GRID_ID);
        $pageNavigation->allowAllRecords(true)
            ->setPageSize($navigationParams['nPageSize'])
            ->initFromUri();

        return $pageNavigation;
    }

}
