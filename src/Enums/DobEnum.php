<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Strictness of the DOB matching policy to apply.
 *
 * Used by:
 * - gelato_session_matching_options.Dob
 * - gelato_session_matching_options.Name
 */
enum DobEnum: string
{
    case None = 'none';
    case Similar = 'similar';
}
