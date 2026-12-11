<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Recommended action based on the score of the `fraudulent_payment` signal. Possible values are `block`, `continue` and `request_three_d_secure`.
 *
 * Used by:
 * - radar.payment_evaluation.Recommended_action
 */
enum RecommendedActionEnum: string
{
    case Block = 'block';
    case Continue_ = 'continue';
}
