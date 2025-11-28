<?php

namespace My\Test;

use Bitrix\Main\Config\Option;
use Bitrix\Main\HttpRequest;
use Bitrix\Main\Request;
use CAdminTabControl;

class OptionsService
{
    private ?CAdminTabControl $tabControl = null;

    public function __construct (
        private readonly string $moduleId,
        private readonly array $tabs,
    )
    {
        $this->tabControl ??= new CAdminTabControl('tabControl', $this->tabs);
    }

    public function getOptionList (): array
    {
        return array_merge(...array_filter(
            array_column($this->tabs, 'OPTIONS'),
            fn ($v) => is_array($v) ? $v : []
        ));
    }

    public function saveOptions (Request|HttpRequest $request): void
    {
        foreach ($this->getOptionList() as [$key, $_, $defaultValue]) {
            if (!$key) {
                continue;
            }
            if ($request['Update']) {
                $value = $request->getPost($key);
                $value = is_array($value) ? implode(',', $value) : $value;

                Option::set($this->moduleId, $key, $value);
            }
            if ($request['default']) {
                Option::set($this->moduleId, $key, $defaultValue);
            }
        }
    }

    public function isUserHavePermissions (): bool
    {
        global $APPLICATION;

        $permissionRole = $APPLICATION->GetGroupRight($this->moduleId);

        return $permissionRole >= 'S';
    }

    public function renderOptionsForm (string $currentPage): void
    {
        $query = http_build_query(['mid' => $this->moduleId, 'lang' => LANG]);
        $this->tabControl->Begin();

        echo "<form action='$currentPage?$query' method='post'>";

        foreach (array_filter($this->tabs, fn ($t) => is_array($t['OPTIONS'])) as $tab) {
            $this->tabControl->BeginNextTab();
            __AdmSettingsDrawList($this->moduleId, $tab['OPTIONS']);
        }

        $this->tabControl->BeginNextTab();

        $this->tabControl->Buttons();

        $sessId = bitrix_sessid_post();

        echo "
            $sessId
            <input class='adm-btn-save' type='submit' name='Update' value='Применить' />
            <input type='submit' name='default' value='По умолчанию' />
            </form>
        ";

        $this->tabControl->End();
    }
}
