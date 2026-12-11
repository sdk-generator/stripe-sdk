<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The `platform_restrictions` that are restricting this Feature.
 *
 * Used by:
 * - treasury_financial_accounts_resource_toggles_setting_status_details.Restriction
 */
enum RestrictionEnum: string
{
    case InboundFlows = 'inbound_flows';
    case OutboundFlows = 'outbound_flows';
}
