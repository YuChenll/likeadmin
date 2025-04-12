<?php

ini_set('memory_limit', '1024M');

// $str = "\u05e9\u05d7\u05d5\u05e8";  
// $decodedStr = json_decode('"'.$str.'"');  
// echo $decodedStr;die;

/**
 * 过滤掉没有闭合标签的html内容
 *
 * @param [string] $html
 * @return sring
 */

function formatSingleHtml($html)
{
    // 创建一个DOMDocument对象
    $dom = new DOMDocument();
    // 设置字符编码为UTF-8
    $dom->encoding = 'UTF-8';
    // 忽略错误和警告
    libxml_use_internal_errors(true);
    // 加载HTML内容
    $dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
    // 恢复错误和警告处理
    libxml_clear_errors();
    libxml_use_internal_errors(false);

    // 获取body元素
    $body = $dom->getElementsByTagName('body')->item(0);
    if ($body) {
        // 创建一个新的DOMDocument对象
        $newDom = new DOMDocument();
        // 设置字符编码为UTF-8
        $newDom->encoding = 'UTF-8';
        // 将body内的HTML复制到新的DOMDocument对象中
        foreach ($body->childNodes as $node) {
            $newDom->appendChild($newDom->importNode($node, true));
        }
        // 返回修复后的HTML内容
        return str_replace("\n", "", $newDom->saveHTML());
        // return $newDom->saveHTML();
    }
    return ''; // 如果没有body标签，则返回空字符串
}


// 读取原始CSV文件
$originalFile = 'template.csv';
$csvData = array_map('str_getcsv', file($originalFile));

$string = 'Title,Body (HTML),Vendor,Type,Variant Price,Variant Compare At Price,Collection,Tags,Variant SKU,Gift Card,Published,Option1 Name,Option1 Value,Option2 Name,Option2 Value,Option3 Name,Option3 Value,Variant Grams,Variant Inventory Tracker,Variant Weight Unit,Variant Requires Shipping,Variant Taxable,Variant Barcode,Image Src,Image Alt Text,SEO Title,SEO Description,Google Shopping / Google Product Category,Google Shopping / Gender,Google Shopping / Age Group,Google Shopping / MPN,Google Shopping / AdWords Grouping,Google Shopping / AdWords Labels,Google Shopping / Condition,Google Shopping / Custom Product,Google Shopping / Custom Label 0,Google Shopping / Custom Label 1,Google Shopping / Custom Label 2,Google Shopping / Custom Label 3,Google Shopping / Custom Label 4,Variant Image,Variant Tax Code,Cost per item,Image Position,Handle,Variant Inventory Qty,Variant Inventory Policy,Variant Fulfillment Service,Variant Image';

$newCsvData[] = explode(',', $string);
//var_dump($csvData);exit;
//***************************

foreach ($csvData as $k => &$v) {
if(!isset($v[23])) {
// var_dump($k);exit;
}
    //将标题title 给新数组
    if ($v[0] == 'Title') {
        continue;
    }
    //拿到 color值  img值  Variant Image值
    if (empty($v[41])) {
        $v[41] = explode('###', $v[23])[0] ?? '';
    }
}

//找到图片是12 或者 是14
$colorKey = '0';
if (isset($csvData[1][11]) && !empty($csvData[1][11])) {
    if ($csvData[1][11] == 'Color') {
        $colorKey = '12';
    }
}
if (isset($csvData[1][13]) && !empty($csvData[1][13])) {
    if ($csvData[1][13] == 'Color') {
        $colorKey = '14';
    }
}



//逻辑 一.根据图片合并,将tag拼接
$csvDataGroup = [];
foreach ($csvData as $row) {
    $csvDataGroup[$row[23]][] = $row; //23是图片
}
$csvData = [];
$i = 0;
foreach ($csvDataGroup as $k => $v) {
    //合并专辑依据的字段名，与上面保持一致
    if ($k == 'Image Src') {
        $i++;
        $csvData[$i] = $v[0];
        continue;
    }
    //将标题没有重复标题的数据 给新数组
    if (count($v) == 1) {
        $i++;
        $csvData[$i] = $v[0];
        continue;
    }
    //拿到 color值  img值  Variant Image值
    $Tag  = [];
    foreach ($v as &$vv) {
        $Tag[] = $vv[6]; //tag
    }
    foreach ($v as $value) {
        $i++;
        $csvData[$i] = $value;
        //将专辑合并
        $vvTag = $value[6];
        foreach ($Tag as $itemTag) {
            if ($itemTag == $value[6]) {
                continue;
            }
            $vvTag = $vvTag . '###' . $itemTag;
        }
        $csvData[$i][6] = $vvTag;
    }
}
$csvData = array_values($csvData);



