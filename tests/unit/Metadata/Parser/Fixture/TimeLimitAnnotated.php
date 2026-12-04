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

namespace Nexus\PHPUnit\Tachycardia\Tests\Metadata\Parser\Fixture;

/**
 * @internal
 *
 * @timeLimit 2.0
 */
final class TimeLimitAnnotated
{
    /**
     * @timeLimit 2.5
     */
    public function annotatedMethod(): void {}
}
