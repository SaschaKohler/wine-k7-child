<?php
/**
 * Template Name: Legal Page (Impressum, Datenschutz, AGB)
 * Description: Template für rechtliche Seiten mit Custom Styling
 */

get_header();
?>

<div class="wk7-legal-page">
    <?php
    while ( have_posts() ) :
        the_post();
        the_content();
    endwhile;
    ?>
</div>

<?php
get_footer();
