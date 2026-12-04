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

namespace Nexus\PHPUnit\Tachycardia\Metadata\Parser;

use Nexus\PHPUnit\Tachycardia\Metadata\LimitCollection;

/**
 * Inspired from https://github.com/sebastianbergmann/phpunit/blob/main/src/Metadata/Parser/ParserChain.php.
 *
 * @internal
 */
final class ParserChain implements Parser
{
    public function __construct(
        private readonly Parser $attributeParser,
        private readonly Parser $annotationParser,
    ) {}

    public function forClass(string $className): LimitCollection
    {
        $limits = $this->attributeParser->forClass($className);

        if (! $limits->isEmpty()) {
            return $limits;
        }

        $limits = $this->annotationParser->forClass($className);
        $this->deprecateAnnotations($limits, $className);

        return $limits;
    }

    public function forMethod(string $className, string $methodName): LimitCollection
    {
        $limits = $this->attributeParser->forMethod($className, $methodName);

        if (! $limits->isEmpty()) {
            return $limits;
        }

        $limits = $this->annotationParser->forMethod($className, $methodName);
        $this->deprecateAnnotations($limits, $className.'::'.$methodName);

        return $limits;
    }

    public function forClassAndMethod(string $className, string $methodName): LimitCollection
    {
        return $this->forClass($className)->mergeWith($this->forMethod($className, $methodName));
    }

    private function deprecateAnnotations(LimitCollection $limits, string $symbol): void
    {
        if ($limits->isEmpty()) {
            return;
        }

        trigger_error(
            \sprintf('Time limit annotations on %s are deprecated, use the TimeLimit and NoTimeLimit attributes instead.', $symbol),
            \E_USER_DEPRECATED,
        );
    }
}
