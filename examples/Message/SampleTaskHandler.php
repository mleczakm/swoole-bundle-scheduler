<?php

declare(strict_types=1);

namespace App\Scheduler;

use Symfony\Component\Messenger\Attribute\AsMessageHandler;

use function fwrite;
use function sprintf;

use const STDOUT;

#[AsMessageHandler]
final class SampleTaskHandler
{
    public function __invoke(SampleTask $task): void
    {
        fwrite(STDOUT, sprintf("SampleTask executed (%s)\n", $task->reason));
    }
}
