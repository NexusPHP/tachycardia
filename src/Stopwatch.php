<?php

declare(strict_types=1);

/**
 * This file is part of Nexus Tachycardia.
 *
 * (c) 2021 John Paul E. Balandan, CPA <paulbalandan@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Nexus\PHPUnit\Tachycardia;

use Nexus\PHPUnit\Tachycardia\SlowTest\SlowTestIdentifier;
use PHPUnit\Event\Telemetry\HRTime;

/**
 * @internal
 */
final class Stopwatch
{
    /**
     * @var array<string, HRTime>
     */
    private array $testTimes = [];

    public function start(SlowTestIdentifier $identifier, HRTime $startTime): void
    {
        $this->testTimes[$identifier->id()] = $startTime;
    }

    public function stop(SlowTestIdentifier $identifier, HRTime $stopTime): Duration
    {
        $testId = $identifier->id();

        if (! \array_key_exists($testId, $this->testTimes)) {
            return Duration::fromSecondsAndNanoseconds(0, 0);
        }

        $startTime = $this->testTimes[$testId];
        $seconds = $stopTime->seconds() - $startTime->seconds();
        $nanoseconds = $stopTime->nanoseconds() - $startTime->nanoseconds();

        if ($nanoseconds < 0) {
            --$seconds;
            $nanoseconds += 1_000_000_000;
        }

        if ($seconds < 0) {
            return Duration::fromSecondsAndNanoseconds(0, 0);
        }

        return Duration::fromSecondsAndNanoseconds($seconds, $nanoseconds);
    }
}
