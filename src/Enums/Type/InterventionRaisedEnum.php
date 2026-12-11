<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of user intervention raised.
 *
 * Used by:
 * - insights_resources_payment_evaluation_user_intervention_raised.Type
 */
enum InterventionRaisedEnum: string
{
    case Value3ds = '3ds';
    case Captcha = 'captcha';
    case Custom = 'custom';
}
