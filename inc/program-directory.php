<?php
/** Shared navigation and specialised program directory. */
if (!defined('ABSPATH')) exit;
require_once __DIR__.'/expert-directory.php';

function c100_specialised_pages($women = false) {
    $parent = get_page_by_path('wellness');
    if (!$parent || $parent->post_status !== 'publish') return [];
    $args = ['post_type'=>'page','post_parent'=>$parent->ID,'post_status'=>'publish','posts_per_page'=>-1,'orderby'=>['menu_order'=>'ASC','title'=>'ASC'],'no_found_rows'=>true];
    if ($women) $args['meta_query'] = [['key'=>'c100_womens_care','value'=>'1']];
    return get_posts($args);
}
function c100_nav_link($label, $url) {
    return '<a href="'.esc_url($url).'">'.esc_html($label).'</a>';
}
function c100_nav_group($label, $links) {
    $out = '<details class="c100-nav-group"><summary>'.($label === 'Fitness programs' ? '<span class="c100-fitness-nav-label">Fitness programs</span>' : esc_html($label)).'<span aria-hidden="true" class="c100-nav-chevron"></span></summary><ul class="c100-nav-dropdown">';
    foreach ($links as $link) $out .= '<li>'.c100_nav_link($link[0], $link[1]).'</li>';
    return $out.'</ul></details>';
}
function c100_primary_navigation() {
    $fitness = [];
    foreach (['Everyday Fitness'=>'general-fitness','Weight Management'=>'weight-management','Active 50+'=>'active-50','Sports Fitness'=>'sports-fitness','Performance Training'=>'performance-training'] as $label=>$slug) {
        $fitness[] = [$label, add_query_arg('program',$slug,home_url('/ways-to-train/'))];
    }
    $wellness = [];
    foreach (c100_specialised_pages() as $page) $wellness[] = [$page->post_title,get_permalink($page)];
    $wellness[] = ['Explore All Specialised Programs',home_url('/wellness/')];
    $expert = [];
    foreach (c100_expert_services() as $service) $expert[] = [$service->post_title,get_permalink($service)];
    $expert[] = ['Explore All Experts',home_url('/book-an-expert/')];
    return '<div class="c100-nav-wrap"><button type="button" class="c100-nav-toggle" aria-controls="c100-primary-menu" aria-expanded="false" aria-label="Open navigation"><span aria-hidden="true">☰</span></button><nav id="c100-primary-menu" class="c100-primary-menu" aria-label="Primary navigation">'.'<div class="c100-fitness-nav">'.c100_nav_link('Fitness',home_url('/#club100-programs')).c100_nav_group('Fitness programs',$fitness).'</div>'.c100_nav_group('Specialised Programs',$wellness).c100_nav_link("Women's Care",home_url('/womens-care/')).c100_nav_group('Book an Expert',$expert).c100_nav_link('Corporate Wellness',home_url('/corporate/')).'</nav></div>';
}
add_shortcode('c100_primary_navigation','c100_primary_navigation');

