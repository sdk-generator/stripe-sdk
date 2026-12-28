<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Prices\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PriceArray;

final class Response200 extends DTO
{
    #[Required]
    public PriceArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/prices'), Length(max: 5000)]
    public string $url;
}
