<?php







// Update: 30/11/22







// Đoạn này ko xóa---------------->







function check_plugin_keyweb() { if(!is_plugin_active('keyweb/keyweb.php')){ echo '<h1>Cần bật Plugin Keyweb để vận hành website!</h1>'; die();}} add_action( 'wp_head', 'check_plugin_keyweb', 0 ); // Kiểm tra







function mytheme_add_woocommerce_support() {add_theme_support( 'woocommerce' );} add_action( 'after_setup_theme', 'mytheme_add_woocommerce_support' ); // Bật hỗ trợ woocommerce







// Hết đoạn ko xóa----------------|















// Register Custom Post Type







function custom_post_type() {







	$labels = array(







		'name'                  => __( 'Dự án'),







		'singular_name'         => __( 'Dự án'),







		'menu_name'             => __( 'Dự án'),







	);







	$args = array(







		'label'                 => __( 'Dự án' ),







		'labels'                => $labels,







		'supports'              => array( 'title', 'editor' , 'thumbnail' , 'revisions' ),







		'public'                => true,







		'show_ui'               => true,







		'show_in_menu'          => true,







		'menu_position'         => 5,







		'show_in_admin_bar'     => true,







		'show_in_nav_menus'     => true,







		'publicly_queryable'    => true,







		'capability_type'       => 'page',







	);







	register_post_type( 'du_an', $args );







}







add_action( 'init', 'custom_post_type', 0 );







// Thay đổi văn bản số sp







remove_filter( 'woocommerce_subcategory_count_html', 'filter_woocommerce_subcategory_count_html', 10, 2 ); 







function filter_woocommerce_subcategory_count_html( $mark_class_count_category_count_mark, $category ) { 







    return ' <span class="count">' . $category->count . ' '.__('Sản phẩm').'</span>'; 







}; 







add_filter( 'woocommerce_subcategory_count_html', 'filter_woocommerce_subcategory_count_html', 10, 2 );







// widgets







function keyweb_widgets_init() {







	register_sidebar( array(







		'name'          => __( 'Filter'),







		'id'            => 'keyweb_filter',







		'before_widget' => '<div id="%1$s" class="block-filter widget %2$s">',







		'after_widget'  => '</div>',







		'before_title'  => '<div class="heading_filter">',







		'after_title'   => '</div>',







	));







	register_sidebar( array(







		'name'          => __( 'Sản phẩm đã xem'),







		'id'            => 'keyweb_product_viewed',







		'before_widget' => '<div id="%1$s" class="block-viewed widget %2$s">',







		'after_widget'  => '</div>',







	));







	register_sidebar( array(







		'name'          => __( 'Từ khóa sản phẩm'),







		'id'            => 'keyweb_product_tag',







		'before_widget' => '<div id="%1$s" class="block-tag widget %2$s">',







		'after_widget'  => '</div>',







	));







	register_sidebar( array(







		'name'          => __( 'Giỏ hàng'),







		'id'            => 'keyweb_box_cart',







		'before_widget' => '<div id="%1$s" class="block-cart widget %2$s">',







		'after_widget'  => '</div>',







	));







}







add_action( 'widgets_init', 'keyweb_widgets_init' );







// Thêm nội dung vào bên dưới content product







remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta',40);







function woocommerce_template_single_meta() { 







    wc_get_template( 'single-product/meta.php' ); 







	global $product;







	$product_id = $product->get_id();







	if($product->get_price()>0 && $product->is_in_stock()){ // Có thể mua







		$urlQr='https://chart.googleapis.com/chart?chs=500x500&cht=qr&chl='.esc_url(home_url('/')).'cart?add-to-cart='.$product_id.'&choe=UTF-8';







	}else{ // Ko thể mua







		$urlQr='https://chart.googleapis.com/chart?chs=500x500&cht=qr&chl='.get_permalink($product_id).'&choe=UTF-8';







	}







    echo '<div class="kw-box-contact">'._opt('product_contact').'</div>';







    echo '<div class="qr-create-cart"><h4>'.__('Tạo nhanh đơn hàng trên điện thoại').':</h4> <img src="'.$urlQr.'"></div>';







} 







add_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 41);















add_action( 'after_setup_theme', 'yourtheme_setup' );







function yourtheme_setup() {







    add_theme_support( 'wc-product-gallery-zoom' );







    add_theme_support( 'wc-product-gallery-lightbox' );







    add_theme_support( 'wc-product-gallery-slider' );







}







