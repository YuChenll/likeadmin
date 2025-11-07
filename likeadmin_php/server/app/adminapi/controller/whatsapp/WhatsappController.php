<?php
namespace app\adminapi\controller\whatsapp;

use app\adminapi\controller\BaseAdminController;
use app\adminapi\lists\whatsapp\WhatsappLists; // 引入列表类

class WhatsappController extends BaseAdminController
{
    /**
     * @notes 查询 whatsapp 表所有数据
     * @return \think\response\Json
     * @author 你的名字
     * @date 2025/11/05 15:00
     */
    public function getAllData()
    {
        // echo "路由进入";
        // 调用列表类的 lists() 方法，获取所有数据
        $allData = (new WhatsappLists())->lists();

        // 返回成功响应：提示文案 + 所有数据
        return $this->success('查询所有数据成功', $allData);
    }

    public function bindShop()
    {

        // 1. 接收前端 URL 参数（GET 请求），支持默认值为空，避免参数缺失报错
        $params = $this->request->get([
            'keyword' => '',          // 搜索关键词（默认空）
            'channel' => '',          // 渠道筛选（默认空）
        ]);

        $allData = (new WhatsappLists())->setId($params); 
        return $this->success('', $allData);

    }


}