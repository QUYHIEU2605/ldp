<?php // File này cho trang home ?>

<?php get_header(); ?>

<div class="full-row full-content">

    <!-- Banner chính -->
    <div class="section-homebanner">
        <img 
            src="<?php echo esc_url(_opt('home_banner_image', 'https://theme.hstatic.net/200000542971/1001285075/14/img_home_main_1_banner.jpg?v=732')); ?>" 
            alt="Banner trang chủ"
        >

        <div id="primary" class="inner-content inner-container">

            <?php _kw_get_lib('swiper'); ?>

            <div id="main2" class="content-wrap1">

                <!-- Nút CTA Đặt Bàn -->
                <?php 
                $booking_text = _opt('home_cta_booking_text', 'Đặt Bàn');
                $booking_link = _opt('home_cta_booking_link', '');
                if (!empty($booking_text)) : ?>
                    <a href="<?php echo esc_url($booking_link); ?>" class="btn-booking">
                        <?php echo esc_html($booking_text); ?>
                    </a>
                <?php endif; ?>

                <!-- Nút CTA Đặt Món Online -->
                <?php 
                $order_text = _opt('home_cta_order_text', 'Đặt Món Online');
                $order_link = _opt('home_cta_order_link', '');
                if (!empty($order_text)) : ?>
                    <a href="<?php echo esc_url($order_link); ?>" class="btn-order">
                        <?php echo esc_html($order_text); ?>
                    </a>
                <?php endif; ?>

            </div>
        </div>
    </div>

    <!-- Khối 3 dịch vụ / highlights -->
    <div class="home-service-box">
        <div class="content-home-service">

            <!-- Ô 1 -->
            <div class="item-service">
                <div class="box-img-service ratiobox">
                    <a href="<?php echo esc_url(_opt('home_service_1_link', '/pages/about-us')); ?>" data-expand="-1">
                        <img 
                            class="lazyautosizes ls-is-cached lazyloaded" 
                            data-sizes="auto" 
                            src="<?php echo esc_url(_opt('home_service_1_image', '//theme.hstatic.net/200000542971/1001285075/14/img_home_main_service_1.png?v=732')); ?>" 
                            alt="<?php echo esc_attr(_opt('home_service_1_text', 'Dịch vụ tốt nhất')); ?>"
                        >
                    </a>
                </div>
                <div class="info-service">
                    <a href="<?php echo esc_url(_opt('home_service_1_link', '/pages/about-us')); ?>">
                        <?php echo esc_html(_opt('home_service_1_text', 'THÀNH LẬP NĂM 2016')); ?>
                    </a>
                </div>
            </div>

            <!-- Ô 2 -->
            <div class="item-service">
                <div class="box-img-service ratiobox">
                    <a href="<?php echo esc_url(_opt('home_service_2_link', '/pages/lien-he')); ?>" data-expand="-1">
                        <img 
                            class="lazyautosizes ls-is-cached lazyloaded" 
                            data-sizes="auto" 
                            src="<?php echo esc_url(_opt('home_service_2_image', '//theme.hstatic.net/200000542971/1001285075/14/img_home_main_service_2.png?v=732')); ?>" 
                            alt="<?php echo esc_attr(_opt('home_service_2_text', 'Số lượng nhà hàng')); ?>"
                        >
                    </a>
                </div>
                <div class="info-service">
                    <a href="<?php echo esc_url(_opt('home_service_2_link', '/pages/lien-he')); ?>">
                        <?php echo esc_html(_opt('home_service_2_text', '6 ĐỊA ĐIỂM')); ?>
                    </a>
                </div>
            </div>

            <!-- Ô 3 -->
            <div class="item-service">
                <div class="box-img-service ratiobox">
                    <a href="<?php echo esc_url(_opt('home_service_3_link', '/blogs/gangsta')); ?>" data-expand="-1">
                        <img 
                            class="lazyautosizes ls-is-cached lazyloaded" 
                            data-sizes="auto" 
                            src="<?php echo esc_url(_opt('home_service_3_image', '//theme.hstatic.net/200000542971/1001285075/14/img_home_main_service_3.png?v=732')); ?>" 
                            alt="<?php echo esc_attr(_opt('home_service_3_text', 'Ẩm thực gốc')); ?>"
                        >
                    </a>
                </div>
                <div class="info-service">
                    <a href="<?php echo esc_url(_opt('home_service_3_link', '/blogs/gangsta')); ?>">
                        <?php echo esc_html(_opt('home_service_3_text', 'GANGSTA')); ?>
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>

