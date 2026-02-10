<!doctype html>
<html <?php language_attributes();  ?>>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>"
    <?php wp_head(); ?>
    
</head>
<body <?php body_class(); ?>>

<header class="site-header">
    <diV class="site-branding">
        <h1 class="site-title"><?php bloginfo('nome'); ?></h1>
        <p class="site-description"><?php bloginfo('description'); ?></p>
    </diV>
</header>

<?php wp_footer(); ?>
</body>
</html>