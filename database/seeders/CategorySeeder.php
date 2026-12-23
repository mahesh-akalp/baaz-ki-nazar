<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Adds missing categories only. Existing ones are never changed, so admin panel edits stay.
 * A built-in category that staff deleted is added again; switch it off instead to hide it.
 */
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'National News', 'slug' => 'national-news', 'icon' => 'Flag', 'subs' => []],
            ['name' => 'Madhya Pradesh', 'slug' => 'madhya-pradesh', 'icon' => 'MapPin', 'subs' => [
                'Bhopal', 'Indore', 'Jabalpur', 'Gwalior', 'Ujjain',
                'Sagar', 'Rewa', 'Shahdol', 'Narmadapuram', 'Chambal',
            ]],
            ['name' => 'Chhattisgarh', 'slug' => 'chhattisgarh', 'icon' => 'MapPin', 'subs' => [
                'Raipur', 'Bilaspur', 'Durg', 'Bastar', 'Surguja',
            ]],
            ['name' => 'Uttar Pradesh', 'slug' => 'uttar-pradesh', 'icon' => 'MapPin', 'subs' => []],
            ['name' => 'Politics', 'slug' => 'politics', 'icon' => 'Landmark', 'subs' => []],
            ['name' => 'Entertainment', 'slug' => 'entertainment', 'icon' => 'Tv', 'subs' => []],
            ['name' => 'Sports', 'slug' => 'sports', 'icon' => 'Trophy', 'subs' => []],
            ['name' => 'Jobs & Education', 'slug' => 'jobs-education', 'icon' => 'GraduationCap', 'subs' => []],
            ['name' => 'Health', 'slug' => 'health', 'icon' => 'HeartPulse', 'subs' => []],
            ['name' => 'Lifestyle', 'slug' => 'lifestyle', 'icon' => 'Smile', 'subs' => []],
            ['name' => 'Religion', 'slug' => 'religion', 'icon' => 'BookOpen', 'subs' => []],
            ['name' => 'Technology', 'slug' => 'technology', 'icon' => 'Cpu', 'subs' => []],
            ['name' => 'World', 'slug' => 'world', 'icon' => 'Globe', 'subs' => []],
        ];

        foreach ($categories as $i => $cat) {
            // Matched by slug, then by name, so a slug edited in the admin panel does not create a duplicate
            $category = Category::where('slug', $cat['slug'])->first()
                ?? Category::where('name', $cat['name'])->first()
                ?? Category::create([
                    'slug' => $cat['slug'],
                    'name' => $cat['name'],
                    'icon' => $cat['icon'],
                    'banner' => '',
                    'meta_title' => $cat['name'] . ' News - Baaz ki Nazar',
                    'meta_description' => 'Latest ' . $cat['name'] . ' news, updates and ground reports.',
                    'seo_keywords' => $cat['name'] . ', news, latest updates',
                    'order_index' => $i + 1,
                    'is_active' => true,
                ]);

            foreach ($cat['subs'] as $subName) {
                $slug = Str::slug($cat['slug'] . '-' . $subName);

                if (SubCategory::where('slug', $slug)->exists()
                    || $category->subCategories()->where('name', $subName)->exists()) {
                    continue;
                }

                SubCategory::create([
                    'slug' => $slug,
                    'category_id' => $category->id,
                    'name' => $subName,
                    'meta_title' => $subName . ' News - ' . $cat['name'],
                    'meta_description' => 'Latest news from ' . $subName . ' division, ' . $cat['name'] . '.',
                    'seo_keywords' => $subName . ', ' . $cat['name'],
                    'is_active' => true,
                ]);
            }
        }
    }
}