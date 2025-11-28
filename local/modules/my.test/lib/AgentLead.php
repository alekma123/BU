<?php

namespace My\Test;

use Bitrix\Main\Config\Option;

class AgentLead
{
    static function run ()
    {
        $n = Option::get("my.test", "agent-remove-n", 10);
        Logger::writeLog("Агент запущен. n = $n", []);

        $leads = LeadListTable::query()
            ->addOrder('ID', 'ASC')
            ->setLimit($n)
            ->addSelect('ID')
            ->fetchAll();

        foreach ($leads as $lead) {
            LeadListTable::delete($lead['ID']);
            Logger::writeLog('строкаа удалена {ID}', ['ID' => $lead['ID']]);
        }

        Logger::writeLog("Агент завершен.", []);

        return self::getAgentString();
    }

    public static function getAgentString ()
    {
        $className = self::class;

        return "\\$className::run();";
    }
}
