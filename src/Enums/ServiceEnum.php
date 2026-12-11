<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Shipment service, such as `standard` or `express`.
 *
 * Used by:
 * - issuing_card_shipping.Service
 * - V1.Issuing.Cards.Post.Shipping.Service
 * - V1.Issuing.Cards.ByCard.Post.Shipping.Service
 */
enum ServiceEnum: string
{
    case Express = 'express';
    case Priority = 'priority';
    case Standard = 'standard';
}
