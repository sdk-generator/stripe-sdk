<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RiskLevel;

final class PostTestHelpersIssuingAuthorizationsBodyRiskAssessmentCardTestingRisk extends DTO
{
    public int $invalid_account_number_decline_rate_past_hour;

    public int $invalid_credentials_decline_rate_past_hour;

    #[Required]
    public RiskLevel $level;
}
