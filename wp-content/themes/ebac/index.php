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
        <h1 class="site-title"><?php bloginfo('nome'); ?></h1>
        <p class="site-description"><?php bloginfo('description'); ?></p>
    </diV>
</header>

<div class="row" id="content">
    <main class="columns large-9 small-12" id="main">
        <article class="post hentry">
            <header>
                <h2 class="post-title">Esto es el título de un post</h2>
            </header>
            <div class="entry-content">
                <p>Esto es el contenido de um post. Esto es el contenido de um post. Esto es el contenido de um
                    post.</p>
            </div>
            <footer></footer>
        </article>
    </main>
    <?php if (is_active_sidebar('sidebar-widgets')): ?>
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