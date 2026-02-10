<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CheckJadwalColumns extends Command
{
    protected $signature = 'jadwal:columns';
    protected $description = 'Check columns in jadwal_details table';

    public function handle()
    {
        $this->info('Checking jadwal_details table structure...');
        
        // Get all columns
        $columns = Schema::getColumnListing('jadwal_details');
        
        $this->table(
            ['#', 'Column Name', 'Type'],
            array_map(function($column, $index) {
                $type = Schema::getColumnType('jadwal_details', $column);
                return [$index + 1, $column, $type];
            }, $columns, array_keys($columns))
        );
        
        // Check for time-related columns
        $this->info("\nTime-related columns:");
        $timeColumns = array_filter($columns, function($column) {
            return preg_match('/jam|waktu|time|mulai|selesai|start|end/i', $column);
        });
        
        if (empty($timeColumns)) {
            $this->error('No time-related columns found!');
            $this->info('Available columns: ' . implode(', ', $columns));
        } else {
            foreach ($timeColumns as $column) {
                $type = Schema::getColumnType('jadwal_details', $column);
                $this->line("• $column ($type)");
            }
        }
        
        // Sample query to see what data exists
        $this->info("\nSample data for guru_id = 2:");
        $sample = DB::table('jadwal_details')->where('guru_id', 2)->first();
        if ($sample) {
            $this->table(array_keys((array)$sample), [array_values((array)$sample)]);
        } else {
            $this->warn('No data found for guru_id = 2');
        }
    }
}