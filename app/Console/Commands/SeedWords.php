<?php

namespace App\Console\Commands;

use App\Models\Word;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SeedWords extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:words {--chunk-size=1000 : Number of records to insert per batch}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed the database with words from Collins Scrabble dictionary';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $chunkSize = (int) $this->option('chunk-size');
        
        $this->info('Starting word seeding process...');
        
        // Clear existing words first
        $this->info('Clearing existing words...');
        Word::truncate();
        
        $filePath = storage_path('data/Collins_Scrabble_Words_2019_with_definitions.txt');
        
        // Get file size for progress tracking
        $fileSize = filesize($filePath);
        $this->info("Processing file ({$fileSize} bytes)...");
        
        // Open file for streaming instead of loading entire file into memory
        $handle = fopen($filePath, 'r');
        if (!$handle) {
            $this->error('Could not open file for reading');
            return 1;
        }
        
        $batch = [];
        $now = Carbon::now();
        $processedLines = 0;
        $totalInserted = 0;
        
        // Disable query logging to save memory
        DB::connection()->disableQueryLog();
        
        // Set memory limit higher if possible
        ini_set('memory_limit', '256M');
        
        $this->info('Processing words...');
        $progressBar = $this->output->createProgressBar(100); // Progress by percentage
        $progressBar->start();
        
        // Process file line by line to minimize memory usage
        while (($line = fgets($handle)) !== false) {
            $processedLines++;
            
            $parts = explode("\t", trim($line), 2);
            
            if (count($parts) >= 2 && !empty(trim($parts[0])) && !empty(trim($parts[1]))) {
                $word = trim($parts[0]);
                $definition = trim($parts[1]);
                
                $batch[] = [
                    'word' => $word,
                    'word_length' => strlen($word),
                    'definition' => $definition,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
                
                // Insert batch when it reaches chunk size
                if (count($batch) >= $chunkSize) {
                    DB::table('words')->insert($batch);
                    $totalInserted += count($batch);
                    $batch = []; // Reset batch
                    
                    // Force garbage collection more aggressively
                    gc_collect_cycles();
                    
                    // Update progress bar based on file position
                    $currentPos = ftell($handle);
                    $progress = ($currentPos / $fileSize) * 100;
                    $progressBar->setProgress((int) $progress);
                }
            }
            
            // Aggressive memory management every 1000 lines
            if ($processedLines % 1000 === 0) {
                gc_collect_cycles();
                
                // Check memory usage and warn if getting high
                $memoryUsage = memory_get_usage(true);
                if ($memoryUsage > 200 * 1024 * 1024) { // 200MB
                    $this->warn("High memory usage detected: " . round($memoryUsage / 1024 / 1024, 2) . "MB");
                }
            }
        }
        
        // Insert remaining records
        if (!empty($batch)) {
            DB::table('words')->insert($batch);
            $totalInserted += count($batch);
        }
        
        fclose($handle);
        
        $progressBar->finish();
        $this->newLine();
        
        $finalCount = Word::count();
        $this->info("Successfully processed {$processedLines} lines and inserted {$totalInserted} words!");
        $this->info("Final word count in database: {$finalCount}");
        
        return 0;
    }
}
