<?php

namespace App\Console\Commands;

use App\Models\Brand;
use Cloudinary\Cloudinary;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Throwable;

class MigrateBrandLogosToCloudinary extends Command
{
    protected $signature = 'brands:migrate-logos-to-cloudinary';

    protected $description = 'Migrate existing brand logos to Cloudinary';

    public function handle(): int
    {
        $cloudinary = new Cloudinary(config('cloudinary.cloud_url'));

        $disk = Storage::disk('public');

        $brands = Brand::whereNotNull('logo')
            ->where('logo', '!=', '')
            ->get();

        if ($brands->isEmpty()) {
            $this->info('No brand logos found.');
            return self::SUCCESS;
        }

        $this->info('Starting Brand Logo Migration...');
        $this->newLine();

        $success = 0;
        $failed = 0;
        $skipped = 0;

        foreach ($brands as $brand) {
            $this->line("Processing: {$brand->brand_name}");

            $localLogo = $brand->logo;
            $uploadedPublicId = null;

            try {
                if (!empty($brand->logo_public_id)) {
                    $this->warn('Already migrated. Skipping.');
                    $skipped++;
                    continue;
                }

                if (filter_var($localLogo, FILTER_VALIDATE_URL)) {
                    $this->warn('Logo is already a URL. Skipping.');
                    $skipped++;
                    continue;
                }

                if (!$disk->exists($localLogo)) {
                    throw new \RuntimeException(
                        "Local logo not found: {$localLogo}"
                    );
                }

                $upload = $cloudinary->uploadApi()->upload(
                    $disk->path($localLogo),
                    [
                        'folder' => 'zap-paint-pro/brands',
                        'resource_type' => 'image',
                        'use_filename' => true,
                        'unique_filename' => true,
                    ]
                );

                $secureUrl = $upload['secure_url'] ?? null;
                $uploadedPublicId = $upload['public_id'] ?? null;

                if (!$secureUrl || !$uploadedPublicId) {
                    throw new \RuntimeException(
                        'Cloudinary upload response is incomplete.'
                    );
                }

                $brand->logo = $secureUrl;
                $brand->logo_public_id = $uploadedPublicId;
                $brand->saveOrFail();

                // Delete local file only after successful database update.
                $disk->delete($localLogo);

                $this->info('Successfully migrated.');
                $success++;

            } catch (Throwable $e) {
                // Remove uploaded Cloudinary asset if database update failed.
                if ($uploadedPublicId) {
                    try {
                        $cloudinary->uploadApi()->destroy($uploadedPublicId);
                    } catch (Throwable $cleanupError) {
                        $this->error(
                            'Cloudinary cleanup failed: ' .
                            $cleanupError->getMessage()
                        );
                    }
                }

                $this->error(
                    "Failed for {$brand->brand_name}: " . $e->getMessage()
                );

                $failed++;
            }

            $this->newLine();
        }

        $this->info('Brand Logo Migration Completed.');

        $this->table(
            ['Status', 'Count'],
            [
                ['Successful', $success],
                ['Failed', $failed],
                ['Skipped', $skipped],
            ]
        );

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
