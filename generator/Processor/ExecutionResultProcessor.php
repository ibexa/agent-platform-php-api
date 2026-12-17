<?php

/**
 * @copyright Copyright (C) Ibexa AS. All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 */
declare(strict_types=1);

namespace Ibexa\AgentPlatform\Generator\Processor;

final class ExecutionResultProcessor implements SpecProcessor
{
    public function process(\stdClass $spec): void
    {
        $this->markUnconstrained($spec->components->schemas->ExecutionResponseSchema->properties->result, 'result');
        $this->markUnconstrained($spec->components->schemas->ExecutionTraceStepResponseSchema->properties->input, 'input');
    }

    private function markUnconstrained(
        \stdClass $schema,
        string $name
    ): void {
        if (($schema->anyOf ?? null) != [(object) [], (object) ['type' => 'null']]) {
            throw new \RuntimeException(sprintf('Unexpected execution %s schema.', $name));
        }
        $schema->{'x-unconstrained-value'} = true;
    }
}
