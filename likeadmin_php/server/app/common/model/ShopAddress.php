<?php
namespace app\common\model; // 替换为实际模块命名空间

use app\common\model\BaseModel;
use DateTime;// 若继承框架基础模型

class ShopAddress extends BaseModel
{
    // 可选：若需自定义表名（一般无需，框架会自动推断）
    // protected $table = 'shop_address';

    // 可添加搜索器、获取器、关联方法等业务逻辑
    // 示例：搜索器-根据地址关键词筛选
    public function searchAddressAttr($query, $value)
    {
        if ($value) {
            $query->where('address', 'like', "%{$value}%");
        }
    }

    public function updateShopIdByAddress(string $address, string $shopId)
    {
        // date_default_timezone_set('Asia/Shanghai');
        // $currentTime = date('Y-m-d H:i:s', time());
        // 执行 UPDATE 语句：WHERE address = $address，SET shop_id = $shopId
        return $this->where('url_address', $address)
            ->update([
                'shop_id' => $shopId,
                // 'update_time' => $currentTime
            ]); // 返回受影响的行数（0 表示未匹配到数据，>0 表示修改成功）
    }

}