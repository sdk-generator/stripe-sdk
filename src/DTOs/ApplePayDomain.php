<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class ApplePayDomain extends DTO
{
    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $domain_name;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'apple_pay_domain';
}
