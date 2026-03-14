<?php

$options = array (

	array(	"namePanel" => "Cấu hình Footer"),

	

	array(	"nameSection" => "Box thông tin công ty"),
	

array(
    "name"        => "footer_box1_image",
    "label"       => "Ảnh footer box 1",
    "description" => "Ảnh hiển thị ở footer dưới cùng (kích thước đề xuất: full-width, ví dụ 1920x300 hoặc tương tự)",
    "default"     => "http://thegangszone.codev6.keyweb.vn/userdata/9491/wp-content/uploads/2026/02/screenshot-2026-02-02-162032.png",
    "type"        => "image"
),

array(
    "name"        => "footer_box1_alt",
    "label"       => "Thuộc tính alt của ảnh",
    "description" => "Giúp SEO và accessibility",
    "default"     => "The Gangs Zone - Footer Banner",
    "type"        => "text"
),

	array(	"name" => "footer_company",

			"label" => "Tên công ty",

			"description" => "Tiêu đề tên công ty in đậm phía trên",

			"default" => "CÔNG TY TNHH ĐẦU TƯ TM & XNK NAM HẢI",

			"partial" => ".footer-box-1",

			"type" => "text"),

	// array(	"name" => "footer_dia_chi",

	// 		"label" => "Địa chỉ",

	// 		"description" => "Địa chỉ",

	// 		"default" => "Địa chỉ: Số nhà 1037 Đường Giải Phóng, Phường Thịnh Liệt, Quận Hoàng Mai, TP. Hà Nội",

	// 		"type" => "text"),

	// array(	"name" => "footer_phone",

	// 		"label" => "Số điện thoại",

	// 		"description" => "Số điện thoại",

	// 		"default" => "Tel: 0977.260.612",

	// 		"type" => "text"),

	// array(	"name" => "footer_email",

	// 		"label" => "Email",

	// 		"description" => "Email",

	// 		"default" => "Email: Sales@namhaiinox.com.vn",

	// 		"type" => "text"),

	// array(	"name" => "footer_website",

	// 		"label" => "Website",

	// 		"description" => "Website",

	// 		"default" => "Website: www.bulongnamhai.com",

	// 		"type" => "text"),

	
			


	array(	"nameSection" => "Box kết nối"),
// ── Phần cũ giữ nguyên (đã có)
array(
    "name" => "footer_title_ket_noi",
    "label" => "Tiêu đề box kết nối",
    "description" => "Tiêu đề in đậm phía trên",
    "default" => "KẾT NỐI VỚI CHÚNG TÔI",
    "partial" => ".footer-box-4",
    "type" => "text"
),

array(
    "name" => "footer_cs1_title",
    "label" => "Tiêu đề Cơ sở 1 (ví dụ: Cơ sở 1)",
    "description" => "Tiêu đề cho phần mạng xã hội của cơ sở 1",
    "default" => "Cơ sở 1",
    "type" => "text"
),
array(
    "name" => "footer_facebook",
    "label" => "Link Facebook - Cơ sở 1",
    "description" => "Link Facebook của cơ sở 1",
    "default" => "#",
    "type" => "text"
),

array(
    "name" => "footer_youtube",
    "label" => "Link Tiktok - Cơ sở 1",  // Đổi label cho đúng (bạn dùng Tiktok thay Youtube)
    "description" => "Link Tiktok của cơ sở 1",
    "default" => "#",
    "type" => "text"
),

array(
    "name" => "footer_instagram",
    "label" => "Link Tripadvisor - Cơ sở 1",
    "description" => "Link Tripadvisor của cơ sở 1",
    "default" => "#",
    "type" => "text"
),



// ── Thêm mới cho Cơ sở 2
array(
    "name" => "footer_cs2_title",
    "label" => "Tiêu đề Cơ sở 2 (ví dụ: Cơ sở 2)",
    "description" => "Tiêu đề cho phần mạng xã hội của cơ sở 2",
    "default" => "Cơ sở 2",
    "type" => "text"
),

array(
    "name" => "footer_cs2_facebook",
    "label" => "Link Facebook - Cơ sở 2",
    "description" => "Link Facebook của cơ sở 2",
    "default" => "#",
    "type" => "text"
),

array(
    "name" => "footer_cs2_tiktok",
    "label" => "Link Tiktok - Cơ sở 2",
    "description" => "Link Tiktok của cơ sở 2",
    "default" => "#",
    "type" => "text"
),

array(
    "name" => "footer_cs2_instagram",
    "label" => "Link Tripadvisor - Cơ sở 2",
    "description" => "Link Tripadvisor của cơ sở 2",
    "default" => "#",
    "type" => "text"
),



	array(	"nameSection" => "Box bản quyền"),

	array(	"name" => "footer_copyright",

			"label" => "Bản quyền",

			"description" => "Bản quyền",

			"default" => "Copyright 2019 © Bulông Nam Hải",

			"type" => "text"),

	array(	"name" => "footer_dmca",

			"label" => "Link dmca",

			"description" => "Mã dmca",

			"default" => "",

			"type" => "text"),

	array(	"name" => "footer_bct_check",

			"label" => "Bật ảnh đăng ký bộ công thương",

			"default" => 1,

			"type" => "checkbox"),

	array(	"name" => "footer_bct_image",

			"label" => "Ảnh đk bct",

			"description" => "Ảnh biểu tượng đăng ký",

			"default" => "",

			"type" => "image"),

	array(	"name" => "footer_bct_link",

			"label" => "Link bộ công thương",

			"description" => "Link bộ công thương cấp cho website",

			"default" => "#",

			"type" => "text"),

			

);

$arrOpt=array_merge($arrOpt,$options);



?>