<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>

</head>
<body <?php body_class(); ?>>

<header class="site-header">

    <diV class="site-branding">
        <h1 class="site-title"><a href="<?php echo esc_url(home_url( '/')); ?>" rel="home"><?php bloginfo('name'); ?></a></h1>
        <p class="site-description"><?php bloginfo('description'); ?></p>
    </diV>

    <div class="navigation-main-menu">
        <div class="navigation-wrap">
            <nav class="site-navigation" id="site-navigation" role="navigation">
                <?php if (has_nav_menu('main-menu')): ?>
                <?php wp_nav_menu([
                    'theme_location' => 'main-menu',
                    'menu_id' => 'main-menu'
                ]); ?>
                <?php endif; ?>
                <?php if (has_nav_menu('main-menu')): ?>
                <?php wp_nav_menu([
                    'theme_location' => 'mobile-menu',
                    'menu_id' => 'mobile-menu'
                ]); ?>
                <?php endif; ?>
            </nav>
        </div>
    </div>

</header>

<div class="row" id="content">
    <main id="main" class="columns large-<?php echo is_page() ? 12:9 ?> small-12">
        <?php if (have_post()): ?>
            <?php while (have_posts()): the_posts()?>
        <article id="post-<?php the_ID(); ?>" <?php posts_class ?>>
            <header>
            <?php if (is_home() && is_sticky()): ?>
                <div class="featured-tag">    
            <?php _e('Featured', 'domestika');?>
            </div>
            <?php endif; ?>
            <?php if (has_post_thumbnail()):?>
                <div class="featured-image">
                    <?php if (is_page()): ?>
                        <?php the_post_thumbnail('featured-page');?>
                        <?php else: ?>
                        <?php the_post_thumbnail('featured-medium');?>
                        <?php endif;?>
                </div>
                <?php endif;?>
            </header>
            <div class="entry-content">
                <p>Esto es el contenido de um post. Esto es el contenido de um post. Esto es el contenido de um
                    post.</p>
            </div>
            <footer></footer>
        </article>
        <?php endwhile; // Faltava fechar o while ?>
        <?php endif; // Faltava fechar o if ?>
    </main>
    <?php if ( ! is_page() && is_active_sidebar('sidebar-widgets')): ?>
        <div class="sidebar columns large-3 small-12">
            <aside class="sidebar">
                <?php dynamic_sidebar('sidebar-widgets'); ?>
            </aside>
        </div>
    <?php endif; ?>
</div>
<footer class="footer" id="page-footer" role="contentinfo">

    <?php if (is_active_sidebar('footer-widgets')): ?>
        <div class="footer-container row">
            <div class="sidebar columns small-12">
                <?php dynamic_sidebar('footer-widgets'); ?>
            </div>
        </div>
    <?php endif; ?>


    <div class="site-info row">
        <div class="column small-12">
            <?php _e('Made with WordPress', 'domestika'); ?>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>