//逻辑二 根据图片合并
$csvDataGroupTwo = [];
foreach ($csvData as $row) {
    $csvDataGroupTwo[$row[23]] = $row;
}
$csvDataGroupTwo = array_values($csvDataGroupTwo);
//var_dump($csvDataGroupTwo);exit;


// 逻辑三 根据Type合并  拼接 颜色 图片 Variant_Image
$csvDataGroupThree = [];
foreach ($csvDataGroupTwo as $row) {
    $csvDataGroupThree[$row[3]][] = $row;
}

$csvData_new = [];
$i = 0;
foreach ($csvDataGroupThree as $k => $v) {
    //将标题title 给新数组
    if ($k == 'Type') {
        $i++;
        $csvData_new[$i] = $v[0];
        continue;
    }
    //将标题没有重复标题的数据 给新数组
    if (count($v) == 1) {
        $i++;
        $csvData_new[$i] = $v[0];
        continue;
    }
    //拿到 color值  img值  Variant Image值
    $Color = $Img = $Variant_Image = [];
    foreach ($v as &$vv) {
        $Color[] = $vv[$colorKey];
        $Img[] = $vv[23];
        $Variant_Image[] = explode('###', $vv[23])[0];
        if (empty($vv[41])) {
            $vv[41] = explode('###', $vv[23])[0];
        }
    }
    //将ID没有重复数据 给新数据

    foreach ($v as $value) {
        $i++;
        $csvData_new[$i] = $value;
        //将color放去
        $vvColor = $value[$colorKey];
        foreach ($Color as $itemColor) {
            if ($itemColor == $value[$colorKey]) {
                continue;
            }
            $vvColor = $vvColor . '###' . $itemColor;
        }
        $csvData_new[$i][$colorKey] = $vvColor;

        //将 img 放去
        $vvImg = $value[23];
        foreach ($Img as $itemImg) {
            if ($itemImg == $value[23]) {
                continue;
            }
            $vvImg = $vvImg . '###' . $itemImg;
        }
        $csvData_new[$i][23] = $vvImg;

        //将 virimg 放去
        $vvVariant_Image = $value[41];
        foreach ($Variant_Image as $itemVariant_Image) {
            if ($itemVariant_Image == $value[41]) {
                continue;
            }
            $vvVariant_Image = $vvVariant_Image . '###' . $itemVariant_Image;
        }
            $csvData_new[$i][41] = $vvVariant_Image;
    }

}
$csvData_new = array_values($csvData_new);
// var_dump($csvData_new);exit;

