<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Additional information about why 3D Secure succeeded or failed, based on the `result`.
 *
 * Used by:
 * - payments_primitives_payment_records_resource_payment_method_card_details_resource_three_d_secure.Result_reason
 * - three_d_secure_details.Result_reason
 * - three_d_secure_details_charge.Result_reason
 */
enum ResultReasonEnum: string
{
    case Abandoned = 'abandoned';
    case Bypassed = 'bypassed';
    case Canceled = 'canceled';
    case CardNotEnrolled = 'card_not_enrolled';
    case NetworkNotSupported = 'network_not_supported';
    case ProtocolError = 'protocol_error';
    case Rejected = 'rejected';
}
