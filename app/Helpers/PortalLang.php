<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Support\Str;

class PortalLang
{
    /**
     * Complete translations dictionary for English, Hindi, and Gujarati.
     */
    protected static array $dictionary = [
        'en' => [
            // Top Bar & Branding
            'brand_name' => 'BAAZ KI NAZAR',
            'breaking_news' => 'BREAKING NEWS',
            // 'tagline' => 'JAL • JUNGLE • ZAMEEN',
            'motto' => 'The Voice of Jal, Jungle, and Zameen',
            'search_placeholder' => 'Search news, topics, authors...',
            'search_button' => 'Search',
            'welcome_msg' => 'Welcome to BAAZ KI NAZAR Portal - Your Premium Digital Daily',
            'grassroots_msg' => 'Grassroots Journalism • JAL • JUNGLE • ZAMEEN',
            'weather_loc' => 'New Delhi, 32°C Sunny',
            
            // Navigation
            'nav_home' => 'Home',
            'nav_world' => 'World',
            'nav_live' => 'Live',
            'nav_sports' => 'Sports',
            'nav_arts' => 'Arts',
            'nav_politics' => 'Politics',
            'nav_health' => 'Health',
            'nav_lifestyle' => 'Lifestyle',
            'nav_technology' => 'Technology',
            'nav_videos' => 'Videos',
            'nav_epaper' => 'e-Paper',
            'nav_fact_check' => 'Fact Check',
            // 'nav_live_elections' => '🗳️ Live Election Standings',
            'nav_live_sports' => '🏏 Live Match Centre',
            'nav_national_regional' => 'National & Regional',
            'nav_cinema_culture' => 'Cinema & Culture',
            'nav_all_sports' => 'All Sports Coverage',
            'nav_video_desk' => 'Video Desk',
            'nav_fact_check_desk' => 'Fact Check Desk',
            'nav_more' => 'More',
            
            // Home Sections
            'section_breaking' => 'Breaking News & Timely Updates',
            'section_breaking_desc' => 'Instant alerts & verified editorial dispatches',
            'section_elections' => 'Election 2026 Standings',
            'section_elections_live' => 'LIVE RESULTS',
            'section_majority_mark' => 'Majority Mark',
            'section_view_full_tally' => 'View Full Tally →',
            'section_match_centre' => 'Match Centre',
            'section_view_scorecards' => 'View Scorecards →',
            'section_trending_now' => 'Trending Now',
            'section_trending_desc' => 'Viral & High-Engagement Stories',
            'section_view_all_trending' => 'Explore All Trending →',
            'section_top_headlines' => 'Top Headlines',
            'section_top_headlines_desc' => 'Curated Top National & Global Stories',
            'section_view_all_headlines' => 'View All Headlines →',
            'section_editorial_headline' => 'Editorial Headline',
            'section_more_top_stories' => 'More Top Stories',
            'section_explore_desk' => 'Explore Desk →',
            'section_live_tracking' => 'Live Ball-by-Ball Tracking • Cricket Tournament',
            'section_full_scorecards' => 'Full Scorecards →',
            'section_official_feed' => 'Live Tally • Official Election Commission Feed',
            'hero_sub' => 'Every big story from the country, the states and the world, first',
            'hero_more' => 'See more news',
            
            // Common News Badges & Actions
            'read_more' => 'Read Full Story',
            'min_read' => 'min read',
            'views' => 'views',
            'shares' => 'shares',
            'share' => 'Share',
            'copy_link' => 'Copy Link',
            'comments' => 'Comments',
            'leave_comment' => 'Leave a Comment',
            'related_stories' => 'Related Stories',
            'published_on' => 'Published on',
            'by_author' => 'By',
            'reporter' => 'Ground Reporter',
            'listen_audio' => 'Listen to Audio Dispatch',
            'audio_playing' => 'Playing Audio...',
            'yet_to_bat' => 'Yet to bat',
            'final_status' => 'FINAL',
            'live_badge' => 'LIVE',
            'won_badge' => 'Won',
            'lead_badge' => 'Leading',
            'total_seats' => 'Total Seats',
            'seats' => 'Seats',
            'stay_informed' => 'Stay Informed',
            'search_results_for' => 'Search Results for',
            'no_articles_found' => 'No articles found in this section.',
            
            // Sports Page
            'sports_hero_tag' => 'LIVE SPORTS & TOURNAMENT HUB',
            'sports_hero_title' => 'Live Sports Hub & Match Centre',
            'sports_hero_desc' => 'Real-time ball-by-ball scorecards, tournament standings, fixture schedules, and in-depth sports reports from our dedicated sports desk.',
            'sports_cricket_title' => 'Live Cricket Match Centre',
            'sports_football_title' => 'Football & Global Leagues',
            'sports_points_table' => 'Tournament Points Table & Standings',
            'sports_upcoming_fixtures' => 'Upcoming Fixtures & Schedule',
            'sports_reports_analysis' => 'Latest Sports Reports & Analysis',
            'team_col' => 'Team',
            'played_col' => 'Played',
            'won_col' => 'Won',
            'lost_col' => 'Lost',
            'points_col' => 'Points',
            'nrr_col' => 'NRR',
            
            // Footer
            'footer_about_title' => 'About BAAZ KI NAZAR',
            'footer_about_desc' => 'BAAZ KI NAZAR is a dedicated digital journalism platform committed to empowering indigenous voices, investigative reporting, grassroots developments, and timely national & international news coverage.',
            'footer_quick_links' => 'Quick Links',
            'footer_categories' => 'News Desks',
            'footer_newsletter' => 'Stay Updated',
            'footer_newsletter_desc' => 'Subscribe to our daily morning digest delivered directly to your email.',
            'footer_subscribe_btn' => 'Subscribe',
            'footer_copyright' => 'All Rights Reserved. Published with journalistic integrity and commitment to truth.',

            // Header, Nav, Search Modal, Mobile Drawer & Footer Extensions
            'skip_to_content' => 'Skip to main content',
            'toggle_dark_theme' => 'Toggle dark theme',
            'staff_cms' => 'Staff CMS',
            'sign_out' => 'Sign Out',
            'search_short' => 'Search...',
            'search_news' => 'Search news',
            'open_nav_drawer' => 'Open navigation drawer',
            'footer_ethics_badge' => '🛡️ Digital Media Ethics Code Certified',
            'follow_us' => 'Follow Us',
            'staff_editor_login' => 'Staff / Editor Login',
            'footer_editorial_office' => 'Editorial Office',
            'footer_office_address' => 'Press Enclave, New Delhi, India',
            'footer_office_tagline' => 'Independent ground reports, fearless investigative journalism, and unbiased digital media coverage.',
            'search_modal_placeholder' => 'Type to search articles, topics, reporters...',
            'popular_label' => 'Popular:',
            'dark_theme' => 'Dark Theme',
            'toggle_mode' => 'Toggle Mode',
            'staff_cms_login' => 'Staff CMS Login',
            'dock_elections' => 'Elections',
            'dock_search' => 'Search',
            'dock_sports' => 'Sports',
            'dock_menu' => 'Menu',
            'link_copied' => 'Article link copied to clipboard!',
            'official_social_links' => 'Official social links',
            'follow_us_on' => 'Follow us on',
            'language_label' => 'Language',

            // Home Hero, Breaking, Trending & Newsletter
            'home_meta_title' => 'BAAZ KI NAZAR | Independent Tech Media, Breaking News & Ground Reports',
            'live_updates' => 'LIVE UPDATES',
            'mobile_breaking_fallback_title' => 'Verified Editorial Dispatches & Breaking Updates',
            'mobile_breaking_fallback_desc' => 'Instant alerts and verified updates directly from our newsroom.',
            'more_breaking_headlines' => 'MORE BREAKING HEADLINES',
            'today' => 'Today',
            'recent' => 'Recent',
            'baaz_ki_nazar_news_badge' => 'BAAZ KI NAZAR NEWS',
            'viral_velocity' => '🔥 VIRAL VELOCITY',
            'viral_rank_one' => '🔥 #01 VIRAL',
            'editorial_wire' => 'EDITORIAL WIRE',
            'ground_dispatches' => 'Ground Dispatches',
            'must_read' => 'MUST READ',
            'stories_count' => 'Stories',
            'read_story' => 'Read Story',
            'newsletter_badge' => 'DAILY DISPATCH',
            'newsletter_heading' => 'Subscribe to BAAZ KI NAZAR Daily Dispatch',
            'newsletter_desc' => 'Subscribe to receive morning briefings, critical human rights investigations, verified ground reports, and live election alerts directly in your inbox.',
            'newsletter_placeholder' => 'Enter your email address...',
            'newsletter_success' => '✓ Subscribed! You will receive our next executive morning brief.',
            'newsletter_toast' => 'Subscribed to BAAZ KI NAZAR Daily Dispatch!',

            // Article Page (news.blade.php)
            'story_details' => 'Story Details',
            'news_label' => 'News',
            'tags_label' => 'TAGS:',
            'listen_to_story' => 'Listen to Story',
            'stop_audio' => 'Stop',
            'focus_view' => 'Focus View',
            'exit_focus' => 'Exit Focus',
            'reading_aloud' => 'Reading story aloud...',
            'fact_check_report' => 'Fact-Check Investigation Report',
            'claim_investigated' => 'Claim Investigated:',
            'verdict_summary' => 'Verdict Summary:',
            'verdict_summary_desc' => 'Our fact-check team cross-referenced official records and verifiable archives to assess the truthfulness of this statement.',
            'verdict_false' => 'FALSE',
            'verdict_verified_true' => 'VERIFIED TRUE',
            'verdict_partly_true' => 'PARTLY TRUE',
            'verdict_misleading' => 'MISLEADING',
            'primary_sources' => 'Primary Verification Sources:',
            'ai_takeaways' => 'AI Key Takeaways (TL;DR)',
            'quick_read_30s' => '30s Quick Read',
            'share_this_story' => 'Share this story:',
            'senior_reporter' => 'Senior Reporter',
            'your_full_name' => 'Your Full Name',
            'your_email' => 'Your Email',
            'comment_placeholder' => 'Write your thoughtful comment...',
            'submit_comment' => 'Submit Comment',
            'no_comments_yet' => 'No comments yet. Be the first to share your perspective!',
        ],

        'hi' => [
            // Top Bar & Branding
            'brand_name' => 'बाज़ की नज़र',
            'breaking_news' => 'ब्रेकिंग न्यूज़',
            // 'tagline' => 'सत्य • निष्ठा • स्वतंत्रता',
            'motto' => 'स्वदेशी गौरव और स्वतंत्र पत्रकारिता की आवाज़',
            'search_placeholder' => 'समाचार, विषय, लेखक खोजें...',
            'search_button' => 'खोजें',
            'welcome_msg' => 'बाज़ की नज़र पोर्टल में आपका स्वागत है - आपका प्रमुख डिजिटल दैनिक',
            'grassroots_msg' => 'जमीनी पत्रकारिता • सत्य • निष्ठा • स्वतंत्रता',
            'weather_loc' => 'नई दिल्ली, 32°C धूप',
            
            // Navigation
            'nav_home' => 'मुख्य पृष्ठ',
            'nav_world' => 'विश्व',
            'nav_live' => 'लाइव',
            'nav_sports' => 'खेल',
            'nav_arts' => 'कला व संस्कृति',
            'nav_politics' => 'राजनीति',
            'nav_health' => 'स्वास्थ्य',
            'nav_lifestyle' => 'जीवनशैली',
            'nav_technology' => 'प्रौद्योगिकी',
            'nav_videos' => 'वीडियो',
            'nav_epaper' => 'ई-पेपर',
            'nav_fact_check' => 'फैक्ट चेक',
            // 'nav_live_elections' => '🗳️ लाइव चुनाव स्थिति',
            'nav_live_sports' => '🏏 लाइव मैच सेंटर',
            'nav_national_regional' => 'राष्ट्रीय व क्षेत्रीय',
            'nav_cinema_culture' => 'सिनेमा और संस्कृति',
            'nav_all_sports' => 'संपूर्ण खेल कवरेज',
            'nav_video_desk' => 'वीडियो डेस्क',
            'nav_fact_check_desk' => 'फैक्ट चेक डेस्क',
            'nav_more' => 'और',
            
            // Home Sections
            'section_breaking' => 'ताज़ा ख़बरें और मुख्य समाचार',
            'section_breaking_desc' => 'त्वरित सूचनाएं और सत्यापित संपादकीय रिपोर्ट',
            'section_elections' => 'चुनाव 2026 परिणाम और स्थिति',
            'section_elections_live' => 'लाइव परिणाम',
            'section_majority_mark' => 'बहुमत का आंकड़ा',
            'section_view_full_tally' => 'पूरा विवरण देखें →',
            'section_match_centre' => 'मैच सेंटर',
            'section_view_scorecards' => 'स्कोरकार्ड देखें →',
            'section_trending_now' => 'ट्रेंडिंग समाचार',
            'section_trending_desc' => 'वायरल और सबसे चर्चित खबरें',
            'section_view_all_trending' => 'सभी ट्रेंडिंग देखें →',
            'section_top_headlines' => 'प्रमुख सुर्खियां',
            'section_top_headlines_desc' => 'चुनिंदा राष्ट्रीय एवं वैश्विक मुख्य समाचार',
            'section_view_all_headlines' => 'सभी सुर्खियां देखें →',
            'section_editorial_headline' => 'संपादकीय सुर्खियां',
            'section_more_top_stories' => 'अन्य मुख्य समाचार',
            'section_explore_desk' => 'डेस्क देखें →',
            'section_live_tracking' => 'लाइव बॉल-बाय-बॉल ट्रैकिंग • क्रिकेट टूर्नामेंट',
            'section_full_scorecards' => 'पूरा स्कोरकार्ड →',
            'section_official_feed' => 'लाइव टैली • चुनाव आयोग आधिकारिक फ़ीड',
            'hero_sub' => 'देश, राज्य और दुनिया की हर बड़ी खबर, सबसे पहले',
            'hero_more' => 'और भी ख़बरें देखें',

            // Common News Badges & Actions
            'read_more' => 'पूरी खबर पढ़ें',
            'min_read' => 'मिनट पढ़ें',
            'views' => 'बार देखा गया',
            'shares' => 'शेयर',
            'share' => 'शेयर करें',
            'copy_link' => 'लिंक कॉपी करें',
            'comments' => 'टिप्पणियाँ',
            'leave_comment' => 'अपनी राय दें',
            'related_stories' => 'संबंधित ख़बरें',
            'published_on' => 'प्रकाशित तिथि',
            'by_author' => 'द्वारा',
            'reporter' => 'ग्राउंड रिपोर्टर',
            'listen_audio' => 'ऑडियो बुलेटिन सुनें',
            'audio_playing' => 'ऑडियो चल रहा है...',
            'yet_to_bat' => 'बल्लेबाजी बाकी',
            'final_status' => 'समाप्त',
            'live_badge' => 'लाइव',
            'won_badge' => 'जीत',
            'lead_badge' => 'आगे',
            'total_seats' => 'कुल सीटें',
            'seats' => 'सीटें',
            'stay_informed' => 'अपडेट रहें',
            'search_results_for' => 'खोज परिणाम:',
            'no_articles_found' => 'इस अनुभाग में कोई समाचार उपलब्ध नहीं है।',
            
            // Sports Page
            'sports_hero_tag' => 'लाइव खेल और टूर्नामेंट केंद्र',
            'sports_hero_title' => 'लाइव स्पोर्ट्स हब और मैच सेंटर',
            'sports_hero_desc' => 'लाइव बॉल-बाय-बॉल स्कोरकार्ड, टूर्नामेंट अंक तालिका, मैच शेड्यूल और हमारे खेल डेस्क से विस्तृत रिपोर्ट।',
            'sports_cricket_title' => 'लाइव क्रिकेट मैच सेंटर',
            'sports_football_title' => 'फुटबॉल और वैश्विक लीग',
            'sports_points_table' => 'टूर्नामेंट अंक तालिका और स्थिति',
            'sports_upcoming_fixtures' => 'आगामी मैच और कार्यक्रम',
            'sports_reports_analysis' => 'ताज़ा खेल रिपोर्ट और विश्लेषण',
            'team_col' => 'टीम',
            'played_col' => 'मैच',
            'won_col' => 'जीत',
            'lost_col' => 'हार',
            'points_col' => 'अंक',
            'nrr_col' => 'एनआरआर',
            
            // Footer
            'footer_about_title' => 'बाज़ की नज़र के बारे में',
            'footer_about_desc' => 'बाज़ की नज़र एक प्रमुख डिजिटल समाचार मंच है जो आदिवासी आवाज़ों, खोजी पत्रकारिता, जमीनी विकास और राष्ट्रीय एवं अंतरराष्ट्रीय खबरों को निष्पक्षता से प्रस्तुत करने के लिए समर्पित है।',
            'footer_quick_links' => 'त्वरित लिंक',
            'footer_categories' => 'समाचार श्रेणियां',
            'footer_newsletter' => 'अपडेट्स प्राप्त करें',
            'footer_newsletter_desc' => 'हमारे दैनिक समाचार बुलेटिन के लिए अपना ईमेल दर्ज करें।',
            'footer_subscribe_btn' => 'सब्सक्राइब करें',
            'footer_copyright' => 'सर्वाधिकार सुरक्षित। सत्य और निष्पक्ष पत्रकारिता के प्रति समर्पित।',

            // Header, Nav, Search Modal, Mobile Drawer & Footer Extensions
            'skip_to_content' => 'मुख्य सामग्री पर जाएं',
            'toggle_dark_theme' => 'डार्क थीम बदलें',
            'staff_cms' => 'स्टाफ सीएमएस',
            'sign_out' => 'लॉग आउट',
            'search_short' => 'खोजें...',
            'search_news' => 'समाचार खोजें',
            'open_nav_drawer' => 'नेविगेशन मेनू खोलें',
            'footer_ethics_badge' => '🛡️ डिजिटल मीडिया आचार संहिता प्रमाणित',
            'follow_us' => 'हमें फॉलो करें',
            'staff_editor_login' => 'स्टाफ / संपादक लॉगिन',
            'footer_editorial_office' => 'संपादकीय कार्यालय',
            'footer_office_address' => 'प्रेस एन्क्लेव, नई दिल्ली, भारत',
            'footer_office_tagline' => 'स्वतंत्र जमीनी रिपोर्ट, निडर खोजी पत्रकारिता और निष्पक्ष डिजिटल मीडिया कवरेज।',
            'search_modal_placeholder' => 'लेख, विषय, रिपोर्टर खोजने के लिए टाइप करें...',
            'popular_label' => 'लोकप्रिय:',
            'dark_theme' => 'डार्क थीम',
            'toggle_mode' => 'मोड बदलें',
            'staff_cms_login' => 'स्टाफ सीएमएस लॉगिन',
            'dock_elections' => 'चुनाव',
            'dock_search' => 'खोजें',
            'dock_sports' => 'खेल',
            'dock_menu' => 'मेनू',
            'link_copied' => 'लेख का लिंक क्लिपबोर्ड पर कॉपी हो गया!',
            'official_social_links' => 'आधिकारिक सोशल लिंक',
            'follow_us_on' => 'हमें फॉलो करें',
            'language_label' => 'भाषा',

            // Home Hero, Breaking, Trending & Newsletter
            'home_meta_title' => 'बाज़ की नज़र | स्वतंत्र मीडिया, ब्रेकिंग न्यूज़ और जमीनी रिपोर्ट',
            'live_updates' => 'लाइव अपडेट्स',
            'mobile_breaking_fallback_title' => 'सत्यापित संपादकीय रिपोर्ट और ताज़ा अपडेट्स',
            'mobile_breaking_fallback_desc' => 'हमारे न्यूज़रूम से सीधे त्वरित अलर्ट और सत्यापित अपडेट्स।',
            'more_breaking_headlines' => 'अन्य ताज़ा सुर्खियाँ',
            'today' => 'आज',
            'recent' => 'हालिया',
            'baaz_ki_nazar_badge' => 'बाज़ की नज़र',
            'viral_velocity' => '🔥 वायरल समाचार',
            'viral_rank_one' => '🔥 #01 वायरल',
            'editorial_wire' => 'संपादकीय वायर',
            'ground_dispatches' => 'जमीनी रिपोर्ट',
            'must_read' => 'अवश्य पढ़ें',
            'stories_count' => 'खबरें',
            'read_story' => 'खबर पढ़ें',
            'newsletter_badge' => 'दैनिक बुलेटिन',
            'newsletter_heading' => 'बाज़ की नज़र दैनिक बुलेटिन की सदस्यता लें',
            'newsletter_desc' => 'सुबह की मुख्य खबरें, मानवाधिकार जांच, सत्यापित जमीनी रिपोर्ट और लाइव चुनाव अपडेट सीधे अपने इनबॉक्स में प्राप्त करें।',
            'newsletter_placeholder' => 'अपना ईमेल पता दर्ज करें...',
            'newsletter_success' => '✓ सदस्यता सफल! आपको हमारा अगला सुबह का बुलेटिन प्राप्त होगा।',
            'newsletter_toast' => 'बाज़ की नज़र दैनिक बुलेटिन की सदस्यता सफल रही!',

            // Article Page (news.blade.php)
            'story_details' => 'समाचार विवरण',
            'news_label' => 'समाचार',
            'tags_label' => 'टैग्स:',
            'listen_to_story' => 'खबर सुनें',
            'stop_audio' => 'रोकें',
            'focus_view' => 'फोकस व्यू',
            'exit_focus' => 'फोकस बंद करें',
            'reading_aloud' => 'खबर पढ़ी जा रही है...',
            'fact_check_report' => 'फैक्ट-चेक जांच रिपोर्ट',
            'claim_investigated' => 'जांचा गया दावा:',
            'verdict_summary' => 'निष्कर्ष सारांश:',
            'verdict_summary_desc' => 'हमारी फैक्ट-चेक टीम ने इस दावे की सत्यता जांचने के लिए आधिकारिक रिकॉर्ड और सत्यापित अभिलेखों का मिलान किया।',
            'verdict_false' => 'असत्य',
            'verdict_verified_true' => 'पूर्णतः सत्य',
            'verdict_partly_true' => 'आंशिक सत्य',
            'verdict_misleading' => 'भ्रामक',
            'primary_sources' => 'प्राथमिक सत्यापन स्रोत:',
            'ai_takeaways' => 'मुख्य बिंदु (संक्षिप्त सारांश)',
            'quick_read_30s' => '30 सेकंड में पढ़ें',
            'share_this_story' => 'यह खबर शेयर करें:',
            'senior_reporter' => 'वरिष्ठ संवाददाता',
            'your_full_name' => 'आपका पूरा नाम',
            'your_email' => 'आपका ईमेल',
            'comment_placeholder' => 'अपनी टिप्पणी लिखें...',
            'submit_comment' => 'टिप्पणी भेजें',
            'no_comments_yet' => 'अभी तक कोई टिप्पणी नहीं है। अपने विचार साझा करने वाले पहले व्यक्ति बनें!',
        ],

        'gu' => [
            // Top Bar & Branding
            'brand_name' => 'બાજની નજર',
            'breaking_news' => 'બ્રેકિંગ ન્યૂઝ',
            // 'tagline' => 'સત્ય • નિષ્ઠા • સ્વતંત્રતા',
            'motto' => 'સ્વદેશી ગૌરવ અને સ્વતંત્ર પત્રકારત્વનો અવાજ',
            'search_placeholder' => 'સમાચાર, વિષય, લેખક શોધો...',
            'search_button' => 'શોધો',
            'welcome_msg' => 'બાજની નજર પોર્ટલમાં તમારું સ્વાગત છે - તમારું અગ્રણી ડિજિટલ દૈનિક',
            'grassroots_msg' => 'જમીની પત્રકારત્વ • સત્ય • નિષ્ઠા • સ્વતંત્રતા',
            'weather_loc' => 'અમદાવાદ, 33°C તડકો',
            
            // Navigation
            'nav_home' => 'મુખ્ય પૃષ્ઠ',
            'nav_world' => 'વિશ્વ',
            'nav_live' => 'લાઈવ',
            'nav_sports' => 'રમતગમત',
            'nav_arts' => 'કળા અને સંસ્કૃતિ',
            'nav_politics' => 'રાજકારણ',
            'nav_health' => 'આરોગ્ય',
            'nav_lifestyle' => 'જીવનશૈલી',
            'nav_technology' => 'ટેકનોલોજી',
            'nav_videos' => 'વિડિઓઝ',
            'nav_epaper' => 'ઈ-પેપર',
            'nav_fact_check' => 'ફેક્ટ ચેક',
            // 'nav_live_elections' => '🗳️ લાઈવ ચૂંટણી પરિણામ',
            'nav_live_sports' => '🏏 લાઈવ મેચ સેન્ટર',
            'nav_national_regional' => 'રાષ્ટ્રીય અને પ્રાદેશિક',
            'nav_cinema_culture' => 'સિનેમા અને સંસ્કૃતિ',
            'nav_all_sports' => 'સમગ્ર રમતગમત કવરેજ',
            'nav_video_desk' => 'વિડિઓ ડેસ્ક',
            'nav_fact_check_desk' => 'ફેક્ટ ચેક ડેસ્ક',
            'nav_more' => 'વધુ',
            
            // Home Sections
            'section_breaking' => 'તાજા સમાચાર અને મુખ્ય અપડેટ્સ',
            'section_breaking_desc' => 'ત્વરિત સૂચનાઓ અને ચકાસાયેલ અહેવાલો',
            'section_elections' => 'ચૂંટણી 2026 પરિણામો અને સ્થિતિ',
            'section_elections_live' => 'લાઈવ પરિણામો',
            'section_majority_mark' => 'બહુમતીનો આંકડો',
            'section_view_full_tally' => 'સંપૂર્ણ વિગતો જુઓ →',
            'section_match_centre' => 'મેચ સેન્ટર',
            'section_view_scorecards' => 'સ્કોરકાર્ડ જુઓ →',
            'section_trending_now' => 'ટ્રેન્ડિંગ સમાચાર',
            'section_trending_desc' => 'વાઈરલ અને સૌથી વધુ વંચાતા સમાચાર',
            'section_view_all_trending' => 'તમામ ટ્રેન્ડિંગ જુઓ →',
            'section_top_headlines' => 'મુખ્ય હેડલાઇન્સ',
            'section_top_headlines_desc' => 'ટોચના રાષ્ટ્રીય અને આંતરરાષ્ટ્રીય સમાચાર',
            'section_view_all_headlines' => 'તમામ હેડલાઇન્સ જુઓ →',
            'section_editorial_headline' => 'સંપાદકીય હેડલાઇન્સ',
            'section_more_top_stories' => 'અન્ય મુખ્ય સમાચારો',
            'section_explore_desk' => 'ડેસ્ક જુઓ →',
            'section_live_tracking' => 'લાઈવ બોલ-બાય-બોલ ટ્રેકિંગ • ક્રિકેટ ટુર્નામેન્ટ',
            'section_full_scorecards' => 'સંપૂર્ણ સ્કોરકાર્ડ →',
            'section_official_feed' => 'લાઈવ ટેલી • ચૂંટણી પંચ સત્તાવાર ફીડ',
            'hero_sub' => 'દેશ, રાજ્ય અને દુનિયાના દરેક મોટા સમાચાર, સૌથી પહેલા',
            'hero_more' => 'વધુ સમાચાર જુઓ',

            // Common News Badges & Actions
            'read_more' => 'સંપૂર્ણ અહેવાલ વાંચો',
            'min_read' => 'મિનિટ વાંચન',
            'views' => 'વખત જોવાયેલ',
            'shares' => 'શેર',
            'share' => 'શેર કરો',
            'copy_link' => 'લિંક કોપી કરો',
            'comments' => 'ટિપ્પણીઓ',
            'leave_comment' => 'તમારો અભિપ્રાય આપો',
            'related_stories' => 'સંબંધિત સમાચારો',
            'published_on' => 'પ્રકાશિત તારીખ',
            'by_author' => 'દ્વારા',
            'reporter' => 'ગ્રાઉન્ડ રિપોર્ટર',
            'listen_audio' => 'ઓડિયો બુલેટિન સાંભળો',
            'audio_playing' => 'ઓડિયો ચાલી રહ્યો છે...',
            'yet_to_bat' => 'બેટિંગ બાકી',
            'final_status' => 'સમાપ્ત',
            'live_badge' => 'લાઈવ',
            'won_badge' => 'વિજય',
            'lead_badge' => 'આગળ',
            'total_seats' => 'કુલ બેઠકો',
            'seats' => 'બેઠકો',
            'stay_informed' => 'અપડેટ રહો',
            'search_results_for' => 'શોધ પરિણામો:',
            'no_articles_found' => 'આ વિભાગમાં કોઈ સમાચાર ઉપલબ્ધ નથી.',
            
            // Sports Page
            'sports_hero_tag' => 'લાઈવ રમતગમત અને ટુર્નામેન્ટ હબ',
            'sports_hero_title' => 'લાઈવ સ્પોર્ટ્સ હબ અને મેચ સેન્ટર',
            'sports_hero_desc' => 'લાઈવ બોલ-બાય-બોલ સ્કોરકાર્ડ, ટુર્નામેન્ટ પોઈન્ટ ટેબલ, મેચ શિડ્યુલ અને રમતગમત ડેસ્ક તરફથી વિશેષ અહેવાલો.',
            'sports_cricket_title' => 'લાઈવ ક્રિકેટ મેચ સેન્ટર',
            'sports_football_title' => 'ફૂટબોલ અને વૈશ્વિક લીગ',
            'sports_points_table' => 'ટુર્નામેન્ટ પોઈન્ટ ટેબલ અને સ્થિતિ',
            'sports_upcoming_fixtures' => 'આગામી મેચ અને કાર્યક્રમ',
            'sports_reports_analysis' => 'તાજા રમત અહેવાલો અને વિશ્લેષણ',
            'team_col' => 'ટીમ',
            'played_col' => 'મેચ',
            'won_col' => 'જીત',
            'lost_col' => 'હાર',
            'points_col' => 'પોઈન્ટ્સ',
            'nrr_col' => 'એનઆરઆર',
            
            // Footer
            'footer_about_title' => 'બાજની નજર વિશે',
            'footer_about_desc' => 'બાજની નજર એક અગ્રણી ડિજિટલ મીડિયા મંચ છે જે આદિવાસી પ્રજાના અવાજ, સંશોધનાત્મક પત્રકારત્વ, જમીની વિકાસ અને રાષ્ટ્રીય તથા વૈશ્વિક સમાચારોને નિષ્પક્ષતાથી રજૂ કરવા માટે પ્રતિબદ્ધ છે.',
            'footer_quick_links' => 'ઝડપી લિંક્સ',
            'footer_categories' => 'સમાચાર શ્રેણીઓ',
            'footer_newsletter' => 'અપડેટ મેળવો',
            'footer_newsletter_desc' => 'અમારા દૈનિક ન્યૂઝલેટર માટે તમારું ઈમેલ દાખલ કરો.',
            'footer_subscribe_btn' => 'સબ્સ્ક્રાઇબ કરો',
            'footer_copyright' => 'તમામ હકો સુરક્ષિત. સત્ય અને નિષ્પક્ષ પત્રકારત્વ માટે પ્રતિબદ્ધ.',
        ]
    ];