// 循环处理每一行数据
foreach ($csvData_new as $k => $row) {
    if ($k >= 1) {
        // 根据实际情况调整字段索引
        $option1Values = array_values(array_filter(array_unique(explode('###', $row[12])))); // 切割Option1 Value字段
        $option2Values = array_values(array_filter(array_unique(explode('###', $row[14])))); // 切割Option2 Value字段
        $option3Values = array_values(array_filter(array_unique(explode('###', $row[16])))); // 切割Option3 Value字段
        $imageSrcs = array_values(array_filter(array_unique(explode('###', $row[23])))); // 切割Image Src字段
        $variantImage = array_values(array_filter(array_unique(explode('###', $row[41])))); // 切割Variant Image字段

        // 获取Option1 Value和Option2 Value的排列组合
        $combination = array();
        if (!empty($option1Values)) {
            foreach ($option1Values as $option1Value) {
                if (!empty($option2Values)) {
                    foreach ($option2Values as $option2Value) {
                        // 解析Unicode字符串
                        $option2Value = json_decode('"'.$option2Value.'"');
                        // 创建新的行数据
                        $combination[] = [
                            $option1Value, // Option1 Value
                            $option2Value, // Option2 Value
                        ];
                    }
                } else {
                    $combination[] = [$option1Value];
                }
            }
        }

        $imageCombination = array();
        if (!empty($variantImage)) {
            foreach ($variantImage as $variantImageValue) {
                if (!empty($option2Values)) {
                    foreach ($option2Values as $option2Value) {
                        // 解析Unicode字符串
                        $option2Value = json_decode('"'.$option2Value.'"');
                        // 创建新的行数据
                        $imageCombination[] = [
                            $variantImageValue, // Variant Image
                            $option2Value, // Option2 Value
                        ];
                    }
                } else {
                    $imageCombination[] = [$variantImageValue];
                }
            }
        }

        // 获取切割后的数量
//        var_dump([$option3Values, $imageSrcs,$combination]);exit;

        $count = max(count($option3Values), count($imageSrcs), count($combination));
        if (!empty($row[1])) {
            $formattedHtml = formatSingleHtml($row[1]); // 处理Body (HTML)字段
        }

        // 根据切割后的数量创建新的行数据
        for ($i = 0; $i < $count; $i++) {
            $newRow = [
                ($i === 0) ? $row[0] : '', // Title
                ($i === 0) ? $formattedHtml : '', // Body (HTML)
                ($i === 0) ? $row[2] : '', // Vendor
                ($i === 0) ? $row[3] : '', // Type
                $row[4], // Variant Price
                $row[5], // Variant Compare At Price
                ($i === 0) ? $row[6] : '', // Collection
                ($i === 0) ? $row[7] : '', // Tags
                $row[8].$i, // Variant SKU
                ($i === 0) ? $row[9] : '', // Gift Card
                ($i === 0) ? $row[10] : '', // Published
                ($i === 0) ? $row[11] : '', // Option1 Name
                isset($combination[$i][0]) ? $combination[$i][0] : '', // Option1 Value
                ($i === 0) ? $row[13] : '', // Option2 Name
                isset($combination[$i][1]) ? $combination[$i][1] : '', // Option2 Value
                ($i === 0) ? $row[15] : '', // Option3 Name
                ($i < count($option3Values)) ? $option3Values[$i] : '', // Option3 Value
                ($i === 0) ? $row[17] : '', // Variant Grams
                ($i === 0) ? $row[18] : '', // Variant Inventory Tracker
                ($i === 0) ? $row[19] : '', // Variant Weight Unit
                ($i === 0) ? $row[20] : '', // Variant Requires Shipping
                ($i === 0) ? $row[21] : '', // Variant Taxable
                ($i === 0) ? $row[22] : '', // Variant Barcode
                isset($imageSrcs[$i]) ? $imageSrcs[$i] : '', // Image Src
                ($i === 0) ? $row[24] : '', // Image Alt Text
                ($i === 0) ? $row[25] : '', // SEO Title
                ($i === 0) ? $row[26] : '', // SEO Description
                ($i === 0) ? $row[27] : '', // Google Shopping / Google Product Category
                ($i === 0) ? $row[28] : '', // Google Shopping / Gender
                ($i === 0) ? $row[29] : '', // Google Shopping / Age Group
                ($i === 0) ? $row[30] : '', // Google Shopping / MPN
                ($i === 0) ? $row[31] : '', // Google Shopping / AdWords Grouping
                ($i === 0) ? $row[32] : '', // Google Shopping / AdWords Labels
                ($i === 0) ? $row[33] : '', // Google Shopping / Condition
                ($i === 0) ? $row[34] : '', // Google Shopping / Custom Product
                ($i === 0) ? $row[35] : '', // Google Shopping / Custom Label 0
                ($i === 0) ? $row[36] : '', // Google Shopping / Custom Label 1
                ($i === 0) ? $row[37] : '', // Google Shopping / Custom Label 2
                ($i === 0) ? $row[38] : '', // Google Shopping / Custom Label 3
                ($i === 0) ? $row[39] : '', // Google Shopping / Custom Label 4
                '', // Variant Image
                '', // Variant Tax Code
                '', // Cost per item
                isset($imageSrcs[$i]) ? $i+1 : '', // Image Position
                $row[0].$row[8], // Handle
                999,  // Variant Inventory Qty
                'deny', // Variant Inventory Policy
                'manual', // Variant Fulfillment Service
//                isset($variantImage[$i]) ? $variantImage[$i] : '',  //Variant Image
                isset($imageCombination[$i][0]) ? $imageCombination[$i][0] : ''  //Variant Image
            ];

            $newCsvData[] = $newRow;
        }
    }
}
// 将新的数据写入CSV文件
$newCsvFile = 'export_'.date('YmdHis').'.csv';
$fp = fopen($newCsvFile, 'w');
foreach ($newCsvData as $row) {
    fputcsv($fp, $row);
}
fclose($fp);

echo '成功生成符合Shopify格式的CSV文件：' . $newCsvFile;
?>
