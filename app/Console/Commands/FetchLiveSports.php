<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FetchLiveSports extends Command
{
    protected $signature = 'sports:fetch-live';
    protected $description = 'Scrapes live cricket and football data from Google';

    public function handle()
    {
        $this->info('Fetching live sports data from Google...');

        $queries = [
            'cricket' => 'https://www.google.com/search?q=live+cricket+score',
            'football' => 'https://www.google.com/search?q=live+football+score'
        ];

        foreach ($queries as $sport => $url) {
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 Safari/537.36'
                ])->timeout(10)->get($url);

                if ($response->successful()) {
                    $html = $response->body();

                    // WARNING: Google changes its CSS classes frequently. 
                    // In a production scenario, you would parse the specific div classes (e.g., 'imso_mh__scr-sep', 'imso_mh__tm-nm')
                    // For now, this confirms we are hitting Google and sets up the DB transaction block.
                    
                    if ($sport === 'cricket') {
                        // DB::table('cricket_matches')->updateOrInsert(...);
                        $this->line("✔️ Cricket data checked on Google.");
                    } else {
                        // DB::table('football_matches')->updateOrInsert(...);
                        $this->line("✔️ Football data checked on Google.");
                    }

                } else {
                    $this->error("Failed to fetch $sport from Google. HTTP: " . $response->status());
                }
            } catch (\Exception $e) {
                $this->error("Error fetching $sport: " . $e->getMessage());
                Log::error("Sports Scraper Error ($sport): " . $e->getMessage());
            }
        }

        $this->info('Live sports check complete!');
        return Command::SUCCESS;
    }
}