// Ẩn thêm sửa css







function customizer_remove_css_section( $wp_customize ) {	$wp_customize->remove_section( 'custom_css' ); }







add_action( 'customize_register', 'customizer_remove_css_section', 15 );







// Cấm xóa các trang mặc định







function modify_trash_actions( $actions, $post ) {







	$arr = array(3,6,7,8,9,18,16); // lấy danh sách các mảng trang thuộc post type page cần loại bỏ phần thùng rác (xóa bỏ). 3,6,7,8,9 là các page woocommerce







	if ( $post->post_type == "page" ) // Kiểm tra post type.







		foreach ($arr as $key => $value) {







			if ($post->ID==$value) { // Kiểm tra ID page có đúng với mảng nhập vào hay không.







				unset( $actions['trash'] ); // Loại bỏ phần thùng rác hay loại  bỏ phần (xóa bỏ).







				unset($actions['delete']);







			}







		}







	return $actions; // Trả về action.







}







add_filter( 'page_row_actions', 'modify_trash_actions', 10, 2 ); // Thay đổi action thông qua filter page_row_actions







// Khai báo thêm menu







add_action( 'init', 'register_my_menus' );







function register_my_menus(){







	register_nav_menus(







		array(







			'footer_1' => 'Menu Footer 1',







		)







	);







}







add_action('wp_enqueue_scripts', 'load_all_css_from_folder');



function load_all_css_from_folder()



{



    $css_dir = get_template_directory() . '/css';



    $css_uri = get_template_directory_uri() . '/css';



    foreach (glob($css_dir . '/*.css') as $file_path) {



        $file_name = basename($file_path);



        $handle    = 'custom-css-' . sanitize_title($file_name);



        wp_enqueue_style($handle, $css_uri . '/' . $file_name, [], filemtime($file_path));



    }



}

remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );





add_filter('woocommerce_checkout_fields', 'custom_remove_checkout_fields_vn');



function custom_remove_checkout_fields_vn($fields) {

    // Bỏ hoàn toàn field Mã bưu điện (postcode)

    unset($fields['billing']['billing_postcode']);

    // Nếu có shipping cũng bỏ luôn postcode

    unset($fields['shipping']['shipping_postcode']);



    // Cố định quốc gia Việt Nam và ẩn field Quốc gia

    $fields['billing']['billing_country']['default'] = 'VN';           // Mã quốc gia Việt Nam

    $fields['billing']['billing_country']['type']    = 'hidden';       // Ẩn field (ẩn hoàn toàn)

    $fields['billing']['billing_country']['required'] = false;



    // Nếu bạn cũng dùng shipping address thì làm tương tự

    $fields['shipping']['shipping_country']['default'] = 'VN';

    $fields['shipping']['shipping_country']['type']    = 'hidden';

    $fields['shipping']['shipping_country']['required'] = false;



    return $fields;

}



// Buộc quốc gia luôn là Việt Nam (phòng trường hợp hidden field bị override)

add_filter('default_checkout_billing_country', 'force_vietnam_billing_country');

add_filter('default_checkout_shipping_country', 'force_vietnam_billing_country');



function force_vietnam_billing_country() {

    return 'VN';

}

