<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of input being collected.
 *
 * Used by:
 * - terminal_reader_reader_resource_input.Type
 * - V1.Terminal.Readers.ByReader.CollectInputs.Post.InputsItem.Type
 */
enum ResourceInputEnum: string
{
    case Email = 'email';
    case Numeric = 'numeric';
    case Phone = 'phone';
    case Selection = 'selection';
    case Signature = 'signature';
    case Text = 'text';
}
