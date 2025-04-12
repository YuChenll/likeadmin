<?php

// Luminati 代理信息
$proxy = 'brd.superproxy.io:22225'; // 代理服务器地址和端口
$username = 'brd-customer-hl_1c3a3138-zone-residential_pc'; // Luminati 用户名
$password = 'wl7hgel82gbm'; // Luminati 密码
$sessionId = 'session_' . rand(100000, 999999) . time(); // 会话 ID，用于保持会话
//$cookie = "localization=US; n_u=94c8ff37baff2dd869457e3e8cf1589e; lp_url={%22landingPageHtml%22:%22https://www.beautywellshop.com/%22%2C%22occurredAt%22:1726026989632}; _cmp_a=%7B%22purposes%22%3A%7B%22a%22%3Atrue%2C%22p%22%3Atrue%2C%22m%22%3Atrue%2C%22t%22%3Atrue%7D%2C%22display_banner%22%3Afalse%7D; r_b_in=1; r_b_ined=1; __cf_bm=pegh.K45McFoYLWeXdH_7yN4rIQV6jRQ._RAQkTkFxY-1726190757-1.0.1.1-qVMflRBBQyBmFGsQpf_Ko9YPZCnFotoFbOzcFcNYTmCRmJS5oopMLHI3A63QBWu88gIsh4conJvblG30lqzZcA; f_ds_info.sig=nyw104rVCr7foMaE9uSmESmQgHuX4TQjUTUrJtQZb-g; store_id=1715754251949; store_id.sig=Tlz9C9TlLGBEtqrOAmrdwraRfH2MSpwvUcJP4J1Kda0; merchant_id=2400905137; merchant_id.sig=xhVMSyG5xxdNRdZrZ_FySm2-n7qF7SIBNk1cHLPiAPk; currency_code=USD; currency_code.sig=nEGddW1-E-8oJfI_Pm_5XNzC2sMi1n3aVzZ3v01csyY; lang=en; lang.sig=HPZEXM6qRQA3fl9QF0Gl5KM_KZ7FwUtDpVV9UEUrrek; addressLang=en; addressLang.sig=fZhLaUxh_564Gt_Ygb8agf56cVb1lYYp6NMpk7wfgaM; userSelectLocale=en; userSelectLocale.sig=xaWhkiDLccJKOWtBx98z0KVVx7o_iP0WoEYPBrEqJCw; store_block_region_status=0; s_id=74B2C978257EFA2BCD42E7F656B6C647; s_id.sig=fe2120659a686679879ca0ad5827bcce; t_cart=0c0807cd3df646f983634d60f37e87a4; t_cart.sig=f251286adf9e0caee9eccc5ca76aa2b2; t_cart.dta=c101a85806c197f3; JSESSIONID=7F29762EC5E338B3A420D155A51A3E8D; tsao=65af858f-a8c8-4eff-b2b1-998ee1f65f11#cd91362fb2d1b3e9; n_sess={"session_id":"128bf451-dde2-44c7-8e3a-5373ebd796a6","created_at":1726190802294,"last_session_id":"","session_create_type":101}; log_session_id=2f48fb89-3c59-43a6-81f9-5b9d7519cf44; f_ds_info=Ec2nbmw3TQi39VqJUMmXY5/LrH2FpAmN4ERxO0NATYSfwkcGmtwwIpXmQeVXRX69YEZKj5kOO+OxU5eNBLt8HQ==; __cf_bm=_.xOsdFWlHMRKF7.czhMm0RjLEyl7qetlpq0j_Xc.os-1726191057-1.0.1.1-fwW.f5z5xQxDIrEUgagTgFg71J2qSmzzABJkD4_Iwr81U6yUpkrGgP7cZ36_bqhuV8erDoH0xmv7CEBwMO.bOQ";


$proxyPool = [
    'https://www.beautywellshop.com/collections/bras',
    'https://www.beautywellshop.com/products/shaping-push-up-comfy-wireless-bra',
    'https://www.beautywellshop.com/products/workout-fitness-long-sleeve-shrug-trousers-crop-tops-suit',
    'https://www.beautywellshop.com/1715754251949/checkouts/c2c4a664b47389f8859675a36394a385?buyScence=detail',
    'https://www.beautywellshop.com/products/underwireless-bra',
    'https://www.beautywellshop.com/collections/bras?page_num=2',
    'https://www.beautywellshop.com/pages/about-us',
    'https://www.beautywellshop.com/pages/order-tracking'
    // 添加更多的代理 IP
];
$url = $proxyPool[array_rand($proxyPool)];

// 初始化 cURL 会话
$ch = curl_init();

//$url = 'https://api.ipify.org?format=json'; // 使用 ipify.org 获取 IP 地址
curl_setopt($ch, CURLOPT_URL, $url);

// 设置代理服务器
curl_setopt($ch, CURLOPT_PROXY, $proxy);

// 设置代理认证信息
curl_setopt($ch, CURLOPT_PROXYUSERPWD, "$username-session-$sessionId:$password");

