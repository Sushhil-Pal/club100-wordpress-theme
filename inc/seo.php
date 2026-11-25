<?php
/** Club100 search and sharing metadata. */
if (!defined('ABSPATH')) exit;

function club100_is_wellness_detail($post) {
    if (!($post instanceof WP_Post) || $post->post_type !== 'page') return false;
    $parent = get_page_by_path('wellness');
    return $parent && (int)$post->post_parent === (int)$parent->ID;
}
function club100_seo_image($relative) {
    $path = get_template_directory() . $relative;
    $size = is_file($path) ? @getimagesize($path) : false;
    return $size ? ['url'=>get_template_directory_uri().$relative,'width'=>$size[0],'height'=>$size[1],'mime'=>$size['mime']] : null;
}
function club100_seo_post_image($post, $folder) {
    $id = get_post_thumbnail_id($post);
    if ($id) {
        $img = wp_get_attachment_image_src($id,'large');
        if ($img) return ['url'=>$img[0],'width'=>$img[1],'height'=>$img[2],'mime'=>get_post_mime_type($id)];
    }
    return club100_seo_image('/assets/images/'.$folder.'/'.sanitize_file_name($post->post_name).'.webp');
}
function club100_seo_text($value) {
    return trim(preg_replace('/\s+/u',' ',html_entity_decode(wp_strip_all_tags(strip_shortcodes((string)$value)), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
}
function club100_get_page_meta() {
    $rows = [
        'home'=>['Online Fitness – Strength, Yoga & Cardio at Home | Club100','Strength, Yoga and Cardio in one fitness membership. Train from home with guided workouts, live sessions and measurable progress. From ₹499/month, paid annually.','club100-home.jpg'],
        'ways-to-train'=>['Online Fitness Memberships & Plans | Club100','Compare Self, Group, Group Plus, Focus and Coach fitness memberships. Choose the training guidance that suits your goals, lifestyle and budget.','club100-home.jpg'],
        'join'=>['Complete Your Fitness Enrolment | Club100','Choose your membership duration and review your Club100 fitness enrolment.','club100-home.jpg'],
        'wellness'=>['Online Specialised Wellness Programs | Club100','Explore upcoming guided wellness programs for facial movement, metabolic wellness, women’s wellness and personalised nutrition from home.','club100-social-default.jpg'],
        'womens-care'=>["Women's Fitness & Wellness Programs | Club100",'Explore women’s fitness memberships and upcoming PCOS lifestyle support, prenatal and postnatal wellness, and nutrition guidance.','club100-social-default.jpg'],
        'book-an-expert'=>['Personal Fitness & Wellness Experts Online | Club100','Explore upcoming one-on-one online yoga, dietitian, fitness coaching and face yoga services from Club100.','club100-social-default.jpg'],
        'corporate'=>['Corporate Wellness & Employee Wellness Wallet | Club100','Empower employees with flexible wellness benefits through the Club100 Employee Wallet, online fitness memberships and corporate wellness programs.','club100-corporate.jpg'],
        'about'=>['About Club100 – Accessible Fitness & Wellness','Discover our mission to make fitness and wellness accessible, affordable, personalised and measurable.','club100-about.jpg'],
        'contact'=>['Contact Club100 – Enquiries & Member Support','Contact Club100 for fitness memberships, specialised wellness, expert services, corporate wellness and member support.','club100-contact.jpg'],
        'fitness-assessment'=>['Fitness Assessment & Fitness Score | Club100','Understand your fitness across body composition, cardiovascular health, strength, mobility, balance and well-being.','club100-assessment.jpg'],
        'societies'=>['Community Fitness Programs for Societies | Club100','Bring structured, varied and measurable fitness programs to your residential community with Club100.','club100-societies.jpg'],
        'society-join'=>['Join Your Society Fitness Program | Club100','Review your society fitness program enrolment.','club100-societies.jpg'],
    ];
    $post = get_queried_object();
    $key = is_front_page() ? 'home' : (is_page() && $post instanceof WP_Post ? $post->post_name : '');
    $fallback = club100_seo_image('/assets/images/social/club100-social-default.jpg');
    if (!is_front_page() && (club100_is_wellness_detail($post) || is_singular('c100_expert'))) {
        $wellness = club100_is_wellness_detail($post);
        $desc = club100_seo_text($wellness ? get_post_meta($post->ID,'c100_program_summary',true) : $post->post_excerpt);
        return ['title'=>club100_seo_text(get_the_title($post)).' | Club100','description'=>($desc ? $desc.' ' : '').($wellness ? 'Upcoming online wellness program.' : 'Upcoming one-on-one online expert service.'),'image'=>club100_seo_post_image($post,$wellness?'wellness':'experts') ?: $fallback];
    }
    if (isset($rows[$key])) {
        [$title,$description,$file] = $rows[$key];
        $image = club100_seo_image('/assets/images/social/'.$file) ?: $fallback;
        if ($key === 'womens-care') $image = club100_seo_image('/assets/images/womens-care/hero.webp') ?: $image;
        if ($key === 'wellness') $image = club100_seo_image('/assets/images/categories/wellness.webp') ?: $image;
        if ($key === 'book-an-expert') $image = club100_seo_image('/assets/images/banners/expert-services-banner.webp') ?: $image;
        return compact('title','description','image');
    }
    if (is_singular() && $post instanceof WP_Post) return ['title'=>club100_seo_text(get_the_title($post)).' | Club100','description'=>club100_seo_text($post->post_excerpt),'image'=>$fallback];
    return null;
}
function club100_document_title($parts) {
    $meta = club100_get_page_meta();
    if ($meta) { $parts['title']=$meta['title']; unset($parts['site'],$parts['tagline']); }
    return $parts;
}
add_filter('document_title_parts','club100_document_title');
function club100_seo_url() {
    if (is_front_page()) return home_url('/');
    return is_singular() ? wp_get_canonical_url(get_queried_object_id()) : '';
}
// Core emits the singular canonical; add a homepage canonical only for a non-singular front page.
add_action('wp_head',function(){
    if (is_front_page() && !is_singular()) echo '<link rel="canonical" href="'.esc_url(home_url('/')).'">'."\n";
},4);
add_filter('get_canonical_url',function($url,$post){
    if (is_front_page() && (int)$post->ID === get_queried_object_id()) return home_url('/');
    return $url;
},10,2);
function club100_social_meta() {
    $meta=club100_get_page_meta();
    if (!$meta || is_admin() || is_404()) return;
    $tags=['og:type'=>'website','og:site_name'=>'Club100','og:title'=>$meta['title'],'og:description'=>$meta['description'],'og:url'=>club100_seo_url()];
    $twitter=['twitter:card'=>'summary_large_image','twitter:title'=>$meta['title'],'twitter:description'=>$meta['description']];
    if ($meta['image']) {
        $img=$meta['image']; $tags['og:image']=$img['url'];
        if (strpos($img['url'],'https://')===0) $tags['og:image:secure_url']=$img['url'];
        $tags['og:image:type']=$img['mime']; $tags['og:image:width']=$img['width']; $tags['og:image:height']=$img['height']; $twitter['twitter:image']=$img['url'];
    }
    if ($meta['description']) echo '<meta name="description" content="'.esc_attr($meta['description']).'">'."\n";
    foreach ($tags as $k=>$v) if ($v !== '' && $v !== false) echo '<meta property="'.esc_attr($k).'" content="'.esc_attr($v).'">'."\n";
    foreach ($twitter as $k=>$v) if ($v !== '') echo '<meta name="'.esc_attr($k).'" content="'.esc_attr($v).'">'."\n";
}
add_action('wp_head','club100_social_meta',5);
// Explicit opt-in per offering once substantive content and launch readiness are approved.
function club100_seo_excluded($post) {
    if (!($post instanceof WP_Post)) return false;
    if ($post->post_type==='page' && in_array($post->post_name,['join','society-join','fitness','for-women','sample-page'],true) && !$post->post_parent) return true;
    if (club100_is_wellness_detail($post) || $post->post_type==='c100_expert') return get_post_meta($post->ID,'c100_seo_indexable',true)!=='1';
    return false;
}
add_filter('wp_robots',function($robots){
    if (is_author() || is_category() || is_tag() || is_search() || (is_singular() && club100_seo_excluded(get_queried_object()))) $robots['noindex']=true;
    // Never override WordPress's global search visibility or existing nofollow.
    return $robots;
});
add_filter('wp_sitemaps_add_provider',function($provider,$name){return $name==='users' ? false : $provider;},10,2);
add_filter('wp_sitemaps_post_types',function($types){unset($types['post']);return $types;});
add_filter('wp_sitemaps_taxonomies',function($tax){unset($tax['category'],$tax['post_tag']);return $tax;});
add_filter('wp_sitemaps_posts_query_args',function($args,$type){
    if (!in_array($type,['page','c100_expert'],true)) return $args;
    $posts=get_posts(['post_type'=>$type,'post_status'=>'publish','posts_per_page'=>-1,'no_found_rows'=>true,'suppress_filters'=>true]);
    $exclude=[]; foreach ($posts as $post) if (club100_seo_excluded($post)) $exclude[]=$post->ID;
    $args['post__not_in']=array_values(array_unique(array_merge($args['post__not_in']??[],$exclude)));
    return $args;
},10,2);
function club100_seo_schema($schema) {
    echo '<script type="application/ld+json">'.wp_json_encode($schema,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).'</script>'."\n";
}
add_action('wp_head',function(){
    if (is_front_page()) {
        club100_seo_schema(['@context'=>'https://schema.org','@type'=>'WebSite','name'=>'Club100','alternateName'=>'Club100 Fitness','url'=>home_url('/')]);
        club100_seo_schema(['@context'=>'https://schema.org','@type'=>'Organization','name'=>'Club100','url'=>home_url('/'),'logo'=>get_template_directory_uri().'/assets/images/club100-logo/club100-logo-horizontal.png']);
        return;
    }
    $post=get_queried_object(); $wellness=club100_is_wellness_detail($post);
    if (!$wellness && !is_singular('c100_expert')) return;
    $items=[['Home',home_url('/')],[$wellness?'Specialised Programs':'Book an Expert',$wellness?get_permalink($post->post_parent):home_url('/book-an-expert/')],[club100_seo_text(get_the_title($post)),get_permalink($post)]];
    $list=[]; foreach ($items as $i=>$item) $list[]=['@type'=>'ListItem','position'=>$i+1,'name'=>club100_seo_text($item[0]),'item'=>$item[1]];
    club100_seo_schema(['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>$list]);
},20);
