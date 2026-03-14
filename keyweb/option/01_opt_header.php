<?php



$options = array (

	array(	"namePanel" => "Cấu hình Header"),


	array(	"nameSection" => "Header Main"),

	array(	"name" => "logo",

			"label" => "Ảnh logo",

			"description" => "Upload và chọn ảnh cho logo(Tỉ lệ: 190x80px)",

			"partial" => ".header-logo",

			"default" => "",

			"type" => "image"),

);

$arrOpt=array_merge($arrOpt,$options);





?>