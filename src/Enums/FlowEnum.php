<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The authentication `flow` of the source to create. `flow` is one of `redirect`, `receiver`, `code_verification`, `none`. It is generally inferred unless a type supports multiple flows.
 *
 * Used by:
 * - V1.Sources.Post.Flow
 */
enum FlowEnum: string
{
    case CodeVerification = 'code_verification';
    case None = 'none';
    case Receiver = 'receiver';
    case Redirect = 'redirect';
}
