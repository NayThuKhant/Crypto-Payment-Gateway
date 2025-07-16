<?php

namespace App\Services;

use App\Interfaces\HasNetworkCapabilities;
use App\Models\Network;
use Illuminate\Support\Str;
use Monolog\Formatter\LineFormatter;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use Psr\Log\LogLevel;
use Throwable;

abstract class BaseNetworkService implements HasNetworkCapabilities
{
    protected Network $network;

    public function __construct(Network $network)
    {
        $this->network = $network;
    }

    /**
     * @throws Throwable
     */
    protected function handleException(Throwable $e, string $context = ''): string
    {
        $this->log('Exception in '.$context.': '.$e->getMessage(), LogLevel::ERROR);

        throw $e;
    }

    public function log(string $message, string $level = LogLevel::INFO): void
    {
        $nodeName = Str::slug($this->network->name, '_');
        $logFile = storage_path("logs/nodes/{$nodeName}.log");

        $logger = new Logger("node-{$this->network->name}");
        $handler = new StreamHandler($logFile, Logger::toMonologLevel($level));
        $output = "[%datetime%] %channel%.%level_name%: %message%\n";
        $dateFormat = 'Y-m-d H:i:s';

        $formatter = new LineFormatter($output, $dateFormat, true, true);
        $handler->setFormatter($formatter);
        $logger->pushHandler($handler);

        $logger->{$level}($message);
    }
}
