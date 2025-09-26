<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Application Constants
    |--------------------------------------------------------------------------
    |
    | Here you can define constants that are used throughout the application.
    | These constants help maintain consistency and make the code more readable.
    |
    */

    'user_roles' => [
        'admin' => 'admin',
        'teacher' => 'teacher',
        'client' => 'client',
    ],

    'user_status' => [
        'inactive' => 0,
        'active' => 1,
        'pending' => 2,
        'suspended' => 3,
    ],

    'course_levels' => [
        'beginner' => 'Boshlang\'ich',
        'intermediate' => 'O\'rta',
        'advanced' => 'Yuqori',
    ],

    'course_status' => [
        'draft' => 0,
        'published' => 1,
        'archived' => 2,
    ],

    'member_status' => [
        'pending' => 0,
        'approved' => 1,
        'rejected' => 2,
        'completed' => 3,
    ],

    'pagination' => [
        'courses_per_page' => 9,
        'admin_items_per_page' => 10,
        'teachers_per_page' => 5,
        'clients_per_page' => 10,
        'textbooks_per_page' => 5,
    ],

    'image_settings' => [
        'max_size' => 2048, // KB
        'allowed_types' => ['jpeg', 'png', 'jpg', 'gif'],
        'default_course_image' => 'default-course.jpg',
        'default_user_image' => 'default-user.png',
        'default_category_image' => 'default-category.jpg',
    ],

    'file_paths' => [
        'course_images' => 'images/courses',
        'user_images' => 'images/users',
        'category_images' => 'images/categories',
        'textbook_files' => 'files/textbooks',
    ],

    'cache_keys' => [
        'popular_courses' => 'popular_courses',
        'latest_courses' => 'latest_courses',
        'categories' => 'categories',
        'course_statistics' => 'course_statistics',
    ],

    'cache_duration' => [
        'popular_courses' => 3600, // 1 hour
        'latest_courses' => 1800, // 30 minutes
        'categories' => 7200, // 2 hours
        'statistics' => 3600, // 1 hour
    ],

    'validation_rules' => [
        'course_name_max' => 255,
        'course_title_max' => 500,
        'user_name_max' => 255,
        'phone_max' => 20,
        'address_max' => 500,
        'education_max' => 255,
        'position_max' => 255,
    ],

    'system_settings' => [
        'maintenance_mode' => false,
        'registration_enabled' => true,
        'email_verification_required' => false,
        'max_login_attempts' => 5,
        'login_timeout' => 60, // minutes
    ],
];