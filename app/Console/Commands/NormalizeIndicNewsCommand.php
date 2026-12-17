<?php

namespace App\Console\Commands;

use App\Models\News;
use App\Services\IndicNlpService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class NormalizeIndicNewsCommand extends Command
{
    protected $signature = 'news:normalize-indic {--lang=hi : Language to normalize} {--dry-run : Check changes without updating DB}';
    protected $description = 'Safely normalize Indic Unicode text (Nuktas, Purna Virama, zero-width chars) in news records';

    public function handle(IndicNlpService $nlp): int
    {
        $lang = $this->option('lang') ?: 'hi';
        $dryRun = (bool) $this->option('dry-run');

        $this->info("Scanning News records for language: [{$lang}] (Dry-Run: " . ($dryRun ? 'YES' : 'NO') . ")");

        $records = News::where('language', $lang)->get();
        $this->info("Found {$records->count()} news records.");

        $updatedCount = 0;

        DB::beginTransaction();

        try {
            foreach ($records as $news) {
                $originalTitle = $news->title;
                $normalizedTitle = $nlp->normalize($originalTitle, $lang);

                $originalDesc = $news->short_description ?? '';
                $normalizedDesc = $nlp->normalize($originalDesc, $lang);

                $changed = ($originalTitle !== $normalizedTitle) || ($originalDesc !== $normalizedDesc);

                if ($changed) {
                    $this->line("--- News ID: {$news->id} ---");
                    if ($originalTitle !== $normalizedTitle) {
                        $this->line("Title Before: {$originalTitle}");
                        $this->line("Title After : {$normalizedTitle}");
                    }

                    if (!$dryRun) {
                        $news->title = $normalizedTitle;
                        $news->short_description = $normalizedDesc;
                        $news->save();
                    }

                    $updatedCount++;
                }
            }

            if ($dryRun) {
                DB::rollBack();
                $this->info("\n[DRY RUN] {$updatedCount} records would be normalized. No changes committed.");
            } else {
                DB::commit();
                $this->info("\n[SUCCESS] {$updatedCount} records normalized and saved.");
            }

            return Command::SUCCESS;
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error("Error normalizing records: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
