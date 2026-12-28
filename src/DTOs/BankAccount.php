<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\BankAccount\AvailablePayoutMethods;

final class BankAccount extends DTO
{
    public string|Account|null $account;

    #[Length(max: 5000), NullableField]
    public ?string $account_holder_name;

    #[Length(max: 5000), NullableField]
    public ?string $account_holder_type;

    #[Length(max: 5000), NullableField]
    public ?string $account_type;

    public ?AvailablePayoutMethods $available_payout_methods;

    #[Length(max: 5000), NullableField]
    public ?string $bank_name;

    #[Required, Length(max: 5000)]
    public string $country;

    #[Required]
    public string $currency;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class)]
    public string|Customer|DeletedCustomer|null $customer;

    public ?bool $default_for_currency;

    #[Length(max: 5000), NullableField]
    public ?string $fingerprint;

    public ?ExternalAccountRequirements $future_requirements;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required, Length(max: 5000)]
    public string $last4;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'bank_account';

    public ?ExternalAccountRequirements $requirements;

    #[Length(max: 5000), NullableField]
    public ?string $routing_number;

    #[Required, Length(max: 5000)]
    public string $status;
}
