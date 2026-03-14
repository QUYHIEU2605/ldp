<?php get_header(); ?>
<div class="full-row gioithieu">
    <div class="inner-gioithieu">
        <div class="inler-left">
            <img src="<?php echo esc_url(_opt('gioithieu_image')); ?>" alt="Giới thiệu">
        </div>
        <div class="inler-right">
            <h1><?php echo esc_html(_opt('gioithieu_title')); ?></h1>
            <p><?php echo wp_kses_post(_opt('gioithieu_description_1')); ?></p>
            <p><?php echo wp_kses_post(_opt('gioithieu_description_2')); ?></p>
            <p><?php echo wp_kses_post(_opt('gioithieu_description_3')); ?></p>
            <p><?php echo wp_kses_post(_opt('gioithieu_description_4')); ?></p>
        </div>
    </div>
</div>

<!-- Khối Lý do -->
<div class="full-row lydo">
    <div class="inner-container">
        <div class="lydo-header">
            <div class="subtitle-wrapper">
                <span class="icon-heart"><img src="<?php echo esc_url(_opt('lydo_icon')); ?>" alt=""></span>
                <span class="red-line">|</span>
                <h2><?php echo wp_kses_post(_opt('lydo_title')); ?></h2>
            </div>
        </div>

        <div class="features">
            <!-- Ô 1 -->
            <div class="feature-item">
                <div class="icon-circle stars">
                    <img src="<?php echo esc_url(_opt('lydo_item_1_image')); ?>" alt="">
                </div>
                <h3><?php echo esc_html(_opt('lydo_item_1_title')); ?></h3>
                <p><?php echo wp_kses_post(_opt('lydo_item_1_desc')); ?></p>
            </div>

            <!-- Ô 2 -->
            <div class="feature-item">
                <div class="icon-circle menu">
                    <img src="<?php echo esc_url(_opt('lydo_item_2_image')); ?>" alt="">
                </div>
                <h3><?php echo esc_html(_opt('lydo_item_2_title')); ?></h3>
                <p><?php echo wp_kses_post(_opt('lydo_item_2_desc')); ?></p>
            </div>

            <!-- Ô 3 -->
            <div class="feature-item">
                <div class="icon-circle smile">
                    <img src="<?php echo esc_url(_opt('lydo_item_3_image')); ?>" alt="">
                </div>
                <h3><?php echo esc_html(_opt('lydo_item_3_title')); ?></h3>
                <p><?php echo wp_kses_post(_opt('lydo_item_3_desc')); ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Khối Hero cuối -->
<div class="full-row hero-gangs">
    <div class="inner-container hero-inner">
        <div class="hero-content">
            <h1 class="hero-title"><?php echo wp_kses_post(_opt('hero_title')); ?></h1>
            <p class="hero-desc"><?php echo wp_kses_post(_opt('hero_description')); ?></p>
            <div class="hero-buttons">
                <a href="<?php echo esc_url(_opt('hero_button_1_link')); ?>" class="btn btn-red">
                    <?php echo esc_html(_opt('hero_button_1_text')); ?>
                </a>
                <a href="<?php echo esc_url(_opt('hero_button_2_link')); ?>" class="btn btn-white">
                    <?php echo esc_html(_opt('hero_button_2_text')); ?>
                </a>
            </div>
        </div>
    </div>
</div>
<?php get_footer(); ?>