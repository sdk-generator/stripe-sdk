<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Describes the type of payment.
 *
 * Used by:
 * - insights_resources_payment_evaluation_money_movement_card.Payment_type
 * - V1.Radar.PaymentEvaluations.Post.Payment_details.Money_movement_details.Card.Payment_type
 */
enum PaymentTypeEnum: string
{
    case OneOff = 'one_off';
    case Recurring = 'recurring';
    case SetupOneOff = 'setup_one_off';
    case SetupRecurring = 'setup_recurring';
}