function c100_program_image($page) {
    if (has_post_thumbnail($page->ID)) return get_the_post_thumbnail($page->ID, 'medium_large', ['class'=>'c100-directory-image','loading'=>'lazy','decoding'=>'async','alt'=>'']);
    $slug = sanitize_file_name($page->post_name);
    $relative = '/assets/images/wellness/'.$slug.'.webp';
    if (!is_file(get_template_directory().$relative)) return '';
    return '<img class="c100-directory-image" src="'.esc_url(get_template_directory_uri().$relative).'" width="720" height="480" loading="lazy" decoding="async" alt="">';
}
function c100_erp_program_attr($id) {
    $code = trim((string)get_post_meta($id, 'c100_erp_program_code', true));
    return $code === '' ? '' : ' data-c100-erp-program="'.esc_attr($code).'"';
}
function c100_program_cards($women=false, $heading='h2') {
    $pages = c100_specialised_pages($women);
    if ($women) {
        // Curated priority only for Women's Care; retain directory order for future programs.
        $priority = ['pcos'=>0, 'prenatal'=>1, 'postnatal'=>2, 'face-yoga'=>3, 'nutrition'=>4];
        $ordered = [];
        $remaining = [];
        foreach ($pages as $page) {
            if (isset($priority[$page->post_name])) $ordered[$priority[$page->post_name]] = $page;
            else $remaining[] = $page;
        }
        ksort($ordered);
        $pages = array_merge(array_values($ordered), $remaining);
    }
    $heading = $heading === 'h3' ? 'h3' : 'h2';
    $out = '<div class="c100-directory-grid c100-visual-directory">';
    foreach ($pages as $page) {
        $desc = get_post_meta($page->ID,'c100_program_summary',true);
        $image = c100_program_image($page);
        $out .= '<a class="c100-directory-card c100-visual-card"'.c100_erp_program_attr($page->ID).' href="'.esc_url(get_permalink($page)).'">'.($image ?: '<div class="c100-directory-placeholder" aria-hidden="true">Club100</div>').'<div class="c100-directory-content"><p class="c100-program-status">Upcoming program</p><'.$heading.'>'.esc_html($page->post_title).'</'.$heading.'><p class="c100-directory-description">'.esc_html($desc ?: 'Explore this specialised program.').'</p><span class="c100-directory-cta">Explore program &rarr;</span></div></a>';
    }
    if (!$pages) $out .= '<p>Specialised programs are being prepared. Please check back for updates.</p>';
    return $out.'</div>';
}
function c100_directory_shortcode($atts) {
    $atts = shortcode_atts(['women'=>'0','heading'=>'h2'],$atts);
    return c100_program_cards($atts['women']==='1', $atts['heading']);
}
add_shortcode('c100_program_directory','c100_directory_shortcode');
function c100_program_detail() {
    $id = get_queried_object_id();
    $post = get_post($id);
    $parent = get_page_by_path('wellness');
    if (!$post || !$parent || (int)$post->post_parent !== (int)$parent->ID) return '';
    $summary = get_post_meta($id,'c100_program_summary',true);
    $audience = get_post_meta($id,'c100_program_audience',true);
    $topics = preg_split('/\r?\n/',(string)get_post_meta($id,'c100_program_topics',true),-1,PREG_SPLIT_NO_EMPTY);
    $note = get_post_meta($id,'c100_program_note',true);
    $image = c100_program_image($post);
    $related = array_values(array_filter(c100_specialised_pages(), function($page) use ($id) { return (int)$page->ID !== (int)$id; }));
    // Prefer programs sharing the current program's Women's Care classification.
    $women = get_post_meta($id,'c100_womens_care',true);
    $preferred = array_filter($related, function($page) use ($women) { return get_post_meta($page->ID,'c100_womens_care',true) === $women; });
    $others = array_filter($related, function($page) use ($women) { return get_post_meta($page->ID,'c100_womens_care',true) !== $women; });
    $related = array_slice(array_merge($preferred,$others),0,3);
    ob_start(); ?>
    <div class="c100-product-detail"<?php echo c100_erp_program_attr($id); ?> >
      <nav class="c100-product-breadcrumb" aria-label="Breadcrumb"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span aria-hidden="true"> / </span><a href="<?php echo esc_url(get_permalink($parent)); ?>">Specialised Programs</a><span aria-hidden="true"> / </span><span aria-current="page"><?php echo esc_html(get_the_title($id)); ?></span></nav>
      <section class="c100-product-hero">
        <div class="c100-product-media"><?php echo $image ?: '<div class="c100-directory-placeholder" aria-hidden="true">Club100</div>'; ?></div>
        <div class="c100-product-info"><p class="club100-eyebrow">CLUB100 SPECIALISED PROGRAMS</p><h1><?php echo esc_html(get_the_title($id)); ?></h1><p class="c100-program-status">Coming soon</p>
          <?php if ($summary): ?><p class="c100-product-summary"><?php echo esc_html($summary); ?></p><?php endif; ?>
          <ul class="c100-product-facts"><li>Online — from your home</li><li>Planned expert guidance</li><li>Schedule and duration to be announced</li></ul>
          <div class="c100-product-availability" aria-live="polite" data-join-url="<?php echo esc_url(home_url('/join/')); ?>" data-session-facts="<?php echo esc_attr((string)get_post_meta($id, 'c100_program_session_facts', true)); ?>"><h2>Program availability</h2><p>Expert details, schedule, duration and pricing will be announced before enrolment opens. Online booking is not yet available.</p><a class="c100-directory-button" href="<?php echo esc_url(get_permalink($parent)); ?>">Explore All Specialised Programs</a></div>
        </div>
      </section>
      <?php if ($topics || $audience || $note): ?><section class="c100-product-body">
        <?php if ($topics): ?><h2>What You Will Experience</h2><p>Planned areas of focus</p><ul class="c100-product-topics"><?php foreach ($topics as $topic): ?><li><?php echo esc_html($topic); ?></li><?php endforeach; ?></ul><?php endif; ?>
        <?php if ($audience): ?><h2>Who Is This Program For?</h2><p><?php echo esc_html($audience); ?></p><?php endif; ?>
        <?php if ($note): ?><aside class="c100-program-note"><h2>Important Information</h2><p><?php echo esc_html($note); ?></p></aside><?php endif; ?>
      </section><?php endif; ?>
      <?php if ($related): ?><section class="c100-product-related"><h2>Explore Other Specialised Programs</h2><div class="c100-directory-grid c100-visual-directory">
        <?php foreach ($related as $page): ?><a class="c100-directory-card c100-visual-card"<?php echo c100_erp_program_attr($page->ID); ?> href="<?php echo esc_url(get_permalink($page)); ?>"><?php echo c100_program_image($page) ?: '<div class="c100-directory-placeholder" aria-hidden="true">Club100</div>'; ?><div class="c100-directory-content"><p class="c100-program-status">Upcoming program</p><h3><?php echo esc_html($page->post_title); ?></h3><p class="c100-directory-description"><?php echo esc_html(get_post_meta($page->ID,'c100_program_summary',true)); ?></p><span class="c100-directory-cta">Explore program &rarr;</span></div></a><?php endforeach; ?>
      </div></section><?php endif; ?>
    </div>
    <?php return ob_get_clean();
}
add_shortcode('c100_program_detail','c100_program_detail');

