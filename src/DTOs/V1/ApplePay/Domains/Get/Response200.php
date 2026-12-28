<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ApplePay\Domains\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\ApplePayDomainArray;

final class Response200 extends DTO
{
    #[Required]
    public ApplePayDomainArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/apple_pay/domains'), Length(max: 5000)]
    public string $url;
}