    /**
     * Categories translations mapping by slug.
     */
    protected static array $categories = [
        'national-news' => [
            'en' => 'National News',
            'hi' => 'राष्ट्रीय समाचार',
            'gu' => 'રાષ્ટ્રીય સમાચાર',
        ],
        'madhya-pradesh' => [
            'en' => 'Madhya Pradesh',
            'hi' => 'मध्य प्रदेश',
            'gu' => 'મધ્ય પ્રદેશ',
        ],
        'politics' => [
            'en' => 'Politics',
            'hi' => 'राजनीति',
            'gu' => 'રાજકારણ',
        ],
        'crime' => [
            'en' => 'Crime',
            'hi' => 'अपराध',
            'gu' => 'ગુનો',
        ],
        'culture' => [
            'en' => 'Culture',
            'hi' => 'संस्कृति',
            'gu' => 'સંસ્કૃતિ',
        ],
        'heroes' => [
            'en' => 'Heroes',
            'hi' => 'महानायक',
            'gu' => 'મહાનાયક',
        ],
        'government-schemes' => [
            'en' => 'Government Schemes',
            'hi' => 'सरकारी योजनाएं',
            'gu' => 'સરકારી યોજનાઓ',
        ],
        'innovation' => [
            'en' => 'Innovation',
            'hi' => 'नवाचार',
            'gu' => 'નવીનતા',
        ],
        'articles-interviews' => [
            'en' => 'Articles & Interviews',
            'hi' => 'लेख और साक्षात्कार',
            'gu' => 'લેખો અને મુલાકાતો',
        ],
        'social-media' => [
            'en' => 'Social Media',
            'hi' => 'सोशल मीडिया',
            'gu' => 'સોશિયલ મીડિયા',
        ],
        'technology' => [
            'en' => 'Technology',
            'hi' => 'प्रौद्योगिकी',
            'gu' => 'ટેકનોલોજી',
        ],
        'sports' => [
            'en' => 'Sports',
            'hi' => 'खेल',
            'gu' => 'રમતગમત',
        ],
        'entertainment' => [
            'en' => 'Entertainment',
            'hi' => 'मनोरंजन',
            'gu' => 'મનોરંજન',
        ],
        'health' => [
            'en' => 'Health',
            'hi' => 'स्वास्थ्य',
            'gu' => 'આરોગ્ય',
        ],
        'lifestyle' => [
            'en' => 'Lifestyle',
            'hi' => 'जीवनशैली',
            'gu' => 'જીવનશૈલી',
        ],
        'world' => [
            'en' => 'World',
            'hi' => 'विश्व',
            'gu' => 'વિશ્વ',
        ],
        'religion' => [
            'en' => 'Religion',
            'hi' => 'धर्म',
            'gu' => 'ધર્મ',
        ],
        'baaz-ki-nazar-news' => [
            'en' => 'Baaz ki Nazar News',
            'hi' => 'बाज़ की नज़र',
            'gu' => 'બાજની નજર',
        ],
        'social-issues' => [
            'en' => 'Social Issues',
            'hi' => 'सामाजिक मुद्दे',
            'gu' => 'સામાજિક મુદ્દાઓ',
        ],
        'education' => [
            'en' => 'Education',
            'hi' => 'शिक्षा',
            'gu' => 'શિક્ષણ',
        ],
        'rights-justice' => [
            'en' => 'Rights & Justice',
            'hi' => 'अधिकार और न्याय',
            'gu' => 'અધિકાર અને ન્યાય',
        ],
        'rights-and-justice' => [
            'en' => 'Rights & Justice',
            'hi' => 'अधिकार और न्याय',
            'gu' => 'અધિકાર અને ન્યાય',
        ],
        'madhya-pradesh-news' => [
            'en' => 'Madhya Pradesh News',
            'hi' => 'मध्य प्रदेश समाचार',
            'gu' => 'મધ્ય પ્રદેશ સમાચાર',
        ],
        'chhattisgarh' => [
            'en' => 'Chhattisgarh',
            'hi' => 'छत्तीसगढ़',
            'gu' => 'છત્તીસગઢ',
        ],
        'uttar-pradesh' => [
            'en' => 'Uttar Pradesh',
            'hi' => 'उत्तर प्रदेश',
            'gu' => 'ઉત્તર પ્રદેશ',
        ],
        'jobs-education' => [
            'en' => 'Jobs & Education',
            'hi' => 'नौकरी और शिक्षा',
            'gu' => 'નોકરી અને શિક્ષણ',
        ],
    ];

