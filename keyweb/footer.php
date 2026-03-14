	<footer class="full-row full-footer">
		<div class="inner-footer inner-container">
			<div class="footer-box footer-box-1">
				<?php 
    $footer_img = _opt('footer_box1_image');
    $footer_alt = _opt('footer_box1_alt', 'The Gangs Zone - Footer Banner');
    
    if (!empty($footer_img)) : ?>
        <img class="footer-imgbot" 
             src="<?php echo esc_url($footer_img); ?>" 
             alt="<?php echo esc_attr($footer_alt); ?>">
    <?php else : ?>
        <!-- Fallback nếu không có ảnh -->
        <img class="footer-imgbot" 
             src="https://via.placeholder.com/1920x300?text=Footer+Banner" 
             alt="Footer Banner">
    <?php endif; ?>
				<h2><?php echo _opt('footer_company'); ?></h2>
				<!-- <div class="footer-content">
				
				</div> -->
				<a class="link_bct" href="<?php echo _opt('footer_bct_link'); ?>"><img loading="lazy" src="<?php echo _opt('footer_bct_image'); ?>" title="bct" alt="bct"></a>
			</div>
			<div class="footer-box footer-box-2">
				
				<div class="footer-content">
					<?php wp_nav_menu(array('theme_location' => 'footer_1', 'container' => 'false', 'menu_id' => 'footer-menu', 'menu_class' => 'menu')); ?>
				</div>
			</div>
			
		<div class="footer-box footer-box-4">
    <h2><?php echo esc_html(_opt('footer_title_ket_noi', 'KẾT NỐI VỚI CHÚNG TÔI')); ?></h2>

    <div class="footer-content">
        <!-- Cơ sở 1 -->
       <h3 class="cs-title"><?php echo esc_html(_opt('footer_cs1_title', 'Cơ sở 1')); ?></h3>
        <?php if (_opt('footer_facebook') || _opt('footer_youtube') || _opt('footer_instagram') || _opt('footer_twitter')) : ?>
            <div class="social-links">
                <?php if (_opt('footer_facebook')) : ?>
                    <a href="<?php echo esc_url(_opt('footer_facebook')); ?>" target="_blank">
                        <i class="fa-brands fa-facebook-f"></i> Facebook
                    </a>
                <?php endif; ?>

                <?php if (_opt('footer_youtube')) : ?>
                    <a href="<?php echo esc_url(_opt('footer_youtube')); ?>" target="_blank">
                        <i class="fa-brands fa-tiktok"></i> Tiktok
                    </a>
                <?php endif; ?>

                <?php if (_opt('footer_instagram')) : ?>
                    <a href="<?php echo esc_url(_opt('footer_instagram')); ?>" target="_blank">
                        <i class="fa-solid fa-globe"></i> Tripadvisor
                    </a>
                <?php endif; ?>
                </div>
          
        <?php endif; ?>

        <!-- Cơ sở 2 -->
        <h3 class="cs-title"><?php echo esc_html(_opt('footer_cs2_title', 'Cơ sở 2')); ?></h3>
        <?php if (_opt('footer_cs2_facebook') || _opt('footer_cs2_tiktok') || _opt('footer_cs2_instagram') || _opt('footer_cs2_twitter')) : ?>
            <div class="social-links">
                <?php if (_opt('footer_cs2_facebook')) : ?>
                    <a href="<?php echo esc_url(_opt('footer_cs2_facebook')); ?>" target="_blank">
                        <i class="fa-brands fa-facebook-f"></i> Facebook
                    </a>
                <?php endif; ?>

                <?php if (_opt('footer_cs2_tiktok')) : ?>
                    <a href="<?php echo esc_url(_opt('footer_cs2_tiktok')); ?>" target="_blank">
                        <i class="fa-brands fa-tiktok"></i> Tiktok
                    </a>
                <?php endif; ?>

                <?php if (_opt('footer_cs2_instagram')) : ?>
                    <a href="<?php echo esc_url(_opt('footer_cs2_instagram')); ?>" target="_blank">
                     <i class="fa-solid fa-globe"></i> Tripadvisor
                    </a>
                <?php endif; ?>

              
            </div>
        <?php endif; ?>
    </div>
