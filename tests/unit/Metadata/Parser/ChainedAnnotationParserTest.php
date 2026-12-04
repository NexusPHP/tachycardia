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

namespace Nexus\PHPUnit\Tachycardia\Tests\Metadata\Parser;

use Nexus\PHPUnit\Tachycardia\Metadata\LimitCollection;
use Nexus\PHPUnit\Tachycardia\Metadata\Parser\AnnotationParser;
use Nexus\PHPUnit\Tachycardia\Metadata\Parser\Parser;
use Nexus\PHPUnit\Tachycardia\Metadata\Parser\ParserChain;
use Nexus\PHPUnit\Tachycardia\Tests\Metadata\Parser\Fixture\TimeLimitAnnotated;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\MockObject\MockObject;

/**
 * @internal
 */
#[CoversClass(ParserChain::class)]
final class ChainedAnnotationParserTest extends AbstractAnnotationParserTestCase
{
    /**
     * @var list<string>
     */
    private array $deprecations = [];

    protected function setUp(): void
    {
        $this->deprecations = [];

        set_error_handler(function (int $errno, string $message): bool {
            $this->deprecations[] = $message;

            return true;
        }, \E_USER_DEPRECATED);
    }

    protected function tearDown(): void
    {
        restore_error_handler();
    }

    public function testAnnotationFallbackTriggersDeprecations(): void
    {
        $this->parser()->forClassAndMethod(TimeLimitAnnotated::class, 'annotatedMethod');

        self::assertSame(
            [
                \sprintf('Time limit annotations on %s are deprecated, use the TimeLimit and NoTimeLimit attributes instead.', TimeLimitAnnotated::class),
                \sprintf('Time limit annotations on %s::annotatedMethod are deprecated, use the TimeLimit and NoTimeLimit attributes instead.', TimeLimitAnnotated::class),
            ],
            $this->deprecations,
        );
    }

    protected function parser(): Parser
    {
        /** @var MockObject&Parser $attributeParser */
        $attributeParser = self::createStub(Parser::class);

        $attributeParser->method('forClass')->willReturn(LimitCollection::fromArray([]));
        $attributeParser->method('forMethod')->willReturn(LimitCollection::fromArray([]));
        $attributeParser->method('forClassAndMethod')->willReturn(LimitCollection::fromArray([]));

        return new ParserChain($attributeParser, new AnnotationParser());
    }
}
