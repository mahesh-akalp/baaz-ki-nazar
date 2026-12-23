<?php

namespace App\Helpers;

class LangHelper
{
    protected static array $dictionary = [
        'hi' => [
            'brand_name'         => 'दलित समाचार',
            'tagline'            => 'सत्य • निष्ठा • स्वतंत्रता',
            'nav_home'           => 'मुख्य पृष्ठ',
            'nav_breaking'       => 'ब्रेकिंग न्यूज़',
            'nav_trending'       => 'ट्रेंडिंग',
            'search_placeholder' => 'समाचार, विषय, लेखक खोजें...',
            'search_button'      => 'खोजें',
            'read_more'          => 'पूरा पढ़ें',
            'published_on'       => 'प्रकाशित तिथि',
            'comments'           => 'टिप्पणियां',
            'footer_copyright'   => 'सर्वाधिकार सुरक्षित।',
        ],
        'en' => [
            'brand_name'         => 'DALIT SAMACHAR',
            'tagline'            => 'The Voice of the Marginalized',
            'nav_home'           => 'Home',
            'nav_breaking'       => 'Breaking News',
            'nav_trending'       => 'Trending',
            'search_placeholder' => 'Search news, topics, authors...',
            'search_button'      => 'Search',
            'read_more'          => 'Read More',
            'published_on'       => 'Published On',
            'comments'           => 'Comments',
            'footer_copyright'   => 'All Rights Reserved.',
        ],
    ];

    public static function current(): string
    {
        return app()->getLocale() ?: config('app.locale', 'hi');
    }

    public static function t(string $key, ?string $lang = null, ?string $default = null): string
    {
        $lang = $lang ?: self::current();
        return self::$dictionary[$lang][$key] 
            ?? self::$dictionary['hi'][$key]
            ?? self::$dictionary['en'][$key] 
            ?? PortalLang::t($key, $lang, $default)
            ?? $default 
            ?? $key;
    }
}