<div class="full-row banner-home">
    <div class="inner-container banner-home-ct">
        <!-- Ảnh bên trái -->
        <div class="banner-left">
            <img 
                src="<?php echo esc_url(_opt('home_about_image')); ?>" 
                alt="THE GANGS" 
                class="banner-img"
            >
        </div>

        <!-- Nội dung bên phải -->
        <div class="banner-right">
            <h2 class="banner-title"><?php echo esc_html(_opt('home_about_title', 'KHÁM PHÁ')); ?></h2>
            <h3 class="banner-subtitle"><?php echo esc_html(_opt('home_about_subtitle', 'CÂU CHUYỆN CỦA THE GANGS')); ?></h3>

            <div class="banner-content">
                <p><?php echo wp_kses_post(_opt('home_about_description')); ?></p>

                <?php
                $num_features = min((int)_opt('home_about_number_features', 4), 8); // Giới hạn tối đa 8
                if ($num_features > 0) :
                ?>
                    <ul class="banner-list">
                        <?php for ($i = 1; $i <= $num_features; $i++) : 
                            $feature_text = _opt("home_about_feature_{$i}", '');
                            if (!empty($feature_text)) :
                        ?>
                            <li><?php echo wp_kses_post($feature_text); ?></li>
                        <?php endif; ?>
                        <?php endfor; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div><div class="full-row menu-section" style="background-image: url('<?php echo esc_url(_opt('home_menu_background')); ?>'); background-attachment: fixed; background-size: cover; background-position: center;">
    <div class="menu-conten">
        <!-- Bên trái: Thực đơn WooCommerce -->
        <div class="menu-left">
            <h2 class="menu-title"><?php echo esc_html(_opt('home_menu_title', 'THỰC ĐƠN CỦA CHÚNG TÔI')); ?></h2>
            <p class="menu-subtitle"><?php echo esc_html(_opt('home_menu_subtitle', 'NGÀY HÔM NAY')); ?></p>

            <?php
            $num_products = min((int)_opt('home_menu_number_products', 4), 8);
            $cat_slug = _opt('home_menu_category_slug', '');

            $args = array(
                'post_type'      => 'product',
                'posts_per_page' => $num_products,
                'orderby'        => 'title',
                'order'          => 'ASC',
            );

            if (!empty($cat_slug)) {
                $args['tax_query'] = array(
                    array(
                        'taxonomy' => 'product_cat',
                        'field'    => 'slug',
                        'terms'    => $cat_slug,
                    ),
                );
            }

            $products = new WP_Query($args);

            if ($products->have_posts()) : ?>
                <div class="menu-list">
                    <?php while ($products->have_posts()) : $products->the_post(); 
                        global $product;
                        $price_html = $product->get_price_html();
                        $short_desc = $product->get_short_description();
                        if (empty($short_desc)) {
                            $short_desc = wp_trim_words($product->get_description(), 12, '...');
                        }
                    ?>
                        <div class="menu-item">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="menu-thumbnail">
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_post_thumbnail('thumbnail', array('class' => 'menu-img')); ?>
                                    </a>
                                </div>
                            <?php endif; ?>

                            <div class="menu-info">
                                <h3 class="menu-name">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <?php if ($price_html) : ?>
                                    <div class="menu-price"><?php echo $price_html; ?></div>
                                <?php endif; ?>
                                <?php if ($short_desc) : ?>
                                    <div class="menu-desc"><?php echo wp_kses_post($short_desc); ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>

                <a href="<?php echo esc_url(_opt('home_menu_all_button_link', '/thuc-don')); ?>" class="menu-all-btn">
                    <?php echo esc_html(_opt('home_menu_all_button_text', 'Xem tất cả')); ?>
                </a>
            <?php else : ?>
                <p style="color: white; font-size: 18px;">Chưa có món ăn nào trong thực đơn hôm nay.</p>
            <?php endif; ?>
        </div>

        <!-- Bên phải: Gọi đặt bàn -->
        <div class="menu-right">
            <div class="booking-box">
                <h2 class="booking-title"><?php echo esc_html(_opt('home_booking_title', 'GỌI ĐẶT BÀN')); ?></h2>
                <p class="booking-status"><?php echo esc_html(_opt('home_booking_status', 'ĐANG MỞ CỬA')); ?></p>

                <div class="booking-content">
                    <?php
                    for ($i = 1; $i <= 3; $i++) {
                        $desc = _opt("home_booking_description_{$i}", '');
                        if (!empty($desc)) {
                            echo '<p>' . wp_kses_post($desc) . '</p>';
                        }
                    }
                    ?>
                </div>

                <div class="booking-time">
                    <span class="time-icon">🍽️</span>
                    <div class="time-text">
                        <?php echo wp_kses_post(_opt('home_booking_time_text')); ?>
                    </div>
                </div>

                <div class="booking-buttons">
                    <?php 
                    $phone = _opt('home_booking_phone', '');
                    if (!empty($phone)) : 
                    ?>
                        <a href="tel:<?php echo esc_attr($phone); ?>" class="btn-call">
                            <?php echo esc_html(_opt('home_booking_button_text', 'GỌI NGAY')); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="full-row must-try-section">
    <div class="inner-container">
        <div class="must-try-conten">
            <!-- Cột bên trái: Tiêu đề + 2 sản phẩm đầu -->
            <div class="must-try-left">
                <div class="must-try-title-wrapper">
                    <h2 class="must-try-title"><?php echo esc_html(_opt('home_musttry_title', 'MUST TRY')); ?></h2>
                    <p class="must-try-subtitle"><?php echo esc_html(_opt('home_musttry_subtitle', 'BON APETE')); ?></p>
                </div>

                <?php
                $num_products = min((int)_opt('home_musttry_number_products', 4), 4);
                $orderby = _opt('home_musttry_orderby', 'rand');
                $cat_slug = _opt('home_musttry_category_slug', '');

                $args = array(
                    'post_type'      => 'product',
                    'posts_per_page' => $num_products,
                    'orderby'        => $orderby,
                    'order'          => 'ASC',
                );

                if (!empty($cat_slug)) {
                    $args['tax_query'] = array(
                        array(
                            'taxonomy' => 'product_cat',
                            'field'    => 'slug',
                            'terms'    => $cat_slug,
                        ),
                    );
                }

                $products = new WP_Query($args);

                if ($products->have_posts()) :
                    $count = 0;
                    while ($products->have_posts()) : $products->the_post();
                        global $product;
                        $price_html = $product->get_price_html();
                        $short_desc = $product->get_short_description() ? $product->get_short_description() : wp_trim_words($product->get_description(), 20, '...');
                        $count++;

                        // Chỉ hiển thị 2 sản phẩm đầu ở cột trái
                        if ($count <= 2) :
                ?>
                            <div class="must-try-item">
                                <div class="must-try-img-wrap">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('medium_large', array('class' => 'must-try-img')); ?>
                                    <?php else : ?>
                                        <img src="https://via.placeholder.com/400x400?text=Không+có+ảnh" alt="<?php the_title_attribute(); ?>" class="must-try-img">
                                    <?php endif; ?>

                                    <!-- Overlay khi hover -->
                                    <div class="must-try-overlay-info">
                                        <a href="<?php the_permalink(); ?>" class="overlay-btn">
                                            <h3 class="overlay-title"><?php the_title(); ?></h3>
                                            <div class="overlay-desc"><?php echo wp_kses_post($short_desc); ?></div>
                                            <div class="overlay-rating">★★★★★</div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                <?php
                        endif;
                    endwhile;
                endif;
                ?>
            </div>

            <!-- Cột bên phải: 2 sản phẩm còn lại + nội dung + nút xem thêm -->
            <div class="must-try-right">
                <?php
                // Tiếp tục hiển thị sản phẩm 3 và 4
                if ($products->have_posts()) :
                    rewind_posts(); // Reset để lặp lại từ đầu
                    $count = 0;
                    while ($products->have_posts()) : $products->the_post();
                        global $product;
                        $price_html = $product->get_price_html();
                        $short_desc = $product->get_short_description() ? $product->get_short_description() : wp_trim_words($product->get_description(), 10, '...');
                        $count++;

                        if ($count > 2 && $count <= 4) :
                ?>
                            <div class="must-try-item">
                                <div class="must-try-img-wrap">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <?php the_post_thumbnail('medium_large', array('class' => 'must-try-img')); ?>
                                    <?php else : ?>
                                        <img src="https://via.placeholder.com/400x400?text=Không+có+ảnh" alt="<?php the_title_attribute(); ?>" class="must-try-img">
                                    <?php endif; ?>

                                    <!-- Overlay khi hover -->
                                    <div class="must-try-overlay-info">
                                        <a href="<?php the_permalink(); ?>" class="overlay-btn">
                                            <h3 class="overlay-title"><?php the_title(); ?></h3>
                                            <div class="overlay-desc"><?php echo wp_kses_post($short_desc); ?></div>
                                            <div class="overlay-rating">★★★★★</div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                <?php
                        endif;
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>

                <!-- Nội dung văn bản + nút xem thêm -->
                <div class="must-try-text">
                    <p><?php echo wp_kses_post(_opt('home_musttry_text_description')); ?></p>

                    <a href="<?php echo esc_url(_opt('home_musttry_button_link', '/thuc-don')); ?>" class="must-try-btn">
                        <?php echo esc_html(_opt('home_musttry_button_text', 'Xem thêm')); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div><div class="full-row branches-section">
    <div class="inner-container home-slides-branches">

        <h2 class="branches-title"><?php echo esc_html(_opt('home_branches_title', 'TẤT CẢ CHI NHÁNH')); ?></h2>

        <div class="branches-swiper-wrapper">
            <div class="swiper branches-swiper">
                <div class="swiper-wrapper">

                    <?php
                    $num_branches = min((int)_opt('home_branches_number', 3), 10);

                    for ($i = 1; $i <= $num_branches; $i++) :
                        $image   = _opt("home_branch_{$i}_image");
                        $name    = _opt("home_branch_{$i}_name");
                        $address = _opt("home_branch_{$i}_address");
                        $phone   = _opt("home_branch_{$i}_phone");
                        $hours   = _opt("home_branch_{$i}_hours");

                        // Chỉ hiển thị nếu có ít nhất tên hoặc ảnh
                        if (empty($image) && empty($name)) continue;
                    ?>

                        <div class="swiper-slide branch-slide">
                            <?php if (!empty($image)) : ?>
                                <img src="<?php echo esc_url($image); ?>" 
                                     alt="<?php echo esc_attr($name ?: 'Chi nhánh The Gangs'); ?>" 
                                     class="branch-image">
                            <?php endif; ?>

                            <div class="branch-info">
                                <?php if (!empty($address)) : ?>
                                    <p class="address"><span class="icon">📍</span> <?php echo esc_html($address); ?></p>
                                <?php endif; ?>

                                <?php if (!empty($phone)) : ?>
                                    <p class="phone"><span class="icon">📞</span> <?php echo esc_html($phone); ?></p>
                                <?php endif; ?>

                                <?php if (!empty($hours)) : ?>
                                    <p class="hours"><span class="icon">⏰</span> <?php echo esc_html($hours); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>

                    <?php endfor; ?>

                </div>

                <!-- Dots -->
                <div class="swiper-pagination"></div>

                <!-- Arrows custom -->
                <div class="swiper-button-prev"><i class="fa fa-chevron-left"></i></div>
                <div class="swiper-button-next"><i class="fa fa-chevron-right"></i></div>
            </div>
        </div>

    </div>
