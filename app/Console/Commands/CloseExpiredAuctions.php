<?php

namespace App\Console\Commands;

use App\Models\Auction;
use Illuminate\Console\Command;

class CloseExpiredAuctions extends Command
{
    protected $signature = 'auctions:close';
    protected $description = 'Close all expired auctions and set winners';

    public function handle()
    {
        $count = Auction::closeExpired();

        $this->info("Closed {$count} expired auction(s).");
        return 0;
    }
}
