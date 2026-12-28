<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicesResourceInvoiceTaxIdType;

final class TaxId extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $country;

    #[Required]
    public int $created;

    public string|Customer|null $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'tax_id';

    public ?TaxIDsOwner $owner;

    #[Required]
    public InvoicesResourceInvoiceTaxIdType $type;

    #[Required, Length(max: 5000)]
    public string $value;

    public ?TaxIdVerification $verification;
}