</div>
<?php
// Gọi thư viện nếu cần (Swiper cho mobile swipe nếu muốn, nhưng ở đây dùng grid tĩnh)
_kw_get_lib('swiper'); // Optional: nếu muốn thêm slider trên mobile

// Query 9 bài viết mới nhất (thay 'post' bằng 'su-kien' nếu dùng CPT)
$args = array(
    'post_type'      => 'post',          // hoặc 'su-kien' nếu có CPT
    'posts_per_page' => 9,
    'orderby'        => 'date',
    'order'          => 'DESC',
    // Optional: lọc category nếu có
    // 'category_name'  => 'su-kien',   // slug category
    // hoặc 'tax_query' nếu dùng taxonomy custom
);
$query = new WP_Query($args);
?>
<div class="full-row tintuc-section">
    <div class="inner-container tintuc">

        <!-- Tiêu đề -->
        <h2 class="tintuc-title"><?php echo esc_html(_opt('home_events_title', 'SỰ KIỆN TẠI THE GANGS')); ?></h2>

        <?php
        $num_posts   = min((int)_opt('home_events_number_posts', 3), 9);
        $cat_slug    = _opt('home_events_category_slug', 'su-kien');
        $orderby     = _opt('home_events_orderby', 'date');

        $args = array(
            'post_type'      => 'post',
            'posts_per_page' => $num_posts,
            'orderby'        => $orderby,
            'order'          => 'DESC',
            'post_status'    => 'publish',
        );

        // Nếu có danh mục thì lọc theo slug
        if (!empty($cat_slug)) {
            $args['category_name'] = $cat_slug;
        }

        $query = new WP_Query($args);

        if ($query->have_posts()) : ?>
            <div class="tintuc-grid">
                <?php while ($query->have_posts()) : $query->the_post(); ?>
                    <?php
                    // Lấy ngày đăng bài (có thể thay bằng custom field nếu dùng ACF)
                    $ngay  = get_the_date('d');
                    $thang = get_the_date('m');
                    ?>

                    <div class="tintuc-card">
                        <a href="<?php the_permalink(); ?>" class="tintuc-link">
                            <?php if (has_post_thumbnail()) : ?>
                                <div class="tintuc-image">
                                    <?php the_post_thumbnail('medium_large', ['class' => 'img-full']); ?>
                                    <!-- Tag đỏ góc trên -->
                                    <div class="tintuc-tag">
                                        <span class="ngay"><?php echo esc_html($ngay); ?></span>
                                        <span class="thang">Tháng <?php echo esc_html($thang); ?></span>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <div class="tintuc-content">
                                <h3 class="tintuc-title-card"><?php the_title(); ?></h3>
                                <div class="tintuc-excerpt">
                                    <?php 
                                    $excerpt = get_the_excerpt();
                                    echo wp_trim_words($excerpt, 20, '...'); 
                                    ?>
                                </div>
                                <span class="doc-tiep">Đọc tiếp</span>
                            </div>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>

            <div class="tintuc-xemthem">
                <?php 
                $more_link = _opt('home_events_more_link', '/su-kien');
                $more_text = _opt('home_events_more_text', 'XEM THÊM SỰ KIỆN');
                $target    = _opt('home_events_more_target') ? ' target="_blank"' : '';
                ?>
                <a href="<?php echo esc_url($more_link); ?>" class="btn-xemthem"<?php echo $target; ?>>
                    <?php echo esc_html($more_text); ?>
                </a>
            </div>

            <?php wp_reset_postdata(); ?>
        <?php else : ?>
            <p>Chưa có sự kiện nào.</p>
        <?php endif; ?>

    </div>
</div>

    <?php get_footer(); ?>