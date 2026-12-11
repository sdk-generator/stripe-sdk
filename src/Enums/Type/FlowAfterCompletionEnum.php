<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The specified type of behavior after the flow is completed.
 *
 * Used by:
 * - portal_flows_flow_after_completion.Type
 * - V1.BillingPortal.Sessions.Post.Flow_data.After_completion.Type
 */
enum FlowAfterCompletionEnum: string
{
    case HostedConfirmation = 'hosted_confirmation';
    case PortalHomepage = 'portal_homepage';
    case Redirect = 'redirect';
}
