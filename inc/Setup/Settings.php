<?php

namespace ArkMoto\Setup;

class Settings
{
    private array $options = [];
    
    // Константы для полей
    private const FIELDS = [
        'phone' => [
            'label' => 'Телефон',
            'type' => 'text',
            'sanitize' => 'sanitize_text_field'
        ],
        'email' => [
            'label' => 'E-mail',
            'type' => 'email',
            'sanitize' => 'sanitize_email'
        ],
        'address' => [
            'label' => 'Адрес',
            'type' => 'text',
            'sanitize' => 'sanitize_text_field'
        ],
        'telegram' => [
            'label' => 'Telegram',
            'type' => 'text',
            'sanitize' => 'sanitize_text_field'
        ],
        'whatsapp' => [
            'label' => 'WhatsApp',
            'type' => 'text',
            'sanitize' => 'sanitize_text_field'
        ]
    ];

    public function register(): void
    {
        add_action('admin_menu', [$this, 'add_settings_page']);
        add_action('admin_init', [$this, 'page_init']);
    }

    public function add_settings_page(): void
    {
        add_menu_page(
            'Настройка темы',
            'Настройка темы',
            'edit_pages',
            'settings-page',
            [$this, 'create_admin_page']
        );
    }

    public function create_admin_page(): void
    {
        $this->options = get_option('theme_settings', []);
        ?>
        <div class="wrap">
            <h2>Настройка темы</h2>
            <form method="post" action="options.php">
                <?php
                settings_fields('theme_settings_group');
                do_settings_sections('theme-settings-page');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    public function page_init(): void
    {
        register_setting(
            'theme_settings_group',
            'theme_settings',
            [$this, 'sanitize']
        );

        add_settings_section(
            'theme_settings_contacts',
            'Контактная информация',
            '',
            'theme-settings-page'
        );

        // Динамически добавляем поля из константы
        foreach (self::FIELDS as $field_id => $field_config) {
            add_settings_field(
                $field_id,
                $field_config['label'],
                [$this, 'render_field'],
                'theme-settings-page',
                'theme_settings_contacts',
                ['field_id' => $field_id, 'field_config' => $field_config]
            );
        }
    }

    public function render_field(array $args): void
    {
        $field_id = $args['field_id'];
        $field_config = $args['field_config'];
        $value = $this->options[$field_id] ?? '';
        
        printf(
            '<input type="%s" id="%s" name="theme_settings[%s]" value="%s" class="regular-text" />',
            esc_attr($field_config['type']),
            esc_attr($field_id),
            esc_attr($field_id),
            esc_attr($value)
        );
    }

    public function sanitize(array $input): array
    {
        $sanitized_input = [];
        
        foreach (self::FIELDS as $field_id => $field_config) {
            if (isset($input[$field_id])) {
                $sanitize_function = $field_config['sanitize'];
                $sanitized_input[$field_id] = $sanitize_function($input[$field_id]);
            }
        }

        return $sanitized_input;
    }

    // Метод для получения значения поля
    public function get_field_value(string $field_id): string
    {
        $this->options = get_option('theme_settings', []);
        return $this->options[$field_id] ?? '';
    }
} 