// 启用 cookies
$cookie = 'localization=US; n_u=94c8ff37baff2dd869457e3e8cf1589e; lp_url={%22landingPageHtml%22:%22https://www.beautywellshop.com/%22%2C%22occurredAt%22:1726026989632}; _cmp_a=%7B%22purposes%22%3A%7B%22a%22%3Atrue%2C%22p%22%3Atrue%2C%22m%22%3Atrue%2C%22t%22%3Atrue%7D%2C%22display_banner%22%3Afalse%7D; r_b_in=1; r_b_ined=1; __cf_bm=pegh.K45McFoYLWeXdH_7yN4rIQV6jRQ._RAQkTkFxY-1726190757-1.0.1.1-qVMflRBBQyBmFGsQpf_Ko9YPZCnFotoFbOzcFcNYTmCRmJS5oopMLHI3A63QBWu88gIsh4conJvblG30lqzZcA; f_ds_info.sig=nyw104rVCr7foMaE9uSmESmQgHuX4TQjUTUrJtQZb-g; store_id=1715754251949; store_id.sig=Tlz9C9TlLGBEtqrOAmrdwraRfH2MSpwvUcJP4J1Kda0; merchant_id=2400905137; merchant_id.sig=xhVMSyG5xxdNRdZrZ_FySm2-n7qF7SIBNk1cHLPiAPk; currency_code=USD; currency_code.sig=nEGddW1-E-8oJfI_Pm_5XNzC2sMi1n3aVzZ3v01csyY; lang=en; lang.sig=HPZEXM6qRQA3fl9QF0Gl5KM_KZ7FwUtDpVV9UEUrrek; addressLang=en; addressLang.sig=fZhLaUxh_564Gt_Ygb8agf56cVb1lYYp6NMpk7wfgaM; userSelectLocale=en; userSelectLocale.sig=xaWhkiDLccJKOWtBx98z0KVVx7o_iP0WoEYPBrEqJCw; store_block_region_status=0; s_id=74B2C978257EFA2BCD42E7F656B6C647; s_id.sig=fe2120659a686679879ca0ad5827bcce; t_cart=0c0807cd3df646f983634d60f37e87a4; t_cart.sig=f251286adf9e0caee9eccc5ca76aa2b2; JSESSIONID=7F29762EC5E338B3A420D155A51A3E8D; tsao=65af858f-a8c8-4eff-b2b1-998ee1f65f11#cd91362fb2d1b3e9; n_sess={"session_id":"128bf451-dde2-44c7-8e3a-5373ebd796a6","created_at":1726190802294,"last_session_id":"","session_create_type":101}; log_session_id=2f48fb89-3c59-43a6-81f9-5b9d7519cf44; f_ds_info=Ec2nbmw3TQi39VqJUMmXY5/LrH2FpAmN4ERxO0NATYSfwkcGmtwwIpXmQeVXRX69YEZKj5kOO+OxU5eNBLt8HQ==; __cf_bm=Z2BERmrPmJ1U_St3_2rYCMMMAUlK96GjdG4ffMPTU3Q-1726191066-1.0.1.1-cur9RGRsluJ0DxJrOOJkUqs3HlD0aWhyxz4no_zHHUuK7fHVxm.6dMtvInd5tp8LzYL0dnqNIjL6AMRuafLz5w';
curl_setopt($ch, CURLOPT_COOKIE, $cookie);

// 设置 Accept 头信息
curl_setopt($ch, CURLOPT_HTTPHEADER,
    array(
        'Accept:  */*',
        'accept-encoding:gzip, deflate, br, zstd',
        'accept-language: zh-CN,zh;q=0.8,zh-TW;q=0.7,zh-HK;q=0.5,en-US;q=0.3,en;q=0.2',
        'Accept-Charset: UTF-8',
        'origin:https://www.beautywellshop.com',
        'Alt-Used:www.beautywellshop.com',
        'Cookie:__cf_bm=5MU9fhcd3Rm66IDlMSRmYFiW8wLC5x3cupPGWxQMiqk-1726199430-1.0.1.1-vEyEEtMctQeIpm14AYb0eHU04xuk_gZdF8r563Ah1hg54EGNi7LXfW0ASIma7mxpPjdyYcyGjs6AJU.Hyv60Mw; n_u=4420d3731b4c45d115b890386a1acb1e; f_ds_info=Ec2nbmw3TQi39VqJUMmXY5/LrH2FpAmN4ERxO0NATYSfwkcGmtwwIpXmQeVXRX69YEZKj5kOO+OxU5eNBLt8HQ==; f_ds_info.sig=nyw104rVCr7foMaE9uSmESmQgHuX4TQjUTUrJtQZb-g; store_id=1715754251949; store_id.sig=Tlz9C9TlLGBEtqrOAmrdwraRfH2MSpwvUcJP4J1Kda0; merchant_id=2400905137; merchant_id.sig=xhVMSyG5xxdNRdZrZ_FySm2-n7qF7SIBNk…k7wfgaM; userSelectLocale=en; userSelectLocale.sig=xaWhkiDLccJKOWtBx98z0KVVx7o_iP0WoEYPBrEqJCw; store_block_region_status=0; n_sess={"session_id":"93f303de-2844-4cb8-b77b-cf4da1742130","created_at":1726199428127,"last_session_id":"","session_create_type":101}; _cmp_a=%7B%22purposes%22%3A%7B%22a%22%3Atrue%2C%22p%22%3Atrue%2C%22m%22%3Atrue%2C%22t%22%3Atrue%7D%2C%22display_banner%22%3Afalse%7D; lp_url={%22landingPageHtml%22:%22https://www.beautywellshop.com/collections/bras%22%2C%22occurredAt%22:1726199440691}'
    )
);


// 设置其他 cURL 选项
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

// 执行 cURL 请求
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo date('Y-m-d H:i:s') . ' - Error: ' . curl_error($ch) . "\n";
} else {
    var_dump(' - Response: ' . $response);
}

// 记录日志
//// 日志文件路径
//$logFile = 'access2.log';
//file_put_contents($logFile, $logMessage, FILE_APPEND);

// 关闭 cURL 会话
curl_close($ch);