add_action('template_redirect',function(){
    $path = wp_parse_url($_SERVER['REQUEST_URI'] ?? '',PHP_URL_PATH);
    $old = wp_parse_url(home_url('/for-women/'),PHP_URL_PATH);
    if (untrailingslashit((string)$path) === untrailingslashit((string)$old) && ($page=get_page_by_path('womens-care')) && $page->post_status==='publish') {
        wp_safe_redirect(get_permalink($page),301); exit;
    }
}, 1);
add_action('wp_enqueue_scripts',function(){
    $base=get_template_directory(); $uri=get_template_directory_uri();
    wp_enqueue_style('c100-program-directory',$uri.'/assets/css/program-directory.css',['club100-global'],filemtime($base.'/assets/css/program-directory.css'));
    wp_enqueue_script('c100-program-directory',$uri.'/assets/js/program-directory.js',[],filemtime($base.'/assets/js/program-directory.js'),true);
});

// Phase 5B: render the directory at request time, without shortcode parsing.
add_action('init', function () {
    register_block_type('club100/program-directory', [
        'api_version' => 3,
        'attributes' => [
            'women' => ['type' => 'boolean', 'default' => false],
            'heading' => ['type' => 'string', 'default' => 'h2'],
        ],
        'render_callback' => function ($attributes) {
            return c100_program_cards(!empty($attributes['women']), $attributes['heading'] ?? 'h2');
        },
    ]);
});

/** Retire the duplicate Fitness landing page from the customer journey. */
add_action('template_redirect', function () {
    if (!is_page('fitness') || is_preview() || is_customize_preview()) return;
    if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET','HEAD'], true)) return;
    $query = wp_parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_QUERY);
    $target = home_url('/') . ($query ? '?' . $query : '') . '#club100-programs';
    wp_safe_redirect($target, get_option('blog_public') ? 301 : 302);
    exit;
}, 2);
