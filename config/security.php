<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains security-related configuration options for the
    | application. These settings help protect against common security
    | vulnerabilities and attacks.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Rate Limiting
    |--------------------------------------------------------------------------
    |
    | Configure rate limiting settings to prevent abuse and DDoS attacks.
    |
    */
    'rate_limiting' => [
        'api' => [
            'max_attempts' => env('RATE_LIMIT_API_MAX_ATTEMPTS', 60),
            'decay_minutes' => env('RATE_LIMIT_API_DECAY_MINUTES', 1),
        ],
        'login' => [
            'max_attempts' => env('RATE_LIMIT_LOGIN_MAX_ATTEMPTS', 5),
            'decay_minutes' => env('RATE_LIMIT_LOGIN_DECAY_MINUTES', 15),
        ],
        'registration' => [
            'max_attempts' => env('RATE_LIMIT_REGISTRATION_MAX_ATTEMPTS', 3),
            'decay_minutes' => env('RATE_LIMIT_REGISTRATION_DECAY_MINUTES', 60),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | File Upload Security
    |--------------------------------------------------------------------------
    |
    | Configure file upload security settings including allowed file types,
    | maximum file sizes, and upload directories.
    |
    */
    'file_upload' => [
        'max_size' => env('MAX_FILE_SIZE', 2048), // KB
        'allowed_image_types' => ['jpg', 'jpeg', 'png', 'gif'],
        'allowed_document_types' => ['pdf', 'doc', 'docx', 'txt'],
        'upload_path' => env('UPLOAD_PATH', 'uploads'),
        'scan_uploads' => env('SCAN_UPLOADS', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Security
    |--------------------------------------------------------------------------
    |
    | Configure password security requirements and hashing options.
    |
    */
    'password' => [
        'min_length' => env('PASSWORD_MIN_LENGTH', 8),
        'require_uppercase' => env('PASSWORD_REQUIRE_UPPERCASE', true),
        'require_lowercase' => env('PASSWORD_REQUIRE_LOWERCASE', true),
        'require_numbers' => env('PASSWORD_REQUIRE_NUMBERS', true),
        'require_symbols' => env('PASSWORD_REQUIRE_SYMBOLS', false),
        'bcrypt_rounds' => env('BCRYPT_ROUNDS', 12),
    ],

    /*
    |--------------------------------------------------------------------------
    | Session Security
    |--------------------------------------------------------------------------
    |
    | Configure session security settings including timeout and regeneration.
    |
    */
    'session' => [
        'timeout' => env('SESSION_TIMEOUT', 120), // minutes
        'regenerate_on_login' => env('SESSION_REGENERATE_ON_LOGIN', true),
        'secure_cookie' => env('SESSION_SECURE_COOKIE', false),
        'http_only' => env('SESSION_HTTP_ONLY', true),
        'same_site' => env('SESSION_SAME_SITE', 'lax'),
    ],

    /*
    |--------------------------------------------------------------------------
    | IP Whitelist
    |--------------------------------------------------------------------------
    |
    | Configure IP addresses that are allowed to access admin functions.
    | Leave empty to allow all IPs.
    |
    */
    'ip_whitelist' => [
        'admin' => env('ADMIN_IP_WHITELIST', ''),
        'api' => env('API_IP_WHITELIST', ''),
    ],

    /*
    |--------------------------------------------------------------------------
    | Content Security Policy
    |--------------------------------------------------------------------------
    |
    | Configure Content Security Policy directives to prevent XSS attacks.
    |
    */
    'csp' => [
        'default_src' => "'self'",
        'script_src' => "'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://unpkg.com",
        'style_src' => "'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net",
        'font_src' => "'self' https://fonts.gstatic.com",
        'img_src' => "'self' data: https:",
        'connect_src' => "'self'",
        'frame_ancestors' => "'none'",
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Headers
    |--------------------------------------------------------------------------
    |
    | Configure additional security headers to be sent with responses.
    |
    */
    'headers' => [
        'x_content_type_options' => 'nosniff',
        'x_frame_options' => 'DENY',
        'x_xss_protection' => '1; mode=block',
        'referrer_policy' => 'strict-origin-when-cross-origin',
        'permissions_policy' => 'geolocation=(), microphone=(), camera=()',
        'hsts_max_age' => 31536000, // 1 year
        'hsts_include_subdomains' => true,
        'hsts_preload' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Encryption
    |--------------------------------------------------------------------------
    |
    | Configure encryption settings for sensitive data.
    |
    */
    'encryption' => [
        'algorithm' => env('ENCRYPTION_ALGORITHM', 'AES-256-CBC'),
        'key_rotation_days' => env('ENCRYPTION_KEY_ROTATION_DAYS', 90),
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    |
    | Configure security logging settings.
    |
    */
    'logging' => [
        'log_failed_logins' => env('LOG_FAILED_LOGINS', true),
        'log_successful_logins' => env('LOG_SUCCESSFUL_LOGINS', true),
        'log_admin_actions' => env('LOG_ADMIN_ACTIONS', true),
        'log_file_uploads' => env('LOG_FILE_UPLOADS', true),
        'retention_days' => env('SECURITY_LOG_RETENTION_DAYS', 90),
    ],

    /*
    |--------------------------------------------------------------------------
    | Two-Factor Authentication
    |--------------------------------------------------------------------------
    |
    | Configure two-factor authentication settings.
    |
    */
    '2fa' => [
        'enabled' => env('TWO_FACTOR_ENABLED', false),
        'required_for_admin' => env('TWO_FACTOR_REQUIRED_ADMIN', false),
        'backup_codes_count' => env('TWO_FACTOR_BACKUP_CODES', 8),
        'window' => env('TWO_FACTOR_WINDOW', 1),
    ],

];