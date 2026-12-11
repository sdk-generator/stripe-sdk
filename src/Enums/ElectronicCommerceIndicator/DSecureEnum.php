<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ElectronicCommerceIndicator;

/**
 * The Electronic Commerce Indicator (ECI). A protocol-level field indicating what degree of authentication was performed.
 *
 * Used by:
 * - payments_primitives_payment_records_resource_payment_method_card_details_resource_three_d_secure.Electronic_commerce_indicator
 */
enum DSecureEnum: string
{
    case Value01 = '01';
    case Value02 = '02';
    case Value03 = '03';
    case Value04 = '04';
    case Value05 = '05';
    case Value06 = '06';
    case Value07 = '07';
}
