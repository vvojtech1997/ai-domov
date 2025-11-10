<?php get_header(); ?>

<main class="main-content">
    <?php if (is_home() || is_front_page()) : ?>
        
        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <h1>Inteligentné riešenia pre moderný domov</h1>
                <p>Ušetrite až 40% energií • Zvýšte bezpečnosť • Zlepšite pohodlie</p>
                <a href="#articles" class="btn">Čítať najnovšie články</a>
            </div>
        </section>

        <!-- Featured Products -->
        <section class="products-section">
            <div class="container">
                <h2 style="text-align: center; margin-bottom: 2rem; color: var(--dark-color);">🏆 Top produkty</h2>
                <div class="products-grid">
                    <!-- Product 1 -->
                    <div class="product-card">
                        <div class="product-image">🤖</div>
                        <h3>Xiaomi Robot Vacuum S10</h3>
                        <div class="rating">⭐⭐⭐⭐⭐</div>
                        <p class="price">189€</p>
                        <p>Inteligentný robotický vysávač s AI navigáciou pre dokonalý úklid</p>
                        <a href="#" class="btn" style="margin-top: 1rem;">Kúpiť teraz</a>
                    </div>
                    
                    <!-- Product 2 -->
                    <div class="product-card">
                        <div class="product-image">🌡️</div>
                        <h3>Google Nest Thermostat</h3>
                        <div class="rating">⭐⭐⭐⭐☆</div>
                        <p class="price">159€</p>
                        <p>Úsporný termostat s AI učením šetrí náklady na kúrenie</p>
                        <a href="#" class="btn" style="margin-top: 1rem;">Kúpiť teraz</a>
                    </div>
                    
                    <!-- Product 3 -->
                    <div class="product-card">
                        <div class="product-image">💡</div>
                        <h3>Philips Hue Starter Kit</h3>
                        <div class="rating">⭐⭐⭐⭐⭐</div>
                        <p class="price">89€</p>
                        <p>Chytré LED žiarovky s miliónmi farieb a aplikáciou</p>
                        <a href="#" class="btn" style="margin-top: 1rem;">Kúpiť teraz</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Latest Articles -->
        <section id="articles" class="articles-section">
            <div class="container">
                <h2 style="text-align: center; margin-bottom: 2rem; color: var(--dark-color);">📝 Najnovšie články</h2>
                <div class="articles-grid">
                    <?php
                    $articles = new WP_Query(array(
                        'post_type' => 'post',
                        'posts_per_page' => 6,
                        'post_status' => 'publish',
                        'orderby' => 'date',
                        'order' => 'DESC'
                    ));
                    
                    if ($articles->have_posts()) :
                        while ($articles->have_posts()) : $articles->the_post();
                            $categories = get_the_category();
                            $category_name = !empty($categories) ? $categories[0]->name : 'Nezařazené';
                    ?>
                    <article class="article-card">
                        <div style="background: var(--light-color); padding: 10px; border-radius: 5px; margin-bottom: 1rem; display: inline-block; font-size: 0.8rem; color: var(--primary-color);">
                            <?php echo $category_name; ?>
                        </div>
                        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        <div class="excerpt"><?php the_excerpt(); ?></div>
                        <div style="color: #666; font-size: 0.9rem; margin: 1rem 0;">
                            <?php echo get_the_date(); ?>
                        </div>
                        <a href="<?php the_permalink(); ?>" class="read-more">Čítať celý článok →</a>
                    </article>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    else :
                        echo '<p style="text-align: center; grid-column: 1 / -1; padding: 2rem;">Žiadne články na zobrazenie. Prvý článok bude automaticky publikovaný zajtra o 10:00.</p>';
                    endif;
                    ?>
                </div>
            </div>
        </section>

    <?php else : ?>
        
        <!-- Default content for other pages -->
        <div class="container" style="margin-top: 100px; padding: 2rem 0;">
            <?php
            if (have_posts()) :
                while (have_posts()) : the_post();
                    the_content();
                endwhile;
            endif;
            ?>
        </div>

    <?php endif; ?>
</main>

<?php get_footer(); ?>