<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Filesystem\Filesystem;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        URL::forceScheme('https');
        
        // Create storage symlink if it doesn't exist (for Railway deployments)
        $this->createStorageLink();
    }

    /**
     * Create the symbolic link for storage directory
     */
    private function createStorageLink(): void
    {
        $publicPath = public_path('storage');
        $storagePath = storage_path('app/public');

        if (!is_link($publicPath) && file_exists($storagePath)) {
            try {
                symlink($storagePath, $publicPath);
            } catch (\Exception $e) {
                // Symlink already exists or permission denied, ignore
            }
        }
    }
}

