<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Products\ByProduct\Features\Get;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ProductFeatureArray;

final class Response200 extends DTO
{
    #[Required]
    public ProductFeatureArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Length(max: 5000)]
    public string $url;
}
