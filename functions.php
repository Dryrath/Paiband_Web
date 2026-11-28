<?php
if (!defined('ABSPATH')) exit;

/**
 * PaiBand Studio theme setup.
 */
function paiband_setup(){
 add_theme_support('title-tag');
 add_theme_support('post-thumbnails');
 add_theme_support('html5',['search-form','gallery','caption','style','script']);
 add_theme_support('responsive-embeds');
 register_nav_menus([
  'primary' => 'Primary Menu',
  'footer' => 'Footer Menu',
 ]);
}
add_action('after_setup_theme','paiband_setup');

/**
 * Theme assets.
 * Bump the version when CSS/JS changes so browsers do not keep stale files.
 */
function paiband_assets(){
 wp_enqueue_style('paiband-style',get_stylesheet_uri(),[], '3.3.17');
 wp_enqueue_script('paiband-site',get_template_directory_uri().'/assets/site.js',[], '3.3.17',true);
}
add_action('wp_enqueue_scripts','paiband_assets');

/**
 * Editable site settings exposed in Appearance → Customize.
 */
function paiband_customize($wp_customize){
 $wp_customize->add_section('paiband_site',[
  'title' => 'PaiBand Studio Settings',
  'priority' => 30,
 ]);

 $text_settings = [
  'paiband_contact_email' => ['Public contact email','contact@paibandstudio.com'],
  'paiband_location' => ['Studio location','Oman'],
  'paiband_booth' => ['TGS 2026 area / booth','SELECTED INDIE 80 area · Booth E-26'],
 ];

 foreach($text_settings as $key=>$data){
  $wp_customize->add_setting($key,[
   'default'=>$data[1],
   'sanitize_callback'=>'sanitize_text_field',
  ]);
  $wp_customize->add_control($key,[
   'label'=>$data[0],
   'section'=>'paiband_site',
   'type'=>'text',
  ]);
 }

 $url_settings = [
  'paiband_meeting_url' => ['TGS meeting URL','mailto:contact@paibandstudio.com?subject=TGS%202026%20Meeting'],
  'paiband_social_linkedin' => ['LinkedIn URL','https://www.linkedin.com/company/paiband-studio'],
  'paiband_social_x' => ['X / Twitter URL','https://x.com/PaibandGames'],
  'paiband_social_instagram' => ['Instagram URL','https://www.instagram.com/paibandgames/'],
  'paiband_social_youtube' => ['YouTube URL','https://www.youtube.com/@Paibandstudio'],
  'paiband_social_tiktok' => ['TikTok URL','https://www.tiktok.com/@paibandgames'],
  'paiband_social_discord' => ['Discord invite URL','https://discord.com/invite/GAfHQmZzfk'],
  'paiband_social_linktree' => ['Linktree URL','https://linktr.ee/PaiBandstudio'],
 ];

 foreach($url_settings as $key=>$data){
  $wp_customize->add_setting($key,[
   'default'=>$data[1],
   'sanitize_callback'=>'esc_url_raw',
  ]);
  $wp_customize->add_control($key,[
   'label'=>$data[0],
   'section'=>'paiband_site',
   'type'=>'url',
  ]);
 }
}
add_action('customize_register','paiband_customize');

/**
 * Asset helper.
 */
function paiband_asset($name){
 return esc_url(get_template_directory_uri().'/assets/'.$name);
}

/**
 * Common site values.
 */
function paiband_email(){
 return get_theme_mod('paiband_contact_email','contact@paibandstudio.com');
}
function paiband_location(){
 return get_theme_mod('paiband_location','Oman');
}
function paiband_booth(){
 return get_theme_mod('paiband_booth','SELECTED INDIE 80 area · Booth E-26');
}
function paiband_meeting(){
 return get_theme_mod('paiband_meeting_url','mailto:contact@paibandstudio.com?subject=TGS%202026%20Meeting');
}

/**
 * Social links.
 * Leave a URL blank in the Customizer to hide that network.
 */
