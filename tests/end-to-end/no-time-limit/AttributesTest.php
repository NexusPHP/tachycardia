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

namespace Nexus\PHPUnit\Tachycardia\Tests\EndToEnd\NoTimeLimit;

use Nexus\PHPUnit\Tachycardia\Attribute\NoTimeLimit;
use Nexus\PHPUnit\Tachycardia\Attribute\TimeLimit;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 */
#[CoversNothing]
#[TimeLimit(2.0)]
final class AttributesTest extends TestCase
{
    /**
     * This should be reported as slow using the class time limit.
     */
    public function testSlowTestUsesClassTimeLimit(): void
    {
        $this->expectNotToPerformAssertions();
        usleep(2500000); // 2.5 seconds
    }

    /**
     * This should not be reported as slow since the method opts out of time limits.
     */
    #[NoTimeLimit]
    public function testSlowTestUsesMethodTimeLimit(): void
    {
        $this->expectNotToPerformAssertions();
        usleep(2500000); // 2.5 seconds
    }
}