    /**
     * Subcategory translations mapping by slug.
     */
    protected static array $subCategories = [
        // Madhya Pradesh
        'madhya-pradesh-bhopal' => [
            'en' => 'Bhopal',
            'hi' => 'भोपाल',
            'gu' => 'ભોપાલ',
        ],
        'madhya-pradesh-indore' => [
            'en' => 'Indore',
            'hi' => 'इंदौर',
            'gu' => 'ઇન્દોર',
        ],
        'madhya-pradesh-jabalpur' => [
            'en' => 'Jabalpur',
            'hi' => 'जबलपुर',
            'gu' => 'જબલપુર',
        ],
        'madhya-pradesh-gwalior' => [
            'en' => 'Gwalior',
            'hi' => 'ग्वालियर',
            'gu' => 'ગ્વાલિયર',
        ],
        'madhya-pradesh-ujjain' => [
            'en' => 'Ujjain',
            'hi' => 'उज्जैन',
            'gu' => 'ઉજ્જૈન',
        ],
        'madhya-pradesh-sagar' => [
            'en' => 'Sagar',
            'hi' => 'सागर',
            'gu' => 'સાગર',
        ],
        'madhya-pradesh-rewa' => [
            'en' => 'Rewa',
            'hi' => 'रीवा',
            'gu' => 'રીવા',
        ],
        'madhya-pradesh-shahdol' => [
            'en' => 'Shahdol',
            'hi' => 'शहडोल',
            'gu' => 'શહડોલ',
        ],
        'madhya-pradesh-narmadapuram' => [
            'en' => 'Narmadapuram',
            'hi' => 'नर्मदापुरम',
            'gu' => 'નર્મદાપુરમ',
        ],
        'madhya-pradesh-chambal' => [
            'en' => 'Chambal',
            'hi' => 'चंबल',
            'gu' => 'ચંબલ',
        ],

        // Chhattisgarh
        'chhattisgarh-raipur' => [
            'en' => 'Raipur',
            'hi' => 'रायपुर',
            'gu' => 'રાયપુર',
        ],
        'chhattisgarh-bilaspur' => [
            'en' => 'Bilaspur',
            'hi' => 'बिलासपुर',
            'gu' => 'બિલાસપુર',
        ],
        'chhattisgarh-durg' => [
            'en' => 'Durg',
            'hi' => 'दुर्ग',
            'gu' => 'દુર્ગ',
        ],
        'chhattisgarh-bastar' => [
            'en' => 'Bastar',
            'hi' => 'बस्तर',
            'gu' => 'બસ્તર',
        ],
        'chhattisgarh-surguja' => [
            'en' => 'Surguja',
            'hi' => 'सरगुजा',
            'gu' => 'સરગુજા',
        ],
    ];