function paiband_social_links(){
 $definitions = [
  'youtube' => [
   'label' => 'YouTube',
   'default' => 'https://www.youtube.com/@Paibandstudio',
  ],
  'discord' => [
   'label' => 'Discord',
   'default' => 'https://discord.com/invite/GAfHQmZzfk',
  ],
  'instagram' => [
   'label' => 'Instagram',
   'default' => 'https://www.instagram.com/paibandgames/',
  ],
  'tiktok' => [
   'label' => 'TikTok',
   'default' => 'https://www.tiktok.com/@paibandgames',
  ],
  'x' => [
   'label' => 'X',
   'default' => 'https://x.com/PaibandGames',
  ],
  'linkedin' => [
   'label' => 'LinkedIn',
   'default' => 'https://www.linkedin.com/company/paiband-studio',
  ],
  'linktree' => [
   'label' => 'Linktree',
   'default' => 'https://linktr.ee/PaiBandstudio',
  ],
 ];

 $links = [];
 foreach($definitions as $key=>$data){
  $url = trim((string)get_theme_mod('paiband_social_'.$key,$data['default']));
  if($url === ''){
   $url = $data['default'];
  }

  $links[] = [
   'key' => $key,
   'label' => $data['label'],
   'url' => $url,
  ];
 }
 return $links;
}

/**
 * Lightweight inline SVG social icons.
 * Keeping the SVGs in the theme avoids an icon-library dependency.
 */
function paiband_social_icon($key){
 $icons = [
  'youtube' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31 31 0 0 0 0 12a31 31 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 24 12a31 31 0 0 0-.5-5.8ZM9.6 15.6V8.4L15.8 12l-6.2 3.6Z"/></svg>',
  'discord' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 5.3A18 18 0 0 0 15 3.9l-.6 1.2a16 16 0 0 0-4.8 0L9 3.9a18 18 0 0 0-4.5 1.4C1.7 9.4.9 13.4 1.3 17.4a18 18 0 0 0 5.5 2.7l1.3-1.8a12 12 0 0 1-2.1-1l.5-.4a13 13 0 0 0 11 0l.6.4a12 12 0 0 1-2.2 1l1.3 1.8a18 18 0 0 0 5.5-2.7c.5-4.7-.8-8.7-3.2-12.1ZM8.3 14.9c-1.1 0-2-1-2-2.2s.9-2.2 2-2.2 2 1 2 2.2-.9 2.2-2 2.2Zm7.4 0c-1.1 0-2-1-2-2.2s.9-2.2 2-2.2 2 1 2 2.2-.9 2.2-2 2.2Z"/></svg>',
  'instagram' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.3 2h9.4A5.3 5.3 0 0 1 22 7.3v9.4a5.3 5.3 0 0 1-5.3 5.3H7.3A5.3 5.3 0 0 1 2 16.7V7.3A5.3 5.3 0 0 1 7.3 2Zm-.2 2A3.1 3.1 0 0 0 4 7.1v9.8A3.1 3.1 0 0 0 7.1 20h9.8a3.1 3.1 0 0 0 3.1-3.1V7.1A3.1 3.1 0 0 0 16.9 4H7.1Zm10.3 1.5a1.3 1.3 0 1 1 0 2.6 1.3 1.3 0 0 1 0-2.6ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z"/></svg>',
  'tiktok' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.2 2h3.1c.2 1.4 1 2.7 2.1 3.6A6.7 6.7 0 0 0 23 7v3a9.6 9.6 0 0 1-5.7-1.9v7.2A6.7 6.7 0 1 1 11.5 8v3.1a3.7 3.7 0 1 0 2.7 3.6V2Z"/></svg>',
  'x' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M18.2 2h3.7l-8.1 9.3L23.3 22h-7.5l-5.9-7.7L3.2 22H-.5l8.7-10L-.9 2h7.7l5.3 7 6.1-7Zm-1.3 18.1H19L5.7 3.8H3.5l13.4 16.3Z"/></svg>',
  'linktree' => '<svg viewBox="0 0 24 24" aria-hidden="true"><g fill="currentColor"><rect x="10.85" y="2.05" width="2.3" height="11.15" rx="1.15"/><rect x="10.85" y="2.05" width="2.3" height="11.15" rx="1.15" transform="rotate(45 12 12)"/><rect x="10.85" y="2.05" width="2.3" height="11.15" rx="1.15" transform="rotate(90 12 12)"/><rect x="10.85" y="2.05" width="2.3" height="11.15" rx="1.15" transform="rotate(135 12 12)"/><rect x="10.85" y="2.05" width="2.3" height="11.15" rx="1.15" transform="rotate(225 12 12)"/><rect x="10.85" y="2.05" width="2.3" height="11.15" rx="1.15" transform="rotate(270 12 12)"/><rect x="10.85" y="2.05" width="2.3" height="11.15" rx="1.15" transform="rotate(315 12 12)"/><rect x="10.85" y="15.15" width="2.3" height="6.75" rx="1.15"/></g></svg>',
  'linkedin' => '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4.8 3.4a2.4 2.4 0 1 1 0 4.8 2.4 2.4 0 0 1 0-4.8ZM2.8 9.7h4v11.5h-4V9.7Zm6.5 0h3.8v1.6h.1c.5-1 1.8-2.1 3.8-2.1 4.1 0 4.8 2.7 4.8 6.2v5.8h-4v-5.1c0-1.2 0-3-1.9-3s-2.2 1.4-2.2 2.9v5.2h-4V9.7Z"/></svg>',
 ];
 return isset($icons[$key]) ? $icons[$key] : '';
}

