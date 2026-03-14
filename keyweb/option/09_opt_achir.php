<?php
$options = array(
    array("namePanel" => "Cấu hình Banner Archive (Trang danh mục sản phẩm, Shop)"),

    // ── SECTION: Banner Archive (ảnh full-width ở đầu trang danh mục)
    array(
        "nameSection" => "Banner trang menu , món ăn,... (Ảnh đầu trang danh mục sản phẩm)"
    ),

    array(
        "name"        => "archive_banner_image",
        "label"       => "Ảnh banner cho trang archive sản phẩm",
        "description" => "Ảnh full-width hiển thị ở đầu trang Shop, danh mục sản phẩm, tag... (kích thước đề xuất: 1920x400 hoặc tương tự)",
        "default"     => "https://theme.hstatic.net/200000542971/1001285075/14/img_breadcrums.jpg?v=732",
        "type"        => "image"
    ),

    array(
        "name"        => "archive_banner_height",
        "label"       => "Chiều cao banner (px)",
        "description" => "Chiều cao cố định của banner (ví dụ: 400, 500). Để trống sẽ tự động theo ảnh gốc",
        "default"     => "400",
        "type"        => "number",
        "min"         => "200",
        "max"         => "800"
    ),

 

);

// Merge vào mảng lớn
$arrOpt = array_merge($arrOpt, $options);
?>