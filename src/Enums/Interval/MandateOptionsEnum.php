<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Interval;

/**
 * Specifies payment frequency. One of `day`, `week`, `month`, `year`, or `sporadic`.
 *
 * Used by:
 * - payment_method_options_card_mandate_options.Interval
 * - setup_intent_payment_method_options_card_mandate_options.Interval
 * - V1.PaymentIntents.Post.Payment_method_options.Card.Mandate_options.Interval
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Card.Mandate_options.Interval
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Mandate_options.Interval
 * - V1.SetupIntents.Post.Payment_method_options.Card.Mandate_options.Interval
 * - V1.SetupIntents.ByIntent.Post.Payment_method_options.Card.Mandate_options.Interval
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_options.Card.Mandate_options.Interval
 */
enum MandateOptionsEnum: string
{
    case Day = 'day';
    case Month = 'month';
    case Sporadic = 'sporadic';
    case Week = 'week';
    case Year = 'year';
}
