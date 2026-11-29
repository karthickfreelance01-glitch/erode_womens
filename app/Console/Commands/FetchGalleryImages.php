<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class FetchGalleryImages extends Command
{
    protected $signature = 'site:fetch-images {--force : Re-download files that already exist}';

    protected $description = 'Download the centre photos (Justdial listing) into public/images/gallery';

    public function handle(): int
    {
        $dir = public_path('images/gallery');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ok = 0;
        foreach (config('site.gallery_sources', []) as $i => $url) {
            $file = $dir . DIRECTORY_SEPARATOR . 'ewhlf-' . str_pad($i + 1, 2, '0', STR_PAD_LEFT) . '.jpg';

            if (file_exists($file) && ! $this->option('force')) {
                $this->line('skip  ' . basename($file) . ' (exists)');
                $ok++;
                continue;
            }

            try {
                $res = Http::withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/120 Safari/537.36',
                    'Referer'    => 'https://www.justdial.com/',
                ])->timeout(30)->withOptions(['verify' => false])->get($url);

                if ($res->successful() && strlen($res->body()) > 1000) {
                    file_put_contents($file, $res->body());
                    $this->info('saved ' . basename($file) . ' (' . round(strlen($res->body()) / 1024) . ' KB)');
                    $ok++;
                } else {
                    $this->error('fail  ' . basename($file) . ' HTTP ' . $res->status());
                }
            } catch (\Throwable $e) {
                $this->error('fail  ' . basename($file) . ' – ' . $e->getMessage());
            }
        }

        $this->newLine();
        $this->info("{$ok} images ready in public/images/gallery");

        return self::SUCCESS;
    }
}
