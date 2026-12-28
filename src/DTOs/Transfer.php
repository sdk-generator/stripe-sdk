<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\Transfer\Reversals;

final class Transfer extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $amount_reversed;

    public string|BalanceTransaction|null $balance_transaction;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    public string|Account|null $destination;

    public string|Charge $destination_payment;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'transfer';

    #[Required]
    public Reversals $reversals;

    #[Required]
    public bool $reversed;

    public string|Charge|null $source_transaction;

    #[Length(max: 5000)]
    public string $source_type;

    #[Length(max: 5000), NullableField]
    public ?string $transfer_group;
}
