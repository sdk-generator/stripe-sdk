<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The type of fraud labeled by the issuer.
 *
 * Used by:
 * - insights_resources_payment_evaluation_early_fraud_warning_received.Fraud_type
 */
enum FraudTypeEnum: string
{
    case MadeWithLostCard = 'made_with_lost_card';
    case MadeWithStolenCard = 'made_with_stolen_card';
    case Other = 'other';
    case UnauthorizedUseOfCard = 'unauthorized_use_of_card';
}
