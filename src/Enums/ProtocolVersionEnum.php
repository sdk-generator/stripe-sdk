<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The 3DS protocol version used for this 3DS Authentication.
 *
 * Used by:
 * - three_d_secure_standalone_resource_outcome_details.Protocol_version
 */
enum ProtocolVersionEnum: string
{
    case Value210 = '2.1.0';
    case Value220 = '2.2.0';
    case Value231 = '2.3.1';
}
