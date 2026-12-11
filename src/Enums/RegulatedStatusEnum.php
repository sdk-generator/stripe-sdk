<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Status of a card based on the card issuer.
 *
 * Used by:
 * - card.Regulated_status
 * - payment_method_card.Regulated_status
 * - payment_method_details_card.Regulated_status
 */
enum RegulatedStatusEnum: string
{
    case Regulated = 'regulated';
    case Unregulated = 'unregulated';
}