function paiband_excerpt_length(){
 return 24;
}
add_filter('excerpt_length','paiband_excerpt_length',999);

/**
 * Menu used only when no WordPress Primary Menu has been assigned.
 */
function paiband_menu_fallback(){
 echo '<a href="'.esc_url(home_url('/games/')).'">Games</a>';
 echo '<a href="'.esc_url(home_url('/about/')).'">Studio</a>';
 echo '<a href="'.esc_url(home_url('/news/')).'">News</a>';
 echo '<a href="'.esc_url(home_url('/press/')).'">Press</a>';
 echo '<a href="'.esc_url(home_url('/music/')).'">Music</a>';
 echo '<a href="'.esc_url(home_url('/support/')).'">Support</a>';
 echo '<a href="'.esc_url(home_url('/contact/')).'">Contact</a>';
}

/**
 * Show Music in the assigned primary menu, after Press when that item exists.
 */
function paiband_music_nav_item($items, $args){
 if(!isset($args->theme_location) || $args->theme_location !== 'primary') return $items;
 if(preg_match('#/music/?["\']#i', $items)) return $items;
 $link = '<a href="'.esc_url(home_url('/music/')).'">Music</a>';
 $press = '#(<li[^>]*>\s*<a[^>]+href=["\'][^"\']*/press/?["\'][^>]*>.*?</a>\s*</li>)#is';
 if(preg_match($press, $items)) return preg_replace($press, '$1'.$link, $items, 1);
 return $items.$link;
}
add_filter('wp_nav_menu_items','paiband_music_nav_item',10,2);

function paiband_music_rights_text(){
 return 'I represent and warrant that I own or lawfully control every right in this music, including the master recording, the musical composition, the performances, and any sample or other third-party material, and that the music does not infringe any copyright, patent, trademark, or other right; I grant PaiBand Studio a non-exclusive, worldwide, royalty-free right to use, reproduce, adapt, and publicly perform the music in the game and in promotion of the game, and I keep ownership of the music; and I accept full responsibility for, and agree to indemnify and hold PaiBand Studio harmless from, every claim, loss, damage, and legal cost, including copyright, rights, and patent claims, arising out of this music or out of any breach of this statement.';
}

function paiband_music_redirect($code){
 $target = wp_get_referer();
 if(!$target) $target = home_url('/music/');
 $target = remove_query_arg('music', $target);
 wp_safe_redirect(add_query_arg('music', $code, $target).'#submit');
 exit;
}

