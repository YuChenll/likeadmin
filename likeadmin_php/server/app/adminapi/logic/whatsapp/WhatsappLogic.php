<?php
namespace app\adminapi\logic\whatsapp;

// 1. 修正命名空间（ShopAddress模型的命名空间需与实际文件路径一致）
// 假设模型文件路径是 app/common/model/ShopAddress.php，则命名空间为 app\common\model
use app\common\model\ShopAddress; 

class WhatsappLogic
{
    // 查询所有数据（可加筛选条件）
    public static function getAllData($params = [])
    {
        // 2. 模型调用保持不变（框架会自动映射到 shop_address 表）
        $query = ShopAddress::field('*');
        
        // 筛选条件按需保留/调整（确保字段名与数据库表一致）
        if (!empty($params['shop_id'])) {
            $query->where('shop_id', $params['shop_id']);
        }
        if (!empty($params['address'])) {
            $query->where('address', 'like', "%{$params['address']}%");
        }
        
        // 3. 补充空数据处理（避免无数据时返回 null，前端报错）
        $result = $query->select();
        return $result->isEmpty() ? [] : $result->toArray();
    }
}