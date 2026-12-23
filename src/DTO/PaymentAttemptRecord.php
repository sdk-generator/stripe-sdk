<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{ReportedBy, SetupFutureUsage4};

final class PaymentAttemptRecord extends DTO
{
    #[Required]
    public PaymentsPrimitivesPaymentRecordsResourceAmount $amount;

    #[Required]
    public PaymentsPrimitivesPaymentRecordsResourceAmount $amount_authorized;

    #[Required]
    public PaymentsPrimitivesPaymentRecordsResourceAmount $amount_canceled;

    #[Required]
    public PaymentsPrimitivesPaymentRecordsResourceAmount $amount_failed;

    #[Required]
    public PaymentsPrimitivesPaymentRecordsResourceAmount $amount_guaranteed;

    #[Required]
    public PaymentsPrimitivesPaymentRecordsResourceAmount $amount_refunded;

    #[Required]
    public PaymentsPrimitivesPaymentRecordsResourceAmount $amount_requested;

    #[Length(max: 5000), NullableField]
    public ?string $application;

    #[Required]
    public int $created;

    public ?PaymentsPrimitivesPaymentRecordsResourceCustomerDetails $customer_details;

    public ?SetupFutureUsage4 $customer_presence;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'payment_attempt_record';

    public ?PaymentsPrimitivesPaymentRecordsResourcePaymentMethodDetails $payment_method_details;

    #[Length(max: 5000), NullableField]
    public ?string $payment_record;

    #[Required]
    public PaymentsPrimitivesPaymentRecordsResourceProcessorDetails $processor_details;

    #[Required]
    public ReportedBy $reported_by;

    public ?PaymentsPrimitivesPaymentRecordsResourceShippingDetails $shipping_details;
}
