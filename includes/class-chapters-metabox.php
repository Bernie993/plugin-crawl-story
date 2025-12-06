<?php
/**
 * Chapters Metabox - Simple Repeater
 */
class Crawl_Story_Chapters_Metabox {

    public function __construct() {
        add_action('add_meta_boxes', array($this, 'add_metabox'));
        add_action('save_post_story', array($this, 'save_metabox'), 10, 2);
        add_action('admin_footer', array($this, 'add_inline_scripts'));
    }

    public function add_metabox() {
        add_meta_box(
            'story_chapters_metabox',
            'Chapters',
            array($this, 'render_metabox'),
            'story',
            'normal',
            'high'
        );
    }

    public function render_metabox($post) {
        wp_nonce_field('story_chapters_metabox', 'story_chapters_metabox_nonce');
        
        $chapters = get_post_meta($post->ID, '_story_chapters', true);
        if (!is_array($chapters)) {
            $chapters = array();
        }
        
        ?>
        <style>
            .chapters-table { width: 100%; border-collapse: collapse; margin: 10px 0; }
            .chapters-table th { background: #f0f0f1; padding: 10px; text-align: left; border: 1px solid #c3c4c7; font-weight: 600; }
            .chapters-table td { padding: 8px; border: 1px solid #ddd; }
            .chapters-table input { width: 100%; padding: 6px; }
            .chapters-table .actions { width: 80px; text-align: center; }
            .add-chapter-btn { margin-top: 10px; }
            .remove-chapter { color: #b32d2e; cursor: pointer; text-decoration: none; }
        </style>
        
        <table class="chapters-table" id="chapters-table">
            <thead>
                <tr>
                    <th style="width: 200px;">Chapter Name</th>
                    <th>Link Chapter</th>
                    <th class="actions">Actions</th>
                </tr>
            </thead>
            <tbody id="chapters-tbody">
                <?php
                if (!empty($chapters)) {
                    foreach ($chapters as $index => $chapter) {
                        $this->render_chapter_row($index, $chapter);
                    }
                } else {
                    echo '<tr><td colspan="3" style="text-align: center; padding: 20px; color: #666;">No chapters yet. Click "Add Chapter" to add one.</td></tr>';
                }
                ?>
            </tbody>
        </table>
        
        <button type="button" class="button button-primary add-chapter-btn" id="add-chapter-btn">
            <span class="dashicons dashicons-plus-alt" style="margin-top: 4px;"></span> Add Chapter
        </button>
        
        <p style="margin-top: 10px; color: #666;">
            <strong>Total:</strong> <span id="chapters-count"><?php echo count($chapters); ?></span> chapters
        </p>
        
        <script type="text/html" id="chapter-row-template">
            <?php $this->render_chapter_row('{{INDEX}}', array('name' => '', 'link' => '')); ?>
        </script>
        <?php
    }

    private function render_chapter_row($index, $chapter) {
        $name = isset($chapter['name']) ? esc_attr($chapter['name']) : '';
        $link = isset($chapter['link']) ? esc_url($chapter['link']) : '';
        ?>
        <tr class="chapter-row">
            <td>
                <input type="text" name="story_chapters[<?php echo $index; ?>][name]" value="<?php echo $name; ?>" placeholder="Chapter 1" />
            </td>
            <td>
                <input type="url" name="story_chapters[<?php echo $index; ?>][link]" value="<?php echo $link; ?>" placeholder="https://..." />
            </td>
            <td class="actions">
                <a href="#" class="remove-chapter" title="Remove">
                    <span class="dashicons dashicons-trash"></span>
                </a>
            </td>
        </tr>
        <?php
    }

    public function save_metabox($post_id, $post) {
        if (!isset($_POST['story_chapters_metabox_nonce'])) {
            return;
        }
        
        if (!wp_verify_nonce($_POST['story_chapters_metabox_nonce'], 'story_chapters_metabox')) {
            return;
        }
        
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        $chapters = array();
        if (isset($_POST['story_chapters']) && is_array($_POST['story_chapters'])) {
            foreach ($_POST['story_chapters'] as $chapter) {
                if (empty($chapter['name'])) {
                    continue;
                }
                
                $chapters[] = array(
                    'name' => sanitize_text_field($chapter['name']),
                    'link' => esc_url_raw($chapter['link']),
                );
            }
        }
        
        update_post_meta($post_id, '_story_chapters', $chapters);
        update_post_meta($post_id, '_story_chapters_count', count($chapters));
    }

    public function add_inline_scripts() {
        global $post;
        if (!$post || $post->post_type !== 'story') {
            return;
        }
        ?>
        <script>
        jQuery(document).ready(function($) {
            let chapterIndex = $('#chapters-tbody tr').length;
            
            $('#add-chapter-btn').on('click', function() {
                const template = $('#chapter-row-template').html();
                const newRow = template.replace(/\{\{INDEX\}\}/g, chapterIndex);
                
                if ($('#chapters-tbody tr td[colspan]').length) {
                    $('#chapters-tbody').html(newRow);
                } else {
                    $('#chapters-tbody').append(newRow);
                }
                
                chapterIndex++;
                updateCount();
            });
            
            $(document).on('click', '.remove-chapter', function(e) {
                e.preventDefault();
                if (confirm('Remove this chapter?')) {
                    $(this).closest('tr').remove();
                    
                    if ($('#chapters-tbody tr').length === 0) {
                        $('#chapters-tbody').html('<tr><td colspan="3" style="text-align: center; padding: 20px; color: #666;">No chapters yet. Click "Add Chapter" to add one.</td></tr>');
                    }
                    
                    updateCount();
                }
            });
            
            function updateCount() {
                const count = $('#chapters-tbody tr').not(':has(td[colspan])').length;
                $('#chapters-count').text(count);
            }
        });
        </script>
        <?php
    }

    public static function add_chapters($post_id, $chapters) {
        if (!is_array($chapters)) {
            return false;
        }
        
        update_post_meta($post_id, '_story_chapters', $chapters);
        update_post_meta($post_id, '_story_chapters_count', count($chapters));
        return true;
    }
}

