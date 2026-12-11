<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * For authenticated transactions: Indicates how the issuing bank authenticated the customer.
 *
 * Used by:
 * - payments_primitives_payment_records_resource_payment_method_card_details_resource_three_d_secure.Authentication_flow
 * - three_d_secure_details.Authentication_flow
 * - three_d_secure_details_charge.Authentication_flow
 */
enum AuthenticationFlowEnum: string
{
    case Challenge = 'challenge';
    case Frictionless = 'frictionless';
}
