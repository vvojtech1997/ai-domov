<?php
// AI Domov Theme Functions with AUTO-CONTENT

// Theme setup
function ai_domov_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    
    // Register menus
    register_nav_menus(array(
        'primary' => 'Hlavná navigácia',
        'footer' => 'Päta menu'
    ));
    
    // Create default categories
    ai_create_default_categories();
}
add_action('after_setup_theme', 'ai_domov_setup');

// Create default categories
function ai_create_default_categories() {
    $categories = array(
        'Robotické zariadenia' => array('slug' => 'roboticke-zariadenia', 'description' => 'Robotické vysávače, kosačky a čističe'),
        'Inteligentná energia' => array('slug' => 'inteligentna-energia', 'description' => 'Chytré termostaty, zásuvky a úspory'),
        'Chytré osvetlenie' => array('slug' => 'chytre-osvetlenie', 'description' => 'LED žiarovky, smart vypínače a RGB'),
        'Bezpečnostné systémy' => array('slug' => 'bezpecnostne-systemy', 'description' => 'Kamery, zámky a alarmy'),
        'Zábava a multimédiá' => array('slug' => 'zabava-a-multimedia', 'description' => 'TV, audio a streamovacie zariadenia')
    );
    
    foreach ($categories as $name => $data) {
        if (!term_exists($name, 'category')) {
            wp_insert_category(array(
                'cat_name' => $name,
                'category_nicename' => $data['slug'],
                'category_description' => $data['description']
            ));
        }
    }
}

// Enqueue styles and scripts
function ai_domov_scripts() {
    // Main CSS
    wp_enqueue_style('ai-domov-style', get_stylesheet_uri());
    
    // Google Fonts
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
}
add_action('wp_enqueue_scripts', 'ai_domov_scripts');

