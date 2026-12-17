<?php

namespace Tests\Feature;

use App\Helpers\PortalLang;
use Illuminate\Foundation\Testing\RefreshDatabase;
use ReflectionClass;
use Tests\TestCase;

class PortalLocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_locale_is_hindi(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $this->assertSame('hi', app()->getLocale());
        $this->assertSame('hi', PortalLang::current());
        $response->assertViewHas('currentLang', 'hi');
        $response->assertSee('lang="hi"', false);
        $response->assertSee('आदिवासी समाचार');
    }

    public function test_locale_switching_between_en_and_hi(): void
    {
        $enResponse = $this->get('/?lang=en');
        $enResponse->assertStatus(200);
        $this->assertSame('en', app()->getLocale());
        $enResponse->assertSessionHas('portal_lang', 'en');
        $enResponse->assertSessionHas('app_locale', 'en');
        $enResponse->assertViewHas('currentLang', 'en');
        $enResponse->assertSee('lang="en"', false);
        $enResponse->assertSee('ADIVASI SAMACHAR');

        $hiResponse = $this->withSession(['portal_lang' => 'en', 'app_locale' => 'en'])->get('/?lang=hi');
        $hiResponse->assertStatus(200);
        $this->assertSame('hi', app()->getLocale());
        $hiResponse->assertSessionHas('portal_lang', 'hi');
        $hiResponse->assertSessionHas('app_locale', 'hi');
        $hiResponse->assertViewHas('currentLang', 'hi');
        $hiResponse->assertSee('lang="hi"', false);
        $hiResponse->assertSee('आदिवासी समाचार');
    }

    public function test_portal_lang_has_full_en_and_hi_key_parity(): void
    {
        $reflection = new ReflectionClass(PortalLang::class);
        $property = $reflection->getProperty('dictionary');
        $property->setAccessible(true);
        $dictionary = $property->getValue();

        $this->assertArrayHasKey('en', $dictionary);
        $this->assertArrayHasKey('hi', $dictionary);

        $en = $dictionary['en'];
        $hi = $dictionary['hi'];

        $missingInHi = array_keys(array_diff_key($en, $hi));
        $missingInEn = array_keys(array_diff_key($hi, $en));

        $this->assertSame([], $missingInHi, 'Keys present in en but missing in hi: ' . implode(', ', $missingInHi));
        $this->assertSame([], $missingInEn, 'Keys present in hi but missing in en: ' . implode(', ', $missingInEn));

        foreach ($en as $key => $value) {
            $this->assertIsString($value, "en[$key] must be a string");
            $this->assertNotSame('', trim($value), "en[$key] must not be empty");
        }
        foreach ($hi as $key => $value) {
            $this->assertIsString($value, "hi[$key] must be a string");
            $this->assertNotSame('', trim($value), "hi[$key] must not be empty");
        }
    }

    public function test_adivasi_samachar_branding_and_no_dalit_copy_leaks(): void
    {
        $this->assertSame('ADIVASI SAMACHAR', PortalLang::t('brand_name', 'en'));
        $this->assertSame('आदिवासी समाचार', PortalLang::t('brand_name', 'hi'));

        $enResponse = $this->get('/?lang=en');
        $enResponse->assertStatus(200);
        $enResponse->assertDontSee('Dalit Samachar', false);
        $enResponse->assertDontSee('DALIT SAMACHAR', false);
        $enResponse->assertDontSee('दलित समाचार', false);

        $hiResponse = $this->get('/?lang=hi');
        $hiResponse->assertStatus(200);
        $hiResponse->assertDontSee('Dalit Samachar', false);
        $hiResponse->assertDontSee('दलित समाचार', false);
    }
}
