<?php
    use Cloudinary\Configuration\Configuration;

    // Thiết lập cấu hình toàn cục cho toàn bộ Project
    Configuration::instance([
        'cloud' => [
            'cloud_name' => $_ENV['CLOUDINARY_CLOUD_NAME'], 
            'api_key'    => $_ENV['CLOUDINARY_API_KEY'], 
            'api_secret' => $_ENV['CLOUDINARY_API_SECRET']
        ],
        'url' => [
            'secure' => true
        ]
    ]);

    return [
        'cloudinary' => [
            'cloud_name' => $_ENV['CLOUDINARY_CLOUD_NAME'],
            'api_key'    => $_ENV['CLOUDINARY_API_KEY']
        ]
    ];