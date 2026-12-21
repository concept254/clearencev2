<?php

namespace App\Console\Commands;

use App\Models\LegacyEnquiry;
use App\Models\LegacyOrder;
use Carbon\Carbon;
use Illuminate\Console\Command;

class ImportLegacyData extends Command
{
    protected $signature = 'legacy:import {--fresh : Empty the legacy tables first}';
    protected $description = 'Archive the old Flamingo enquiries and WooCommerce orders (read-only)';

    public function handle(): int
    {
        if ($this->option('fresh')) {
            LegacyEnquiry::truncate();
            LegacyOrder::truncate();
        }

        $this->enquiries();
        $this->orders();

        return self::SUCCESS;
    }

    private function enquiries(): void
    {
        if (LegacyEnquiry::exists()) {
            $this->warn('legacy_enquiries already has data; use --fresh to re-import.');
            return;
        }

        $handle = fopen(database_path('seeders/data/legacy/enquiries.csv'), 'r');
        $header = fgetcsv($handle);
        $batch = [];
        $total = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) !== count($header)) { continue; }
            $r = array_combine($header, $row);
            $batch[] = [
                'name' => $r['your-name'] ?: null,
                'email' => $r['your-email'] ?: null,
                'location' => $r['your-location'] ?: null,
                'subject' => $r['your-subject'] ?: null,
                'message' => $r['your-message'] ?: null,
                'received_at' => $r['Date'] ? Carbon::parse($r['Date'])->utc() : null,
                'created_at' => now(), 'updated_at' => now(),
            ];
            if (count($batch) === 500) { LegacyEnquiry::insert($batch); $total += 500; $batch = []; }
        }
        if ($batch) { LegacyEnquiry::insert($batch); $total += count($batch); }
        fclose($handle);

        $this->info("Imported {$total} legacy enquiries.");
    }

    private function orders(): void
    {
        $orders = json_decode(file_get_contents(database_path('seeders/data/legacy/orders.json')), true);

        foreach ($orders as $o) {
            LegacyOrder::updateOrCreate(['wp_id' => $o['wp_id']], [
                'status' => $o['status'], 'first_name' => $o['first_name'], 'last_name' => $o['last_name'],
                'email' => $o['email'], 'phone' => $o['phone'], 'address' => $o['address'],
                'payment_method' => $o['payment_method'], 'currency' => $o['currency'] ?: 'ZAR',
                'total' => $o['total'] ?: 0,
                'placed_at' => $o['placed_at'] ?: null,
                'paid_at' => $o['paid_at'] ? Carbon::createFromTimestamp((int) $o['paid_at']) : null,
            ]);
        }

        $this->info('Imported ' . count($orders) . ' legacy orders.');
    }
}
