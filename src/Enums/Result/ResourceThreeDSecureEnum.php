<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Result;

/**
 * Indicates the outcome of 3D Secure authentication.
 *
 * Used by:
 * - payments_primitives_payment_records_resource_payment_method_card_details_resource_three_d_secure.Result
 * - three_d_secure_details.Result
 * - three_d_secure_details_charge.Result
 */
enum ResourceThreeDSecureEnum: string
{
    case AttemptAcknowledged = 'attempt_acknowledged';
    case Authenticated = 'authenticated';
    case DataShareOnly = 'data_share_only';
    case Exempted = 'exempted';
    case Failed = 'failed';
    case NotSupported = 'not_supported';
    case ProcessingError = 'processing_error';
}
