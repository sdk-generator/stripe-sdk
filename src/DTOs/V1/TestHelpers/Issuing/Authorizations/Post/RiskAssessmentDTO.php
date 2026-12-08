<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post;

/**
 * risk_assessment_specs
 *
 * Stripe’s assessment of the fraud risk for this authorization.
 */
final class RiskAssessmentDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\RiskAssessment\TestingRiskDTO $card_testing_risk;
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\RiskAssessment\FraudRiskDTO $fraud_risk;
    public \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\RiskAssessment\DisputeRiskDTO $merchant_dispute_risk;
}
