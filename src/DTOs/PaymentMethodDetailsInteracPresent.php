<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;
use \StripeSDK\Enums\PaymentMethodDetailsInteracPresentReadMethod;

final class PaymentMethodDetailsInteracPresent extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $brand;

    #[Length(max: 5000), NullableField]
    public ?string $cardholder_name;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Length(max: 5000), NullableField]
    public ?string $emv_auth_data;

    #[Required]
    public int $exp_month;

    #[Required]
    public int $exp_year;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Length(max: 5000), NullableField]
    public ?string $funding;

    #[Length(max: 5000), NullableField]
    public ?string $generated_card;

    #[Length(max: 5000), NullableField]
    public ?string $issuer;

    #[Length(max: 5000), NullableField]
    public ?string $last4;

    #[Length(max: 5000)]
    public string $location;

    #[Length(max: 5000), NullableField]
    public ?string $network;

    #[Length(max: 5000), NullableField]
    public ?string $network_transaction_id;

    public ?Strings $preferred_locales;

    public ?PaymentMethodDetailsInteracPresentReadMethod $read_method;

    #[Length(max: 5000)]
    public string $reader;

    public ?PaymentMethodDetailsInteracPresentReceipt $receipt;
}
