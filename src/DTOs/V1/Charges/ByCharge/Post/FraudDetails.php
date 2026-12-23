<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Charges\ByCharge\Post\FraudDetailsUserReport;

final class FraudDetails extends DTO
{
    #[Required, Length(max: 5000)]
    public FraudDetailsUserReport $user_report;
}
