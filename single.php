<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article class="single-article">
        <header class="article-header">
            <?php
            $categories = get_the_category();
            if (!empty($categories)) {
                echo '<div style="background: var(--primary-color); color: white; padding: 5px 15px; border-radius: 20px; display: inline-block; margin-bottom: 1rem; font-size: 0.9rem;">';
                echo esc_html($categories[0]->name);
                echo '</div>';
            }
            ?>
            <h1><?php the_title(); ?></h1>
            <div class="article-meta">
                Publikované dňa <?php echo get_the_date(); ?> 
                <?php
                $read_time = ceil(str_word_count(get_the_content()) / 200);
                if ($read_time > 0) {
                    echo ' • Čas čítania: ' . $read_time . ' minút';
                }
                ?>
            </div>
        </header>

        <div class="article-content">
            <?php the_content(); ?>
        </div>

        <footer style="margin-top: 3rem; padding-top: 2rem; border-top: 1px solid #eee;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <div>
                    <strong>Kategória:</strong>
                    <?php
                    if (!empty($categories)) {
                        echo '<a href="' . esc_url(get_category_link($categories[0]->term_id)) . '" style="color: var(--primary-color); text-decoration: none; margin-left: 10px;">' . esc_html($categories[0]->name) . '</a>';
                    }
                    ?>
                </div>
                <div>
                    <a href="<?php echo home_url(); ?>" style="color: var(--primary-color); text-decoration: none;">← Späť na hlavnú stránku</a>
                </div>
            </div>
        </footer>
    </article>
<?php endwhile; endif; ?>

<?php get_footer(); ?>