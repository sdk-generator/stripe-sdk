<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Entitlements\Features\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetEntitlementsFeaturesResponse200Data;

final class Response200 extends DTO
{
    #[Required]
    public GetEntitlementsFeaturesResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/entitlements/features'), Length(max: 5000)]
    public string $url;
}
