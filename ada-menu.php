<?php
/**
 * Plugin Name:         Ada Asya Kafe Menüsü
 * Plugin URI:          https://yusufkecici.com.tr
 * Description:         Ada Asya Kafe için özel, modern ve düzenlenebilir dijital menü. Kullanım: [ada_kafe_menu]
 * Version:             2.3 (Ana Başlık & Renkli Başlık Kartları)
 * Author:              Yusuf Keçici
 * Author URI:          https://yusufkecici.com.tr
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// 1. CPT ve Taksonomi Kurulumu
add_action('init', 'ada_menu_setup_post_type');
function ada_menu_setup_post_type() {
    register_post_type('ada_menu_item', ['labels' => ['name' => 'Menü Öğeleri', 'singular_name' => 'Menü Öğesi'], 'public' => true, 'has_archive' => false, 'menu_icon' => 'dashicons-food', 'supports' => ['title', 'thumbnail'], 'rewrite' => ['slug' => 'menu-item']]);
    register_taxonomy('ada_menu_category', 'ada_menu_item', ['labels' => ['name' => 'Menü Kategorileri', 'singular_name' => 'Menü Kategorisi'], 'public' => true, 'hierarchical' => true]);
}

// 2. Fiyat Meta Kutusu
add_action('add_meta_boxes', 'ada_menu_add_price_metabox'); function ada_menu_add_price_metabox() { add_meta_box('ada_menu_price_box', 'Ürün Fiyatı', 'ada_menu_price_box_html', 'ada_menu_item', 'normal', 'high'); }
function ada_menu_price_box_html($post) { $price = get_post_meta($post->ID, '_ada_menu_price', true); wp_nonce_field('ada_menu_save_price_nonce', 'ada_menu_price_nonce'); echo '<label for="ada_menu_price_field">Fiyat (₺):</label><input type="text" id="ada_menu_price_field" name="ada_menu_price_field" value="' . esc_attr($price) . '" style="width:100%;">'; }
add_action('save_post', 'ada_menu_save_price_meta'); function ada_menu_save_price_meta($post_id) { if (isset($_POST['ada_menu_price_nonce']) && wp_verify_nonce($_POST['ada_menu_price_nonce'], 'ada_menu_save_price_nonce')) { if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return; if (!current_user_can('edit_post', $post_id)) return; if (isset($_POST['ada_menu_price_field'])) update_post_meta($post_id, '_ada_menu_price', sanitize_text_field($_POST['ada_menu_price_field'])); } if (isset($_POST['_inline_edit']) && wp_verify_nonce($_POST['_inline_edit'], 'inlineeditnonce')) { if (isset($_POST['_ada_menu_price'])) update_post_meta($post_id, '_ada_menu_price', sanitize_text_field($_POST['_ada_menu_price'])); } }

// 3. Shortcode (Ana Başlık ve Renkli Başlık Kartı ile Güncellendi)
add_shortcode('ada_kafe_menu', 'ada_menu_shortcode_func');
function ada_menu_shortcode_func() {
    ob_start();
    $categories = get_terms(['taxonomy' => 'ada_menu_category', 'hide_empty' => true, 'orderby' => 'name', 'order' => 'ASC']);
    $category_details = [ 'Sıcak İçecekler' => ['icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 8h.01M3 8h4.03M19 8h2M5 12h2M5 16h2M19 12h.01M19 16h.01M8 21h8v-5H8v5Z"/><path d="M8 5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v3H8V5Z"/></svg>', 'class' => 'hot-drinks'], 'Soğuk İçecekler' => ['icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 2v2m4-2v2m4-2v2"/><path d="M21.3 14.7A2.5 2.5 0 0 0 20 12H4a2.5 2.5 0 0 0-1.3 4.7L3 17h18l.3-2.3Z"/><path d="M8 12v5m4-5v8m4-8v5"/><path d="M5.2 12a5.5 5.5 0 0 1 11.2 0"/></svg>', 'class' => 'cold-drinks'], 'Tatlı ve Pastalar' => ['icon' => '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 13.7v3.3c0 1.1.9 2 2 2h1.3"/><path d="M18.8 21H20c1.1 0 2-.9 2-2v-3.3"/><path d="M2 12.3v-1.6c0-1.1.9-2 2-2h16c1.1 0 2 .9 2 2v1.6"/><path d="M16 8V6.4c0-1.1-.9-2-2-2h-4c-1.1 0-2 .9-2 2V8"/><path d="M12 22v-6m0-4V2"/></svg>', 'class' => 'desserts'], ];
    
    echo '<div class="ada-menu-container">';
    // --- YENİ EKLENEN ANA BAŞLIK ---
    echo '<header class="ada-menu-main-header"><h1>Ada Asya Lezzet Menüsü</h1></header>';

    if (!empty($categories) && !is_wp_error($categories)) {
        echo '<nav class="ada-menu-card-nav">';
        foreach ($categories as $index => $category) {
            $details = isset($category_details[$category->name]) ? $category_details[$category->name] : ['icon' => '', 'class' => 'default-card-class'];
            $is_active = ($index === 0) ? 'active' : '';
            echo '<div class="ada-menu-card ' . $details['class'] . ' ' . $is_active . '" data-target="#' . $category->slug . '">'; echo $details['icon']; echo '<span>' . esc_html($category->name) . '</span></div>';
        } echo '</nav>';
        echo '<div class="ada-menu-content-panels">';
        foreach ($categories as $index => $category) {
            $details = isset($category_details[$category->name]) ? $category_details[$category->name] : ['icon' => '', 'class' => 'default-card-class'];
            $is_active = ($index === 0) ? 'active' : '';
            echo '<div class="ada-menu-panel ' . $is_active . '" id="' . $category->slug . '">';
            // --- GÜNCELLENEN BAŞLIK KARTI (RENK SINIFI EKLENDİ) ---
            echo '<div class="ada-current-category-header ' . $details['class'] . '">';
            echo '<span>' . esc_html($category->name) . '</span>';
            echo '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>';
            echo '</div>';

            $args = ['post_type' => 'ada_menu_item', 'posts_per_page' => -1, 'tax_query' => [['taxonomy' => 'ada_menu_category', 'field' => 'term_id', 'terms' => $category->term_id]], 'orderby' => 'date', 'order' => 'ASC'];
            $items_query = new WP_Query($args);
            if ($items_query->have_posts()) {
                echo '<div class="ada-items-list">';
                while ($items_query->have_posts()) {
                    $items_query->the_post(); $price = get_post_meta(get_the_ID(), '_ada_menu_price', true);
                    echo '<div class="ada-menu-item"><span class="ada-item-name">' . get_the_title() . '</span><div class="ada-item-price-box"><span class="ada-item-price">' . esc_html($price) . ' ₺</span></div></div>';
                } echo '</div>';
            } wp_reset_postdata(); echo '</div>';
        } echo '</div>';
    } else { echo 'Menüye henüz ürün eklenmemiş.'; } echo '</div>'; return ob_get_clean();
}

// 4. CSS ve JS (Ana Başlık ve Renkli Başlık Kartı Stilleri Eklendi)
add_action('wp_enqueue_scripts', 'ada_menu_enqueue_assets');
function ada_menu_enqueue_assets() {
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap', false);
    $custom_css = "
    :root{ --ada-bg:#f8f9fa; --ada-text:#212529; --ada-border:#e9ecef; }
    body{ background-color: var(--ada-bg); }
    .ada-menu-container{ font-family:'Poppins', sans-serif; max-width:800px; margin:0 auto; padding:20px; color:var(--ada-text); }
    .ada-menu-main-header{ text-align:center; margin-bottom:40px; }
    .ada-menu-main-header h1{ font-size:28px; font-weight:700; color: var(--ada-text); padding-bottom:10px; border-bottom:3px solid; border-image:linear-gradient(45deg, #ff8c00, #e91e63) 1; display:inline-block; }
    .ada-menu-card-nav{ display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:20px; margin-bottom:30px; }
    .ada-menu-card{ display:flex; flex-direction:column; align-items:center; justify-content:center; padding:30px 20px; border-radius:16px; cursor:pointer; transition:all .3s ease; color:white; box-shadow:0 4px 15px rgba(0,0,0,0.1); }
    .ada-menu-card:hover{ transform:translateY(-5px); box-shadow:0 8px 25px rgba(0,0,0,0.15); }
    .ada-menu-card.active{ transform:translateY(-5px); box-shadow:0 8px 25px rgba(0,0,0,0.2); border:2px solid rgba(255,255,255,0.8); }
    .ada-menu-card.hot-drinks{ background:linear-gradient(45deg, #ff8c00, #ff5722); }
    .ada-menu-card.cold-drinks{ background:linear-gradient(45deg, #00c6ff, #0072ff); }
    .ada-menu-card.desserts{ background:linear-gradient(45deg, #e91e63, #c2185b); }
    .ada-menu-card svg{ width:36px; height:36px; margin-bottom:12px; }
    .ada-menu-card span{ font-size:18px; font-weight:600; }
    .ada-menu-panel{ display:none; }
    .ada-menu-panel.active{ display:block; animation:fadeIn .5s ease; }
    @keyframes fadeIn{ from{opacity:0; transform:translateY(10px)} to{opacity:1; transform:translateY(0)} }
    .ada-current-category-header{ display:flex; align-items:center; justify-content:space-between; padding:12px 20px; border-radius:12px; margin-bottom:15px; font-size:18px; font-weight:600; color:white; }
    .ada-current-category-header.hot-drinks{ background:linear-gradient(45deg, #ff8c00, #ff5722); }
    .ada-current-category-header.cold-drinks{ background:linear-gradient(45deg, #00c6ff, #0072ff); }
    .ada-current-category-header.desserts{ background:linear-gradient(45deg, #e91e63, #c2185b); }
    .ada-current-category-header svg{ width:20px; height:20px; stroke:white; }
    .ada-items-list{ background-color:#fff; padding:10px 30px; border-radius:16px; box-shadow:0 4px 15px rgba(0,0,0,0.05); }
    .ada-menu-item{ display:flex; align-items:center; justify-content:space-between; padding:20px 0; border-bottom:1px solid var(--ada-border); font-size:16px; }
    .ada-menu-item:last-child{ border-bottom:none; }
    .ada-item-name{ font-weight:500; padding-right:15px; }
    .ada-item-dots{ display:none; }
    .ada-item-price-box{ flex-shrink:0; }
    .ada-item-price{ font-weight:700; background-color:var(--ada-bg); padding: 5px 12px; border-radius:8px; }
    ";
    wp_register_style('ada-menu-styles', false); wp_enqueue_style('ada-menu-styles'); wp_add_inline_style('ada-menu-styles', $custom_css);
    $custom_js = "document.addEventListener('DOMContentLoaded',function(){const e=document.querySelectorAll('.ada-menu-card'),t=document.querySelectorAll('.ada-menu-panel');e.forEach(c=>{c.addEventListener('click',function(){const n=this.getAttribute('data-target');e.forEach(e=>e.classList.remove('active')),this.classList.add('active'),t.forEach(e=>e.classList.remove('active')),document.querySelector(n).classList.add('active')})})});";
    wp_register_script('ada-menu-script', false); wp_enqueue_script('ada-menu-script'); wp_add_inline_script('ada-menu-script', $custom_js);
}

// 5. Admin Listesi İyileştirmeleri
add_filter('manage_ada_menu_item_posts_columns', 'ada_menu_add_admin_columns'); function ada_menu_add_admin_columns($columns) { $columns['ada_menu_category'] = 'Kategori'; $columns['ada_menu_price'] = 'Fiyat'; return $columns; }
add_action('manage_ada_menu_item_posts_custom_column', 'ada_menu_custom_column_content', 10, 2); function ada_menu_custom_column_content($column, $post_id) { if ($column == 'ada_menu_price') echo esc_html(get_post_meta($post_id, '_ada_menu_price', true)) . ' ₺'; if ($column == 'ada_menu_category') { $terms = get_the_terms($post_id, 'ada_menu_category'); if ($terms) echo esc_html($terms[0]->name); else echo '—'; } }
add_action('restrict_manage_posts', 'ada_menu_add_category_filter'); function ada_menu_add_category_filter() { if (isset($_GET['post_type']) && $_GET['post_type'] == 'ada_menu_item') wp_dropdown_categories(['show_option_all' => 'Tüm Kategoriler', 'taxonomy' => 'ada_menu_category', 'name' => 'ada_menu_category', 'orderby' => 'name', 'selected' => isset($_GET['ada_menu_category']) ? $_GET['ada_menu_category'] : '', 'show_count' => true, 'hide_empty' => true]); }
add_action('quick_edit_custom_box', 'ada_menu_add_price_to_quick_edit', 10, 2); function ada_menu_add_price_to_quick_edit($column_name, $post_type) { if ($column_name == 'ada_menu_price') { wp_nonce_field('inlineeditnonce', '_inline_edit', false); echo '<fieldset class="inline-edit-col-right"><div class="inline-edit-col"><label><span class="title">Fiyat</span><span class="input-text-wrap"><input type="text" name="_ada_menu_price" class="text"></span></label></div></fieldset>'; } }
add_action('admin_footer-edit.php', 'ada_menu_admin_quick_edit_js'); function ada_menu_admin_quick_edit_js() { global $current_screen; if ($current_screen->post_type != 'ada_menu_item') return; ?> <script>jQuery(function($){var a=inlineEditPost.edit;inlineEditPost.edit=function(t){a.apply(this,arguments);var e=0;if("object"==typeof t)e=parseInt(this.getId(t));e>0&&$(".inline-edit-row input[name='_ada_menu_price']").val($("#post-"+e+" .ada_menu_price").text().replace("₺","").trim())}});</script> <?php }
add_action('pre_get_posts', 'ada_menu_filter_admin_query');
function ada_menu_filter_admin_query($query) { if (is_admin() && $query->is_main_query() && isset($query->query['post_type']) && $query->query['post_type'] == 'ada_menu_item') { $taxonomy = 'ada_menu_category'; if (isset($_GET[$taxonomy]) && is_numeric($_GET[$taxonomy]) && $_GET[$taxonomy] != 0) { $query->set('tax_query', [[ 'taxonomy' => $taxonomy, 'field' => 'term_id', 'terms' => $_GET[$taxonomy] ]]); } } }

// 6. Eklenti Aktivasyonu ve Deaktivasyonu
register_activation_hook(__FILE__, 'ada_menu_activate_and_load_data');
function ada_menu_activate_and_load_data() {
    ada_menu_setup_post_type(); flush_rewrite_rules();
    if (get_option('ada_menu_initial_setup_done')) return;
    $menu_data = [ 'Sıcak İçecekler' => [['name'=>'Americano','price'=>'100'],['name'=>'Lungo','price'=>'120'],['name'=>'Espresso','price'=>'80'],['name'=>'Double Espresso','price'=>'90'],['name'=>'Cappuccino','price'=>'130'],['name'=>'Cappuccino Vanilla','price'=>'140'],['name'=>'Cafe Latte','price'=>'120'],['name'=>'Caramel Latte','price'=>'130'],['name'=>'Mocha','price'=>'130'],['name'=>'Mocha Latte','price'=>'120'],['name'=>'Mocha Macciato','price'=>'130'],['name'=>'Flat White','price'=>'130'],['name'=>'Filter Coffee','price'=>'100'],['name'=>'Hot Chocolate','price'=>'130'],['name'=>'Klasik Türk Kahvesi','price'=>'75'],['name'=>'Duble Türk Kahvesi','price'=>'95'],['name'=>'Salep','price'=>'140'],['name'=>'Herbal Tea Frencpresste','price'=>'120'],['name'=>'Berry Hibiscus','price'=>'100'],['name'=>'Çay','price'=>'30']], 'Soğuk İçecekler' => [['name'=>'Iced Americano','price'=>'90'],['name'=>'Iced Latte','price'=>'90'],['name'=>'Iced Vanilla Latte','price'=>'90'],['name'=>'Iced Caramel Latte','price'=>'90'],['name'=>'Iced Caramel Macciato','price'=>'90'],['name'=>'Iced Mocha','price'=>'90'],['name'=>'Milkshake','price'=>'100'],['name'=>'Frappe','price'=>'90'],['name'=>'Sneakers Special','price'=>'100'],['name'=>'Ada Fresh Special','price'=>'90'],['name'=>'Italyan Sodası','price'=>'100'],['name'=>'Frozen','price'=>'90'],['name'=>'Cool Lime','price'=>'90'],['name'=>'Churchill','price'=>'75'],['name'=>'Lemonade','price'=>'75'],['name'=>'Iced Filter Coffee','price'=>'90'],['name'=>'Iced Mistro Filter Coffee','price'=>'90'],['name'=>'Bubble Tea','price'=>'120'],['name'=>'Ice Tea','price'=>'80'],['name'=>'Soda','price'=>'40'],['name'=>'Meyveli Soda','price'=>'50'],['name'=>'Su','price'=>'25'],['name'=>'Şişe Cola','price'=>'50'],['name'=>'Kutu Cola','price'=>'70'],['name'=>'Niğde Gazozu','price'=>'50'],['name'=>'Çamlıca Portakal','price'=>'70']], 'Tatlı ve Pastalar' => [['name'=>'Volkan Tiramisu','price'=>'160'],['name'=>'Mozaik Pasta','price'=>'140'],['name'=>'Gökkuşağı Pasta','price'=>'160'],['name'=>'Tost','price'=>'100'],['name'=>'Kurabiye','price'=>'140']] ];
    foreach ($menu_data as $cat_name => $items) {
        if (!term_exists($cat_name, 'ada_menu_category')) wp_insert_term($cat_name, 'ada_menu_category');
        $cat_info = get_term_by('name', $cat_name, 'ada_menu_category');
        foreach ($items as $item) {
            if (null == get_page_by_title($item['name'], OBJECT, 'ada_menu_item')) {
                $post_id = wp_insert_post(['post_title' => $item['name'], 'post_type' => 'ada_menu_item', 'post_status' => 'publish']);
                if ($post_id) { add_post_meta($post_id, '_ada_menu_price', $item['price']); wp_set_post_terms($post_id, $cat_info->term_id, 'ada_menu_category'); }
            }
        }
    } add_option('ada_menu_initial_setup_done', true);
}
register_deactivation_hook(__FILE__, 'ada_menu_deactivate');
function ada_menu_deactivate() { delete_option('ada_menu_initial_setup_done'); }