<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetProductsResponse200Data;

final class Response200 extends DTO
{
    #[Required]
    public GetProductsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/products'), Length(max: 5000)]
    public string $url;
}
