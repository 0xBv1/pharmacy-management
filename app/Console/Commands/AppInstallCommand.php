<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class AppInstallCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install and setup the Pharmacy Management application';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Pharmacy Management - Installation Wizard');
        $this->newLine();

        // Step 1: Generate App Key
        $this->info('📝 Step 1: Application Key');
        if (!config('app.key')) {
            $this->info('Generating application key...');
            Artisan::call('key:generate');
            $this->info('✅ Application key generated successfully!');
        } else {
            $this->warn('⚠️  Application key already exists.');
            if ($this->confirm('Do you want to regenerate the application key?', false)) {
                Artisan::call('key:generate', ['--force' => true]);
                $this->info('✅ Application key regenerated successfully!');
            }
        }
        $this->newLine();

        // Step 2: Clear File-Based Caches (before database operations)
        $this->info('🧹 Step 2: Clearing File-Based Caches');
        $this->line('Clearing configuration cache...');
        try {
            Artisan::call('config:clear');
        } catch (\Exception $e) {
            $this->warn('Could not clear config cache: ' . $e->getMessage());
        }
        
        $this->line('Clearing route cache...');
        try {
            Artisan::call('route:clear');
        } catch (\Exception $e) {
            $this->warn('Could not clear route cache: ' . $e->getMessage());
        }
        
        $this->line('Clearing view cache...');
        try {
            Artisan::call('view:clear');
        } catch (\Exception $e) {
            $this->warn('Could not clear view cache: ' . $e->getMessage());
        }
        
        $this->line('Clearing compiled files...');
        try {
            Artisan::call('clear-compiled');
        } catch (\Exception $e) {
            $this->warn('Could not clear compiled files: ' . $e->getMessage());
        }
        
        $this->info('✅ File-based caches cleared successfully!');
        $this->comment('Note: Database cache will be cleared after tables are created.');
        $this->newLine();

        // Step 3: Database Setup
        $this->info('💾 Step 3: Database Setup');
        
        $droppedTables = false;
        
        // Ask about dropping tables
        if ($this->confirm('Do you want to drop all existing tables?', false)) {
            $this->warn('⚠️  WARNING: This will delete all existing data!');
            if ($this->confirm('Are you sure you want to continue?', false)) {
                $this->line('Dropping all tables...');
                Artisan::call('migrate:fresh', ['--force' => true], $this->getOutput());
                $this->info('✅ All tables dropped and recreated successfully!');
                $droppedTables = true;
                $this->newLine();
            }
        }

        // Ask about creating tables (only if tables weren't dropped)
        if (!$droppedTables && $this->confirm('Do you want to run database migrations (create all tables)?', true)) {
            $this->line('Running migrations...');
            Artisan::call('migrate', ['--force' => true], $this->getOutput());
            $this->info('✅ Migrations completed successfully!');
        } elseif (!$droppedTables) {
            $this->warn('⚠️  Skipping migrations.');
        }
        $this->newLine();

        // Step 4: Database Seeders
        if ($this->confirm('Do you want to run database seeders?', true)) {
            $this->line('Running seeders...');
            Artisan::call('db:seed', [], $this->getOutput());
            $this->info('✅ Seeders completed successfully!');
        } else {
            $this->warn('⚠️  Skipping seeders.');
        }
        $this->newLine();

        // Clear database cache after tables are created
        if ($droppedTables || $this->confirm('Do you want to clear database cache?', false)) {
            $this->line('Clearing application cache (database)...');
            try {
                Artisan::call('cache:clear');
                $this->info('✅ Database cache cleared successfully!');
            } catch (\Exception $e) {
                $this->warn('Could not clear database cache: ' . $e->getMessage());
            }
            $this->newLine();
        }

        // Step 5: Storage Link
        $storageLink = public_path('storage');
        if (!File::exists($storageLink)) {
            $this->info('🔗 Creating storage link...');
            Artisan::call('storage:link');
            $this->info('✅ Storage link created successfully!');
        } else {
            $this->info('✅ Storage link already exists.');
        }
        $this->newLine();

        // Final Summary
        $this->info('✨ Installation completed successfully!');
        $this->newLine();
        $this->line('📋 Summary:');
        $this->line('  ✅ Application key: ' . (config('app.key') ? 'Set' : 'Not set'));
        $this->line('  ✅ Caches: Cleared');
        $this->line('  ✅ Storage link: ' . (File::exists($storageLink) ? 'Created' : 'Not created'));
        $this->newLine();
        $this->info('🎉 You can now start the development server with: php artisan serve');
        
        return self::SUCCESS;
    }
}
