<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Radar\PaymentEvaluations\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ClientDeviceMetadataDetails extends DTO
{
    #[Required, Length(max: 5000)]
    public string $radar_session;
}
