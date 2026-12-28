<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Climate\Orders\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Climate\OrderArray;

final class Response200 extends DTO
{
    #[Required]
    public OrderArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/climate/orders'), Length(max: 5000)]
    public string $url;
}
