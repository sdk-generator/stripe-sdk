<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTestHelpersIssuingAuthorizationsBodyRiskAssessment extends DTO
{
    public PostTestHelpersIssuingAuthorizationsBodyRiskAssessmentCardTestingRisk $card_testing_risk;

    public PostTestHelpersIssuingAuthorizationsBodyRiskAssessmentFraudRisk $fraud_risk;

    public PostTestHelpersIssuingAuthorizationsBodyRiskAssessmentMerchantDisputeRisk $merchant_dispute_risk;
}
