<?php
namespace app\adminapi\lists\whatsapp;

use app\adminapi\lists\BaseAdminDataLists;
use app\common\lists\ListsSearchInterface;
use app\adminapi\logic\whatsapp\WhatsappLogic;

class WhatsappLists extends BaseAdminDataLists implements ListsSearchInterface
{

    public function setSearch(): array
    {
        return [
            '=' => ['type', 'cid'],
            '%like%' => ['name']
        ];
    }
    public function lists(): array
    {
        return WhatsappLogic::getAllData($this->params);
    }

    public function setId($params = []): array
    {
        $whatsapplogic = new WhatsappLogic();
        return $whatsapplogic -> updateShopIdByAddress($params);
    }

    public function count(): int
    {
        return WhatsappLogic::count($this->params);
    }

}