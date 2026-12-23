<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class ThreeDSecureStandaloneResourceAcquirerDetails extends DTO
{
    #[Length(max: 5000)]
    public string $acquirer_bin;

    #[Length(max: 5000)]
    public string $acquirer_country;

    #[Length(max: 5000)]
    public string $acquirer_merchant_id;

    #[Length(max: 5000)]
    public string $mcc;

    #[Length(max: 5000)]
    public string $merchant_name;

    #[Length(max: 5000)]
    public string $requestor_id;
}