</div>
		
	</footer>	
	<div class="full-row full-footer-bottom">
		<div class="inner-footer-bottom inner-container">
			<div class="footer-bottom left-footer-bottom">
				<?php echo _opt('footer_copyright'); ?>
			</div>
			<div class="footer-bottom mid-footer-bottom">
				<a href="<?php echo _opt('footer_dmca') ?>">
					<img loading="lazy" class="dmca" src="<?php echo get_template_directory_uri().'/css/images/dmca.png'; ?>" title="dmca" alt="dmca" />
				</a>
			</div>
			<div class="footer-bottom right-footer-bottom">
				<a class="design-by" href="https://keyweb.vn/">Thiết kế website bởi Keyweb.vn</a>
			</div>
		</div>
	</div>
	<script>
		if(jQuery(window).width()<=600) {
			jQuery('.footer-content').hide();
			jQuery('.footer-box h2').append('<i id="show-sft" class="fa fa-plus"></i><i id="hide-sft" class="fa fa-minus"></i>');
			setTimeout(function(){
				jQuery('.footer-box h2').on('click', function(){
					if(jQuery(this).is('.active-sft')) {
						jQuery(this).removeClass('active-sft').siblings('.footer-content').slideToggle(300);
					}else {
						jQuery(this).addClass('active-sft').siblings('.footer-content').slideToggle(300);
					}
				});
			},1000);
		}
	</script>
	<script>
document.addEventListener('DOMContentLoaded', function () {
    const swiper = new Swiper('.branches-swiper', {
        loop: true,                  // Lặp vô hạn
        speed: 800,
        slidesPerView: 1,            // Chỉ hiển thị đúng 1 slide mỗi lần (quan trọng nhất!)
        spaceBetween: 0,             // Không khoảng cách
        centeredSlides: false,       // Không căn giữa lệch
        effect: 'slide',             // Trượt ngang (mặc định, không fade)

        autoplay: false,             // Tắt tự chạy, bật nếu cần: { delay: 5000 }

        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },

        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },

        // Optional: Nếu có nhiều slide, tự động disable arrows/dots khi chỉ 1 slide
        watchOverflow: true,
    });
});
</script>
<div id="product-options-popup" class="product-popup-overlay" style="display: none;">
    <div class="product-popup-content">
        <div class="popup-header">
            <div class="product-thumb">
                <img id="popup-product-image" src="" alt="Sản phẩm">
            </div>
            <div class="product-info">
                <h3 id="popup-product-title"></h3>
                <p id="popup-product-desc"></p>
            </div>
            <button class="popup-close">×</button>
        </div>

        <div class="popup-body">
            <!-- Phần tùy chọn checkbox (sẽ được JS chèn động) -->
            <div id="popup-checkbox-options" class="popup-options"></div>

            <!-- Ghi chú -->
            <div class="popup-note">
                <label>Ghi chú:</label>
                <textarea id="popup-note" placeholder="Thêm ghi chú cho món này..."></textarea>
            </div>

            <!-- Số lượng -->
            <div class="popup-quantity">
                <label>Số lượng:</label>
                <div class="qty-controls">
                    <button class="qty-minus">-</button>
                    <input type="number" id="popup-quantity" value="1" min="1">
                    <button class="qty-plus">+</button>
                </div>
            </div>
        </div>

        <div class="popup-footer">
            <div class="popup-price">
                <span id="popup-total-price"></span>
            </div>
            <button id="popup-add-to-cart" class="add-to-cart-btn">THÊM VÀO GIỎ</button>
        </div>
    </div>
