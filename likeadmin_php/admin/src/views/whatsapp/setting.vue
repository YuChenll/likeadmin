<template>
    <div>
        <el-card class="!border-none" shadow="never">
            <el-form ref="formRef" class="mb-[-16px]" :model="queryParams" :inline="true">
                <el-form-item class="w-[280px]" label="店铺ID">
                    <el-input v-model="queryParams.keyword" clearable />
                </el-form-item> 
                <el-form-item class="w-[280px]" label="重定向域名">
                    <el-select v-model="queryParams.channel">
                        <el-option v-for="option in tableData" :key="option.url_address" :label="option.url_address" :value="option.url_address" />
                    </el-select>
                </el-form-item>
                <el-form-item>
                    <el-button type="primary" @click="bind_shop">绑定</el-button>

                </el-form-item>
            </el-form>
        </el-card>
        <el-table :data="tableData" stripe style="width: 100%" :empty-text="errorMsg || '暂无数据'">
            <!-- 序号列（自增） -->
            <el-table-column label="序号" type="index" width="200"></el-table-column>

            <!-- 数据列：绑定字段名，配置表头、宽度、对齐方式 -->
            <el-table-column label="店铺ID" prop="shop_id" width="400"></el-table-column>

            <el-table-column label="地址" prop="url_address" min-width="200"></el-table-column>

            <el-table-column label="创建时间" prop="create_time" width="200"></el-table-column>

            <el-table-column label="修改时间" prop="update_time" width="200"></el-table-column>

            <!-- 操作列（可选：编辑、删除等） -->
            <!-- <el-table-column label="操作" width="150">
                <template #default="scope">
                    <el-button size="mini" type="text" @click="handleEdit(scope.row)">编辑</el-button>
                    <el-button size="mini" type="text" text-color="#ff4d4f"
                        @click="handleDelete(scope.row)">删除</el-button>
                </template>
            </el-table-column> -->
        </el-table>

    </div>
</template>
<script lang="ts" setup name="consumerLists">
import { getUserList } from '@/api/consumer'
import { DomainName } from '@/enums/appEnums'
import { usePaging } from '@/hooks/usePaging'
import { getRoutePath } from '@/router'
// import axios from 'axios';
import request from '@/utils/request'
const queryParams = reactive({
    keyword: '',
    channel: '',
})
const tableData = ref<any[]>([]) // 存储 PHP 返回的数据
const isLoading = ref(false)    // 加载状态
const errorMsg = ref('')

const fetchDataFromPHP = async () => {
    isLoading.value = true
    errorMsg.value = ''
    try {
        // 发送 GET 请求到 PHP 接口（替换为你的 PHP 文件地址）
        const res = await request.get({ url: '/whatsapp.whatsapp/getAllData' })
        console.log(res)

        tableData.value = res // 保存数据到响应式变量
    } catch (error) {
        errorMsg.value = '接口请求失败，请检查网络或 PHP 脚本'
    } finally {
        isLoading.value = false
    }
}


async function bind_shop(){
    await request.get({
      url: '/whatsapp.whatsapp/bindShop', // 你的接口地址
      params: queryParams 
    });
    fetchDataFromPHP();
    queryParams.keyword = '';
    queryParams.channel = '';
}

fetchDataFromPHP()
</script>
