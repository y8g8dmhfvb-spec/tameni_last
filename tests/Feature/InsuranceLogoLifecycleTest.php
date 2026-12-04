<?php

namespace Tests\Feature;

use App\Filament\Resources\InsuranceResource\Pages\CreateInsurance;
use App\Models\Insurance;
use App\Services\InsuranceLogoResolver;
use App\Services\InsuranceLogoService;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class InsuranceLogoLifecycleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake(InsuranceLogoService::DISK);
    }

    public function test_service_stores_supported_raster_images_using_verified_extensions(): void
    {
        $service = app(InsuranceLogoService::class);

        foreach (['png', 'jpg', 'webp'] as $extension) {
            $path = $service->store(UploadedFile::fake()->image('logo.' . $extension, 40, 40));

            $this->assertStringStartsWith(InsuranceLogoService::DIRECTORY . '/', $path);
            $this->assertSame($extension, pathinfo($path, PATHINFO_EXTENSION));
            $this->assertNotSame('logo.' . $extension, basename($path));
            Storage::disk(InsuranceLogoService::DISK)->assertExists($path);
        }

        $spoofedExtensionPath = $service->store(UploadedFile::fake()->image('logo.php', 40, 40));

        $this->assertSame('jpg', pathinfo($spoofedExtensionPath, PATHINFO_EXTENSION));
    }

    public function test_service_rejects_svg_executable_and_oversized_files(): void
    {
        $service = app(InsuranceLogoService::class);

        $this->assertUploadRejected(
            fn () => $service->store(UploadedFile::fake()->createWithContent('logo.svg', '<svg></svg>')),
            'SVG uploads must be rejected.',
        );
        $this->assertUploadRejected(
            fn () => $service->store(UploadedFile::fake()->createWithContent('script.php', '<?php echo "no";')),
            'Executable uploads must be rejected.',
        );
        $this->assertUploadRejected(
            fn () => $service->store(UploadedFile::fake()->createWithContent(
                'large.png',
                str_repeat('x', (2 * 1024 * 1024) + 1),
            )),
            'Uploads over 2 MB must be rejected.',
        );
    }

    public function test_seeder_references_existing_stable_logo_assets(): void
    {
        $seeder = file_get_contents(database_path('seeders/InsuranceSeeder.php'));
        preg_match_all("/'image'\\s*=>\\s*'([^']+)'/", $seeder, $matches);
        $paths = array_unique($matches[1]);

        $this->assertCount(22, $paths);
        $this->assertStringNotContainsString('build/assets/svg/', $seeder);

        foreach ($paths as $path) {
            $this->assertFileExists(public_path($path));
        }
    }

    public function test_resolver_supports_old_storage_paths_and_known_static_assets(): void
    {
        $resolver = app(InsuranceLogoResolver::class);
        Storage::disk(InsuranceLogoService::DISK)->put('images/insurances/legacy.png', 'image');
        Storage::disk(InsuranceLogoService::DISK)->put('insurance-logos/legacy.jpg', 'image');

        $expectedStorageUrl = Storage::disk(InsuranceLogoService::DISK)->url('images/insurances/legacy.png');
        $this->assertSame($expectedStorageUrl, $resolver->url('images/insurances/legacy.png'));
        $this->assertSame($expectedStorageUrl, $resolver->url('storage/images/insurances/legacy.png'));
        $this->assertSame(
            Storage::disk(InsuranceLogoService::DISK)->url('insurance-logos/legacy.jpg'),
            $resolver->url('insurance-logos/legacy.jpg'),
        );

        $this->assertSame(
            asset('style_files/frontend/img/partner/ACIG.svg'),
            $resolver->url('style_files/frontend/img/partner/ACIG.svg'),
        );
    }

    public function test_resolver_rejects_external_and_traversal_paths_with_fallback(): void
    {
        $resolver = app(InsuranceLogoResolver::class);
        $fallback = $resolver->fallbackUrl();

        foreach ([
            'https://example.invalid/logo.png',
            'images/insurances/../../private/customer.png',
            'images/insurances/%2e%2e/private.png',
            'unknown/logo.png',
        ] as $path) {
            $this->assertSame($fallback, $resolver->url($path));
        }
    }

    public function test_resolver_serves_only_existing_files_from_the_legacy_build_root(): void
    {
        $originalPublicPath = public_path();
        $temporaryPublicPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'insurance-logo-' . Str::uuid();
        $svgDirectory = $temporaryPublicPath . DIRECTORY_SEPARATOR . 'build/assets/svg';
        $svgPath = $svgDirectory . DIRECTORY_SEPARATOR . 'legacy.svg';
        mkdir($svgDirectory, 0755, true);
        file_put_contents($svgPath, '<svg xmlns="http://www.w3.org/2000/svg"></svg>');

        try {
            $this->app->usePublicPath($temporaryPublicPath);
            $this->assertSame(
                asset('build/assets/svg/legacy.svg'),
                app(InsuranceLogoResolver::class)->url('build/assets/svg/legacy.svg'),
            );
            $this->assertSame(
                asset('style_files/shared/images_default/default.jpg'),
                app(InsuranceLogoResolver::class)->url('build/assets/svg/missing.svg'),
            );
        } finally {
            $this->app->usePublicPath($originalPublicPath);
            unlink($svgPath);
            rmdir($svgDirectory);
            rmdir(dirname($svgDirectory));
            rmdir(dirname(dirname($svgDirectory)));
            rmdir($temporaryPublicPath);
        }
    }

    public function test_failed_update_keeps_old_logo_and_discards_new_logo(): void
    {
        $service = app(InsuranceLogoService::class);
        $oldPath = $service->store(UploadedFile::fake()->image('old.png'));
        $insurance = Insurance::create([
            'insurance_type' => 1,
            'image' => $oldPath,
            'price' => 100,
            'status' => 1,
        ]);
        $newPath = $service->store(UploadedFile::fake()->image('new.png'));

        try {
            DB::transaction(function () use ($insurance, $newPath): void {
                $insurance->update(['image' => $newPath]);

                throw new RuntimeException('Simulated database failure.');
            });
        } catch (RuntimeException) {
            $service->deleteIfUnused($newPath);
        }

        $this->assertSame($oldPath, $insurance->fresh()->image);
        Storage::disk(InsuranceLogoService::DISK)->assertExists($oldPath);
        Storage::disk(InsuranceLogoService::DISK)->assertMissing($newPath);
    }

    public function test_successful_replacement_removes_only_unreferenced_logo(): void
    {
        $service = app(InsuranceLogoService::class);
        $oldPath = $service->store(UploadedFile::fake()->image('old.png'));
        $first = Insurance::create([
            'insurance_type' => 1,
            'image' => $oldPath,
            'price' => 100,
            'status' => 1,
        ]);
        $second = Insurance::create([
            'insurance_type' => 2,
            'image' => $oldPath,
            'price' => 200,
            'status' => 1,
        ]);
        $newPath = $service->store(UploadedFile::fake()->image('new.webp'));

        $first->update(['image' => $newPath]);
        $service->deleteIfUnused($oldPath);
        Storage::disk(InsuranceLogoService::DISK)->assertExists($oldPath);

        $second->delete();
        $service->deleteIfUnused($oldPath);
        Storage::disk(InsuranceLogoService::DISK)->assertExists($oldPath);

        $second->restore();
        $second->update(['image' => $newPath]);
        $service->deleteIfUnused($oldPath);
        Storage::disk(InsuranceLogoService::DISK)->assertMissing($oldPath);
        Storage::disk(InsuranceLogoService::DISK)->assertExists($newPath);
    }

    public function test_backend_admin_upload_uses_the_shared_storage_service(): void
    {
        $this->withoutMiddleware();

        $this->post(route('super_admin.insurances-store'), [
            'insurance_type' => 1,
            'price' => 100,
            'status' => 1,
            'image' => UploadedFile::fake()->image('company.png', 40, 40),
        ])->assertRedirect(route('super_admin.insurances-index'));

        $insurance = Insurance::query()->sole();

        $this->assertStringStartsWith(InsuranceLogoService::DIRECTORY . '/', $insurance->image);
        Storage::disk(InsuranceLogoService::DISK)->assertExists($insurance->image);
    }

    public function test_backend_admin_replacement_deletes_the_old_logo_after_success(): void
    {
        $this->withoutMiddleware();
        $service = app(InsuranceLogoService::class);
        $oldPath = $service->store(UploadedFile::fake()->image('old.png'));
        $insurance = Insurance::create([
            'insurance_type' => 1,
            'image' => $oldPath,
            'price' => 100,
            'status' => 1,
        ]);

        $this->post(route('super_admin.insurances-update', $insurance->id), [
            'insurance_type' => 1,
            'price' => 125,
            'status' => 1,
            'image' => UploadedFile::fake()->image('new.webp'),
        ])->assertRedirect(route('super_admin.insurances-index'));

        $updatedInsurance = $insurance->fresh();
        $this->assertNotSame($oldPath, $updatedInsurance->image);
        Storage::disk(InsuranceLogoService::DISK)->assertMissing($oldPath);
        Storage::disk(InsuranceLogoService::DISK)->assertExists($updatedInsurance->image);
    }

    public function test_filament_create_upload_uses_the_shared_storage_service(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(CreateInsurance::class)
            ->fillForm([
                'insurance_type' => 1,
                'price' => 100,
                'status' => 1,
                'image' => UploadedFile::fake()->image('company.png', 40, 40),
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $insurance = Insurance::query()->sole();

        $this->assertStringStartsWith(InsuranceLogoService::DIRECTORY . '/', $insurance->image);
        Storage::disk(InsuranceLogoService::DISK)->assertExists($insurance->image);
    }

    private function assertUploadRejected(callable $upload, string $message): void
    {
        $rejected = false;

        try {
            $upload();
        } catch (ValidationException) {
            $rejected = true;
        }

        $this->assertTrue($rejected, $message);
    }
}