</div>
<script>
jQuery(document).ready(function($) {
    // Biến lưu sản phẩm đang chọn
    let currentProductId = 0;

    // Khi ấn nút "Thêm vào giỏ" (hoặc nút đặt hàng tùy theme)
    $(document).on('click', '.single_add_to_cart_button, .add_to_cart_button', function(e) {
        e.preventDefault(); // Ngăn hành vi mặc định để hiện popup

        const $button = $(this);
        currentProductId = $button.data('product_id') || $button.val(); // Lấy ID sản phẩm

        // Lấy thông tin sản phẩm qua AJAX (tên, ảnh, mô tả, tùy chọn)
        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'get_product_options_popup',
                product_id: currentProductId
            },
            success: function(response) {
                if (response.success) {
                    // Đổ dữ liệu vào popup
                    $('#popup-product-image').attr('src', response.data.image);
                    $('#popup-product-title').text(response.data.title);
                    $('#popup-product-desc').text(response.data.desc || '');
                    $('#popup-total-price').text(response.data.price);

                    // Đổ tùy chọn checkbox từ custom field
                    let optionsHtml = '';
                    if (response.data.options && response.data.options.length > 0) {
                        optionsHtml += '<label><strong>Tùy chọn:</strong></label><br>';
                        response.data.options.forEach(opt => {
                            optionsHtml += `
                                <label style="display: block; margin: 12px 0;">
                                    <input type="checkbox" name="tuy_chon[]" value="${opt}">
                                    ${opt}
                                </label>
                            `;
                        });
                    }
                    $('#popup-checkbox-options').html(optionsHtml);

                    // Hiện popup
                    $('#product-options-popup').fadeIn(300);
                }
            }
        });
    });

    // Đóng popup
    $('.popup-close, .product-popup-overlay').on('click', function(e) {
        if (e.target === this || $(e.target).hasClass('popup-close')) {
            $('#product-options-popup').fadeOut(200);
        }
    });

    // Điều chỉnh số lượng
    $('.qty-minus').on('click', function() {
        let qty = parseInt($('#popup-quantity').val());
        if (qty > 1) $('#popup-quantity').val(qty - 1);
    });

    $('.qty-plus').on('click', function() {
        let qty = parseInt($('#popup-quantity').val());
        $('#popup-quantity').val(qty + 1);
    });

    // Thêm vào giỏ từ popup
    $('#popup-add-to-cart').on('click', function() {
        const qty = $('#popup-quantity').val();
        const note = $('#popup-note').val();
        const checkboxes = [];
        $('input[name="tuy_chon[]"]:checked').each(function() {
            checkboxes.push($(this).val());
        });

        // Gửi AJAX thêm vào giỏ
        $.ajax({
            url: '<?php echo admin_url('admin-ajax.php'); ?>',
            type: 'POST',
            data: {
                action: 'add_product_to_cart_with_options',
                product_id: currentProductId,
                quantity: qty,
                note: note,
                options: checkboxes
            },
            success: function(response) {
                if (response.success) {
                    // Cập nhật giỏ hàng (mini cart nếu có)
                    $(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash]);
                    $('#product-options-popup').fadeOut(200);
                    alert('Đã thêm vào giỏ hàng!');
                }
            }
        });
    });
});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    const thumbnails = document.querySelectorAll('.thumbnail');
    const mainImg = document.querySelector('.main-product-img');

    if (!mainImg || thumbnails.length === 0) return;

    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', function() {
            // Xóa active class cũ
            thumbnails.forEach(t => t.classList.remove('active'));
            // Thêm active cho thumbnail được click
            this.classList.add('active');

            // Lấy src ảnh full
            const fullSrc = this.getAttribute('data-full');

            // Hiệu ứng chuyển ảnh (fade)
            mainImg.style.opacity = '0';
            setTimeout(() => {
                mainImg.src = fullSrc;
                mainImg.style.opacity = '1';
            }, 300);
        });
    });
});
</script>
	<?php _kw_get_lib('swiper'); ?>
	 <?php _kw_get_lib('google-translate'); ?>
	<?php _kw_get_lib('font-awesome-6'); ?>
	<?php get_template_part('zkw_addon'); ?>
	<?php wp_footer(); ?> 
</body>
</html>