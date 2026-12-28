<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{TopupInitiatedBy, TopupStatus};

final class Topup extends DTO
{
    #[Required]
    public int $amount;

    public string|BalanceTransaction|null $balance_transaction;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    public ?int $expected_availability_date;

    #[Length(max: 5000), NullableField]
    public ?string $failure_code;

    #[Length(max: 5000), NullableField]
    public ?string $failure_message;

    #[Required, Length(max: 5000)]
    public string $id;

    public ?TopupInitiatedBy $initiated_by;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'topup';

    public string|PaymentMethod|null $payment_method;

    public ?TopupResourcePaymentMethodOptions $payment_method_options;

    public ?Source $source;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor;

    #[Required]
    public TopupStatus $status;

    #[Length(max: 5000), NullableField]
    public ?string $transfer_group;
}
