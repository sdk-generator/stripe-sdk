<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of fraud warning that most recently took place on this card. This field updates with every new fraud warning, so the value changes over time. If populated, cancel and reissue the card.
 *
 * Used by:
 * - issuing_card_fraud_warning.Type
 */
enum FraudWarningEnum: string
{
    case CardTestingExposure = 'card_testing_exposure';
    case FraudDisputeFiled = 'fraud_dispute_filed';
    case ThirdPartyReported = 'third_party_reported';
    case UserIndicatedFraud = 'user_indicated_fraud';
}
