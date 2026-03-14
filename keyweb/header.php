<?php
/**
 * The header for our theme.
 *
 * Displays all of the <head> section and everything up till <div id="content">
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width" />
    <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
    <meta name="google-site-verification" content="<?php echo _opt('google_verification'); ?>" />
    <title><?php is_front_page() ? _e('Trang chủ') : wp_title(''); ?> | <?php bloginfo('name'); ?></title>
    <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    <?php wp_head(); ?>
    <?php get_template_part('zkw_dynamic_css'); ?>
</head>

<body <?php body_class(); ?>>
    <div class="full-row header-top">
        <div class="inner-container">
            <div class="flag-language-switch">
                <div id="google_translate_element_kw" style="display: none;"></div>

                <div class="flag-selected lang-trigger" id="flag-selected">
                    <img class="current-flag" id="current-flag" src="https://flagcdn.com/w40/vn.png" alt="Tiếng Việt" width="24" />
                    <div class="flag-text">
                        <span class="current-lang-code" id="current-lang-code">Tiếng Việt</span>
                        <svg class="arrow-down" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="6 9 12 15 18 9" />
                        </svg>
                    </div>
                </div>

                <div class="flag-dropdown lang-dropdown" id="flag-dropdown" style="display: none;">
                    <!-- Dropdown items sẽ được JS tạo động -->
                </div>
            </div>
        </div>
    </div>

    <header class="full-row full-header">
        <div class="inner-header inner-container">
            <div class="header-logo">
                <?php if(_opt('logo')){
                    $src_logo = _opt('logo');
                }else{
                    $src_logo = get_template_directory_uri().'/css/images/no-logo.png';
                } ?>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
                    title="<?php echo esc_attr(bloginfo('name')); ?>"><img class="site-logo"
                        src="<?php echo $src_logo; ?>" title="<?php echo esc_attr(bloginfo('name')); ?>"
                        alt="<?php echo esc_attr(bloginfo('name')); ?>" /></a>
            </div>
            <div class="main-menu">
                <?php wp_nav_menu( array( 'theme_location' => 'max_mega_menu_1' ) ); ?>
            </div>
            <div class="header-right">
                <div class="flag-language-switch">
                    <div id="google_translate_element_kw_right" style="display: none;"></div>

                    <div class="flag-selected lang-trigger" id="flag-selected-right">
                        <img class="current-flag" id="current-flag-right" src="https://flagcdn.com/w40/vn.png" alt="Tiếng Việt" width="24" />
                        <div class="flag-text">
                           
                            <svg class="arrow-down" xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </div>
                    </div>

                    <div class="flag-dropdown lang-dropdown" id="flag-dropdown-right" style="display: none;">
                        <!-- Dropdown items sẽ được JS tạo động -->
                    </div>
                </div>

                <script type="text/javascript">
                    // Khởi tạo Google Translate - thêm 'ko' cho tiếng Hàn
                    function googleTranslateElementInit2() {
                        new google.translate.TranslateElement({
                            pageLanguage: 'vi',
                            includedLanguages: 'vi,en,ko',  // Thêm ko ở đây
                            autoDisplay: false
                        }, 'google_translate_element_kw');

                        // Đồng bộ ngôn ngữ từ cookie
                        setTimeout(syncLanguageFromCookie, 500);
                    }

                    // Đồng bộ ngôn ngữ từ cookie
                    function syncLanguageFromCookie() {
                        const match = document.cookie.match(/googtrans=\/[^\/]+\/([^;]+)/);
                        let lang = 'vi';
                        if (match) {
                            lang = match[1];
                        }

                        const select = document.querySelector('.goog-te-combo');
                        if (select && select.value !== lang) {
                            select.value = lang;
                            select.dispatchEvent(new Event('change'));
                        }

                        updateAllFlags(lang);
                    }

                    // Đổi ngôn ngữ
                    function changeLanguage(lang) {
                        const select = document.querySelector('.goog-te-combo');
                        if (select) {
                            select.value = lang;
                            select.dispatchEvent(new Event('change'));
                        }

                        // Lưu cookie
                        const date = new Date();
                        date.setTime(date.getTime() + 365 * 24 * 60 * 60 * 1000);
                        const expires = date.toUTCString();
                        const cookieValue = `/vi/${lang}`;

                        document.cookie = `googtrans=${cookieValue}; path=/; expires=${expires}; SameSite=None; Secure`;
                        if (window.location.hostname !== 'localhost') {
                            document.cookie = `googtrans=${cookieValue}; domain=.${window.location.hostname}; path=/; expires=${expires}; SameSite=None; Secure`;
                        }

                        updateAllFlags(lang);
                    }

                    // Cập nhật tất cả flag (thêm Hàn Quốc)
                    function updateAllFlags(currentLang) {
                        const flagMap = {
                            'vi': 'https://flagcdn.com/w40/vn.png',
                            'en': 'https://flagcdn.com/w40/us.png',
                            'ko': 'https://flagcdn.com/w40/kr.png'   // Flag Hàn Quốc
                        };

                        const codeMap = {
                            'vi': 'Tiếng Việt',
                            'en': 'English',
                            'ko': 'Korea'   // Tiếng Hàn (có thể đổi thành 'Tiếng Hàn' nếu muốn)
                        };

                        document.querySelectorAll('.flag-language-switch').forEach(switcher => {
                            const flagImg = switcher.querySelector('.current-flag');
                            if (flagImg) flagImg.src = flagMap[currentLang] || flagMap['vi'];

                            const langCode = switcher.querySelector('.current-lang-code');
                            if (langCode) langCode.textContent = codeMap[currentLang] || 'Tiếng Việt';

                            const dropdown = switcher.querySelector('.flag-dropdown');
                            if (dropdown) {
                                dropdown.innerHTML = '';
                                Object.keys(flagMap).forEach(key => {
                                    if (key !== currentLang) {
                                        const item = document.createElement('div');
                                        item.className = 'flag-item';
                                        item.setAttribute('data-lang', key);
                                        item.innerHTML = `<img src="${flagMap[key]}" width="24" alt="${codeMap[key]}" /> ${codeMap[key]}`;
                                        item.addEventListener('click', () => {
                                            changeLanguage(key);
                                            dropdown.style.display = 'none';
                                            switcher.querySelector('.lang-trigger')?.classList.remove('active');
                                        });
                                        dropdown.appendChild(item);
                                    }
                                });
                            }
                        });
                    }

                    // DOM ready
                    document.addEventListener('DOMContentLoaded', function() {
                        // Toggle dropdown
                        document.querySelectorAll('.lang-trigger').forEach(trigger => {
                            trigger.addEventListener('click', function(e) {
                                e.stopPropagation();
                                const dropdown = this.nextElementSibling;
                                const isOpen = dropdown.style.display === 'block';

                                document.querySelectorAll('.flag-dropdown').forEach(d => d.style.display = 'none');
                                document.querySelectorAll('.lang-trigger').forEach(t => t.classList.remove('active'));

                                if (!isOpen) {
                                    dropdown.style.display = 'block';
                                    this.classList.add('active');
                                }
                            });
                        });

                        // Đóng khi click ngoài
                        document.addEventListener('click', function(e) {
                            const isClickInside = Array.from(document.querySelectorAll('.flag-language-switch')).some(switcher => 
                                switcher.contains(e.target)
                            );
                            if (!isClickInside) {
                                document.querySelectorAll('.flag-dropdown').forEach(d => d.style.display = 'none');
                                document.querySelectorAll('.lang-trigger').forEach(t => t.classList.remove('active'));
                            }
                        });

                        // Khởi tạo ban đầu
                        updateAllFlags('vi');
                    });
                </script>
            </div>
        </div>
    </header>

    <!-- Banner tùy theo trang Shop hoặc Chuyên mục sản phẩm -->
    <?php if (is_shop() || is_product_category()) : ?>
        <div class="full-row shop-banner">
            <?php
            $banner_image = '';
            $banner_title = woocommerce_page_title('', false);

            if (is_shop()) {
                $shop_page_id = wc_get_page_id('shop');
                if (has_post_thumbnail($shop_page_id)) {
                    $banner_image = get_the_post_thumbnail_url($shop_page_id, 'full');
                }
            } elseif (is_product_category()) {
                $term = get_queried_object();
                $thumbnail_id = get_term_meta($term->term_id, 'thumbnail_id', true);
                if ($thumbnail_id) {
                    $banner_image = wp_get_attachment_url($thumbnail_id);
                }
            }

            if (!empty($banner_image)) : ?>
                <img src="<?php echo esc_url($banner_image); ?>" alt="<?php echo esc_attr($banner_title); ?>" class="banner-img">
                <div class="banner-overlay"></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>