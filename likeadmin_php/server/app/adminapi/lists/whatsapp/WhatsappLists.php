<?php
namespace app\adminapi\lists\whatsapp;

use app\adminapi\lists\BaseLists;
use app\adminapi\logic\whatsapp\WhatsappLogic;

class WhatsappLists extends BaseLists
{
    public function lists()
    {
        return WhatsappLogic::getAllData($this->params);
    }

    // public function count()
    // {
    //     return WhatsappLogic::count($this->params);
    // }
}