<?php

use Bitrix\Main\Application;
use Bitrix\Main\EventManager;
use Bitrix\Main\Loader;
use My\Test\AgentLead;
use My\Test\EventHandlers;
use My\Test\LeadListTable;
use My\Test\Logger;
use Bitrix\Main\Type\DateTime;

class my_test extends CModule
{
    public $MODULE_ID          = 'my.test';
    public $MODULE_NAME        = "MyTest";
    public $MODULE_DESCRIPTION = "MyTest";
    public $PARTNER_NAME       = "Marina";
    public $PARTNER_URI        = "https://test.ru";

    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;

    private array $events;

    function __construct ()
    {
        $arModuleVersion = [];
        include_once __DIR__ . '/version.php';
        require_once $_SERVER['DOCUMENT_ROOT'] . '/local/modules/my.test/lib/LeadListTable.php';

        $this->MODULE_VERSION = (string)$arModuleVersion["VERSION"];
        $this->MODULE_VERSION_DATE = (string)$arModuleVersion["VERSION_DATE"];

        $this->events = [
            [
                'main',
                'OnBeforeProlog',
                'my.test',
                EventHandlers::class,
                'onBeforeProlog',
            ],
        ];
    }

    function AddMenuItem ($menuFile, $menuItem, $siteID, $pos = -1)
    {
        if (CModule::IncludeModule('fileman')) {
            $arResult = CFileMan::GetMenuArray($_SERVER["DOCUMENT_ROOT"] . $menuFile);
            $arMenuItems = $arResult["aMenuLinks"];
            $menuTemplate = $arResult["sMenuTemplate"];

            $bFound = false;
            foreach ($arMenuItems as $item) {
                if ($item[1] == $menuItem[1]) {
                    $bFound = true;
                }
            }

            if (!$bFound) {
                if ($pos < 0 || $pos >= count($arMenuItems)) {
                    $arMenuItems[] = $menuItem;
                } else {
                    for ($i = count($arMenuItems); $i > $pos; $i--) {
                        $arMenuItems[$i] = $arMenuItems[$i - 1];
                    }

                    $arMenuItems[$pos] = $menuItem;
                }

                CFileMan::SaveMenu([$siteID, $menuFile], $arMenuItems, $menuTemplate);
            }
        }
    }

    function DeleteMenuItem ($menuFile, $menuLink, $siteID)
    {
        if (CModule::IncludeModule("fileman")) {
            $arResult = CFileMan::GetMenuArray(Application::getDocumentRoot() . $menuFile);
            $arMenuItems = $arResult["aMenuLinks"];
            $menuTemplate = $arResult["sMenuTemplate"];

            foreach ($arMenuItems as $key => $item) {
                if ($item[1] == $menuLink) {
                    unset($arMenuItems[$key]);
                }
            }

            CFileMan::SaveMenu([$siteID, $menuFile], $arMenuItems, $menuTemplate);
        }
    }

    function getSiteInfo ()
    {
        $siteID = CSite::GetDefSite();

        return CSite::GetByID($siteID)->Fetch();
    }

    function InstallMenu ()
    {
        $siteInfo = $this->getSiteInfo();
        $arMenuItem = ['MyTest', $siteInfo["DIR"] . 'mytest/index.php', [], [], "IsModuleInstalled('my.test')"];
        $this->AddMenuItem($siteInfo["DIR"] . ".top.menu.php", $arMenuItem, $siteInfo["LID"]);
    }

    function UnInstallMenu ()
    {
        $siteInfo = $this->getSiteInfo();
        $this->DeleteMenuItem($siteInfo["DIR"] . ".top.menu.php", $siteInfo["DIR"] . 'mytest/index.php', $siteInfo["LID"]);
    }

    function InstallFiles ()
    {
        $from = $_SERVER["DOCUMENT_ROOT"] . "/local/modules/{$this->MODULE_ID}/install/components";
        $to = $_SERVER["DOCUMENT_ROOT"] . "/local/components/";
        CopyDirFiles($from, $to, true, true);

        return true;
    }

    function UnInstallFiles ()
    {
        DeleteDirFilesEx("/local/components/mytest/mycomponent");
        DeleteDirFilesEx(Logger::LOG_DIR);

        return true;
    }

    function InstallAgents ()
    {
        CAgent::AddAgent(
            name     : AgentLead::getAgentString(),
            module   : $this->MODULE_ID,
            interval : 3600,
            next_exec: DateTime::createFromTimestamp(time())->add('+1 hour'),
            user_id  : 1,
        );
    }

    function UnInstallAgents ()
    {
        CAgent::RemoveAgent(AgentLead::getAgentString());
    }

    function InstallEvents ()
    {
        foreach ($this->events as $payload) {
            EventManager::getInstance()->registerEventHandler(...$payload);
        }

        return true;
    }

    function UnInstallEvents ()
    {
        foreach ($this->events as $payload) {
            EventManager::getInstance()->unRegisterEventHandler(...$payload);
        }

        return true;
    }

    public function InstallDB ()
    {
        Loader::includeModule($this->MODULE_ID);

        if (!Application::getConnection()->isTableExists(LeadListTable::getTableName())) {
            My\Test\LeadListTable::getEntity()->createDbTable();
        }
    }

    public function UninstallDB ()
    {
        Loader::includeModule($this->MODULE_ID);

        $connection = Application::getInstance()->getConnection();

        if (Application::getConnection()->isTableExists(LeadListTable::getTableName())) {
            $connection->dropTable(LeadListTable::getTableName());
        }
    }

    function DoInstall ()
    {
        RegisterModule($this->MODULE_ID);
        $this->InstallEvents();
        $this->InstallDB();
        $this->InstallAgents();
        $this->InstallFiles();
        $this->InstallMenu();

        return true;
    }

    function DoUninstall ()
    {
        UnRegisterModule($this->MODULE_ID);
        $this->UnInstallEvents();
        $this->UninstallDB();
        $this->UnInstallAgents();
        $this->UnInstallFiles();
        $this->UnInstallMenu();

        return true;
    }
}
