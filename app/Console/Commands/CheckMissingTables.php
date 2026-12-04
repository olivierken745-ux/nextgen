<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CheckMissingTables extends Command
{
    protected $signature = 'db:check-missing-tables';
    protected $description = 'Check for missing tables in the database';

    public function handle()
    {
        // Get existing tables
        $existingTables = DB::select('SHOW TABLES');
        $existingTables = array_map('current', $existingTables); // Extract table names

        // Get expected tables from migrations
        $migrationFiles = File::files(database_path('migrations'));
        $expectedTables = [];

        foreach ($migrationFiles as $file) {
            $content = file_get_contents($file->getPathname());
            if (preg_match_all("/Schema::create\('([^']+)'\s*,/", $content, $matches)) {
                $expectedTables = array_merge($expectedTables, $matches[1]);
            }
        }
        $expectedTables = array_unique($expectedTables);

        // Compare and find missing tables
        $missingTables = array_diff($expectedTables, $existingTables);

        if (empty($missingTables)) {
            $this->info('No missing tables found. All expected tables are present.');
        } else {
            $this->error('The following tables are missing:');
            foreach ($missingTables as $table) {
                $this->line("- {$table}");
            }
            $this->info('Run `php artisan migrate` to create these tables.');
        }

        return 0;
    }
}