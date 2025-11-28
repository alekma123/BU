<?php

namespace My\Test;

use Bitrix\Main\EventManager;

class EventHandlers
{
    public static function onBeforeProlog ()
    {
        EventManager::getInstance()->addEventHandler('crm', 'onAfterCrmLeadAdd', function (array $fields) {
            LeadListTable::add(['LEAD_ID' => $fields['ID']]);
            Logger::writeLog('Создан лид {ID}', ['ID' => $fields['ID']]);
        });
    }
}
