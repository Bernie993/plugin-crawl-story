<?php
/**
 * Template for displaying single chapter
 * 
 * This template will be used automatically for story-chapter post type
 */

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php
        while (have_posts()) :
            the_post();
            
            $story_id = get_post_meta(get_the_ID(), '_story_id', true);
            $chapter_number = get_post_meta(get_the_ID(), '_chapter_number', true);
            $story = $story_id ? get_post($story_id) : null;
            ?>

            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                
                <!-- Chapter Header -->
                <header class="entry-header chapter-header">
                    <?php if ($story): ?>
                        <div class="story-title">
                            <a href="<?php echo get_permalink($story_id); ?>">
                                <?php echo esc_html($story->post_title); ?>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                    
                    <!-- Chapter Navigation -->
                    <?php if ($story_id): ?>
                        <div class="chapter-navigation">
                            <?php
                            $chapters = get_post_meta($story_id, '_story_chapters', true);
                            if (is_array($chapters)) {
                                $current_index = -1;
                                foreach ($chapters as $index => $chapter) {
                                    if (get_permalink() === $chapter['link']) {
                                        $current_index = $index;
                                        break;
                                    }
                                }
                                
                                $prev_chapter = ($current_index > 0) ? $chapters[$current_index - 1] : null;
                                $next_chapter = ($current_index < count($chapters) - 1) ? $chapters[$current_index + 1] : null;
                                ?>
                                
                                <div class="chapter-nav-buttons">
                                    <?php if ($prev_chapter): ?>
                                        <a href="<?php echo esc_url($prev_chapter['link']); ?>" class="button prev-chapter">
                                            &laquo; <?php echo esc_html($prev_chapter['name']); ?>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="<?php echo get_permalink($story_id); ?>" class="button back-to-story">
                                        &#8593; Back to Story
                                    </a>
                                    
                                    <?php if ($next_chapter): ?>
                                        <a href="<?php echo esc_url($next_chapter['link']); ?>" class="button next-chapter">
                                            <?php echo esc_html($next_chapter['name']); ?> &raquo;
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php } ?>
                        </div>
                    <?php endif; ?>
                </header>

                <!-- Chapter Content (Images) -->
                <div class="entry-content chapter-content">
                    <?php the_content(); ?>
                </div>

                <!-- Bottom Navigation -->
                <?php if ($story_id && isset($prev_chapter) && isset($next_chapter)): ?>
                    <footer class="entry-footer chapter-footer">
                        <div class="chapter-nav-buttons">
                            <?php if ($prev_chapter): ?>
                                <a href="<?php echo esc_url($prev_chapter['link']); ?>" class="button prev-chapter">
                                    &laquo; <?php echo esc_html($prev_chapter['name']); ?>
                                </a>
                            <?php endif; ?>
                            
                            <a href="<?php echo get_permalink($story_id); ?>" class="button back-to-story">
                                &#8593; Back to Story
                            </a>
                            
                            <?php if ($next_chapter): ?>
                                <a href="<?php echo esc_url($next_chapter['link']); ?>" class="button next-chapter">
                                    <?php echo esc_html($next_chapter['name']); ?> &raquo;
                                </a>
                            <?php endif; ?>
                        </div>
                    </footer>
                <?php endif; ?>

            </article>

            <style>
                .chapter-header {
                    text-align: center;
                    padding: 20px 0;
                    border-bottom: 2px solid #eee;
                    margin-bottom: 30px;
                }
                
                .story-title {
                    font-size: 14px;
                    color: #666;
                    margin-bottom: 10px;
                }
                
                .story-title a {
                    color: #2271b1;
                    text-decoration: none;
                }
                
                .story-title a:hover {
                    text-decoration: underline;
                }
                
                .chapter-navigation {
                    margin-top: 20px;
                }
                
                .chapter-nav-buttons {
                    display: flex;
                    justify-content: center;
                    gap: 10px;
                    flex-wrap: wrap;
                }
                
                .chapter-nav-buttons .button {
                    padding: 10px 20px;
                    background: #2271b1;
                    color: #fff;
                    text-decoration: none;
                    border-radius: 4px;
                    transition: background 0.3s;
                }
                
                .chapter-nav-buttons .button:hover {
                    background: #135e96;
                }
                
                .chapter-nav-buttons .back-to-story {
                    background: #50575e;
                }
                
                .chapter-nav-buttons .back-to-story:hover {
                    background: #3c434a;
                }
                
                .chapter-content {
                    max-width: 1000px;
                    margin: 0 auto;
                }
                
                .chapter-footer {
                    margin-top: 40px;
                    padding-top: 20px;
                    border-top: 2px solid #eee;
                }
                
                @media (max-width: 768px) {
                    .chapter-nav-buttons {
                        flex-direction: column;
                    }
                    
                    .chapter-nav-buttons .button {
                        width: 100%;
                        text-align: center;
                    }
                }
            </style>

        <?php endwhile; ?>

    </main>
</div>

<?php
get_footer();