// AUTOMATICKÁ PUBLIKÁCIA ČLÁNKOV S KATEGORIZÁCIOU
function ai_auto_publish_articles() {
    $categories = get_categories(array('hide_empty' => false));
    
    if (empty($categories)) {
        ai_create_default_categories();
        $categories = get_categories(array('hide_empty' => false));
    }
    
    $category_data = array(
        'Robotické zariadenia' => array(
            'topics' => array(
                'Xiaomi Robot Vacuum S10 - Kompletná recenzia a test',
                'Roborock vs iRobot - Ktorý robotický vysávač je lepší?',
                'Ako vybrať robotický vysávač pre veľkú domácnosť',
                'Údržba a čistenie robotického vysávača - Návod krok za krokom'
            ),
            'content' => array(
                'Robotické vysávače sú revoluciou v úklide domácnosti. Šetria čas a zabezpečujú čistotu každý deň. V tejto komplexnej recenzii sme testovali najnovšie modely na slovenskom trhe.',
                'Porovnanie dvoch lídrov na trhu robotických vysávačov. Ktorý brand ponúka lepšiu aplikáciu, dlhšiu výdrž batérie a efektívnejšie čistenie?',
                'Veľkosť bytu alebo domu je kľúčovým faktorom pri výbere robotického vysávača. Prezradíme vám, na čo si dať pozor a ktoré funkcie sú najdôležitejšie.',
                'Pravidelná údržba predlžuje životnosť vášho robotického vysávača. V tomto podrobnom návode nájdete všetky potrebné kroky pre správnu starostlivosť.'
            )
        ),
        'Inteligentná energia' => array(
            'topics' => array(
                'Google Nest Thermostat - Nastavenie a úspory až 35%',
                'Inteligentné zásuvky TP-Link Kasa - Recenzia a návod',
                'Ako ušetriť na energiách pomocou smart technológií',
                'WiFi termostaty pre začiatočníkov - Kompletný sprievodca'
            ),
            'content' => array(
                'Inteligentné termostaty ako Google Nest dokážu výrazne znížiť náklady na kúrenie. V tejto podrobnej recenzii nájdete návod na inštaláciu a optimalizáciu nastavení.',
                'Inteligentné zásuvky menia obyčajné spotrebiče na chytré zariadenia. Testovali sme modely od TP-Link a zisťovali, ktoré funkcie sú najužitočnejšie pre slovenských používateľov.',
                'Moderné technológie ponúkajú mnoho spôsobov ako znížiť spotrebu energií. Odhalíme najefektívnejšie metódy a zariadenia, ktoré reálne ušetria vaše peniaze.',
                'Pre začiatočníkov môže byť svet inteligentných termostatov mätúci. V tomto komplexnom sprievodcovi nájdete všetky odpovede na vaše otázky.'
            )
        ),
        'Chytré osvetlenie' => array(
            'topics' => array(
                'Philips Hue vs LIFX - Podrobné porovnanie žiaroviek',
                'Ako nastaviť chytré osvetlenie v celom byte',
                'RGB LED osvetlenie pre modernú domácnosť',
                'Automatizácia osvetlenia podľa času a denného svetla'
            ),
            'content' => array(
                'Philips Hue a LIFX sú dva najpopulárnejšie systémy chytrého osvetlenia. V tejto podrobnej analýze porovnávame kvalitu svetla, životnosť a funkcionalitu aplikácií.',
                'Plánovanie chytrého osvetlenia pre celý byt vyžaduje určitú stratégiu. V tomto návode nájdete osvedčené postupy a tipy pre optimálne rozloženie svetelných zdrojov.',
                'RGB LED technológia otvára nové možnosti v interiérovom dizajne. Preskúmame najnovšie trendy a praktické aplikácie farebného osvetlenia v domácnosti.',
                'Automatizácia osvetlenia zvyšuje pohodlie a šetrí energiu. Naučíme vás, ako nastaviť inteligentné scény a časovače pre maximálny úžitok.'
            )
        )
    );
    
    $random_category = $categories[array_rand($categories)]->name;
    
    if (isset($category_data[$random_category])) {
        $cat_data = $category_data[$random_category];
        $topic = $cat_data['topics'][array_rand($cat_data['topics'])];
        $content = $cat_data['content'][array_rand($cat_data['content'])];
        
        $full_content = "
        <h2>Úvod</h2>
        <p>{$content}</p>
        
        <h2>Hlavné výhody</h2>
        <p>Inteligentné zariadenia z kategórie {$random_category} prinášajú množstvo výhod pre modernú domácnosť:</p>
        <ul>
            <li>Úspora času a energie</li>
            <li>Zvýšenie pohodlia každodenného života</li>
            <li>Väčšia kontrola nad domácimi spotrebičmi</li>
            <li>Možnosť vzdialeného ovládania</li>
        </ul>
        
        <h2>Praktické tipy</h2>
        <p>Pre najlepšie výsledky odporúčame pravidelne aktualizovať firmware vášho zariadenia a sledovať najnovšie trendy v oblasti {$random_category}.</p>
        
        <h2>Časté otázky</h2>
        <p><strong>Je ťažké nastaviť takéto zariadenie?</strong><br>
        Väčšina moderných zariadení má intuitívne aplikácie a návody pre jednoduchú inštaláciu.</p>
        
        <p><strong>Koľko dokážem ušetriť?</strong><br>
        Úspory sa pohybujú podľa typu zariadenia, pričom najväčšie úspory dosahujú inteligentné termostaty a osvetlenie.</p>
        
        <div class='affiliate-box'>
            <h3>🛒 Odporúčané produkty</h3>
            <p>Pozrite si najobľúbenejšie produkty z kategórie {$random_category} na našich overených partneroch:</p>
            <ul>
                <li><a href='#'>Heureka - Porovnanie cien</a></li>
                <li><a href='#'>Alza - Rýchla doprava</a></li>
                <li><a href='#'>Amazon - Medzinárodné značky</a></li>
            </ul>
        </div>
        
        <p><em>Článok bol vygenerovaný automaticky. Pre najaktuálnejšie informácie odporúčame sledovať našu stránku pravidelne.</em></p>
        ";
        
        $category_id = get_cat_ID($random_category);
        
        $new_post = array(
            'post_title'    => $topic,
            'post_content'  => $full_content,
            'post_status'   => 'publish',
            'post_author'   => 1,
            'post_category' => array($category_id),
            'tags_input'    => array('automatický článok', $random_category, 'AI Domov', 'inteligentná domácnosť')
        );
        
        $post_id = wp_insert_post($new_post);
        
        if ($post_id && !is_wp_error($post_id)) {
            // Log successful publication
            error_log('AI Domov: Automaticky publikovaný článok - ' . $topic);
        }
    }
}

// Naplánuj denné publikovanie o 10:00
if (!wp_next_scheduled('ai_daily_auto_publish')) {
    wp_schedule_event(strtotime('10:00'), 'daily', 'ai_daily_auto_publish');
}
add_action('ai_daily_auto_publish', 'ai_auto_publish_articles');

// Manuálne spustenie pre testovanie
function ai_manual_publish_test() {
    if (isset($_GET['ai_publish_test']) && current_user_can('manage_options')) {
        ai_auto_publish_articles();
        echo '<div style="padding: 20px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px; margin: 20px;">✅ Automatický článok bol úspešne publikovaný!</div>';
    }
}
add_action('wp_head', 'ai_manual_publish_test');

// Ensure categories exist on theme activation
function ai_theme_activation() {
    ai_create_default_categories();
    
    // Publish first article immediately
    if (!get_option('ai_domov_first_article_published')) {
        ai_auto_publish_articles();
        update_option('ai_domov_first_article_published', true);
    }
}
add_action('after_switch_theme', 'ai_theme_activation');
?>