    /**
     * Get current active locale.
     */
    public static function current(): string
    {
        return session('app_locale', session('portal_lang', app()->getLocale() ?: config('app.locale', 'hi')));
    }

    /**
     * Translate a given key.
     */
    public static function t(string $key, ?string $lang = null, ?string $default = null): string
    {
        $lang = $lang ?: self::current();
        if (!isset(self::$dictionary[$lang])) {
            $lang = config('app.locale', 'hi');
        }

        return self::$dictionary[$lang][$key] 
            ?? self::$dictionary['hi'][$key]
            ?? self::$dictionary['en'][$key] 
            ?? $default 
            ?? $key;
    }

    /**
     * Get localized name for a category.
     */
    public static function categoryName(string $slug, ?string $fallback = null, ?string $lang = null): string
    {
        $lang = $lang ?: self::current();
        $slug = strtolower(trim($slug));

        if (isset(self::$categories[$slug][$lang])) {
            return self::$categories[$slug][$lang];
        }

        return $fallback ?: ucfirst($slug);
    }

    /**
     * Get localized name for a subcategory.
     */
    public static function subCategoryName(
        string $slug,
        ?string $fallback = null,
        ?string $lang = null
    ): string {
        $lang = $lang ?: self::current();
        $slug = strtolower(trim($slug));

        if (isset(self::$subCategories[$slug][$lang])) {
            return self::$subCategories[$slug][$lang];
        }

        return $fallback ?: ucfirst($slug);
    }

