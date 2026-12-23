<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostRadarPaymentEvaluationsBodyClientDeviceMetadataDetails extends DTO
{
    #[Required, Length(max: 5000)]
    public string $radar_session;
}
