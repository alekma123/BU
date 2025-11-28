<?php

namespace My\Test;

use Bitrix\Main\Entity\DataManager;
use Bitrix\Main\Entity\IntegerField;
use Bitrix\Main\Entity\ReferenceField;
use Bitrix\Main\ORM\Query\Join;

class LeadListTable extends DataManager
{
    public static function getTableName ()
    {
        return 'bu_lead_list';
    }

    public static function getMap ()
    {
        return [
            (new IntegerField('ID'))
                ->configurePrimary(true)
                ->configureAutocomplete(true),

            (new IntegerField('LEAD_ID'))
                ->configureRequired(true),

            (new ReferenceField(
                'LEAD',
                'Bitrix\Crm\LeadTable',
                Join::on('this.LEAD_ID', 'ref.ID')
            )),
        ];
    }
}
