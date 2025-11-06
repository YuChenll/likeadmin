<?php
namespace app\adminapi\logic\whatsapp;

use app\adminapi\model\WhatsappModel;

class WhatsappLogic
{
    // 查询所有数据（可加筛选条件）
    public static function getAllData($params = [])
    {
        $query = WhatsappModel::field('*');
        if (!empty($params['shop_id'])) {
            $query->where('shop_id', $params['shop_id']);
        }
        if (!empty($params['address'])) {
            $query->where('address', 'like', "%{$params['address']}%");
        }
        return $query->select()->toArray();
    }
    
    // 统计总条数
    // public static function count($params = [])
    // {
    //     $query = WhatsappModel::field('*');
    //     if (!empty($params['shop_id'])) {
    //         $query->where('shop_id', $params['shop_id']);
    //     }
    //     if (!empty($params['address'])) {
    //         $query->where('address', 'like', "%{$params['address']}%");
    //     }
    //     return $query->count();
    // }
}