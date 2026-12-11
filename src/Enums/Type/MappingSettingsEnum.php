<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The method for mapping a meter event to a customer.
 *
 * Used by:
 * - billing_meter_resource_customer_mapping_settings.Type
 * - V1.Billing.Meters.Post.Customer_mapping.Type
 */
enum MappingSettingsEnum: string
{
    case ById = 'by_id';
}
