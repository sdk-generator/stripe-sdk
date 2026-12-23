<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\RiskAssessment\{
    CardTestingRisk, FraudRisk, MerchantDisputeRisk
};

final class RiskAssessment extends DTO
{
    public CardTestingRisk $card_testing_risk;

    public FraudRisk $fraud_risk;

    public MerchantDisputeRisk $merchant_dispute_risk;
}
