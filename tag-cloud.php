<?php
/*
 * Plugin Name: Tag Cloud Widget
 * Plugin URI: http://wordpress.org/plugins/tag-cloud-widget/
 * Author: Waterloo Plugins
 * Description: Add a tag cloud widget with links to the tag pages
 * Version: 1.1.0
 * License: GPL2+
 */
 
if (!defined('WPINC'))
    die;

class Tag_Cloud extends WP_Widget {
    function __construct() {
        parent::__construct('tag_cloud', 'Tag Cloud',
            array('description' => 'Add links to your tag pages in a tag cloud'));
    }
    
    public function widget($args, $instance) {
        echo $args['before_widget'];
        if (!empty($instance['title'])) {
            echo $args['before_title'].apply_filters('widget_title', $instance['title']).$args['after_title'];
        }
        
        echo tag_cloud_widget_markup(isset($instance['number']) ? $instance['number'] : 0);
        
        echo $args['after_widget'];
    }
    
    public function update($new_instance, $old_instance) {
        return array(
            'title' => sanitize_text_field(isset($new_instance['title']) ? $new_instance['title'] : ''),
            'number' => absint(isset($new_instance['number']) ? $new_instance['number'] : 0)
        );
    }
    
    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : 'Tag Cloud';
        ?>
        <p>
        <label for="<?php echo esc_attr($this->get_field_id('title')); ?>">Title:</label> 
        <input class="widefat" id="<?php echo esc_attr($this->get_field_id('title')); ?>" name="<?php echo esc_attr($this->get_field_name('title')); ?>" type="text" value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
        <label for="<?php echo esc_attr($this->get_field_id('number')); ?>">Maximum number of tags (0 for all):</label>
        <input class="tiny-text" id="<?php echo esc_attr($this->get_field_id('number')); ?>" name="<?php echo esc_attr($this->get_field_name('number')); ?>" type="number" min="0" value="<?php echo absint(isset($instance['number']) ? $instance['number'] : 0); ?>">
        </p>
        <?php 
    }
}

// The list is real links, so it works for crawlers and without JavaScript.
// tag-cloud.js turns it into a cloud.
function tag_cloud_widget_markup($number = 0) {
    $args = array();
    if (absint($number)) {
        $args = array('number' => absint($number), 'orderby' => 'count', 'order' => 'DESC');
    }
    $tags = get_tags($args);
    if (is_wp_error($tags) || !$tags) {
        return '';
    }

    $items = '';
    foreach ($tags as $tag) {
        $items .= '<li><a href="'.esc_url(get_tag_link($tag->term_id)).'" data-weight="'.absint($tag->count).'">'.esc_html($tag->name).'</a></li>';
    }

    wp_enqueue_style('tag-cloud-styles', plugin_dir_url(__FILE__).'tag-cloud.css', array(), '1.1.0');
    wp_enqueue_script('tag-cloud-scripts', plugin_dir_url(__FILE__).'tag-cloud.js', array('jquery'), '1.1.0', true);

    return '<div class="tag-cloud__widget"><ul>'.$items.'</ul></div>';
}

function tag_cloud_widget_shortcode($atts) {
    $atts = shortcode_atts(array('number' => 0), $atts, 'tag_cloud_widget');
    return tag_cloud_widget_markup($atts['number']);
}
add_shortcode('tag_cloud_widget', 'tag_cloud_widget_shortcode');

function register_tag_cloud_widget() {
    register_widget('Tag_Cloud');
}
add_action('widgets_init', 'register_tag_cloud_widget');

function enqueue_tag_cloud_assets() {
    if (is_active_widget(false, false, 'tag_cloud', true)) {
        wp_enqueue_style('tag-cloud-styles', plugin_dir_url(__FILE__).'tag-cloud.css', array(), '1.1.0');
    }
}
add_action('wp_enqueue_scripts', 'enqueue_tag_cloud_assets');
