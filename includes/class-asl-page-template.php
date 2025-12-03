<?php
class ASL_Page_Template
{
    public function __construct()
    {
        add_filter('theme_page_templates', [$this, 'asl_register_page_template']);
        add_filter('template_include', [$this, 'asl_load_page_template']);
    }

    public function asl_register_page_template($templates)
    {
        // The key MUST be a .php filename
        //$templates['template-asl-stores.php'] = __('Store Locator', 'advanced-store-locator');
        return $templates;
    }

    public function asl_load_page_template($template)
    {
        if (is_singular('page')) {
            $selected_template = get_page_template_slug(get_queried_object_id());

            if ($selected_template === 'template-asl-stores.php') {
                $custom_template = ASL_PLUGIN_DIR . 'includes/templates/template-asl-stores.php';
                if (file_exists($custom_template)) {
                    return $custom_template;
                }
            }
        }
        return $template;
    }
}
