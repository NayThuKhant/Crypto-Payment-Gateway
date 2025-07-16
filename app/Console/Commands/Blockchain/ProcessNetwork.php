<?php

namespace App\Console\Commands\Blockchain;

use App\Models\Network;
use App\Services\BaseNetworkService;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Queue;
use Psr\Log\LogLevel;
use Symfony\Component\Console\Command\Command as CommandAlias;
use Throwable;

class ProcessNetwork extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'blockchain:process-network {networkId}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command to process active network and their blocks';

    /**
     * Execute the console command.
     *
     * @throws Exception
     */
    public function handle(): int
    {
        $network = Network::find($this->argument('networkId'));
        $service = $network->service();

        $service->log("Processing network $network->name");

        try {
            $currentBlockNumber = $service->getLastBlockNumber();

            if ($currentBlockNumber > 0) {
                if (! $network->last_block) {
                    $network->last_block = $currentBlockNumber - 1;
                }

                $jobClass = $network->getJobClass();

                // PROCESS BLOCKS
                while ($network->last_block <= $currentBlockNumber) {
                    try {
                        $job = new $jobClass($network->last_block, $network);
                        dispatch($job)->onQueue('blockchain_block');
                    } catch (Exception $e) {
                        $service->log("Failed to dispatch job for block {$network->last_block}: {$e->getMessage()}", LogLevel::ERROR);

                        continue;
                    }

                    $network->last_block++;
                    $network->save();
                }
            }
        } catch (Throwable $e) {
            $service->log("Error processing network: {$network->name}. Error: {$e->getMessage()}, Trace {$e->getTraceAsString()}", LogLevel::ERROR);
            $this->error("Error processing network: {$e->getMessage()}");

            return CommandAlias::FAILURE;
        }

        $service->log("Processing network {$network->name} is completed. Processed blocks from {$network->last_block} to {$currentBlockNumber}");

        return CommandAlias::SUCCESS;
    }
}
