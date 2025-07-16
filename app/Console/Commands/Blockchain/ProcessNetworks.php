<?php

namespace App\Console\Commands\Blockchain;

use App\Models\Network;
use Illuminate\Console\Command;

class ProcessNetworks extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'blockchain:process-networks';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to process active networks and their blocks';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        Network::each(function (Network $network) {
            $this->call('blockchain:process-network', [
                'networkId' => $network->id,
            ]);
        });
    }
}
