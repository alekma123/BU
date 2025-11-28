<?php

namespace My\Test;

use Bitrix\Main\Diag;

class Logger
{
    const LOG_DIR      = '/local/modules/my.test/logs/';
    const MAX_LOG_SIZE = 0;

    public static function writeLog ($message, $data): void
    {
        if (!file_exists($_SERVER['DOCUMENT_ROOT'] . self::LOG_DIR)) {
            mkdir($_SERVER['DOCUMENT_ROOT'] . self::LOG_DIR);
        }

        $logName = static::LOG_DIR . date('Y-m-d') . '.log';
        $logger = new Diag\FileLogger($_SERVER['DOCUMENT_ROOT'] . $logName, self::MAX_LOG_SIZE);
        $logger->info("$message\n", $data);
    }
}
