<?php

$options = array(
    array("namePanel" => "Cấu hình Trang chủ"),
 

    // ── SECTION: Banner chính
    array(
        "nameSection" => "Banner Chính (Home Banner)"
    ),

    array(
        "name"        => "home_banner_image",
        "label"       => "Ảnh Banner lớn",
        "description" => "Ảnh nền full-width ở đầu trang (kích thước đề xuất: 1920x800 hoặc tương tự)",
        "default"     => "https://theme.hstatic.net/200000542971/1001285075/14/img_home_main_1_banner.jpg?v=732",
        "type"        => "image"
    ),

    array(
        "name"        => "home_cta_booking_text",
        "label"       => "Text nút Đặt Bàn",
        "description" => "Ví dụ: Đặt Bàn, Book Table, ...",
        "default"     => "Đặt Bàn",
        "type"        => "text"
    ),

    array(
        "name"        => "home_cta_booking_link",
        "label"       => "Link nút Đặt Bàn",
        "description" => "Đường dẫn khi click vào nút Đặt Bàn (để trống nếu không dùng)",
        "default"     => "",
        "type"        => "text"
    ),

    array(
        "name"        => "home_cta_order_text",
        "label"       => "Text nút Đặt Món Online",
        "description" => "Ví dụ: Đặt Món Online, Order Now, ...",
        "default"     => "Đặt Món Online",
        "type"        => "text"
    ),

    array(
        "name"        => "home_cta_order_link",
        "label"       => "Link nút Đặt Món Online",
        "description" => "Đường dẫn khi click (ví dụ: link đến giỏ hàng hoặc form đặt món)",
        "default"     => "",
        "type"        => "text"
    ),

    // ── SECTION: Khối dịch vụ / Highlights (3 ô)
    array(
        "nameSection" => "Khối Dịch Vụ / Highlights (3 ô dưới banner)"
    ),

    // Nếu sau này muốn repeater linh hoạt (thêm/xóa ô), dùng cách này:
    // array(
    //     "name"    => "home_service_count",
    //     "label"   => "Số lượng ô dịch vụ hiển thị",
    //     "description" => "Mặc định là 3, thay đổi rồi F5 để cập nhật",
    //     "default" => "3",
    //     "choices" => array('1'=>'1', '2'=>'2', '3'=>'3', '4'=>'4', '5'=>'5'),
    //     "type"    => "select"
    // ),

    // Nhưng hiện tại HTML là 3 ô cố định → ta khai báo từng ô cho dễ quản lý

    array(
        "name"    => "home_service_1_image",
        "label"   => "Ảnh icon ô 1",
        "description" => "Icon cho ô đầu tiên (THÀNH LẬP NĂM 2016)",
        "default" => "//theme.hstatic.net/200000542971/1001285075/14/img_home_main_service_1.png?v=732",
        "type"    => "image"
    ),
    array(
        "name"    => "home_service_1_text",
        "label"   => "Nội dung text ô 1",
        "description" => "Ví dụ: THÀNH LẬP NĂM 2016",
        "default" => "THÀNH LẬP NĂM 2016",
        "type"    => "text"
    ),
    array(
        "name"    => "home_service_1_link",
        "label"   => "Link ô 1",
        "description" => "Đường dẫn khi click vào ô 1",
        "default" => "/pages/about-us",
        "type"    => "text"
    ),

    array(
        "name"    => "home_service_2_image",
        "label"   => "Ảnh icon ô 2",
        "description" => "Icon cho ô thứ hai (6 ĐỊA ĐIỂM)",
        "default" => "//theme.hstatic.net/200000542971/1001285075/14/img_home_main_service_2.png?v=732",
        "type"    => "image"
    ),
    array(
        "name"    => "home_service_2_text",
        "label"   => "Nội dung text ô 2",
        "description" => "Ví dụ: 6 ĐỊA ĐIỂM",
        "default" => "6 ĐỊA ĐIỂM",
        "type"    => "text"
    ),
    array(
        "name"    => "home_service_2_link",
        "label"   => "Link ô 2",
        "description" => "Đường dẫn khi click vào ô 2",
        "default" => "/pages/lien-he",
        "type"    => "text"
    ),

    array(
        "name"    => "home_service_3_image",
        "label"   => "Ảnh icon ô 3",
        "description" => "Icon cho ô thứ ba (GANGSTA)",
        "default" => "//theme.hstatic.net/200000542971/1001285075/14/img_home_main_service_3.png?v=732",
        "type"    => "image"
    ),
    array(
        "name"    => "home_service_3_text",
        "label"   => "Nội dung text ô 3",
        "description" => "Ví dụ: GANGSTA hoặc tên thương hiệu",
        "default" => "GANGSTA",
        "type"    => "text"
    ),
    array(
        "name"    => "home_service_3_link",
        "label"   => "Link ô 3",
        "description" => "Đường dẫn khi click vào ô 3",
        "default" => "/blogs/gangsta",
        "type"    => "text"
    ),

    // Nếu muốn nâng cấp thành repeater sau này, chỉ cần thêm "repeat" => "home_service_count"
    // và chuyển các field trên thành một field repeater với sub-fields (image, text, link)

	// ────────────────────────────────────────────────
// Section: Khối Khám phá THE GANGS (ảnh trái + nội dung phải)
// ────────────────────────────────────────────────
array( "nameSection" => "Khối Khám phá - Câu chuyện THE GANGS"),

array(
    "name"        => "home_about_image",
    "label"       => "Ảnh bên trái",
    "description" => "Ảnh đại diện bên trái (kích thước đề xuất: 600x800 hoặc tương tự)",
    "default"     => "https://theme.hstatic.net/200000542971/1001285075/14/img_home_main_about.jpg?v=732",
    "type"        => "image"
),

array(
    "name"        => "home_about_title",
    "label"       => "Tiêu đề lớn (KHÁM PHÁ)",
    "default"     => "KHÁM PHÁ",
    "type"        => "text"
),

array(
    "name"        => "home_about_subtitle",
    "label"       => "Phụ đề (CÂU CHUYỆN CỦA THE GANGS)",
    "default"     => "CÂU CHUYỆN CỦA THE GANGS",
    "type"        => "text"
),

array(
    "name"        => "home_about_description",
    "label"       => "Đoạn mô tả mở đầu",
    "default"     => "Đến với THE GANGS thực khách sẽ được trải nghiệm \"món ngon - rượu say\" cùng không khí cực chất nhưng vẫn đầy sang trọng và tinh tế.",
    "type"        => "textarea",
    "rows"        => 3
),

// Giới hạn số lượng item trong danh sách (giống home_number_boxes)
array(
    "name"        => "home_about_number_features",
    "label"       => "Số lượng điểm nổi bật trong danh sách",
    "description" => "Số lượng mục <li> sẽ hiển thị (tối đa 8)",
    "default"     => "4",
    "type"        => "number",
    "min"         => "0",
    "max"         => "8"
),

// Khai báo 8 mục cố định (tương tự cách bạn làm với đối tác)
array(
    "name"        => "home_about_feature_1",
    "label"       => "Nội dung điểm nổi bật 1",
    "default"     => "THE GANGS chuyên phục vụ các món Việt, Âu và Nhật cùng nhiều loại bia tươi, bia thủ công và vang đầy độc đáo. Đặc biệt là dòng bia thủ công mang tên The Gangs được đông đảo các Gangsta đón nhận bởi hương vị riêng biệt, đậm đà nhưng vẫn dễ uống.",
    "type"        => "textarea",
    "rows"        => 3
),

array(
    "name"        => "home_about_feature_2",
    "label"       => "Nội dung điểm nổi bật 2",
    "default"     => "Không gian mở thiết kế phóng khoáng, hiện đại mang đến trải nghiệm thú vị cho thực khách.",
    "type"        => "textarea",
    "rows"        => 3
),

array(
    "name"        => "home_about_feature_3",
    "label"       => "Nội dung điểm nổi bật 3",
    "default"     => "Phong cách nhà hàng phù hợp cho những bữa tiệc cuối tuần, họp mặt gia đình và đồng nghiệp hay những cuộc nhậu \"cực chill\" cùng bạn bè.",
    "type"        => "textarea",
    "rows"        => 3
),

array(
    "name"        => "home_about_feature_4",
    "label"       => "Nội dung điểm nổi bật 4",
    "default"     => "Các Gangsta còn không thể bỏ qua những đêm nhạc với các chủ đề khác nhau cùng dàn nghệ sĩ cực chất tại THE GANGS.",
    "type"        => "textarea",
    "rows"        => 3
),

array(
    "name"        => "home_about_feature_5",
    "label"       => "Nội dung điểm nổi bật 5",
    "default"     => "",
    "type"        => "textarea",
    "rows"        => 3
),

array(
    "name"        => "home_about_feature_6",
    "label"       => "Nội dung điểm nổi bật 6",
    "default"     => "",
    "type"        => "textarea",
    "rows"        => 3
),

array(
    "name"        => "home_about_feature_7",
    "label"       => "Nội dung điểm nổi bật 7",
    "default"     => "",
    "type"        => "textarea",
    "rows"        => 3
),

array(
    "name"        => "home_about_feature_8",
    "label"       => "Nội dung điểm nổi bật 8",
    "default"     => "",
    "type"        => "textarea",
    "rows"        => 3
),


array( "nameSection" => "Khối Thực đơn của chúng tôi + Gọi đặt bàn"),

array(
    "name"        => "home_menu_background",
    "label"       => "Ảnh nền toàn khối (background)",
    "description" => "Ảnh nền full-width với background-attachment: fixed",
    "default"     => "https://theme.hstatic.net/200000542971/1001285075/14/img_home_main_order.jpg?v=732",
    "type"        => "image"
),

// ── Phần Thực đơn bên trái ──
array(
    "name"        => "home_menu_title",
    "label"       => "Tiêu đề chính (THỰC ĐƠN CỦA CHÚNG TÔI)",
    "default"     => "THỰC ĐƠN CỦA CHÚNG TÔI",
    "type"        => "text"
),

array(
    "name"        => "home_menu_subtitle",
    "label"       => "Phụ đề (NGÀY HÔM NAY)",
    "default"     => "NGÀY HÔM NAY",
    "type"        => "text"
),

array(
    "name"        => "home_menu_number_products",
    "label"       => "Số lượng món hiển thị",
    "description" => "Số món sẽ query từ WooCommerce (tối đa 8)",
    "default"     => "4",
    "type"        => "number",
    "min"         => "1",
    "max"         => "8"
),

array(
    "name"        => "home_menu_category_slug",
    "label"       => "Slug danh mục sản phẩm (tùy chọn)",
    "description" => "Nếu muốn lọc theo danh mục, nhập slug (ví dụ: thuc-don, mon-nuong). Để trống để lấy tất cả",
    "default"     => "",
    "type"        => "text"
),

array(
    "name"        => "home_menu_all_button_text",
    "label"       => "Chữ nút Xem tất cả",
    "default"     => "Xem tất cả",
    "type"        => "text"
),

array(
    "name"        => "home_menu_all_button_link",
    "label"       => "Link nút Xem tất cả",
    "description" => "Link đến trang thực đơn đầy đủ",
    "default"     => "/thuc-don",
    "type"        => "text"
),

// ── Phần Gọi đặt bàn bên phải ──
array(
    "name"        => "home_booking_title",
    "label"       => "Tiêu đề Gọi đặt bàn",
    "default"     => "GỌI ĐẶT BÀN",
    "type"        => "text"
),

array(
    "name"        => "home_booking_status",
    "label"       => "Trạng thái (ĐANG MỞ CỬA / ĐÃ ĐÓNG CỬA)",
    "default"     => "ĐANG MỞ CỬA",
    "type"        => "text"
),

array(
    "name"        => "home_booking_description_1",
    "label"       => "Đoạn mô tả 1",
    "default"     => "Chúng tôi có một loạt thực đơn về các món nướng BBQ sẵn sàng làm siêu lòng những gangsta sành ăn cùng menu đồ uống đa dạng để sự trải nghiệm các cung bậc cảm xúc khác nhau.",
    "type"        => "textarea",
    "rows"        => 3
),

array(
    "name"        => "home_booking_description_2",
    "label"       => "Đoạn mô tả 2",
    "default"     => "Ngoài phục vụ các món nướng BBQ, chúng tôi còn có thực đơn dành cho những tín đồ mê món Nhật với set Sashimi hoành tráng chiều lòng thực khách.",
    "type"        => "textarea",
    "rows"        => 3
),

array(
    "name"        => "home_booking_description_3",
    "label"       => "Đoạn mô tả 3",
    "default"     => "Chắc chắn ngoài sự ngon miệng từ món ăn, sự thoải mái thông qua không gian và cách phục vụ, các nguyên liệu được chúng tôi sử dụng đều tươi mới và tốt cho sức khỏe của bạn.",
    "type"        => "textarea",
    "rows"        => 3
),

array(
    "name"        => "home_booking_time_text",
    "label"       => "Thời gian mở cửa",
    "description" => "Nội dung hiển thị phần thời gian (hỗ trợ HTML cơ bản)",
    "default"     => "<strong>THỜI GIAN NHÀ HÀNG MỞ CỬA</strong><br>Thứ Hai đến Chủ Nhật<br>11:00 AM - 23:59 PM",
    "type"        => "textarea",
    "rows"        => 3
),

array(
    "name"        => "home_booking_phone",
    "label"       => "Số điện thoại gọi đặt bàn",
    "description" => "Số điện thoại để tạo link tel:",
    "default"     => "0123456789",
    "type"        => "text"
),

array(
    "name"        => "home_booking_button_text",
    "label"       => "Chữ nút Gọi ngay",
    "default"     => "GỌI NGAY",
    "type"        => "text"
),
// ────────────────────────────────────────────────
// Section: Khối MUST TRY (4 sản phẩm nổi bật)
// ────────────────────────────────────────────────
array( "nameSection" => "Khối MUST TRY - 4 món nổi bật"),

array(
    "name"        => "home_musttry_title",
    "label"       => "Tiêu đề chính (MUST TRY)",
    "default"     => "MUST TRY",
    "type"        => "text"
),

array(
    "name"        => "home_musttry_subtitle",
    "label"       => "Phụ đề (BON APETE)",
    "default"     => "BON APETE",
    "type"        => "text"
),

array(
    "name"        => "home_musttry_number_products",
    "label"       => "Số lượng món hiển thị",
    "description" => "Số món sẽ query từ WooCommerce (tối đa 4, nên để 4 để khớp layout)",
    "default"     => "4",
    "type"        => "number",
    "min"         => "1",
    "max"         => "4"
),

array(
    "name"        => "home_musttry_orderby",
    "label"       => "Sắp xếp theo",
    "description" => "Cách sắp xếp sản phẩm (rand = ngẫu nhiên, title = theo tên, date = mới nhất)",
    "default"     => "rand",
    "type"        => "select",
    "choices"     => array(
        "rand"   => "Ngẫu nhiên",
        "title"  => "Theo tên A-Z",
        "date"   => "Mới nhất trước",
        "menu_order" => "Thứ tự menu (nếu có)",
    )
),

array(
    "name"        => "home_musttry_category_slug",
    "label"       => "Slug danh mục sản phẩm (tùy chọn)",
    "description" => "Nếu muốn chỉ hiển thị sản phẩm từ 1 danh mục, nhập slug (ví dụ: mon-noi-bat, mon-nuong). Để trống lấy tất cả",
    "default"     => "",
    "type"        => "text"
),

array(
    "name"        => "home_musttry_text_description",
    "label"       => "Đoạn mô tả bên phải",
    "description" => "Nội dung văn bản ở cột phải dưới 2 sản phẩm",
    "default"     => "THE GANGS mang phong cách phóng khoáng, hiện đại sẽ là lựa chọn hoàn hảo cho các Gangsta “muốn chill” cùng gia đình, bạn bè và đồng nghiệp. Những món ăn ngon cùng các loại bia tươi hấp dẫn và chúng tôi đang đợi bạn, hãy đến và cùng trải nghiệm nhé.",
    "type"        => "textarea",
    "rows"        => 4
),

array(
    "name"        => "home_musttry_button_text",
    "label"       => "Chữ nút Xem thêm",
    "default"     => "Xem thêm",
    "type"        => "text"
),

array(
    "name"        => "home_musttry_button_link",
    "label"       => "Link nút Xem thêm",
    "default"     => "/thuc-don",
    "type"        => "text"
),
// ────────────────────────────────────────────────
// Section: Tất cả chi nhánh (Slider chi nhánh)
// ────────────────────────────────────────────────
array( "nameSection" => "Tất cả chi nhánh - Slider chi nhánh"),

array(
    "name"        => "home_branches_title",
    "label"       => "Tiêu đề phần (TẤT CẢ CHI NHÁNH)",
    "default"     => "TẤT CẢ CHI NHÁNH",
    "type"        => "text"
),

array(
    "name"        => "home_branches_number",
    "label"       => "Số lượng chi nhánh hiển thị",
    "description" => "Số chi nhánh sẽ hiển thị trong slider (tối đa 10)",
    "default"     => "3",
    "type"        => "number",
    "min"         => "1",
    "max"         => "4"
),

// Khai báo field cho từng chi nhánh (tối đa 10)
array(
    "name"        => "home_branch_1_image",
    "label"       => "Ảnh chi nhánh 1",
    "description" => "Ảnh đại diện chi nhánh 1",
    "default"     => "https://theme.hstatic.net/200000542971/1001285075/14/img_home_main_customer_item_1.jpg?v=732",
    "type"        => "image"
),

array(
    "name"        => "home_branch_1_name",
    "label"       => "Tên chi nhánh 1",
    "default"     => "The Gangs Central",
    "type"        => "text"
),

array(
    "name"        => "home_branch_1_address",
    "label"       => "Địa chỉ chi nhánh 1",
    "default"     => "The Gangs Central - 87 Nguyễn Huệ, Phường Bến Nghé, Quận 1",
    "type"        => "text"
),

array(
    "name"        => "home_branch_1_phone",
    "label"       => "Số điện thoại chi nhánh 1",
    "default"     => "0937.56.57.87",
    "type"        => "text"
),

array(
    "name"        => "home_branch_1_hours",
    "label"       => "Giờ mở cửa chi nhánh 1",
    "default"     => "11h - 23h59",
    "type"        => "text"
),

// Chi nhánh 2
array(
    "name"        => "home_branch_2_image",
    "label"       => "Ảnh chi nhánh 2",
    "default"     => "https://theme.hstatic.net/200000542971/1001285075/14/img_home_main_customer_item_3.jpg?v=732",
    "type"        => "image"
),

array(
    "name"        => "home_branch_2_name",
    "label"       => "Tên chi nhánh 2",
    "default"     => "The Gangs Đakao",
    "type"        => "text"
),

array(
    "name"        => "home_branch_2_address",
    "label"       => "Địa chỉ chi nhánh 2",
    "default"     => "The Gangs Đakao - 32 Mạc Đĩnh Chi & 106A Nguyễn Đình Chiểu, Phường Đa Kao, Quận 1",
    "type"        => "text"
),

array(
    "name"        => "home_branch_2_phone",
    "label"       => "Số điện thoại chi nhánh 2",
    "default"     => "0931.56.55.57",
    "type"        => "text"
),

array(
    "name"        => "home_branch_2_hours",
    "label"       => "Giờ mở cửa chi nhánh 2",
    "default"     => "11h - 23h59",
    "type"        => "text"
),

// Chi nhánh 3
array(
    "name"        => "home_branch_3_image",
    "label"       => "Ảnh chi nhánh 3",
    "default"     => "https://theme.hstatic.net/200000542971/1001285075/14/img_home_main_customer_item_2.jpg?v=732",
    "type"        => "image"
),

array(
    "name"        => "home_branch_3_name",
    "label"       => "Tên chi nhánh 3",
    "default"     => "The Gangs Urban",
    "type"        => "text"
),

array(
    "name"        => "home_branch_3_address",
    "label"       => "Địa chỉ chi nhánh 3",
    "default"     => "The Gangs Urban - 212 Lý Thái Tổ, Phường 1, Quận 3",
    "type"        => "text"
),

array(
    "name"        => "home_branch_3_phone",
    "label"       => "Số điện thoại chi nhánh 3",
    "default"     => "0971.56.55.57",
    "type"        => "text"
),

array(
    "name"        => "home_branch_3_hours",
    "label"       => "Giờ mở cửa chi nhánh 3",
    "default"     => "11h - 23h59",
    "type"        => "text"
),

// Tiếp tục khai báo đến chi nhánh 10 (copy-paste và đổi số từ 4 đến 10)
// Ví dụ cho chi nhánh 4:
array(
    "name"        => "home_branch_4_image",
    "label"       => "Ảnh chi nhánh 4",
    "default"     => "",
    "type"        => "image"
),
array(
    "name"        => "home_branch_4_name",
    "label"       => "Tên chi nhánh 4",
    "default"     => "",
    "type"        => "text"
),
array(
    "name"        => "home_branch_4_address",
    "label"       => "Địa chỉ chi nhánh 4",
    "default"     => "",
    "type"        => "text"
),
array(
    "name"        => "home_branch_4_phone",
    "label"       => "Số điện thoại chi nhánh 4",
    "default"     => "",
    "type"        => "text"
),
array(
    "name"        => "home_branch_4_hours",
    "label"       => "Giờ mở cửa chi nhánh 4",
    "default"     => "",
    "type"        => "text"
),
array( "nameSection" => "Sự kiện tại THE GANGS - Grid bài viết sự kiện"),

array(
    "name"        => "home_events_title",
    "label"       => "Tiêu đề phần (SỰ KIỆN TẠI THE GANGS)",
    "default"     => "SỰ KIỆN TẠI THE GANGS",
    "type"        => "text"
),

array(
    "name"        => "home_events_number_posts",
    "label"       => "Số lượng sự kiện hiển thị",
    "description" => "Số bài viết sẽ hiển thị trong grid (tối đa 6-8 để giữ layout đẹp)",
    "default"     => "3",
    "type"        => "number",
    "min"         => "1",
    "max"         => "9"
),

array(
    "name"        => "home_events_category_slug",
    "label"       => "Slug danh mục sự kiện",
    "description" => "Nhập slug danh mục bài viết để lọc (ví dụ: su-kien, event). Để trống lấy bài mới nhất",
    "default"     => "su-kien",
    "type"        => "text"
),

array(
    "name"        => "home_events_orderby",
    "label"       => "Sắp xếp theo",
    "default"     => "date",
    "type"        => "select",
    "choices"     => array(
        "date"       => "Mới nhất trước",
        "title"      => "Theo tiêu đề A-Z",
        "rand"       => "Ngẫu nhiên",
    )
),

array(
    "name"        => "home_events_more_text",
    "label"       => "Chữ nút Xem thêm sự kiện",
    "default"     => "XEM THÊM SỰ KIỆN",
    "type"        => "text"
),

array(
    "name"        => "home_events_more_link",
    "label"       => "Link nút Xem thêm",
    "description" => "Link đến trang danh sách sự kiện đầy đủ",
    "default"     => "/su-kien",
    "type"        => "text"
),
);

$arrOpt=array_merge($arrOpt,$options);



?>