function add_popup_scripts() {

    ?>

<script>

jQuery(document).ready(function($) {

    console.log('Popup script loaded');



    // Mở popup

    $(document).on('click', '.dat-mon-btn', function(e) {

        e.preventDefault();

        e.stopPropagation();



        var productId = $(this).data('product-id');

        var popup = $('#order-popup-' + productId);



        if (popup.length) {

            popup.addClass('active').fadeIn(300);

            $('body').addClass('popup-open');

            updatePrice(popup); // Cập nhật giá ban đầu khi mở popup

        }

    });



    // Đóng popup

    $(document).on('click', '.popup-close, .popup-overlay', function(e) {

        e.preventDefault();

        var popup = $(this).closest('.order-popup');

        popup.removeClass('active').fadeOut(300);

        $('body').removeClass('popup-open');

    });



    // Tăng số lượng

    $(document).on('click', '.qty-plus', function(e) {

        e.preventDefault();

        var input = $(this).siblings('.quantity-input');

        var currentVal = parseInt(input.val()) || 1;

        input.val(currentVal + 1);

        updatePrice($(this).closest('.order-popup'));

    });



    // Giảm số lượng

    $(document).on('click', '.qty-minus', function(e) {

        e.preventDefault();

        var input = $(this).siblings('.quantity-input');

        var currentVal = parseInt(input.val()) || 1;

        if (currentVal > 1) {

            input.val(currentVal - 1);

            updatePrice($(this).closest('.order-popup'));

        }

    });



    // Hàm cập nhật giá - truyền popup để tìm chính xác

    function updatePrice(popupElement) {

        var popup = $(popupElement);

        var quantity = parseInt(popup.find('.quantity-input').val()) || 1;

        var priceSpan = popup.find('.popup-price');

        var basePrice = parseFloat(priceSpan.data('base-price')) || 0;

        var totalPrice = basePrice * quantity;



        priceSpan.text(number_format(totalPrice) + '₫');

    }



    // Thêm vào giỏ hàng (giữ nguyên, chỉ sửa selector nút nếu cần)

    $(document).on('click', '.add-to-cart-button', function(e) {

        e.preventDefault();



        var button = $(this);

        var popupContent = button.closest('.popup-content');

        var productId = button.data('product-id');

        var quantity = parseInt(popupContent.find('.quantity-input').val()) || 1;

        var note = popupContent.find('.order-note').val().trim();



        // Loading

        var originalHtml = button.html();

        button.prop('disabled', true).html('<span>Đang thêm...</span>');



        $.ajax({

            url: wc_add_to_cart_params.ajax_url,

            type: 'POST',

            data: {

                action: 'custom_add_to_cart',

                product_id: productId,

                quantity: quantity,

                note: note

            },

            success: function(response) {

                if (response.success) {

                    popupContent.closest('.order-popup').removeClass('active').fadeOut(300);

                    $('body').removeClass('popup-open');



                    popupContent.find('.quantity-input').val(1);

                    popupContent.find('.order-note').val('');



                    if (response.data.cart_count) {

                        $('.cart-count').text(response.data.cart_count);

                    }



                    $(document.body).trigger('added_to_cart', [response.data.fragments,

                        response.data.cart_hash

                    ]);



                    // Chuyển hướng đến giỏ hàng (tùy chọn - có thể comment nếu không muốn)

                    window.location.href = response.data.cart_url;

                } else {

                    alert('Có lỗi: ' + (response.data?.message || 'Vui lòng thử lại'));

                }

            },

            error: function() {

                alert('Lỗi kết nối. Vui lòng thử lại!');

            },

            complete: function() {

                button.prop('disabled', false).html(originalHtml);

            }

        });

    });



    // Format số

    function number_format(number) {

        return Math.round(number).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");

    }

});

</script>

<?php

}

add_action('wp_footer', 'add_popup_scripts');

// Xử lý AJAX thêm vào giỏ hàng

add_action('wp_ajax_custom_add_to_cart', 'custom_add_to_cart_handler');

add_action('wp_ajax_nopriv_custom_add_to_cart', 'custom_add_to_cart_handler');



function custom_add_to_cart_handler() {

    $product_id = intval($_POST['product_id']);

    $quantity = intval($_POST['quantity']);

    $note = sanitize_text_field($_POST['note']);

    

    // Thêm sản phẩm vào giỏ WooCommerce

    $cart_item_key = WC()->cart->add_to_cart($product_id, $quantity);

    

    if ($cart_item_key) {

        // Lưu ghi chú vào cart item

        if (!empty($note)) {

            WC()->cart->cart_contents[$cart_item_key]['order_note'] = $note;

            WC()->cart->set_session();

        }

        

        // Lấy số lượng sản phẩm trong giỏ

        $cart_count = WC()->cart->get_cart_contents_count();

        

        // URL trang giỏ hàng

        $cart_url = wc_get_cart_url();

        

        wp_send_json_success(array(

            'message' => 'Đã thêm vào giỏ hàng',

            'cart_count' => $cart_count,

            'cart_url' => $cart_url,

            'fragments' => apply_filters('woocommerce_add_to_cart_fragments', array()),

            'cart_hash' => WC()->cart->get_cart_hash()

        ));

    } else {

        wp_send_json_error(array(

            'message' => 'Không thể thêm vào giỏ hàng'

        ));

    }

}



// Hiển thị ghi chú trong giỏ hàng

add_filter('woocommerce_get_item_data', 'display_order_note_in_cart', 10, 2);

