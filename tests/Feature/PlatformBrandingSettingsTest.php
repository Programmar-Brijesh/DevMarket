<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\SuperAdmin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PlatformBrandingSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected SuperAdmin $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->superAdmin = SuperAdmin::create([
            'name' => 'Master SuperAdmin',
            'username' => 'masteradmin',
            'email' => 'master@projecthub.com',
            'password' => bcrypt('password123'),
        ]);
    }

    public function test_superadmin_can_view_platform_settings_page_with_branding_fields(): void
    {
        $response = $this->actingAs($this->superAdmin, 'superadmin')
            ->get(route('superadmin.settings.platform'));

        $response->assertStatus(200);
        $response->assertSee('Platform System Settings');
        $response->assertSee('Site Branding & Identity', false);
        $response->assertSee('Main Site Logo');
        $response->assertSee('Browser / Meta Title');
        $response->assertSee('Browser Favicon');
        $response->assertSee('Login & Auth Pages Logo', false);
    }

    public function test_superadmin_can_update_site_name_and_site_title(): void
    {
        $response = $this->actingAs($this->superAdmin, 'superadmin')
            ->put(route('superadmin.settings.platform.update'), [
                'site_name' => 'NextGen DevMarket',
                'site_title' => 'NextGen DevMarket | The Ultimate Code Marketplace',
                'site_email' => 'support@nextgendev.com',
                'currency_symbol' => '₹',
                'currency_code' => 'INR',
                'commission_rate' => '12.5',
                'maintenance_mode' => '0',
            ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('superadmin.settings.platform'));
        $response->assertSessionHas('success');

        $this->assertEquals('NextGen DevMarket', Setting::siteName());
        $this->assertEquals('NextGen DevMarket | The Ultimate Code Marketplace', Setting::siteTitle());
        $this->assertEquals('₹', Setting::get('currency_symbol'));
        $this->assertEquals('INR', Setting::get('currency_code'));
        $this->assertEquals('12.5', Setting::get('commission_rate'));
    }

    public function test_superadmin_can_upload_custom_brand_assets(): void
    {
        $siteLogo = UploadedFile::fake()->image('custom_logo.png', 400, 100);
        $darkLogo = UploadedFile::fake()->image('custom_dark_logo.png', 400, 100);
        $favicon = UploadedFile::fake()->create('custom_favicon.ico', 50, 'image/x-icon');
        $loginLogo = UploadedFile::fake()->image('custom_login_logo.png', 400, 100);

        $response = $this->actingAs($this->superAdmin, 'superadmin')
            ->put(route('superadmin.settings.platform.update'), [
                'site_name' => 'Custom Hub',
                'site_title' => 'Custom Hub Store',
                'site_email' => 'admin@customhub.com',
                'currency_symbol' => '$',
                'currency_code' => 'USD',
                'commission_rate' => '10',
                'site_logo' => $siteLogo,
                'site_dark_logo' => $darkLogo,
                'site_favicon' => $favicon,
                'login_logo' => $loginLogo,
            ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');

        $uploadedLogoPath = Setting::get('site_logo');
        $uploadedDarkLogoPath = Setting::get('site_dark_logo');
        $uploadedFaviconPath = Setting::get('site_favicon');
        $uploadedLoginLogoPath = Setting::get('login_logo');

        $this->assertNotNull($uploadedLogoPath);
        $this->assertNotNull($uploadedDarkLogoPath);
        $this->assertNotNull($uploadedFaviconPath);
        $this->assertNotNull($uploadedLoginLogoPath);

        Storage::disk('public')->assertExists($uploadedLogoPath);
        Storage::disk('public')->assertExists($uploadedDarkLogoPath);
        Storage::disk('public')->assertExists($uploadedFaviconPath);
        Storage::disk('public')->assertExists($uploadedLoginLogoPath);

        $this->assertStringContainsString('storage/' . $uploadedLogoPath, Setting::logoUrl('main'));
        $this->assertStringContainsString('storage/' . $uploadedDarkLogoPath, Setting::logoUrl('dark'));
        $this->assertStringContainsString('storage/' . $uploadedFaviconPath, Setting::faviconUrl());
        $this->assertStringContainsString('storage/' . $uploadedLoginLogoPath, Setting::logoUrl('login'));
    }

    public function test_replacing_logo_deletes_old_uploaded_file(): void
    {
        // 1. Initial upload
        $firstLogo = UploadedFile::fake()->image('logo_v1.png');
        $this->actingAs($this->superAdmin, 'superadmin')
            ->put(route('superadmin.settings.platform.update'), [
                'site_name' => 'My Brand',
                'site_email' => 'admin@brand.com',
                'currency_symbol' => '$',
                'currency_code' => 'USD',
                'commission_rate' => '10',
                'site_logo' => $firstLogo,
            ]);

        $firstPath = Setting::get('site_logo');
        Storage::disk('public')->assertExists($firstPath);

        // 2. Replace with new logo
        $secondLogo = UploadedFile::fake()->image('logo_v2.png');
        $this->actingAs($this->superAdmin, 'superadmin')
            ->put(route('superadmin.settings.platform.update'), [
                'site_name' => 'My Brand',
                'site_email' => 'admin@brand.com',
                'currency_symbol' => '$',
                'currency_code' => 'USD',
                'commission_rate' => '10',
                'site_logo' => $secondLogo,
            ]);

        $secondPath = Setting::get('site_logo');
        $this->assertNotEquals($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);
    }

    public function test_superadmin_can_reset_custom_logo_to_default_fallback(): void
    {
        // 1. Upload custom logo
        $logo = UploadedFile::fake()->image('temp_logo.png');
        $this->actingAs($this->superAdmin, 'superadmin')
            ->put(route('superadmin.settings.platform.update'), [
                'site_name' => 'Brand',
                'site_email' => 'admin@brand.com',
                'currency_symbol' => '$',
                'currency_code' => 'USD',
                'commission_rate' => '10',
                'site_logo' => $logo,
            ]);

        $customPath = Setting::get('site_logo');
        Storage::disk('public')->assertExists($customPath);

        // 2. Remove custom logo
        $this->actingAs($this->superAdmin, 'superadmin')
            ->put(route('superadmin.settings.platform.update'), [
                'site_name' => 'Brand',
                'site_email' => 'admin@brand.com',
                'currency_symbol' => '$',
                'currency_code' => 'USD',
                'commission_rate' => '10',
                'remove_site_logo' => '1',
            ]);

        $this->assertNull(Setting::get('site_logo'));
        Storage::disk('public')->assertMissing($customPath);

        // Fallback returns default DevMarketPlaceLogo.png
        $this->assertStringContainsString('DevMarketPlaceLogo.png', Setting::logoUrl('main'));
    }

    public function test_validation_rejects_invalid_file_types(): void
    {
        $badFile = UploadedFile::fake()->create('malicious.php', 100, 'text/x-php');

        $response = $this->actingAs($this->superAdmin, 'superadmin')
            ->put(route('superadmin.settings.platform.update'), [
                'site_name' => 'Brand',
                'site_email' => 'admin@brand.com',
                'currency_symbol' => '$',
                'currency_code' => 'USD',
                'commission_rate' => '10',
                'site_logo' => $badFile,
            ]);

        $response->assertSessionHasErrors(['site_logo']);
    }

    public function test_branding_fallbacks_work_when_database_is_empty(): void
    {
        Setting::truncate();

        $this->assertEquals('DevMarket', Setting::siteName());
        $this->assertStringContainsString('DevMarket', Setting::siteTitle());
        $this->assertStringContainsString('DevMarketPlaceLogo.png', Setting::logoUrl('main'));
        $this->assertStringContainsString('DevMarketPlaceLogo.png', Setting::logoUrl('dark'));
        $this->assertStringContainsString('DevMarketPlaceLogo.png', Setting::logoUrl('login'));
        $this->assertStringContainsString('favicon.ico', Setting::faviconUrl());
    }

    public function test_non_superadmin_users_cannot_update_platform_settings(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'web')
            ->put(route('superadmin.settings.platform.update'), [
                'site_name' => 'Hacked Name',
                'site_email' => 'hacker@test.com',
                'currency_symbol' => '$',
                'currency_code' => 'USD',
                'commission_rate' => '0',
            ]);

        $response->assertStatus(302);
        $this->assertNotEquals('Hacked Name', Setting::siteName());
    }
}
