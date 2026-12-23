<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\ByProduct\Features\Get;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetProductsProductFeaturesResponse200Data;

final class Response200 extends DTO
{
    #[Required]
    public GetProductsProductFeaturesResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
