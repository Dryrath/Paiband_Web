<?php /* Template Name: Music */ get_header();
$music_code = isset($_GET['music']) ? sanitize_key(wp_unslash($_GET['music'])) : '';
$music_messages = [
 'sent' => 'Thank you. Your music was sent to the studio.',
 'missing' => 'Please complete your name, a valid email, the game, and a short message.',
 'rights' => 'The rights confirmation must be ticked before the music can be sent.',
 'wav' => 'Please upload a .wav file, or send a Google Drive link if the file is larger than 20 MB.',
 'large' => 'That file is larger than 20 MB. Please upload it to Google Drive and send us the link.',
 'email' => 'The studio email could not be sent. Please try again, or write to the contact address.',
 'invalid' => 'The form expired. Please send it again.',
];
?>
<main class="site-main">
<section class="page-hero"><div class="wrap"><div class="eyebrow">Music</div><h1>Scores from the games.<br>New music welcome.</h1><p>Listen to the albums tied to each PaiBand game, or send a piece of your own for the team to hear.</p></div></section>
<section><div class="wrap">
<div class="section-head"><div><div class="eyebrow">From the games</div><h2>Two scores.</h2></div><p>Each game will have its official album here. The albums are marked coming soon until the links are ready.</p></div>
<div class="music-grid">
<article class="music-card"><div class="music-art"><img src="<?php echo paiband_asset('restore-05.jpg'); ?>" alt="Restore Your Island"></div><div class="music-body"><div class="eyebrow">Released</div><h3>Restore Your Island</h3><p>The score for the island restoration game. The official album link will go here.</p><div class="music-links"><span class="music-soon">Coming soon</span><span class="music-chip">Official album</span></div></div></article>
<article class="music-card"><div class="music-art"><img src="<?php echo paiband_asset('mouse-chef-card.jpg'); ?>" alt="Mouse Chef: Dig Out"></div><div class="music-body"><div class="eyebrow">Coming 2027</div><h3>Mouse Chef: Dig Out</h3><p>The score for the prison kitchen and the tunnels. The official album link will go here.</p><div class="music-links"><span class="music-soon">Coming soon</span><span class="music-chip">Official album</span></div></div></article>
</div>
</div></section>
<section class="paper" id="submit"><div class="wrap">
<div class="section-head"><div><div class="eyebrow">Artists</div><h2>Send your music.</h2></div><p>Upload the track as a .wav file, and leave a short note about the piece and where it might fit.</p></div>
<?php if(isset($music_messages[$music_code])): ?><p class="music-notice<?php echo $music_code === 'sent' ? ' ok' : ''; ?>"><?php echo esc_html($music_messages[$music_code]); ?></p><?php endif; ?>
<form class="music-form" method="post" enctype="multipart/form-data" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
<?php wp_nonce_field('paiband_music_submit','paiband_music_nonce'); ?>
<input type="hidden" name="action" value="paiband_music">
<p class="music-hp" aria-hidden="true"><label>Company<input type="text" name="paiband_music_company" tabindex="-1" autocomplete="off"></label></p>
<label>Name<input type="text" name="name" required maxlength="120"></label>
<label>Email<input type="email" name="email" required maxlength="160"></label>
<label>Game<select name="game"><option>Restore Your Island</option><option>Mouse Chef: Dig Out</option><option>Either game</option></select></label>
<label>Link to the track<input type="url" name="link" placeholder="SoundCloud, Drive, YouTube, or a private link"></label>
<label class="span-2">Audio file (.wav)<input type="file" name="file" accept=".wav,audio/wav"><span class="music-hint">Please upload the music as a .wav file, up to 20 MB. For files larger than 20 MB, upload the file to Google Drive and send us the link.</span></label>
<label class="span-2">Short message<textarea name="message" required maxlength="2000" placeholder="A few lines about the piece."></textarea></label>
<label class="span-2 music-rights"><input type="checkbox" name="rights" value="1" required><span><?php echo esc_html(paiband_music_rights_text()); ?></span></label>
<div class="span-2"><button class="btn primary" type="submit">Send music →</button><p class="music-hint">This is sent to <?php echo esc_html(paiband_email()); ?>.</p></div>
</form>
</div></section>
</main><?php get_footer(); ?>
