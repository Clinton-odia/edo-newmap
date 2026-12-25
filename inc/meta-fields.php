<?php
/**
 * Custom Meta Boxes & Meta Fields for CPTs
 *
 * @package edonewman-theme
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

/**
 * Register Meta Boxes
 */
function edonewmap_add_custom_meta_boxes() {
    // Project Meta Box
    add_meta_box(
        'project_details_meta_box',
        __('Project Details & Location', '_s'),
        'edonewmap_render_project_meta_box',
        'project',
        'normal',
        'high'
    );

    // Notice Meta Box
    add_meta_box(
        'notice_details_meta_box',
        __('Notice Priority & Expiry Details', '_s'),
        'edonewmap_render_notice_meta_box',
        'notice',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'edonewmap_add_custom_meta_boxes');

/**
 * Render Project Meta Box
 */
function edonewmap_render_project_meta_box($post) {
    wp_nonce_field('edonewmap_save_project_meta', 'project_meta_nonce');

    $status      = get_post_meta($post->ID, '_project_status', true);
    $location    = get_post_meta($post->ID, '_project_location', true);
    $start_date  = get_post_meta($post->ID, '_project_start_date', true);
    $end_date    = get_post_meta($post->ID, '_project_end_date', true);
    $objectives  = get_post_meta($post->ID, '_project_objectives', true);
    ?>
    <table class="form-table">
        <tr>
            <th><label for="project_status"><?php _e('Project Status', '_s'); ?></label></th>
            <td>
                <select name="project_status" id="project_status" class="widefat">
                    <option value="Ongoing" <?php selected($status, 'Ongoing'); ?>>Ongoing</option>
                    <option value="Completed" <?php selected($status, 'Completed'); ?>>Completed</option>
                    <option value="Planned" <?php selected($status, 'Planned'); ?>>Planned</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="project_location"><?php _e('Location (LGA / Community)', '_s'); ?></label></th>
            <td>
                <input type="text" name="project_location" id="project_location" value="<?php echo esc_attr($location); ?>" class="widefat" placeholder="e.g. Iguosa Village, Ovia North-East LGA" />
            </td>
        </tr>
        <tr>
            <th><label for="project_start_date"><?php _e('Start Date', '_s'); ?></label></th>
            <td>
                <input type="date" name="project_start_date" id="project_start_date" value="<?php echo esc_attr($start_date); ?>" class="widefat" />
            </td>
        </tr>
        <tr>
            <th><label for="project_end_date"><?php _e('Completion / Target Date', '_s'); ?></label></th>
            <td>
                <input type="date" name="project_end_date" id="project_end_date" value="<?php echo esc_attr($end_date); ?>" class="widefat" />
            </td>
        </tr>
        <tr>
            <th><label for="project_objectives"><?php _e('Project Objectives Summary', '_s'); ?></label></th>
            <td>
                <textarea name="project_objectives" id="project_objectives" rows="4" class="widefat" placeholder="Enter key project goals..."><?php echo esc_textarea($objectives); ?></textarea>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Render Notice Meta Box
 */
function edonewmap_render_notice_meta_box($post) {
    wp_nonce_field('edonewmap_save_notice_meta', 'notice_meta_nonce');

    $category        = get_post_meta($post->ID, '_notice_category', true);
    $priority        = get_post_meta($post->ID, '_notice_priority', true);
    $ref_number      = get_post_meta($post->ID, '_notice_ref_number', true);
    $institution     = get_post_meta($post->ID, '_notice_institution', true);
    $department      = get_post_meta($post->ID, '_notice_department', true);
    $employment_type = get_post_meta($post->ID, '_notice_employment_type', true);
    $location        = get_post_meta($post->ID, '_notice_location', true);
    $vacancies       = get_post_meta($post->ID, '_notice_vacancies', true);
    $opening_date    = get_post_meta($post->ID, '_notice_opening_date', true);
    $deadline        = get_post_meta($post->ID, '_notice_deadline', true);
    $eligibility     = get_post_meta($post->ID, '_notice_eligibility', true);
    $cta_text        = get_post_meta($post->ID, '_notice_cta_text', true);
    $cta_url         = get_post_meta($post->ID, '_notice_cta_url', true);
    $expiry_date     = get_post_meta($post->ID, '_notice_expiry_date', true);
    $doc_link        = get_post_meta($post->ID, '_notice_doc_link', true);

    $categories = array(
        'Public Notice',
        'Government Announcement',
        'Job Opportunity',
        'Tender Notice',
        'Press Release',
        'Scholarship',
        'Public Service',
    );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="notice_category"><?php _e('Announcement Category', '_s'); ?></label></th>
            <td>
                <select name="notice_category" id="notice_category" class="widefat">
                    <?php foreach ($categories as $cat_label) : ?>
                        <option value="<?php echo esc_attr($cat_label); ?>" <?php selected($category, $cat_label); ?>><?php echo esc_html($cat_label); ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="notice_priority"><?php _e('Priority Badge', '_s'); ?></label></th>
            <td>
                <select name="notice_priority" id="notice_priority" class="widefat">
                    <option value="Normal" <?php selected($priority, 'Normal'); ?>>Normal</option>
                    <option value="Urgent" <?php selected($priority, 'Urgent'); ?>>Urgent</option>
                    <option value="Public Notice" <?php selected($priority, 'Public Notice'); ?>>Public Notice</option>
                </select>
            </td>
        </tr>
        <tr>
            <th><label for="notice_ref_number"><?php _e('Reference Number (Optional)', '_s'); ?></label></th>
            <td>
                <input type="text" name="notice_ref_number" id="notice_ref_number" value="<?php echo esc_attr($ref_number); ?>" class="widefat" placeholder="e.g. EDO/NEWMAP-EIB/2026/001" />
            </td>
        </tr>
        <tr>
            <th><label for="notice_institution"><?php _e('Publishing Institution (Optional)', '_s'); ?></label></th>
            <td>
                <input type="text" name="notice_institution" id="notice_institution" value="<?php echo esc_attr($institution); ?>" class="widefat" placeholder="Defaults to EDO NEWMAP-EIB" />
            </td>
        </tr>
        <tr>
            <th><label for="notice_department"><?php _e('Ministry / Department (Optional)', '_s'); ?></label></th>
            <td>
                <input type="text" name="notice_department" id="notice_department" value="<?php echo esc_attr($department); ?>" class="widefat" placeholder="Defaults to Nigeria Climate Adaptation - Erosion and Watershed Project" />
            </td>
        </tr>
        <tr>
            <th><label for="notice_location"><?php _e('Location (Optional)', '_s'); ?></label></th>
            <td>
                <input type="text" name="notice_location" id="notice_location" value="<?php echo esc_attr($location); ?>" class="widefat" placeholder="e.g. Benin City, Edo State" />
            </td>
        </tr>
        <tr>
            <th><label for="notice_employment_type"><?php _e('Employment Type (Optional)', '_s'); ?></label></th>
            <td>
                <input type="text" name="notice_employment_type" id="notice_employment_type" value="<?php echo esc_attr($employment_type); ?>" class="widefat" placeholder="e.g. Full-Time, Contract, Internship" />
            </td>
        </tr>
        <tr>
            <th><label for="notice_vacancies"><?php _e('Number of Vacancies (Optional)', '_s'); ?></label></th>
            <td>
                <input type="text" name="notice_vacancies" id="notice_vacancies" value="<?php echo esc_attr($vacancies); ?>" class="widefat" placeholder="e.g. 12 Positions" />
            </td>
        </tr>
        <tr>
            <th><label for="notice_opening_date"><?php _e('Opening Date (Optional)', '_s'); ?></label></th>
            <td>
                <input type="date" name="notice_opening_date" id="notice_opening_date" value="<?php echo esc_attr($opening_date); ?>" class="widefat" />
            </td>
        </tr>
        <tr>
            <th><label for="notice_deadline"><?php _e('Application / Submission Deadline (Optional)', '_s'); ?></label></th>
            <td>
                <input type="date" name="notice_deadline" id="notice_deadline" value="<?php echo esc_attr($deadline); ?>" class="widefat" />
            </td>
        </tr>
        <tr>
            <th><label for="notice_eligibility"><?php _e('Eligibility (Optional)', '_s'); ?></label></th>
            <td>
                <input type="text" name="notice_eligibility" id="notice_eligibility" value="<?php echo esc_attr($eligibility); ?>" class="widefat" placeholder="e.g. B.Sc / HND in Civil Engineering or Environmental Science" />
            </td>
        </tr>
        <tr>
            <th><label for="notice_cta_text"><?php _e('CTA Button Label (Optional)', '_s'); ?></label></th>
            <td>
                <input type="text" name="notice_cta_text" id="notice_cta_text" value="<?php echo esc_attr($cta_text); ?>" class="widefat" placeholder="Defaults to Read Full Announcement (e.g. Apply Now)" />
            </td>
        </tr>
        <tr>
            <th><label for="notice_cta_url"><?php _e('CTA Button URL (Optional)', '_s'); ?></label></th>
            <td>
                <input type="url" name="notice_cta_url" id="notice_cta_url" value="<?php echo esc_attr($cta_url); ?>" class="widefat" placeholder="Leave blank to open this notice page" />
            </td>
        </tr>
        <tr>
            <th><label for="notice_doc_link"><?php _e('Attachment / Document Download URL (Optional)', '_s'); ?></label></th>
            <td>
                <input type="url" name="notice_doc_link" id="notice_doc_link" value="<?php echo esc_attr($doc_link); ?>" class="widefat" placeholder="https://..." />
            </td>
        </tr>
        <tr>
            <th><label for="notice_expiry_date"><?php _e('Expiration Date (Optional — hides notice after date)', '_s'); ?></label></th>
            <td>
                <input type="date" name="notice_expiry_date" id="notice_expiry_date" value="<?php echo esc_attr($expiry_date); ?>" class="widefat" />
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Save Meta Box Data
 */
function edonewmap_save_custom_meta($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    // Save Project Meta
    if (isset($_POST['project_meta_nonce']) && wp_verify_nonce($_POST['project_meta_nonce'], 'edonewmap_save_project_meta')) {
        if (isset($_POST['project_status'])) {
            update_post_meta($post_id, '_project_status', sanitize_text_field($_POST['project_status']));
        }
        if (isset($_POST['project_location'])) {
            update_post_meta($post_id, '_project_location', sanitize_text_field($_POST['project_location']));
        }
        if (isset($_POST['project_start_date'])) {
            update_post_meta($post_id, '_project_start_date', sanitize_text_field($_POST['project_start_date']));
        }
        if (isset($_POST['project_end_date'])) {
            update_post_meta($post_id, '_project_end_date', sanitize_text_field($_POST['project_end_date']));
        }
        if (isset($_POST['project_objectives'])) {
            update_post_meta($post_id, '_project_objectives', sanitize_textarea_field($_POST['project_objectives']));
        }
    }

    // Save Notice Meta
    if (isset($_POST['notice_meta_nonce']) && wp_verify_nonce($_POST['notice_meta_nonce'], 'edonewmap_save_notice_meta')) {
        $text_fields = array(
            'notice_category'        => '_notice_category',
            'notice_priority'        => '_notice_priority',
            'notice_ref_number'      => '_notice_ref_number',
            'notice_institution'     => '_notice_institution',
            'notice_department'      => '_notice_department',
            'notice_employment_type' => '_notice_employment_type',
            'notice_location'        => '_notice_location',
            'notice_vacancies'       => '_notice_vacancies',
            'notice_opening_date'    => '_notice_opening_date',
            'notice_deadline'        => '_notice_deadline',
            'notice_eligibility'     => '_notice_eligibility',
            'notice_cta_text'        => '_notice_cta_text',
            'notice_expiry_date'     => '_notice_expiry_date',
        );
        foreach ($text_fields as $post_key => $meta_key) {
            if (isset($_POST[$post_key])) {
                update_post_meta($post_id, $meta_key, sanitize_text_field(wp_unslash($_POST[$post_key])));
            }
        }

        $url_fields = array(
            'notice_cta_url'  => '_notice_cta_url',
            'notice_doc_link' => '_notice_doc_link',
        );
        foreach ($url_fields as $post_key => $meta_key) {
            if (isset($_POST[$post_key])) {
                update_post_meta($post_id, $meta_key, esc_url_raw(wp_unslash($_POST[$post_key])));
            }
        }
    }
}
add_action('save_post', 'edonewmap_save_custom_meta');
