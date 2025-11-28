<?php

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");

$APPLICATION->IncludeComponent("mytest:mycomponent", "", []);

require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
