<?php

// Template Name: Home Page


require get_template_directory() . '/template-parts/hero.php';

get_header();
?>

<main>
    <div class="hello">
        <?php hero_render(); ?>
    </div>
</main>

<?php get_footer(); ?>