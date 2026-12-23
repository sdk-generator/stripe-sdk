<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\UserReport;

final class PostChargesChargeBodyFraudDetails extends DTO
{
    #[Required, Length(max: 5000)]
    public UserReport $user_report;
}
