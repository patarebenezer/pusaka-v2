<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\{
    VideoKerohanian,
    VideoPelajaran
};

class MassFixUrlVideo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'massfix:video';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fix Url video';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $videoKerohanian = VideoKerohanian::all();
        foreach ($videoKerohanian as $key => $item) {
            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $item->video_url, $match);
            
            $item->update([
                'video_url' => 'https://www.youtube.com/embed/'.$match[1]
            ]);

            $this->info('https://www.youtube.com/embed/'.$match[1]);
    
        }

        $VideoPelajaran = VideoPelajaran::all();
        foreach ($VideoPelajaran as $key => $item) {
            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $item->video_url, $match);
            
            $item->update([
                'video_url' => 'https://www.youtube.com/embed/'.$match[1]
            ]);

            $this->info('https://www.youtube.com/embed/'.$match[1]);

    
        }

        $this->info("\n..............................");
        $this->info("Data Url Video Berhasil diupdate");
        $this->info("\n..............................");
        $this->info("OK");
    }
}