    /**
     * Format date nicely according to locale.
     */
    public static function formatDate($date, ?string $lang = null): string
    {
        $lang = $lang ?: self::current();
        $carbon = $date instanceof Carbon ? $date : Carbon::parse($date);

        if ($lang === 'hi') {
            $days = ['रविवार', 'सोमवार', 'मंगलवार', 'बुधवार', 'गुरुवार', 'शुक्रवार', 'शनिवार'];
            $months = ['जनवरी', 'फ़रवरी', 'मार्च', 'अप्रैल', 'मई', 'जून', 'जुलाई', 'अगस्त', 'सितंबर', 'अक्टूबर', 'नवंबर', 'दिसंबर'];
            $dayName = $days[$carbon->dayOfWeek];
            $monthName = $months[$carbon->month - 1];
            return "{$dayName}, {$carbon->day} {$monthName} {$carbon->year}";
        }

        if ($lang === 'gu') {
            $days = ['રવિવાર', 'સોમવાર', 'મંગળવાર', 'બુધવાર', 'ગુરુવાર', 'શુક્રવાર', 'શનિવાર'];
            $months = ['જાન્યુઆરી', 'ફેબ્રુઆરી', 'માર્ચ', 'એપ્રિલ', 'મે', 'જૂન', 'જુલાઈ', 'ઓગસ્ટ', 'સપ્ટેમ્બર', 'ઓક્ટોબર', 'નવેમ્બર', 'ડિસેમ્બર'];
            $dayName = $days[$carbon->dayOfWeek];
            $monthName = $months[$carbon->month - 1];
            return "{$dayName}, {$carbon->day} {$monthName} {$carbon->year}";
        }

        return strtoupper($carbon->format('l, F j, Y'));
    }

    /**
     * Generate a clean URL slug without mangling Hindi/Devanagari matras.
     */
    public static function slugify(string $title, string $fallbackPrefix = 'news'): string
    {
        $title = trim($title);
        if ($title === '') {
            return $fallbackPrefix . '-' . date('YmdHis');
        }

        if (Str::isAscii($title)) {
            $slug = Str::slug($title);
            return $slug !== '' ? $slug : $fallbackPrefix . '-' . date('YmdHis');
        }

        // Preserve Unicode letters, combining marks (matras), and digits
        $clean = preg_replace('/[^\p{L}\p{M}\p{N}\s-]+/u', '', $title) ?? '';
        $slug = preg_replace('/[\s-]+/u', '-', trim($clean)) ?? '';
        $slug = trim($slug, '-');

        if ($slug === '') {
            return $fallbackPrefix . '-' . date('YmdHis');
        }

        return trim(mb_substr($slug, 0, 120, 'UTF-8'), '-');
    }
}
