<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\Card\AvailablePayoutMethods;
use \StripeSDK\Enums\{CardAllowRedisplay, CardRegulatedStatus};

final class Card extends DTO
{
    public string|Account|null $account;

    #[Length(max: 5000), NullableField]
    public ?string $address_city;

    #[Length(max: 5000), NullableField]
    public ?string $address_country;

    #[Length(max: 5000), NullableField]
    public ?string $address_line1;

    #[Length(max: 5000), NullableField]
    public ?string $address_line1_check;

    #[Length(max: 5000), NullableField]
    public ?string $address_line2;

    #[Length(max: 5000), NullableField]
    public ?string $address_state;

    #[Length(max: 5000), NullableField]
    public ?string $address_zip;

    #[Length(max: 5000), NullableField]
    public ?string $address_zip_check;

    public ?CardAllowRedisplay $allow_redisplay;

    public ?AvailablePayoutMethods $available_payout_methods;

    #[Required, Length(max: 5000)]
    public string $brand;

    #[Length(max: 5000), NullableField]
    public ?string $country;

    public ?string $currency;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class)]
    public string|Customer|DeletedCustomer|null $customer;

    #[Length(max: 5000), NullableField]
    public ?string $cvc_check;

    public ?bool $default_for_currency;

    #[Length(max: 5000), NullableField]
    public ?string $dynamic_last4;

    #[Required]
    public int $exp_month;

    #[Required]
    public int $exp_year;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    #[Required, Length(max: 5000)]
    public string $funding;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required, Length(max: 5000)]
    public string $last4;

    public ?StringMap $metadata;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    public TokenCardNetworks $networks;

    #[Wire('object')]
    public const string OBJECT = 'card';

    public ?CardRegulatedStatus $regulated_status;

    #[Length(max: 5000), NullableField]
    public ?string $status;

    #[Length(max: 5000), NullableField]
    public ?string $tokenization_method;
}
