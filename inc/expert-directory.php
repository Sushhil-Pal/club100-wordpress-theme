<?php
if (!defined('ABSPATH')) exit;
add_action('init', function () {
    register_post_type('c100_expert', [
        'labels'=>['name'=>'Expert Services','singular_name'=>'Expert Service','add_new_item'=>'Add Expert Service'],
        'public'=>true,'show_in_rest'=>true,'has_archive'=>false,
        'rewrite'=>['slug'=>'book-an-expert','with_front'=>false],
        'supports'=>['title','editor','excerpt','thumbnail','page-attributes'],
        'menu_icon'=>'dashicons-groups',
    ]);
    register_block_type('club100/expert-directory',['api_version'=>3,'render_callback'=>'c100_expert_catalogue']);
    register_block_type('club100/expert-detail',['api_version'=>3,'render_callback'=>'c100_expert_detail']);
});
function c100_expert_services() {
    return get_posts(['post_type'=>'c100_expert','post_status'=>'publish','posts_per_page'=>-1,'orderby'=>['menu_order'=>'ASC','title'=>'ASC'],'no_found_rows'=>true]);
}
function c100_expert_image($post, $eager=false) {
    $attrs=['class'=>'c100-directory-image','loading'=>$eager?'eager':'lazy','decoding'=>'async','alt'=>''];
    if (has_post_thumbnail($post->ID)) return get_the_post_thumbnail($post->ID,'large',$attrs);
    $relative='/assets/images/experts/'.sanitize_file_name($post->post_name).'.webp';
    if (!is_file(get_template_directory().$relative)) return '<div class="c100-directory-placeholder" aria-hidden="true">Club100</div>';
    return '<img class="c100-directory-image" src="'.esc_url(get_template_directory_uri().$relative).'" width="900" height="600" loading="'.($eager?'eager':'lazy').'" decoding="async" alt="">';
}
function c100_expert_erp_attr($post) {
    $code=trim((string)get_post_meta($post->ID,'c100_erp_service_code',true));
    // Stable mappings for the four existing storefront posts; metadata may override.
    $defaults=['nutrition'=>'DIET-CONSULT','fitness-coach'=>'FITNESS-CONSULT','yoga'=>'YOGA-PERSONAL','face-yoga'=>'FACE-YOGA-PERSONAL'];
    if ($code==='') $code=$defaults[$post->post_name] ?? '';
    return $code==='' ? '' : ' data-c100-erp-expert="'.esc_attr($code).'"';
}
add_action('wp_enqueue_scripts',function(){
    $css='/assets/css/expert-directory.css';
    wp_enqueue_style('c100-expert-directory',get_template_directory_uri().$css,['c100-program-directory'],filemtime(get_template_directory().$css));
    $file='/assets/js/expert-directory.js';
    wp_enqueue_script('c100-expert-directory',get_template_directory_uri().$file,[],filemtime(get_template_directory().$file),true);
});
function c100_expert_cards($services, $related=false) {
    if (!$services) return '<p>Expert services are being prepared. Please check back for updates.</p>';
    $out='<div class="c100-directory-grid c100-visual-directory c100-expert-grid'.($related?' c100-expert-related-grid':'').'">';
    $tag=$related?'h3':'h2';
    foreach ($services as $service) {
        $out.='<a id="'.esc_attr($service->post_name).'" class="c100-directory-card c100-visual-card"'.c100_expert_erp_attr($service).' href="'.esc_url(get_permalink($service)).'">'.c100_expert_image($service).'<div class="c100-directory-content"><p class="c100-program-status">Coming soon</p><'.$tag.'>'.esc_html($service->post_title).'</'.$tag.'><p class="c100-directory-description">'.esc_html($service->post_excerpt).'</p><span class="c100-directory-cta">Explore service &rarr;</span></div></a>';
    }
    return $out.'</div>';
}
function c100_expert_catalogue() {
    return c100_expert_cards(c100_expert_services());
}
function c100_expert_detail() {
    $service=get_queried_object();
    if (!($service instanceof WP_Post) || $service->post_type!=='c100_expert') return '';
    $related=array_slice(array_values(array_filter(c100_expert_services(),function($p) use ($service){return $p->ID!==$service->ID;})),0,3);
    ob_start(); ?>
    <div class="c100-product-detail c100-expert-detail"<?php echo c100_expert_erp_attr($service); ?>>
      <nav class="c100-product-breadcrumb" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a> / <a href="<?php echo esc_url(home_url('/book-an-expert/')); ?>">Book an Expert</a> / <span aria-current="page"><?php echo esc_html($service->post_title); ?></span></nav>
      <section class="c100-product-hero"><div class="c100-product-media"><?php echo c100_expert_image($service,true); ?></div><div class="c100-product-info"><p class="club100-eyebrow">ONE-ON-ONE EXPERT SESSION</p><h1><?php echo esc_html($service->post_title); ?></h1><p class="c100-program-status">Coming soon</p><p class="c100-product-summary"><?php echo esc_html($service->post_excerpt); ?></p><ul class="c100-product-facts"><li>Online — from your home</li><li>Planned one-on-one guidance</li><li>Session duration to be announced</li></ul><div class="c100-product-availability"><h2>Session availability</h2><p>Expert details, session pricing and appointment availability will be announced before booking opens. Online booking is not yet available.</p><a class="c100-directory-button" href="<?php echo esc_url(home_url('/book-an-expert/')); ?>">Explore All Expert Services</a></div></div></section>
      <?php if ($service->post_content): ?><section class="c100-product-body"><?php echo wp_kses_post(wpautop($service->post_content)); ?></section><?php endif; ?>
      <?php if ($related): ?><section class="c100-product-related"><h2>Explore Other Expert Services</h2><?php echo c100_expert_cards($related,true); ?></section><?php endif; ?>
    </div><?php return ob_get_clean();
}
