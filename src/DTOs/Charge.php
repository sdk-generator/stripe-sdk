<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\Charge\Refunds;
use \StripeSDK\Enums\BankConnectionsResourceBalanceRefreshStatus;

final class Charge extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public int $amount_captured;

    #[Required]
    public int $amount_refunded;

    public string|Application|null $application;

    public string|ApplicationFee|null $application_fee;

    public ?int $application_fee_amount;

    public string|BalanceTransaction|null $balance_transaction;

    #[Required]
    public BillingDetails $billing_details;

    #[Length(max: 5000), NullableField]
    public ?string $calculated_statement_descriptor;

    #[Required]
    public bool $captured;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class)]
    public string|Customer|DeletedCustomer|null $customer;

    #[Length(max: 40000), NullableField]
    public ?string $description;

    #[Required]
    public bool $disputed;

    public string|BalanceTransaction|null $failure_balance_transaction;

    #[Length(max: 5000), NullableField]
    public ?string $failure_code;

    #[Length(max: 5000), NullableField]
    public ?string $failure_message;

    public ?ChargeFraudDetails $fraud_details;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'charge';

    public string|Account|null $on_behalf_of;

    public ?ChargeOutcome $outcome;

    #[Required]
    public bool $paid;

    public string|PaymentIntent|null $payment_intent;

    #[Length(max: 5000), NullableField]
    public ?string $payment_method;

    public ?PaymentMethodDetails $payment_method_details;

    public PaymentFlowsPaymentIntentPresentmentDetails $presentment_details;

    public RadarRadarOptions $radar_options;

    #[Length(max: 5000), NullableField]
    public ?string $receipt_email;

    #[Length(max: 5000), NullableField]
    public ?string $receipt_number;

    #[Length(max: 5000), NullableField]
    public ?string $receipt_url;

    #[Required]
    public bool $refunded;

    public ?Refunds $refunds;

    public string|Review|null $review;

    public ?Shipping $shipping;

    public string|Transfer|null $source_transfer;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor_suffix;

    #[Required]
    public BankConnectionsResourceBalanceRefreshStatus $status;

    public string|Transfer $transfer;

    public ?ChargeTransferData $transfer_data;

    #[Length(max: 5000), NullableField]
    public ?string $transfer_group;
}