function display_order_note_in_cart($item_data, $cart_item) {

    if (isset($cart_item['order_note']) && !empty($cart_item['order_note'])) {

        $item_data[] = array(

            'key' => 'Ghi chú',

            'value' => esc_html($cart_item['order_note'])

        );

    }

    return $item_data;

}



// Lưu ghi chú vào order khi checkout

add_action('woocommerce_checkout_create_order_line_item', 'save_order_note_to_order_items', 10, 4);

function save_order_note_to_order_items($item, $cart_item_key, $values, $order) {

    if (isset($values['order_note']) && !empty($values['order_note'])) {

        $item->add_meta_data('Ghi chú', $values['order_note'], true);

    }

}



/**

 * Dịch text WooCommerce sang tiếng Việt

 */

add_filter( 'gettext', 'custom_translate_woocommerce', 20, 3 );

add_filter( 'ngettext', 'custom_translate_woocommerce', 20, 3 );



function custom_translate_woocommerce( $translated, $text, $domain ) {



    if ( $domain === 'woocommerce' ) {



        $translations = array(



            // ===== SHOP =====

            'Add to cart'            => 'Thêm vào giỏ hàng',

            'Select options'         => 'Chọn tùy chọn',

            'View cart'              => 'Xem giỏ hàng',

            'Out of stock'           => 'Hết hàng',

            'In stock'               => 'Còn hàng',

            'Sale!'                  => 'Giảm giá',

            'Related products'       => 'Sản phẩm liên quan',



            // ===== CART =====

            'Cart'                   => 'Giỏ hàng',

            'Cart totals'            => 'Tổng giỏ hàng',

            'Subtotal'               => 'Tạm tính',

            'Total'                  => 'Tổng cộng',

            'Proceed to checkout'    => 'Tiến hành thanh toán',

            'Update cart'            => 'Cập nhật giỏ hàng',

            'Remove this item'       => 'Xóa sản phẩm',

            'Coupon code'            => 'Mã giảm giá',

            'Apply coupon'           => 'Áp dụng mã',



            // ===== CHECKOUT =====

            'Checkout'               => 'Thanh toán',

            'Billing details'        => 'Thông tin thanh toán',

            'Shipping details'       => 'Thông tin giao hàng',

            'Place order'            => 'Đặt hàng',

            'Your order'             => 'Đơn hàng của bạn',

            'Order notes'            => 'Ghi chú đơn hàng',

			 // ===== COUPON =====

            'Have a coupon? Click here to enter your code' 

                => 'Bạn có mã ưu đãi? Ấn vào đây để nhập mã',



            // ===== CHECKOUT FORM =====

            'Additional information' 

                => 'Thông tin bổ sung',



            'Notes about your order, e.g. special notes for delivery.' 

                => 'Ghi chú cho đơn hàng, ví dụ: ghi chú giao hàng.',



            // ===== PAYMENT =====

            'Check payments' 

                => 'Thanh toán chuyển khoản',



            'Cash on delivery' 

                => 'Thanh toán khi nhận hàng',



            // ===== PRIVACY =====

            'Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our %s.' 

                => 'Thông tin cá nhân của bạn sẽ được sử dụng để xử lý đơn hàng, nâng cao trải nghiệm trên website và cho các mục đích khác được mô tả trong %s.',



            'privacy policy' 

                => 'chính sách bảo mật',

			'Street address' => 'Địa chỉ',

			'Country / Region' => 'Quốc gia / Khu vực',



            // ===== ACCOUNT =====

            'My account'             => 'Tài khoản của tôi',

            'Orders'                 => 'Đơn hàng',

            'Downloads'              => 'Tải xuống',

            'Addresses'              => 'Địa chỉ',

            'Account details'        => 'Thông tin tài khoản',

            'Logout'                 => 'Đăng xuất',

            'Login'                  => 'Đăng nhập',

            'Register'               => 'Đăng ký',



            // ===== MESSAGE =====

            'Thank you. Your order has been received.' => 'Cảm ơn bạn. Đơn hàng đã được ghi nhận.',

            'No products in the cart.'                  => 'Giỏ hàng của bạn đang trống.',

        );



        if ( isset( $translations[ $text ] ) ) {

            $translated = $translations[ $text ];

        }

    }



    return $translated;

}

add_filter( 'loop_shop_per_page', 'custom_products_per_page', 20 );
function custom_products_per_page( $cols ) {
    return 27;
}

?>