function paiband_handle_music_submit(){
 if(!isset($_POST['paiband_music_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['paiband_music_nonce'])), 'paiband_music_submit')){
  paiband_music_redirect('invalid');
 }
 if(!empty($_POST['paiband_music_company'])) paiband_music_redirect('sent');

 $name = isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : '';
 $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
 $game = isset($_POST['game']) ? sanitize_text_field(wp_unslash($_POST['game'])) : '';
 $link = isset($_POST['link']) ? esc_url_raw(wp_unslash($_POST['link'])) : '';
 $message = isset($_POST['message']) ? sanitize_textarea_field(wp_unslash($_POST['message'])) : '';
 $games = ['Restore Your Island','Mouse Chef: Dig Out','Either game'];
 if($name === '' || $email === '' || !is_email($email) || $message === '' || !in_array($game, $games, true)){
  paiband_music_redirect('missing');
 }
 if(empty($_POST['rights'])) paiband_music_redirect('rights');
 $has_file = !empty($_FILES['file']['name']);
 if(!$has_file && $link === '') paiband_music_redirect('wav');

 $attachments = [];
 $dest = '';
 if($has_file){
  $file = $_FILES['file'];
  if(!empty($file['error']) && (int)$file['error'] !== UPLOAD_ERR_OK){
   paiband_music_redirect((int)$file['error'] === UPLOAD_ERR_INI_SIZE || (int)$file['error'] === UPLOAD_ERR_FORM_SIZE ? 'large' : 'wav');
  }
  if((int)$file['size'] > 20 * 1024 * 1024) paiband_music_redirect('large');
  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  if($ext !== 'wav') paiband_music_redirect('wav');
  $head = file_get_contents($file['tmp_name'], false, null, 0, 12);
  if($head === false || substr($head, 0, 4) !== 'RIFF' || substr($head, 8, 4) !== 'WAVE') paiband_music_redirect('wav');

  $safe = sanitize_file_name($file['name']);
  if(!preg_match('/\.wav$/i', $safe)) $safe .= '.wav';
  $dest = trailingslashit(get_temp_dir()).'paiband-music-'.wp_generate_password(12, false).'-'.$safe;
  if(!move_uploaded_file($file['tmp_name'], $dest)) paiband_music_redirect('wav');
  $attachments[] = $dest;
 }

 $body = "Music submission for PaiBand Studio\n\n";
 $body .= "Name: {$name}\n";
 $body .= "Email: {$email}\n";
 $body .= "Game: {$game}\n";
 $body .= "Link: ".($link !== '' ? $link : 'None')."\n\n";
 $body .= "Message:\n{$message}\n\n";
 $body .= "Rights statement accepted:\n".paiband_music_rights_text()."\n\n";
 $body .= "Submitted: ".gmdate('Y-m-d H:i:s')." UTC\n";
 $headers = ['Reply-To: '.$name.' <'.$email.'>'];
 $sent = wp_mail(paiband_email(), 'Music submission: '.$game, $body, $headers, $attachments);
 if($dest !== '') wp_delete_file($dest);
 paiband_music_redirect($sent ? 'sent' : 'email');
}
add_action('admin_post_nopriv_paiband_music','paiband_handle_music_submit');
add_action('admin_post_paiband_music','paiband_handle_music_submit');

/**
 * Mouse Chef: Dig Out page URL.
 * Prefers the renamed slug, then the legacy escape-by-spoon page.
 */
function paiband_mouse_chef_url(){
 static $url = null;
 if($url !== null) return $url;

 foreach(['games/mouse-chef-dig-out','mouse-chef-dig-out','games/escape-by-spoon','escape-by-spoon'] as $path){
  $page = get_page_by_path($path);
  if($page instanceof WP_Post){
   $url = get_permalink($page);
   return $url;
  }
 }

 $url = home_url('/games/escape-by-spoon/');
 return $url;
}

function paiband_mouse_chef_page($post){
 return $post instanceof WP_Post && $post->post_type === 'page' && in_array($post->post_name,['escape-by-spoon','mouse-chef-dig-out'],true);
}

function paiband_mouse_chef_legacy_redirect(){
 if(is_admin()) return;
 $request = isset($GLOBALS['wp']->request) ? trim((string)$GLOBALS['wp']->request,'/') : '';
 if($request !== 'games/escape-by-spoon' && $request !== 'escape-by-spoon') return;

 $new = get_page_by_path('games/mouse-chef-dig-out');
 if(!$new) $new = get_page_by_path('mouse-chef-dig-out');
 if($new instanceof WP_Post){
  wp_safe_redirect(get_permalink($new),301);
  exit;
 }
}
add_action('template_redirect','paiband_mouse_chef_legacy_redirect');

function paiband_mouse_chef_document_title($parts){
 if(is_page(['escape-by-spoon','mouse-chef-dig-out']) && isset($parts['title']) && $parts['title'] === 'Escape By Spoon'){
  $parts['title'] = 'Mouse Chef: Dig Out';
 }
 return $parts;
}
add_filter('document_title_parts','paiband_mouse_chef_document_title');

function paiband_mouse_chef_the_title($title,$post_id = 0){
 if(is_admin() || !$post_id || $title !== 'Escape By Spoon') return $title;
 if(paiband_mouse_chef_page(get_post($post_id))) return 'Mouse Chef: Dig Out';
 return $title;
}
add_filter('the_title','paiband_mouse_chef_the_title',10,2);

function paiband_mouse_chef_menu_title($title,$item){
 if(!isset($item->object) || $item->object !== 'page') return $title;
 if(!paiband_mouse_chef_page(get_post($item->object_id))) return $title;
 if(trim(wp_strip_all_tags($title)) === 'Escape By Spoon') return 'Mouse Chef: Dig Out';
 return $title;
}
add_filter('nav_menu_item_title','paiband_mouse_chef_menu_title',10,2);

/**
 * Official social URLs.
 * Updates saved Customizer values only when they are still a previous official URL.
 */
function paiband_sync_official_links(){
 if(get_option('paiband_social_sync') === '3.3.8') return;
 $updates = [
  'paiband_social_x' => ['https://x.com/PaibandGames', ['https://x.com/RestoreIsland','']],
  'paiband_social_instagram' => ['https://www.instagram.com/paibandgames/', ['https://www.instagram.com/paibandstudio?igsh=MXdkOW40dHl3Mmc2ag==','https://www.instagram.com/paibandstudio','https://www.instagram.com/paibandstudio/','']],
  'paiband_social_tiktok' => ['https://www.tiktok.com/@paibandgames', ['https://www.tiktok.com/@paiband','']],
  'paiband_social_youtube' => ['https://www.youtube.com/@Paibandstudio', ['']],
  'paiband_social_discord' => ['https://discord.com/invite/GAfHQmZzfk', ['']],
  'paiband_social_linktree' => ['https://linktr.ee/PaiBandstudio', ['']],
 ];
 foreach($updates as $key=>$data){
  $current = get_theme_mod($key, false);
  if($current === false || in_array((string)$current, $data[1], true)) set_theme_mod($key, $data[0]);
 }
 update_option('paiband_social_sync', '3.3.8', false);
}
add_action('after_setup_theme','paiband_sync_official_links',20);

/**
 * Keep the archived TGS page out of the primary navigation.
 */
function paiband_hide_archived_tgs_menu($items, $args){
 if(!isset($args->theme_location) || $args->theme_location !== 'primary') return $items;
 $visible = [];
 foreach($items as $item){
  $path = isset($item->url) ? (string)parse_url($item->url, PHP_URL_PATH) : '';
  $path = trim($path, '/');
  if($path === 'tgs' || substr($path, -4) === '/tgs') continue;
  $visible[] = $item;
 }
 return $visible;
}
add_filter('wp_nav_menu_objects','paiband_hide_archived_tgs_menu',10,2);

/**
 * Game-page trailer. Pass an empty URL to reserve the space.
 */
function paiband_youtube_id($url){
 $url = trim((string)$url);
 if($url === '') return '';
 if(preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', $url, $matches)) return $matches[1];
 if(preg_match('~^[A-Za-z0-9_-]{11}$~', $url)) return $url;
 return '';
}

function paiband_trailer($url, $label){
 $id = paiband_youtube_id($url);
 echo '<section class="paper game-trailer" id="trailer"><div class="wrap">';
 echo '<div class="section-head"><div><div class="eyebrow">Trailer</div><h2>'.esc_html($label).'</h2></div></div>';
 echo '<div class="trailer-frame">';
 if($id !== ''){
  echo '<iframe src="'.esc_url('https://www.youtube-nocookie.com/embed/'.$id).'" title="'.esc_attr($label).'" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>';
 }else{
  echo '<div class="trailer-pending"><div><div class="eyebrow">Coming soon</div><p>Trailer coming soon.</p></div></div>';
 }
 echo '</div></div></section>';
}

/**
 * Elementor compatibility.
 * Elementor Theme Builder can still override the theme header/footer when
 * a global Header/Footer template is assigned to "Entire Site".
 */
function paiband_register_elementor_locations($elementor_theme_manager){
 if(method_exists($elementor_theme_manager,'register_all_core_location')){
  $elementor_theme_manager->register_all_core_location();
 }
}
add_action('elementor/theme/register_locations','paiband_register_elementor_locations');

function paiband_elementor_override_notice(){
 if(!current_user_can('manage_options')) return;
 if(defined('ELEMENTOR_PRO_VERSION')){
  echo '<div class="notice notice-info is-dismissible"><p><strong>PaiBand Studio v3.3.17:</strong> Elementor Pro Theme Builder can override this theme’s header and footer. If the old header/footer still appears, go to <strong>Elementor → Theme Builder</strong>, remove “Entire Site” display conditions from the old Header/Footer or set them to Draft, then clear Elementor Files &amp; Data and all site/CDN caches.</p></div>';
 }
}
add_action('admin_notices','paiband_elementor_override_notice');


/**
 * Google AdSense — homepage only.
 * Publisher ID: ca-pub-9956094817641062
 *
 * Loaded via wp_head so the script is placed inside <head>.
 * To enable AdSense on every page later, remove:
 *     if (!is_front_page()) return;
 */
function paiband_homepage_adsense(){
 if (!is_front_page()) return;
 ?>
 <script async
  src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-9956094817641062"
  crossorigin="anonymous"></script>
 <?php
}
add_action('wp_head','paiband_homepage_adsense',20);

?>
