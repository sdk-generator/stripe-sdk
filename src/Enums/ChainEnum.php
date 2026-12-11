<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The name of the convenience store chain where the payment was completed.
 *
 * Used by:
 * - payment_flows_private_payment_methods_konbini_details_resource_store.Chain
 * - payments_primitives_payment_records_resource_payment_method_konbini_details_resource_store.Chain
 */
enum ChainEnum: string
{
    case Familymart = 'familymart';
    case Lawson = 'lawson';
    case Ministop = 'ministop';
    case Seicomart = 'seicomart';
}
