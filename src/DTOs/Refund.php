<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{RefundPendingReason, RefundReason};

final class Refund extends DTO
{
    #[Required]
    public int $amount;

    public string|BalanceTransaction|null $balance_transaction;

    public string|Charge|null $charge;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class)]
    public string|Customer|DeletedCustomer|null $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Length(max: 5000)]
    public string $description;

    public RefundDestinationDetails $destination_details;

    public string|BalanceTransaction $failure_balance_transaction;

    #[Length(max: 5000)]
    public string $failure_reason;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 5000)]
    public string $instructions_email;

    public ?StringMap $metadata;

    public RefundNextAction $next_action;

    #[Wire('object')]
    public const string OBJECT = 'refund';

    public string|PaymentIntent|null $payment_intent;

    public string|PaymentMethod|null $payment_method;

    public RefundPendingReason $pending_reason;

    public PaymentFlowsPaymentIntentPresentmentDetails $presentment_details;

    public ?RefundReason $reason;

    #[Length(max: 5000), NullableField]
    public ?string $receipt_number;

    public string|TransferReversal|null $source_transfer_reversal;

    #[Length(max: 5000), NullableField]
    public ?string $status;

    public string|TransferReversal|null $transfer_reversal;
}
