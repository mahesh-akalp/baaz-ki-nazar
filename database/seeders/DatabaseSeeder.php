<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Tag;
use App\Models\Author;
use App\Models\Reporter;
use App\Models\News;
use App\Models\Comment;
use App\Models\Advertisement;
use App\Models\Menu;
use App\Models\Page;
use App\Models\SeoSetting;
use App\Models\Analytic;
use App\Models\CricketMatch;
use App\Models\ElectionResult;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (app()->isProduction()) {
            throw new \RuntimeException('The demo DatabaseSeeder is disabled in production.');
        }

        // 1. Seed Permissions
        $permissions = [
            ['name' => 'Create News', 'slug' => 'create_news', 'description' => 'Create new news articles'],
            ['name' => 'Edit News', 'slug' => 'edit_news', 'description' => 'Edit existing news articles'],
            ['name' => 'Delete News', 'slug' => 'delete_news', 'description' => 'Delete news articles'],
            ['name' => 'Publish News', 'slug' => 'publish_news', 'description' => 'Approve and publish news articles'],
            ['name' => 'Manage Categories', 'slug' => 'manage_categories', 'description' => 'Manage categories and sub-categories'],
            ['name' => 'Manage Tags', 'slug' => 'manage_tags', 'description' => 'Manage news tags'],
            ['name' => 'Manage Users', 'slug' => 'manage_users', 'description' => 'Add, edit, delete users and authors'],
            ['name' => 'Manage Ads', 'slug' => 'manage_ads', 'description' => 'Configure and schedule ads'],
            ['name' => 'Manage SEO', 'slug' => 'manage_seo', 'description' => 'Configure global and page SEO settings'],
            ['name' => 'View Analytics', 'slug' => 'view_analytics', 'description' => 'Access system traffic and report dashboard'],
        ];

        $permissionInstances = [];
        foreach ($permissions as $p) {
            $permissionInstances[$p['slug']] = Permission::create($p);
        }

        // 2. Seed Roles and Mappings
        $roles = [
            'super_admin' => ['name' => 'Super Admin', 'desc' => 'Full administrative access', 'permissions' => array_keys($permissionInstances)],
            'admin' => ['name' => 'Admin', 'desc' => 'General administrative access', 'permissions' => ['create_news', 'edit_news', 'delete_news', 'publish_news', 'manage_categories', 'manage_tags', 'manage_ads', 'manage_seo', 'view_analytics']],
            'editor' => ['name' => 'Editor', 'desc' => 'Review and publish content', 'permissions' => ['create_news', 'edit_news', 'delete_news', 'publish_news', 'manage_categories', 'manage_tags', 'view_analytics']],
            'sub_editor' => ['name' => 'Sub Editor', 'desc' => 'Draft and edit content', 'permissions' => ['create_news', 'edit_news', 'manage_tags']],
            'reporter' => ['name' => 'Reporter', 'desc' => 'Submit field reports', 'permissions' => ['create_news', 'edit_news']],
            'content_writer' => ['name' => 'Content Writer', 'desc' => 'Write news articles', 'permissions' => ['create_news']],
            'seo_manager' => ['name' => 'SEO Manager', 'desc' => 'Manage SEO metadata & keywords', 'permissions' => ['manage_seo', 'view_analytics']],
            'advertisement_manager' => ['name' => 'Advertisement Manager', 'desc' => 'Manage banner/script ads', 'permissions' => ['manage_ads', 'view_analytics']],
            'moderator' => ['name' => 'Moderator', 'desc' => 'Approve comments', 'permissions' => ['view_analytics']],
            'guest_author' => ['name' => 'Guest Author', 'desc' => 'External contributor', 'permissions' => ['create_news']]
        ];

        $roleInstances = [];
        foreach ($roles as $key => $r) {
            $roleObj = Role::create([
                'name' => $r['name'],
                'slug' => $key,
                'description' => $r['desc']
            ]);
            $roleInstances[$key] = $roleObj;

            // Map permissions to role
            $pIds = [];
            foreach ($r['permissions'] as $pSlug) {
                $pIds[] = $permissionInstances[$pSlug]->id;
            }
            $roleObj->permissions()->attach($pIds);
        }

        // 3. Seed Users & Mappings
        $userAccounts = [
            ['name' => 'Super Admin', 'email' => 'admin@news.com', 'role' => 'super_admin'],
            ['name' => 'John Editor', 'email' => 'editor@news.com', 'role' => 'editor'],
            ['name' => 'Alice Reporter', 'email' => 'reporter@news.com', 'role' => 'reporter'],
            ['name' => 'Bob Writer', 'email' => 'writer@news.com', 'role' => 'content_writer'],
            ['name' => 'Sarah SEO', 'email' => 'seo@news.com', 'role' => 'seo_manager'],
            ['name' => 'James Ad Manager', 'email' => 'ads@news.com', 'role' => 'advertisement_manager'],
        ];

        foreach ($userAccounts as $acc) {
            $user = User::create([
                'name' => $acc['name'],
                'email' => $acc['email'],
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
                'is_active' => true
            ]);
            $user->roles()->attach($roleInstances[$acc['role']]->id);

            // Create Author Profile for appropriate roles
            if (in_array($acc['role'], ['editor', 'reporter', 'content_writer', 'super_admin'])) {
                Author::create([
                    'user_id' => $user->id,
                    'name' => $user->name,
                    'designation' => ucfirst($acc['role']),
                    'profile_photo' => 'https://api.dicebear.com/7.x/adventurer/svg?seed=' . urlencode($user->name),
                    'biography' => 'Experienced media professional writing on national and international affairs for over 10 years.',
                    'social_links' => [
                        'twitter' => 'https://twitter.com/' . Str::slug($user->name),
                        'facebook' => 'https://facebook.com/' . Str::slug($user->name),
                        'linkedin' => 'https://linkedin.com/in/' . Str::slug($user->name)
                    ],
                    'email' => $user->email,
                    'mobile' => '+91 9876543210'
                ]);
            }
        }

        // 4. Seed Additional Reporters (not linked to direct users)
        $reportersData = [
            ['name' => 'Sanjay Mehta', 'state' => 'Gujarat', 'district' => 'Ahmedabad', 'contact' => '9825012345', 'email' => 'sanjay@news.com'],
            ['name' => 'Priya Patel', 'state' => 'Gujarat', 'district' => 'Surat', 'contact' => '9825054321', 'email' => 'priya@news.com'],
            ['name' => 'Rajesh Sharma', 'state' => 'Delhi', 'district' => 'New Delhi', 'contact' => '9811098765', 'email' => 'rajesh@news.com'],
            ['name' => 'Sunita Rao', 'state' => 'Maharashtra', 'district' => 'Mumbai', 'contact' => '9822055667', 'email' => 'sunita@news.com'],
        ];

        foreach ($reportersData as $rep) {
            Reporter::create([
                'name' => $rep['name'],
                'state' => $rep['state'],
                'district' => $rep['district'],
                'contact' => $rep['contact'],
                'email' => $rep['email'],
                'photo' => 'https://api.dicebear.com/7.x/avataaars/svg?seed=' . urlencode($rep['name'])
            ]);
        }

        // 5. Seed Categories & Sub-Categories
        $categoriesData = [
            ['name' => 'Politics', 'slug' => 'politics', 'icon' => 'Landmark'],
            ['name' => 'Business', 'slug' => 'business', 'icon' => 'Briefcase'],
            ['name' => 'Technology', 'slug' => 'technology', 'icon' => 'Cpu'],
            ['name' => 'Sports', 'slug' => 'sports', 'icon' => 'Trophy'],
            ['name' => 'Entertainment', 'slug' => 'entertainment', 'icon' => 'Tv'],
            ['name' => 'Health', 'slug' => 'health', 'icon' => 'HeartPulse'],
            ['name' => 'Lifestyle', 'slug' => 'lifestyle', 'icon' => 'Smile'],
            ['name' => 'World', 'slug' => 'world', 'icon' => 'Globe'],
        ];

        $subCategoriesData = [
            'politics' => ['National', 'State Assembly', 'Elections', 'Foreign Policy'],
            'business' => ['Markets', 'Startups', 'Economy', 'Corporate'],
            'technology' => ['Gadgets', 'AI', 'Software', 'Cybersecurity'],
            'sports' => ['Cricket', 'Football', 'Olympics', 'Tennis'],
            'entertainment' => ['Bollywood', 'Hollywood', 'OTT', 'Music'],
            'health' => ['Wellness', 'Medicine', 'Fitness', 'Nutrition'],
            'lifestyle' => ['Travel', 'Fashion', 'Food', 'Automobile'],
            'world' => ['Americas', 'Asia-Pacific', 'Europe', 'Middle East']
        ];

        foreach ($categoriesData as $idx => $cat) {
            $category = Category::create([
                'name' => $cat['name'],
                'slug' => $cat['slug'],
                'icon' => $cat['icon'],
                'banner' => 'https://picsum.photos/seed/' . $cat['slug'] . '/800/200',
                'meta_title' => $cat['name'] . ' News - Latest Updates & Coverage',
                'meta_description' => 'Read top stories, news updates, analysis, and columns regarding ' . $cat['name'] . '.',
                'seo_keywords' => $cat['name'] . ' news, latest ' . $cat['name'] . ' updates, global ' . $cat['name'],
                'order_index' => $idx + 1,
                'is_active' => true
            ]);

            if (isset($subCategoriesData[$cat['slug']])) {
                foreach ($subCategoriesData[$cat['slug']] as $subName) {
                    SubCategory::create([
                        'category_id' => $category->id,
                        'name' => $subName,
                        'slug' => Str::slug($cat['slug'] . '-' . $subName),
                        'meta_title' => $subName . ' ' . $cat['name'] . ' News',
                        'meta_description' => 'Latest updates in ' . $subName . ' under the ' . $cat['name'] . ' category.',
                        'seo_keywords' => $subName . ', ' . $cat['slug'],
                        'is_active' => true
                    ]);
                }
            }
        }

        // 6. Seed Tags
        $tagsData = ['Breaking', 'Trending', 'Gadgets', 'IPL 2026', 'Stock Market', 'Artificial Intelligence', 'Elections 2026', 'Hollywood', 'Startup Funding', 'Climate Change'];
        foreach ($tagsData as $tagName) {
            Tag::create([
                'name' => $tagName,
                'slug' => Str::slug($tagName),
                'meta_title' => $tagName . ' News',
                'meta_description' => 'All stories tagged with ' . $tagName,
                'seo_keywords' => $tagName . ', news'
            ]);
        }

        // Fetch objects for creating news
        $cats = Category::all();
        $subs = SubCategory::all();
        $auths = Author::all();
        $reps = Reporter::all();
        $allTags = Tag::all();

        // 7. Seed News Articles
        $newsArticles = [
            [
                'title' => 'General Elections Announced: Code of Conduct in Force',
                'subtitle' => 'Electoral commission sets multi-phase polling dates',
                'short' => 'The Election Commission has announced the schedule for the general elections today, triggering the immediate enforcement of the Model Code of Conduct.',
                'content' => '<p>The Election Commission today officially announced the schedule for the upcoming general elections, initiating a multi-stage voting process across all states. As per the Chief Election Commissioner, the elections will be conducted in 7 phases spanning over 6 weeks to ensure smooth logistics and absolute security.</p><p>With this announcement, the Model Code of Conduct comes into force immediately. All state and central governments are barred from declaring new policy decisions, financial grants, or infrastructure projects until the election process concludes. In addition, tight security measures are being set up in sensitive constituencies.</p><p>Political parties have welcomed the announcement and expressed readiness. Over 900 million citizens are eligible to cast their votes at various polling stations. EVM machines and VVPAT systems have undergone comprehensive testing, assuring transparent polls.</p>',
                'category_slug' => 'politics',
                'is_breaking' => true,
                'is_featured' => true,
                'is_trending' => true,
                'is_exclusive' => false,
                'state' => 'Delhi',
                'district' => 'New Delhi',
                'location' => 'New Delhi',
                'lang' => 'en'
            ],
            [
                'title' => 'Stock Markets Surge to Record Highs Post Budget Clarity',
                'subtitle' => 'Sensex crosses crucial milestones; Nifty hovers near peak',
                'short' => 'Benchmark equity indices Sensex and Nifty hit fresh historic highs on Monday, led by heavy buying in financial, IT, and metal stocks.',
                'content' => '<p>India\'s financial markets witnessed spectacular growth today as investor sentiments surged on positive global cues and clarity regarding domestic fiscal policies. The BSE Sensex gained over 1,200 points to close above its previous record high, while the NSE Nifty inched closer to landmark figures.</p><p>Market analysts attribute this rally to strong quarterly earnings from tech giants and increased foreign portfolio investment (FPI) inflows. Sectors like banking, automotive, and clean energy led the charge, while pharmaceutical shares stabilized. Investors are optimistic about growth projections released by major global credit rating agencies, which forecast robust growth for the next fiscal year.</p>',
                'category_slug' => 'business',
                'is_breaking' => false,
                'is_featured' => true,
                'is_trending' => true,
                'is_exclusive' => true,
                'state' => 'Maharashtra',
                'district' => 'Mumbai',
                'location' => 'Dalal Street',
                'lang' => 'en'
            ],
            [
                'title' => 'Next-Gen Artificial Intelligence Chipset Unveiled',
                'subtitle' => 'Revolutionizing mobile devices and cloud computing power',
                'short' => 'A leading technology firm has launched its custom-built AI processor capable of executing trillions of operations per second locally.',
                'content' => '<p>In a major leap forward for hardware engineering, a groundbreaking AI chipset was unveiled at the annual Tech Summit. The chip is engineered specifically to run complex generative AI models locally on edge devices like smartphones, laptops, and smart wearables, eliminating the latency and privacy issues of cloud processing.</p><p>The chipset features a dedicated neural processing engine that boasts up to 300% improvement in performance per watt compared to its predecessors. It is expected to power next-generation consumer electronics launching late this year, enabling real-time language translation, advanced local photography enhancement, and smarter voice assistants without active internet connections.</p>',
                'category_slug' => 'technology',
                'is_breaking' => false,
                'is_featured' => true,
                'is_trending' => false,
                'is_exclusive' => false,
                'state' => 'Karnataka',
                'district' => 'Bengaluru',
                'location' => 'Silicon Valley of India',
                'lang' => 'en'
            ],
            [
                'title' => 'Cricket Championship: India Clinches Thrilling Victory in Final Over',
                'subtitle' => 'Stellar final over bowling secures the cup for the home team',
                'short' => 'A dramatic last-over performance sealed a historic win for India in the international tournament, triggering nationwide celebrations.',
                'content' => '<p>In what will be remembered as one of the greatest finishes in tournament history, the Indian cricket team pulled off a remarkable victory against their arch-rivals in the final match. Needing 15 runs to win in the final six deliveries, the opposition was restricted to just 9 runs by a masterclass bowling performance.</p><p>The stadium erupted in joy as the final wicket fell, securing the coveted title for India. The captain commended the team\'s resilience under pressure, particularly highlighting the crucial middle-order partnership that set up a competitive total. Celebrations broke out across major cities as fans gathered on streets to share the historic moment.</p>',
                'category_slug' => 'sports',
                'is_breaking' => true,
                'is_featured' => false,
                'is_trending' => true,
                'is_exclusive' => false,
                'state' => 'Gujarat',
                'district' => 'Ahmedabad',
                'location' => 'Narendra Modi Stadium',
                'lang' => 'en'
            ],
            [
                'title' => 'Blockbuster Sci-Fi Movie Shatters Box Office Records',
                'subtitle' => 'Visual effects spectacle earns $150M globally on opening weekend',
                'short' => 'The highly anticipated science-fiction epic has registered the highest-ever opening weekend collections, garnering widespread praise.',
                'content' => '<p>The new sci-fi epic directed by a visionary filmmaker has taken the global box office by storm, grossing over $150 million in its opening weekend. The movie, praised by critics for its revolutionary visual effects and tight screenplay, has drawn crowds in record numbers to theatres worldwide.</p><p>Multiplex chains reported packed halls and added extra midnight shows to accommodate the unprecedented demand. Industry insiders estimate the movie will easily cross the billion-dollar milestone within its first month of release. Fan merchandise and online discussions have dominated social media, making it a cultural phenomenon.</p>',
                'category_slug' => 'entertainment',
                'is_breaking' => false,
                'is_featured' => false,
                'is_trending' => true,
                'is_exclusive' => false,
                'state' => 'Maharashtra',
                'district' => 'Mumbai',
                'location' => 'Andheri West',
                'lang' => 'en'
            ],
            [
                'title' => 'New Breakthrough in Cardiovascular Health and Diet',
                'subtitle' => 'Clinical study highlights the impact of specific plant-based compounds',
                'short' => 'A ten-year medical study has confirmed that diets rich in specific plant compounds can reduce cardiovascular risks by up to 35%.',
                'content' => '<p>A major longitudinal study published in the International Medical Journal has revealed a strong correlation between a diet rich in specific plant compounds and a reduced risk of cardiovascular diseases. Researchers monitored over 50,000 participants over a decade to track dietary habits and cardiac health metrics.</p><p>The findings indicate that regular consumption of local leafy greens, berries, and nuts lowers arterial inflammation. Cardilogists worldwide are welcoming the study as it offers concrete, dietary guidelines for preventative medicine, reducing dependence on long-term pharmaceutical therapies.</p>',
                'category_slug' => 'health',
                'is_breaking' => false,
                'is_featured' => false,
                'is_trending' => false,
                'is_exclusive' => false,
                'state' => 'Delhi',
                'district' => 'New Delhi',
                'location' => 'AIIMS',
                'lang' => 'en'
            ],
            [
                'title' => 'चुनाव की तारीखों का ऐलान: आदर्श आचार संहिता लागू',
                'subtitle' => 'चुनाव आयोग ने जारी की मतदान की समय सारिणी',
                'short' => 'चुनाव आयोग ने आज देश में होने वाले आम चुनाव की घोषणा कर दी है, जिसके साथ ही तत्काल प्रभाव से आचार संहिता लागू हो गई है।',
                'content' => '<p>मुख्य निर्वाचन आयुक्त ने आज प्रेस कॉन्फ्रेंस कर आम चुनाव की तारीखों का ऐलान किया। पूरे देश में मतदान 7 चरणों में कराया जाएगा और सभी निर्वाचन क्षेत्रों में सुरक्षा के कड़े इंतजाम किए जाएंगे।</p><p>आचार संहिता लागू होते ही सरकार किसी भी नई घोषणा या विकास योजनाओं का शिलान्यास नहीं कर सकेगी। मतदान में देश के 90 करोड़ से अधिक मतदाता हिस्सा लेंगे। सभी स्तरों पर ईवीएम मशीनों की जांच पूरी कर ली गई है।</p>',
                'category_slug' => 'politics',
                'is_breaking' => true,
                'is_featured' => true,
                'is_trending' => true,
                'is_exclusive' => false,
                'state' => 'Delhi',
                'district' => 'New Delhi',
                'location' => 'नई दिल्ली',
                'lang' => 'hi'
            ],
            [
                'title' => 'ચૂંટણી પંચ દ્વારા સામાન્ય ચૂંટણીની તારીખો જાહેર: આચારસંહિતા અમલી',
                'subtitle' => 'ગુજરાતમાં બહુચર્ચિત ચૂંટણી પ્રક્રિયા માટે તૈયારીઓ પૂર્ણ',
                'short' => 'ચૂંટણી પંચે આજે બપોરે યોજાયેલી પત્રકાર પરિષદમાં સામાન્ય ચૂંટણીઓની જાહેરાત કરી છે. આ સાથે જ સમગ્ર દેશમાં આદર્શ આચારસંહિતા લાગુ થઈ ગઈ છે.',
                'content' => '<p>ગુજરાત સહિત દેશભરમાં લોકસભા ચૂંટણીઓ માટે તારીખો જાહેર કરવામાં આવી છે. રાજ્યમાં કાયદો અને વ્યવસ્થા જળવાઈ રહે તે માટે લોખંડી બંદોબસ્ત ગોઠવવામાં આવશે.</p><p>ચૂંટણીની જાહેરાત સાથે જ કોઈ પણ નવી સરકારી યોજનાઓ કે લોકાર્પણ કરી શકાશે નહીં. ઈલેક્ટ્રોનિક વોટિંગ મશીન (EVM) ના યોગ્ય સંચાલન અંગે અધિકારીઓને જરૂરી તાલીમ પણ આપી દેવામાં આવી છે.</p>',
                'category_slug' => 'politics',
                'is_breaking' => true,
                'is_featured' => true,
                'is_trending' => true,
                'is_exclusive' => false,
                'state' => 'Gujarat',
                'district' => 'Gandhinagar',
                'location' => 'ગાંધીનગર',
                'lang' => 'gu'
            ]
        ];

        // Fill remaining categories with placeholder articles so that the homepage is populated
        foreach ($cats as $cat) {
            // If we already have articles for this category, skip or add one more
            $exists = collect($newsArticles)->firstWhere('category_slug', $cat->slug);
            if (!$exists) {
                $newsArticles[] = [
                    'title' => 'Top Updates in ' . $cat->name . ' Category Today',
                    'subtitle' => 'Latest news and insights from around the world',
                    'short' => 'Explore the newest trends, developments, and events taking place in the world of ' . strtolower($cat->name) . ' today.',
                    'content' => '<p>This is a detailed coverage of the ongoing events in ' . $cat->name . '. Industry experts have noted a substantial increase in public interest regarding these issues. Over the past few weeks, several key changes have shaped the landscape.</p><p>Local authorities and global representatives are working together to address the challenges ahead. We will bring you live updates as this story develops.</p>',
                    'category_slug' => $cat->slug,
                    'is_breaking' => false,
                    'is_featured' => rand(0, 1) == 1,
                    'is_trending' => rand(0, 1) == 1,
                    'is_exclusive' => false,
                    'state' => 'Gujarat',
                    'district' => 'Ahmedabad',
                    'location' => 'Ahmedabad',
                    'lang' => 'en'
                ];
            }
        }

        // Write the articles to DB
        foreach ($newsArticles as $index => $art) {
            $category = Category::where('slug', $art['category_slug'])->first();
            $subCategory = SubCategory::where('category_id', $category->id)->first();
            $author = $auths->random();
            $reporter = $reps->random();

            $imageSlug = $art['category_slug'] . '-' . $index;
            $news = News::create([
                'title' => $art['title'],
                'subtitle' => $art['subtitle'],
                'short_description' => $art['short'],
                'full_content' => $art['content'],
                'slug' => Str::slug($art['title'] . '-' . $art['lang']),
                'category_id' => $category->id,
                'sub_category_id' => $subCategory ? $subCategory->id : null,
                'author_id' => $author->id,
                'reporter_id' => $reporter->id,
                'category_ids' => [$category->id],
                'sub_category_ids' => $subCategory ? [$subCategory->id] : [],
                'author_ids' => [$author->id],
                'featured_image' => 'https://picsum.photos/seed/' . $imageSlug . '/800/500',
                'thumbnail' => 'https://picsum.photos/seed/' . $imageSlug . '/400/250',
                'gallery_images' => [
                    'https://picsum.photos/seed/' . $imageSlug . '-1/600/400',
                    'https://picsum.photos/seed/' . $imageSlug . '-2/600/400',
                    'https://picsum.photos/seed/' . $imageSlug . '-3/600/400'
                ],
                'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                'youtube_embed_code' => '<iframe width="560" height="315" src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>',
                'news_source' => 'Press Trust of India',
                'publish_date' => now()->subHours($index * 2),
                'expiry_date' => null,
                'location' => $art['location'],
                'district' => $art['district'],
                'state' => $art['state'],
                'country' => 'India',
                'language' => $art['lang'],
                'meta_title' => $art['title'] . ' | Adivasi Samachar',
                'meta_description' => $art['short'],
                'meta_keywords' => $art['category_slug'] . ', news, india, breaking',
                'canonical_url' => 'http://localhost/news/' . Str::slug($art['title']),
                'schema_markup' => [
                    '@context' => 'https://schema.org',
                    '@type' => 'NewsArticle',
                    'headline' => $art['title'],
                    'image' => ['https://picsum.photos/seed/' . $imageSlug . '/800/500'],
                    'datePublished' => now()->toIso8601String(),
                    'author' => [
                        '@type' => 'Person',
                        'name' => $author->name
                    ]
                ],
                'og_tags' => [
                    'og:title' => $art['title'],
                    'og:description' => $art['short'],
                    'og:image' => 'https://picsum.photos/seed/' . $imageSlug . '/800/500',
                    'og:type' => 'article'
                ],
                'twitter_tags' => [
                    'twitter:card' => 'summary_large_image',
                    'twitter:title' => $art['title'],
                    'twitter:description' => $art['short'],
                    'twitter:image' => 'https://picsum.photos/seed/' . $imageSlug . '/800/500'
                ],
                'status' => 'published',
                'is_featured' => $art['is_featured'],
                'is_breaking' => $art['is_breaking'],
                'is_trending' => $art['is_trending'],
                'is_exclusive' => $art['is_exclusive'],
                'view_count' => rand(100, 15000),
                'share_count' => rand(10, 500)
            ]);

            // Map random tags
            $randomTags = $allTags->random(rand(2, 4))->pluck('id')->toArray();
            $news->tags()->attach($randomTags);

            // Add some comments
            for ($c = 1; $c <= rand(2, 5); $c++) {
                Comment::create([
                    'news_id' => $news->id,
                    'name' => 'Guest User ' . $c,
                    'email' => 'guest' . $c . '@example.com',
                    'comment' => 'This is a comment showing thoughts about ' . $news->title . '. Excellent reporting!',
                    'status' => 'approved',
                    'ip_address' => '127.0.0.1'
                ]);
            }
        }

        // 8. Seed Advertisements
        $ads = [
            ['title' => 'Top Banner Ad', 'position' => 'header', 'type' => 'banner', 'image' => 'https://placehold.co/728x90/2563eb/ffffff?text=Header+Advertisement+728x90', 'url' => 'https://google.com'],
            ['title' => 'Sidebar Banner Ad 1', 'position' => 'sidebar', 'type' => 'banner', 'image' => 'https://placehold.co/300x250/db2777/ffffff?text=Sidebar+Ad+300x250', 'url' => 'https://google.com'],
            ['title' => 'Article Mid Banner', 'position' => 'article', 'type' => 'banner', 'image' => 'https://placehold.co/600x100/16a34a/ffffff?text=Article+Inside+Ad+600x100', 'url' => 'https://google.com'],
            ['title' => 'Footer Large Leaderboard', 'position' => 'footer', 'type' => 'banner', 'image' => 'https://placehold.co/970x90/4f46e5/ffffff?text=Footer+Ad+970x90', 'url' => 'https://google.com'],
            ['title' => 'Welcome Popup Ad', 'position' => 'popup', 'type' => 'banner', 'image' => 'https://placehold.co/400x400/ea580c/ffffff?text=Special+Promotion+400x400', 'url' => 'https://google.com']
        ];

        foreach ($ads as $ad) {
            Advertisement::create([
                'title' => $ad['title'],
                'position' => $ad['position'],
                'type' => $ad['type'],
                'image_path' => $ad['image'],
                'destination_url' => $ad['url'],
                'start_date' => now(),
                'end_date' => now()->addMonths(6),
                'is_active' => true
            ]);
        }

        // 9. Seed Menus
        $menuItems = [
            [
                'label' => 'Home',
                'url' => '/'
            ],
            [
                'label' => 'Politics',
                'url' => '/category/politics'
            ],
            [
                'label' => 'Business',
                'url' => '/category/business'
            ],
            [
                'label' => 'Technology',
                'url' => '/category/technology'
            ],
            [
                'label' => 'Sports',
                'url' => '/category/sports'
            ],
            [
                'label' => 'Entertainment',
                'url' => '/category/entertainment'
            ],
            [
                'label' => 'Lifestyle',
                'url' => '/category/lifestyle'
            ],
            [
                'label' => 'World',
                'url' => '/category/world'
            ]
        ];

        Menu::create(['name' => 'Header Menu', 'items' => $menuItems]);
        Menu::create(['name' => 'Footer Menu', 'items' => array_slice($menuItems, 0, 5)]);

        // 10. Seed Static Pages
        $staticPages = [
            ['title' => 'About Us', 'slug' => 'about-us', 'content' => '<h1>About Adivasi Samachar</h1><p>Adivasi Samachar is a leading enterprise-grade digital news portal committed to delivering verified, high-quality, and objective news from all over India and the world. Established in 2026, we aim to deliver real-time news with deep analyses and rich multi-media stories.</p>'],
            ['title' => 'Contact Us', 'slug' => 'contact-us', 'content' => '<h1>Contact Us</h1><p>For editorial queries, contact us at editor@news.com.</p><p>For advertisement inquiries, email ads@news.com.</p><p>Phone: +91 75660 43133</p>'],
            ['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'content' => '<h1>Privacy Policy</h1><p>Your privacy is important to us. Adivasi Samachar respects all user privacy regulations and ensures safe handling of personal data under applicable cybersecurity laws.</p>'],
            ['title' => 'Terms & Conditions', 'slug' => 'terms-conditions', 'content' => '<h1>Terms & Conditions</h1><p>By accessing Adivasi Samachar, you agree to comply with our conditions of service, copyright notices, and code of conduct.</p>'],
            ['title' => 'Disclaimer', 'slug' => 'disclaimer', 'content' => '<h1>Disclaimer</h1><p>All news articles and columns represent the investigative reporting and opinions of respective authors and journalists.</p>'],
            ['title' => 'Advertise With Us', 'slug' => 'advertise-with-us', 'content' => '<h1>Advertise With Us</h1><p>Get in touch with our marketing team to display your brands to millions of daily readers across multiple regions.</p>']
        ];

        foreach ($staticPages as $sp) {
            Page::create([
                'title' => $sp['title'],
                'slug' => $sp['slug'],
                'content' => $sp['content'],
                'is_active' => true
            ]);
        }

        // 11. Seed SEO Settings
        SeoSetting::create([
            'page_type' => 'homepage',
            'meta_title' => 'Adivasi Samachar - India\'s Leading Digital News Portal',
            'meta_description' => 'Breaking News, Latest News, Business, Technology, Sports, Entertainment and State updates in English, Hindi, and Gujarati.',
            'meta_keywords' => 'news, breaking news, india news, sports, technology, business, gujarat, hindi, gujarati'
        ]);

        // 12. Seed Analytics for Dashboard Charts
        $today = now();
        for ($i = 30; $i >= 0; $i--) {
            $date = (clone $today)->subDays($i);
            // generate multiple hits per day
            $hits = rand(100, 500);
            for ($h = 0; $h < 5; $h++) { // aggregate chunks to save DB queries
                Analytic::create([
                    'news_id' => rand(1, count($newsArticles)),
                    'page_url' => '/news/article-' . rand(1, 10),
                    'visitor_ip' => '192.168.1.' . rand(1, 254),
                    'referrer' => rand(0, 1) ? 'https://google.com' : 'https://facebook.com',
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/121.0.0.0',
                    'viewed_at' => $date->copy()->setHour(rand(0, 23))->setMinute(rand(0, 59))
                ]);
            }
        }

        // 13. Seed Cricket Matches
        CricketMatch::create([
            'match_title' => 'India vs Australia - 3rd Test, Day 4',
            'team_a' => 'IND',
            'team_b' => 'AUS',
            'team_a_score' => '325 & 240/4',
            'team_b_score' => '280',
            'status_message' => 'IND leads by 285 runs (Live)',
            'is_live' => true
        ]);

        CricketMatch::create([
            'match_title' => 'Pakistan vs England - 2nd T20I',
            'team_a' => 'PAK',
            'team_b' => 'ENG',
            'team_a_score' => '182/6 (20 ov)',
            'team_b_score' => '186/3 (18.4 ov)',
            'status_message' => 'England won by 7 wickets',
            'is_live' => false
        ]);

        CricketMatch::create([
            'match_title' => 'IPL 2026: Mumbai vs Chennai',
            'team_a' => 'MI',
            'team_b' => 'CSK',
            'team_a_score' => '201/5 (20 ov)',
            'team_b_score' => '102/2 (11.2 ov)',
            'status_message' => 'CSK needs 100 runs in 52 balls (Live)',
            'is_live' => true
        ]);

        // 14. Seed Election Results
        $elections = [
            ['election_name' => 'Lok Sabha Elections 2026', 'party_name' => 'BJP', 'alliance_name' => 'NDA', 'seats_won' => 240, 'seats_leading' => 45, 'total_seats' => 543, 'party_color' => '#FF9933'],
            ['election_name' => 'Lok Sabha Elections 2026', 'party_name' => 'INC', 'alliance_name' => 'INDIA', 'seats_won' => 120, 'seats_leading' => 32, 'total_seats' => 543, 'party_color' => '#1976D2'],
            ['election_name' => 'Lok Sabha Elections 2026', 'party_name' => 'AAP', 'alliance_name' => 'INDIA', 'seats_won' => 15, 'seats_leading' => 5, 'total_seats' => 543, 'party_color' => '#00B0FF'],
            ['election_name' => 'Lok Sabha Elections 2026', 'party_name' => 'Others', 'alliance_name' => 'Independents/Regional', 'seats_won' => 60, 'seats_leading' => 26, 'total_seats' => 543, 'party_color' => '#78909C'],
        ];

        foreach ($elections as $el) {
            ElectionResult::create($el);
        }
    }
}
