<?php
/**
 * Template Name: ASL Custom Template
 */
get_header();
?>
<div class="wrap">
    <h1><?php the_title(); ?></h1>
    <div class="entry-content">
        <?php
        while ( have_posts() ) : the_post();
            the_content();
        endwhile;
        ?>
    </div>
</div>
<?php
get_footer();
