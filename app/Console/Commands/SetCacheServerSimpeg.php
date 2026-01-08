<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\{
    TMappingServer
};
use App\Traits\Redis;

class SetCacheServerSimpeg extends Command
{
    use Redis;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'set:cacheServerSimpeg';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set Cache Server Simpeg';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $TMappingServer = TMappingServer::all();
        foreach ($TMappingServer as $key => $item) {

            $this->cache('endpoint_'.$item->NIP, $item);

            $this->info("Set endpoint_".$item->NIP);
    
        }

        $this->info("\n..............................");
        $this->info("Berhasil set cache data referensi server simpeg.");
        $this->info("\n..............................");
        $this->info("OK");
    }
}
