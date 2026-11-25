<?php
if (!defined('WP_CLI') || !WP_CLI) exit;
if (!post_type_exists('c100_expert')) WP_CLI::error('Install Phase 9 theme first.');
$parent=get_page_by_path('book-an-expert');
if (!$parent || $parent->post_status!=='publish') WP_CLI::error('Published Book an Expert landing page required.');
$rows=[
 ['yoga','Personal Yoga Session','Individual yoga and mobility guidance tailored to your needs.','<h2>Who Is This Service For?</h2><p>Adults seeking individual guidance with yoga, flexibility and mobility.</p><h2>What You Can Expect</h2><p>Planned guided movements, discussion of your goals and suitable modifications.</p>'],
 ['nutrition','Dietitian Consultation','Personalised nutrition guidance based on your goals and lifestyle.','<h2>Who Is This Service For?</h2><p>Adults seeking practical guidance on food habits and nutrition.</p><h2>What You Can Expect</h2><p>Discussion of your goals, everyday eating habits and practical next steps. Medical nutrition needs require an appropriately qualified professional.</p>'],
 ['fitness-coach','Personal Fitness Coaching','Dedicated expert guidance for your individual fitness goals.','<h2>Who Is This Service For?</h2><p>Adults seeking individual exercise guidance or feedback.</p><h2>What You Can Expect</h2><p>Discussion of fitness goals, suitable exercises and technique guidance. This is a standalone session, not an ongoing training membership.</p>'],
 ['face-yoga','Personal Face Yoga Session','One-on-one guidance for gentle facial exercises, relaxation and self-care.','<h2>Who Is This Service For?</h2><p>Adults interested in gentle facial movement and self-care.</p><h2>What You Can Expect</h2><p>Guided facial movements and relaxation routines. No promise of reversing ageing or changing facial appearance.</p>'],
];
foreach ($rows as $row) {
 if (get_page_by_path('book-an-expert/'.$row[0])) WP_CLI::error('Conflicting child page: '.$row[0]);
}
foreach ($rows as $i=>$row) {
 [$slug,$title,$summary,$body]=$row;
 $existing=get_page_by_path($slug,OBJECT,'c100_expert');
 if ($existing) {WP_CLI::log('Preserved existing service '.$slug);continue;}
 $id=wp_insert_post(['post_type'=>'c100_expert','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title,'post_excerpt'=>$summary,'post_content'=>$body,'menu_order'=>$i+1],true);
 if (is_wp_error($id)) WP_CLI::error($id->get_error_message());
 if (get_post_field('post_name',$id)!==$slug) WP_CLI::error('Unexpected service slug: '.$id);
 WP_CLI::log('Created '.$slug.' ('.$id.')');
}
WP_CLI::success('Expert service setup complete.');
