<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // General Settings
        Setting::set('page_title', 'Little Cat', 'string', 'general', 'Tiêu đề trang web', true);
        Setting::set('page_description', 'Hệ thống quản lý học tập tiếng Anh', 'text', 'general', 'Mô tả trang web', true);
        Setting::set('logo', null, 'image', 'general', 'Logo trang web', true);
        Setting::set('favicon', '', 'image', 'general', 'Favicon trang web', true);

        // SEO Settings
        Setting::set('meta_title', 'English Template', 'string', 'seo', 'Meta title cho SEO', true);
        Setting::set('meta_description', 'Hệ thống quản lý học tập tiếng Anh', 'text', 'seo', 'Meta description cho SEO', true);
        Setting::set('meta_keywords', 'tiếng anh, học tập, quiz, bài tập', 'string', 'seo', 'Meta keywords cho SEO', true);

        // Contact Settings
        Setting::set('contact_email', 'admin@example.com', 'string', 'contact', 'Email liên hệ', true);
        Setting::set('contact_phone', '0123456789', 'string', 'contact', 'Số điện thoại liên hệ', true);
        Setting::set('contact_address', 'Hà Nội, Việt Nam', 'text', 'contact', 'Địa chỉ liên hệ', true);

        // Social Media Settings
        Setting::set('facebook_url', null, 'string', 'social', 'Link Facebook', true);
        Setting::set('twitter_url', null, 'string', 'social', 'Link Twitter', true);
        Setting::set('youtube_url', null, 'string', 'social', 'Link YouTube', true);

        // System Settings
        Setting::set('maintenance_mode', false, 'boolean', 'system', 'Chế độ bảo trì', false);
        Setting::set('registration_enabled', true, 'boolean', 'system', 'Cho phép đăng ký', false);
        Setting::set('email_verification', true, 'boolean', 'system', 'Xác thực email', false);
    }
}
