<?php
/**
 * Template Name: Mercy Ships Landing Page
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body>
    <div class="header-hero">
        <div class="header-content">
            <button type="button" class="btn-primary" onclick="handleCreateAccount()">
                Create your account and watch all 10 episodes for free!
            </button>
        </div>
    </div>

    <div class="container main-content">
        <div class="content-text">
            <p>See volunteers who are transforming lives, one day at a time.</p>
            <p>Create your free Angel Studios account and join the crew, wherever you are.</p>
            <p>You'll get instant access to the first three episodes, with new ones launching every week.</p>
        </div>

        <div style="text-align: center; margin: 30px 0;">
            <button type="button" class="btn-primary" onclick="handleCreateAccount()">
                Create your free account and watch the first season
            </button>
        </div>

        <div class="video-section">
            <div class="video-container">
                <div class="video-wrapper">
                    <iframe src="https://player.vimeo.com/video/1089240933?title=0&amp;byline=0&amp;portrait=0&amp;badge=0&amp;autopause=0&amp;player_id=0&amp;app_id=58479" 
                        frameborder="0" 
                        allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media; web-share" 
                        referrerpolicy="strict-origin-when-cross-origin" 
                        style="position:absolute;top:0;left:0;width:100%;height:100%;" 
                        title="Season One - The Mercy Ships">
                    </iframe>
                </div>
            </div>

            <div class="video-container">
                <div class="video-wrapper">
                    <iframe src="https://player.vimeo.com/video/1088058325?badge=0&amp;autopause=0&amp;player_id=0&amp;app_id=58479" 
                        frameborder="0" 
                        allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media; web-share" 
                        referrerpolicy="strict-origin-when-cross-origin" 
                        style="position:absolute;top:0;left:0;width:100%;height:100%;" 
                        title="Original Trailer - The Mercy Ships">
                    </iframe>
                </div>
            </div>
        </div>

        <div class="final-cta">
            <button type="button" class="btn-primary" onclick="handleReadyToBePart()">
                Ready to be part of something bigger?
            </button>
        </div>
    </div>

    <?php wp_footer(); ?>
</body>
</html>