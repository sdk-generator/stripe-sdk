<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - setup_attempt.Flow_directionsItem
 * - setup_intent.Flow_directionsItem
 * - V1.SetupIntents.Post.Flow_directionsItem
 * - V1.SetupIntents.ByIntent.Post.Flow_directionsItem
 */
enum FlowDirectionsEnum: string
{
    case Inbound = 'inbound';
    case Outbound = 'outbound';
}
