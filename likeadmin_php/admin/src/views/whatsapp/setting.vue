<template>
    <div>
        <el-card class="!border-none" shadow="never">
            <el-form ref="formRef" class="mb-[-16px]" :model="queryParams" :inline="true">
                <el-form-item class="w-[280px]" label="店铺ID">
                    <el-input
                        v-model="queryParams.keyword"

                        clearable
                        @keyup.enter="resetPage"
                    />
                </el-form-item>
                <el-form-item class="w-[280px]" label="重定向域名">
                    <el-select v-model="queryParams.channel">
                        <el-option
                            v-for="(item, key) in DomainName"
                            :key="key"
                            :label="item"
                            :value="key"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item>
                    <el-button type="primary" @click="resetPage">绑定</el-button>
                    
                </el-form-item>
            </el-form>
        </el-card>
        <!-- <el-card class="!border-none mt-4" shadow="never">
            <el-table size="large" v-loading="pager.loading" :data="pager.lists">
                <el-table-column label="头像" min-width="100">
                    <template #default="{ row }">
                        <el-avatar :src="row.avatar" :size="50" />
                    </template>
                </el-table-column>
                <el-table-column label="昵称" prop="nickname" min-width="100" />
                <el-table-column label="账号" prop="account" min-width="120" />
                <el-table-column label="手机号码" prop="mobile" min-width="100" />
                <el-table-column label="注册来源" prop="channel" min-width="100" />
                <el-table-column label="注册时间" prop="create_time" min-width="120" />
                <el-table-column label="操作" width="120" fixed="right">
                    <template #default="{ row }">
                        <el-button v-perms="['user.user/detail']" type="primary" link>
                            <router-link
                                :to="{
                                    path: getRoutePath('user.user/detail'),
                                    query: {
                                        id: row.id
                                    }
                                }"
                            >
                                详情
                            </router-link>
                        </el-button>
                    </template>
                </el-table-column>
            </el-table>
            <div class="flex justify-end mt-4">
                <pagination v-model="pager" @change="getLists" />
            </div>
        </el-card> -->
    </div>
</template>
<script lang="ts" setup name="consumerLists">
import { getUserList } from '@/api/consumer'
import { DomainName } from '@/enums/appEnums'
import { usePaging } from '@/hooks/usePaging'
import { getRoutePath } from '@/router'
import axios from 'axios';
const queryParams = reactive({
    keyword: '',
    channel: '',
    create_time_start: '',
    create_time_end: ''
})
const tableData = ref<any[]>([]) // 存储 PHP 返回的数据
const isLoading = ref(false)    // 加载状态
const errorMsg = ref('')     

const fetchDataFromPHP = async () => {
  isLoading.value = true
  errorMsg.value = ''
  try {
    // 发送 GET 请求到 PHP 接口（替换为你的 PHP 文件地址）
    const response = await axios.get('http://127.0.0.1:9999/adminapi/whatsapp.whatsapp/getAllData')
    const res = response.data

    if (res.code === 200) {
      tableData.value = res.data // 保存数据到响应式变量
    } else {
      errorMsg.value = res.msg // 显示错误信息
    }
  } catch (error) {
    errorMsg.value = '接口请求失败，请检查网络或 PHP 脚本'
  } finally {
    isLoading.value = false
  }
}

const { pager, getLists, resetPage, resetParams } = usePaging({
    fetchFun: getUserList,
    params: queryParams
})
onActivated(() => {
    getLists()
})
fetchDataFromPHP()
getLists()
</script>
