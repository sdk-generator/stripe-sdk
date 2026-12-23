<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post\RiskAssessment;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\Post\RiskAssessment\CardTestingRiskLevel;

final class CardTestingRisk extends DTO
{
    public int $invalid_account_number_decline_rate_past_hour;

    public int $invalid_credentials_decline_rate_past_hour;

    #[Required]
    public CardTestingRiskLevel $level;
}
