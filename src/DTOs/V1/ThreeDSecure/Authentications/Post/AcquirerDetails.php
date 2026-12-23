<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AcquirerDetails extends DTO
{
    #[Required, Length(max: 11)]
    public string $acquirer_bin;

    #[Required, Length(max: 5000)]
    public string $acquirer_country;

    #[Required, Length(max: 35)]
    public string $acquirer_merchant_id;

    #[Length(max: 5000)]
    public string $mcc;

    #[Length(max: 40)]
    public string $merchant_name;

    #[Length(max: 35)]
    public string $requestor_id;
}
