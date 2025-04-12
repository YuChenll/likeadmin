<?php
function csvToArray($file) {
    $array = [];
    if (($handle = fopen($file['tmp_name'], 'r')) !== false) {
        $header = fgetcsv($handle); // 获取表头
        while (($data = fgetcsv($handle)) !== false) {
            $array[] = array_combine($header, $data); // 将表头和对应行数据合并
        }
        fclose($handle);
    }
    return $array;
}



// 检查是否上传了文件
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv1']) && isset($_FILES['csv2'])) {
    $array1 = csvToArray($_FILES['csv1']);
    $array2 = csvToArray($_FILES['csv2']);
    $priceArr = [];
    foreach ($array2 as $item) {
        $priceArr[$item['url']] =filter_var($item['price'], FILTER_SANITIZE_NUMBER_INT);
    }
//    echo '<pre>';
//    print_r($array1);
//    // 打印结果
//    echo '<pre>';
//    print_r($priceArr);

    foreach ($array1 as &$item) {
        if (isset($priceArr[$item['PageUrl']]) && !empty($priceArr[$item['PageUrl']])) {
            $item['Variant Price'] = $priceArr[$item['PageUrl']] / 100;
        }
        $item['Variant Compare At Price'] = $item['Variant Price'];
    }
//    echo '<pre>';
//    print_r($array1);exit;
    //生成csv表
    createCvs($array1);

}


function createCvs($array1) {
    // 获取表单数据
    $data = [];
    $data[] = ['Title', 'Body (HTML)', 'Vendor', 'Type', 'Variant Price', 'Variant Compare At Price', 'Collection',
        'Tags', 'Variant SKU', 'Gift Card', 'Published',
        'Option1 Name', 'Option1 Value', 'Option2 Name', 'Option2 Value', 'Image Src', 'PageUrl'];

    // 添加表头
    foreach ($array1 as $key => $value) {
        $data[] = [
            'Title' => $value['Title'],
            'Body (HTML)' => $value['Body (HTML)'],
            'Vendor' => $value['Vendor'],
            'Type' => $value['Type'],
            'Variant Price' => $value['Variant Price'],
            'Variant Compare At Price' => $value['Variant Compare At Price'],
            'Collection' => $value['Collection'],
            'Tags' => $value['Tags'],
            'Variant SKU' => $value['Variant SKU'],
            'Gift Card' => $value['Gift Card'],
            'Published' => $value['Published'],
            'Option1 Name' => $value['Option1 Name'],
            'Option1 Value' => $value['Option1 Value'],
            'Option2 Name' => $value['Option2 Name'],
            'Option2 Value' => $value['Option2 Value'],
            'Image Src' => $value['Image Src'],
            'PageUrl' => $value['PageUrl'],
            ];
    }
    // 设置 CSV 文件的文件名
    $filename = "data.csv";
    // 打开文件以写入
    $file = fopen($filename, 'w');
    // 将数据写入 CSV 文件
    foreach ($data as $row) {
        fputcsv($file, $row);
    }
    // 关闭文件
    fclose($file);
    // 下载 CSV 文件
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    readfile($filename);
    exit();
}