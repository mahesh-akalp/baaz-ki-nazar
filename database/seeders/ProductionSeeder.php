<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Page;
use App\Models\Role;
use App\Models\SeoSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Required data only (no demo content). Safe to run more than once:
 * a second run adds what is missing and never changes existing records.
 * Usage: php artisan db:seed --class=ProductionSeeder --force
 */
class ProductionSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CoreAccessSeeder::class);
        $this->call(CategorySeeder::class);
        $this->seedAdmin();
        $this->seedPages();
        $this->seedSeo();
    }

    private function seedAdmin(): void
    {
        // Once a super admin exists, accounts are managed in the admin panel
        if (User::whereHas('roles', fn ($query) => $query->where('slug', 'super_admin'))->exists()) {
            return;
        }

        // Read through config: env() returns null once the config is cached
        $email = config('portal.admin.email');
        $password = config('portal.admin.password');

        if (! $email || ! $password) {
            throw new \RuntimeException('Set ADMIN_EMAIL and ADMIN_PASSWORD in .env, run "php artisan config:clear", then run this seeder again.');
        }

        // firstOrCreate: a re-run never resets the password of an existing admin
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => config('portal.admin.name'),
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );

        $role = Role::where('slug', 'super_admin')->first();
        $user->roles()->syncWithoutDetaching([$role->id]);

        Author::firstOrCreate(
            ['user_id' => $user->id],
            [
                'name' => $user->name,
                'designation' => 'Editor',
                'profile_photo' => '',
                'biography' => '',
                'social_links' => [],
                'email' => $user->email,
                'mobile' => '',
            ]
        );
    }

    private function seedPages(): void
    {
        $pages = [
            ['About Us', 'about-us', '<h1>About Baaz ki Nazar</h1><p>Baaz ki Nazar is a digital news platform committed to verified, fearless and ground-level reporting from Madhya Pradesh, Chhattisgarh, Uttar Pradesh and across India.</p>'],
            ['Contact Us', 'contact-us', '<h1>Contact Us</h1><p>For editorial queries and advertising, write to us at the email address listed in the site footer.</p>'],
            ['Privacy Policy', 'privacy-policy', '<h1>Privacy Policy</h1><p>Your privacy is important to us. Baaz ki Nazar handles personal data safely and as required by applicable law.</p>'],
            ['Terms & Conditions', 'terms-conditions', '<h1>Terms & Conditions</h1><p>By using Baaz ki Nazar, you agree to our conditions of service, copyright notices and code of conduct.</p>'],
            ['Disclaimer', 'disclaimer', '<h1>Disclaimer</h1><p>Articles and columns represent the reporting and opinions of their respective authors.</p>'],
            ['Advertise With Us', 'advertise-with-us', '<h1>Advertise With Us</h1><p>Get in touch with our team to promote your brand to our readers.</p>'],
        ];

        foreach ($pages as [$title, $slug, $content]) {
            // Edits made later in the admin panel are never overwritten, including a changed slug
            if (Page::where('slug', $slug)->orWhere('title', $title)->doesntExist()) {
                Page::create(['slug' => $slug, 'title' => $title, 'content' => $content, 'is_active' => true]);
            }
        }
    }

    private function seedSeo(): void
    {
        SeoSetting::firstOrCreate(
            ['page_type' => 'homepage'],
            [
                'meta_title' => 'Baaz ki Nazar - Fearless Digital News',
                'meta_description' => 'Breaking news, ground reports and updates from Madhya Pradesh, Chhattisgarh, Uttar Pradesh, India and the world.',
                'meta_keywords' => 'news, breaking news, madhya pradesh, chhattisgarh, uttar pradesh, india, hindi news',
            ]
        );
    }
}