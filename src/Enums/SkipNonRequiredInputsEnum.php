<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * This parameter defines the skip behavior for input collection.
 *
 * Used by:
 * - V1.TestHelpers.Terminal.Readers.ByReader.SucceedInputCollection.Post.Skip_non_required_inputs
 */
enum SkipNonRequiredInputsEnum: string
{
    case All = 'all';
    case None = 'none';
}
