<?php

namespace App\Helpers;

use App\Models\Setting;

class SettingsHelper
{
    /**
     * Get a setting value
     */
    public static function get($key, $default = null)
    {
        return Setting::get($key, $default);
    }

    /**
     * Set a setting value
     */
    public static function set($key, $value, $type = 'string', $group = 'general', $description = null, $is_public = false)
    {
        return Setting::set($key, $value, $type, $group, $description, $is_public);
    }

    /**
     * Get all public settings for frontend
     */
    public static function getPublicSettings()
    {
        return Setting::getPublicSettings();
    }

    /**
     * Get settings by group
     */
    public static function getByGroup($group)
    {
        return Setting::getByGroup($group);
    }

    /**
     * Get all settings for admin
     */
    public static function getAllSettings()
    {
        return Setting::orderBy('group')->orderBy('key')->get();
    }

    /**
     * Update multiple settings at once
     */
    public static function updateSettings($settings)
    {
        foreach ($settings as $key => $value) {
            Setting::where('key', $key)->update(['value' => $value]);
        }
    }

    /**
     * Get common settings
     */
    public static function getSiteInfo()
    {
        return [
            'title' => self::get('page_title', 'English Template'),
            'description' => self::get('page_description', 'Hệ thống quản lý học tập tiếng Anh'),
            'logo' => self::get('logo'),
            'favicon' => self::get('favicon'),
        ];
    }

    /**
     * Get SEO settings
     */
    public static function getSeoSettings()
    {
        return [
            'title' => self::get('meta_title', self::get('page_title', 'English Template')),
            'description' => self::get('meta_description', self::get('page_description', 'Hệ thống quản lý học tập tiếng Anh')),
            'keywords' => self::get('meta_keywords', 'tiếng anh, học tập, quiz, bài tập'),
        ];
    }

    /**
     * Get contact settings
     */
    public static function getContactSettings()
    {
        return [
            'email' => self::get('contact_email'),
            'phone' => self::get('contact_phone'),
            'address' => self::get('contact_address'),
        ];
    }

    /**
     * Get social media settings
     */
    public static function getSocialSettings()
    {
        return [
            'facebook' => self::get('facebook_url'),
            'twitter' => self::get('twitter_url'),
            'youtube' => self::get('youtube_url'),
        ];
    }
}
