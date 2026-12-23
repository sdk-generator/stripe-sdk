<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;
use \StripeSDK\Enums\PaymentMethodInteracPresentReadMethod;

final class PaymentMethodInteracPresent extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $brand;

    #[Length(max: 5000), NullableField]
    public ?string $cardholder_name;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required]
    public int $exp_month;

    #[Required]
    public int $exp_year;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000), NullableField]
    public ?string $funding;

    #[Length(max: 5000), NullableField]
    public ?string $issuer;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    public ?PaymentMethodCardPresentNetworks $networks;

    public ?Strings $preferred_locales;

    public ?PaymentMethodInteracPresentReadMethod $read_method;
}
