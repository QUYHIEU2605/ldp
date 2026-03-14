<?php

$options = array (

	array(	"namePanel" => "Trang liên hệ"),

	

	array(	"nameSection" => "Bản đồ", "link" => "lien-he"),

	array(	"name" => "lienhe_map_title",

			"label" => "Tiêu đề box bản đồ",

			"description" => "Nhập tiêu đề",

			"default" => "BẢN ĐỒ ĐƯỜNG ĐI",

			"type" => "text"),



	array(	"name" => "lienhe_code_ban_do",

			"label" => "Mã code bản đồ",

			"description" => "Max code lấy từ google map",

			"partial" => ".lien-he-left",

			"default" => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3724.0561850082076!2d105.7829330149188!3d21.030437785997403!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x313454ac865806f3%3A0xe622b11fb8df6b87!2sC%C3%B4ng+ty+TNHH+KEYSKY!5e0!3m2!1svi!2s!4v1558230378876!5m2!1svi!2s" width="100%" height="650" frameborder="0" style="border:0" allowfullscreen></iframe>',

			"type" => "textarea"),

	array(	"nameSection" => "Thiết lập form liên hệ", "link" => "lien-he"),

	array(	"name" => "lienhe_form_title",

			"label" => "Tiêu đề box form liên hệ",

			"description" => "Nhập tiêu đề",

			"default" => "LIÊN HỆ",

			"type" => "text",

			"partial"=>".contact-form-lh"),

	array(	"name" => "form_lh_shortcode",

			"label" => "Mã code form liên hệ",

			"description" => "Nhập mã shortcode contactform (vd: [contact-form-7 id=\"289\" title=\"Form liên hệ 1\"])",

			"default" => "[contact-form-7 id=\"289\" title=\"Form liên hệ 1\"]",

			"type" => "textarea"),


// ────────────────────────────────────────────────
// Section: Footer - Địa chỉ liên hệ các chi nhánh
// ────────────────────────────────────────────────
array( "nameSection" => "Footer - Địa chỉ liên hệ các chi nhánh"),

array(
    "name"        => "footer_contact_number_branches",
    "label"       => "Số lượng chi nhánh hiển thị",
    "description" => "Số chi nhánh sẽ hiển thị trong phần địa chỉ footer (tối đa 8)",
    "default"     => "4",
    "type"        => "number",
    "min"         => "1",
    "max"         => "8"
),

// Chi nhánh 1
array(
    "name"        => "footer_branch_1_name",
    "label"       => "Tên chi nhánh 1",
    "default"     => "The Gangs Central",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_1_address",
    "label"       => "Địa chỉ chi nhánh 1",
    "default"     => "87 Nguyễn Huệ & 98 Hồ Tùng Mậu, Phường Bến Nghé, Quận 1, Thành phố Hồ Chí Minh",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_1_hotline",
    "label"       => "Hotline chi nhánh 1",
    "default"     => "19006404",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_1_phone",
    "label"       => "Số điện thoại chi nhánh 1",
    "default"     => "0937565557",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_1_hours",
    "label"       => "Giờ mở cửa chi nhánh 1",
    "default"     => "11h - 23h59",
    "type"        => "text"
),

// Chi nhánh 2
array(
    "name"        => "footer_branch_2_name",
    "label"       => "Tên chi nhánh 2",
    "default"     => "The Gangs Central Rooftop",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_2_address",
    "label"       => "Địa chỉ chi nhánh 2",
    "default"     => "75-77 Nguyễn Huệ, Phường Bến Nghé, Quận 1, Thành phố Hồ Chí Minh",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_2_hotline",
    "label"       => "Hotline chi nhánh 2",
    "default"     => "19006404",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_2_phone",
    "label"       => "Số điện thoại chi nhánh 2",
    "default"     => "0937565557",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_2_hours",
    "label"       => "Giờ mở cửa chi nhánh 2",
    "default"     => "11h - 23h59",
    "type"        => "text"
),

// Chi nhánh 3
array(
    "name"        => "footer_branch_3_name",
    "label"       => "Tên chi nhánh 3",
    "default"     => "The Gangs Đakao",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_3_address",
    "label"       => "Địa chỉ chi nhánh 3",
    "default"     => "32 Mạc Đỉnh Chi và 106A Nguyễn Đình Chiểu, Phường Đa Kao, Quận 1, thành phố Hồ Chí Minh",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_3_hotline",
    "label"       => "Hotline chi nhánh 3",
    "default"     => "19006404",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_3_phone",
    "label"       => "Số điện thoại chi nhánh 3",
    "default"     => "0937565557",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_3_hours",
    "label"       => "Giờ mở cửa chi nhánh 3",
    "default"     => "11h - 23h59",
    "type"        => "text"
),

// Chi nhánh 4
array(
    "name"        => "footer_branch_4_name",
    "label"       => "Tên chi nhánh 4",
    "default"     => "The Gangs Urban",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_4_address",
    "label"       => "Địa chỉ chi nhánh 4",
    "default"     => "212 Lý Thái Tổ, Phường 1, Quận 3, Thành phố Hồ Chí Minh",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_4_hotline",
    "label"       => "Hotline chi nhánh 4",
    "default"     => "19006404",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_4_phone",
    "label"       => "Số điện thoại chi nhánh 4",
    "default"     => "0937565557",
    "type"        => "text"
),
array(
    "name"        => "footer_branch_4_hours",
    "label"       => "Giờ mở cửa chi nhánh 4",
    "default"     => "11h - 23h59",
    "type"        => "text"
),

// Bạn tiếp tục khai báo đến chi nhánh 8 nếu cần (copy-paste và đổi số 5 → 8)
			

);

$arrOpt=array_merge($arrOpt,$options);



?>