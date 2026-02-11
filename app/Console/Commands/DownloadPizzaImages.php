<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class DownloadPizzaImages extends Command
{
    protected $signature = 'pizzas:download-images';

    protected $description = 'Download pizza images from Unsplash and save them locally';

    public function handle(): int
    {
        $images = [
            'margherita.jpg' => 'https://images.unsplash.com/photo-1604068549290-dea0e4a305ca',
            'pepperoni.jpg' => 'https://images.unsplash.com/photo-1628840042765-356cda07504e',
            'pesto-goat-cheese.jpg' => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002',
            'bbq-chicken.jpg' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591',
            'vegetarian-supreme.jpg' => 'https://images.unsplash.com/photo-1571407970349-bc81e7e96e47',
            'meat-lovers.jpg' => 'https://images.unsplash.com/photo-1534308983496-4fabb1a015ee',
            'four-cheese.jpg' => 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002',
            'buffalo-chicken.jpg' => 'https://images.unsplash.com/photo-1595854341625-f33ee10dbf94',
            'mediterranean.jpg' => 'https://images.unsplash.com/photo-1598023696416-0193a0bcd302',
            'supreme.jpg' => 'https://images.unsplash.com/photo-1565299507177-b0ac66763828',
            'truffle-mushroom.jpg' => 'https://images.unsplash.com/photo-1588315029754-2dd089d39a1a',
            'prosciutto-arugula.jpg' => 'https://images.unsplash.com/photo-1593560708920-61dd98c46a4e',
        ];

        $destination = public_path('images/pizzas');

        if (! File::exists($destination)) {
            File::makeDirectory($destination, 0755, true);
        }

        $this->info('Downloading pizza images from Unsplash...');
        $this->newLine();

        $progressBar = $this->output->createProgressBar(count($images));
        $progressBar->start();

        foreach ($images as $filename => $url) {
            try {
                $response = Http::timeout(30)->get($url.'?w=800&q=80');

                if ($response->successful()) {
                    File::put($destination.'/'.$filename, $response->body());
                    $progressBar->advance();
                } else {
                    $this->newLine();
                    $this->error("Failed to download: {$filename}");
                }
            } catch (\Exception $e) {
                $this->newLine();
                $this->error("Error downloading {$filename}: ".$e->getMessage());
            }
        }

        $progressBar->finish();
        $this->newLine(2);
        $this->info('✓ All pizza images downloaded successfully!');
        $this->info("Images saved to: {$destination}");

        return Command::SUCCESS;
    }
}
