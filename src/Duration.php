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

/**
 * Immutable non-negative span of time with nanosecond precision.
 *
 * @internal
 *
 * @immutable
 */
final class Duration
{
    private const NANOSECONDS_PER_SECOND = 1_000_000_000;

    private function __construct(
        private readonly int $seconds,
        private readonly int $nanoseconds,
    ) {}

    /**
     * @throws \InvalidArgumentException
     */
    public static function fromSecondsAndNanoseconds(int $seconds, int $nanoseconds): self
    {
        if ($seconds < 0) {
            throw new \InvalidArgumentException('Value for seconds must not be negative.');
        }

        if ($nanoseconds < 0) {
            throw new \InvalidArgumentException('Value for nanoseconds must not be negative.');
        }

        if ($nanoseconds >= self::NANOSECONDS_PER_SECOND) {
            throw new \InvalidArgumentException('Value for nanoseconds must not be greater than 999999999.');
        }

        return new self($seconds, $nanoseconds);
    }

    public function seconds(): int
    {
        return $this->seconds;
    }

    public function nanoseconds(): int
    {
        return $this->nanoseconds;
    }

    public function asFloat(): float
    {
        return $this->seconds + ($this->nanoseconds / self::NANOSECONDS_PER_SECOND);
    }

    public function asString(): string
    {
        return \sprintf(
            '%02d:%02d:%02d.%09d',
            intdiv($this->seconds, 3600),
            intdiv($this->seconds % 3600, 60),
            $this->seconds % 60,
            $this->nanoseconds,
        );
    }

    public function isLessThan(self $other): bool
    {
        return [$this->seconds, $this->nanoseconds] < [$other->seconds, $other->nanoseconds];
    }

    public function isGreaterThan(self $other): bool
    {
        return [$this->seconds, $this->nanoseconds] > [$other->seconds, $other->nanoseconds];
    }
}
