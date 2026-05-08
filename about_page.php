<?php

// Template Name: About Page

require get_template_directory() . '/template-parts/hero.php';

get_header();
?>

<main>
    <div class="hello">
        <?php hero_render(); ?>
    </div>

    <!-- elementor sections start here -->

    <?php the_content(); ?>

    <!-- elementor sections end here -->

</main>

<?php get_footer(); ?>