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

namespace Nexus\PHPUnit\Tachycardia\Tests;

use Nexus\PHPUnit\Tachycardia\Duration;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversClass(Duration::class)]
final class DurationTest extends TestCase
{
    public function testAccessors(): void
    {
        $duration = Duration::fromSecondsAndNanoseconds(2, 500_000_000);

        self::assertSame(2, $duration->seconds());
        self::assertSame(500_000_000, $duration->nanoseconds());
        self::assertSame(2.5, $duration->asFloat());
    }

    #[DataProvider('provideAsStringCases')]
    public function testAsString(int $seconds, int $nanoseconds, string $expected): void
    {
        self::assertSame($expected, Duration::fromSecondsAndNanoseconds($seconds, $nanoseconds)->asString());
    }

    /**
     * @return iterable<string, array{int, int, string}>
     */
    public static function provideAsStringCases(): iterable
    {
        yield 'zero' => [0, 0, '00:00:00.000000000'];

        yield 'seconds' => [59, 1, '00:00:59.000000001'];

        yield 'one minute' => [60, 0, '00:01:00.000000000'];

        yield 'one hour' => [3600, 0, '01:00:00.000000000'];

        yield 'mixed' => [3661, 120_578_645, '01:01:01.120578645'];
    }

    public function testComparisons(): void
    {
        $small = Duration::fromSecondsAndNanoseconds(1, 999_999_999);
        $large = Duration::fromSecondsAndNanoseconds(2, 0);

        self::assertTrue($small->isLessThan($large));
        self::assertFalse($large->isLessThan($small));
        self::assertFalse($small->isLessThan($small));
        self::assertTrue($large->isGreaterThan($small));
        self::assertFalse($small->isGreaterThan($large));
        self::assertFalse($large->isGreaterThan($large));
    }

    #[DataProvider('provideRejectsInvalidValuesCases')]
    public function testRejectsInvalidValues(int $seconds, int $nanoseconds): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Duration::fromSecondsAndNanoseconds($seconds, $nanoseconds);
    }

    /**
     * @return iterable<string, array{int, int}>
     */
    public static function provideRejectsInvalidValuesCases(): iterable
    {
        yield 'negative seconds' => [-1, 0];

        yield 'negative nanoseconds' => [0, -1];

        yield 'nanoseconds overflow' => [0, 1_000_000_000];
    }
}
