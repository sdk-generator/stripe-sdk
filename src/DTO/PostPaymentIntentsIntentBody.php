<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostPaymentIntentsIntentBodyAllowedPaymentMethodTypes, PostPaymentIntentsIntentBodyExcludedPaymentMethodTypes,
    StringMap
};
use \StripeSDK\Enums\{CaptureMethod2, SetupFutureUsage5};

final class PostPaymentIntentsIntentBody extends DTO
{
    public PostPaymentIntentsIntentBodyAllowedPaymentMethodTypes $allowed_payment_method_types;

    public int $amount;

    public string|PostPaymentIntentsIntentBodyAmountDetailsOption1 $amount_details;

    public int|string $application_fee_amount;

    public CaptureMethod2 $capture_method;

    public string $currency;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 1000)]
    public string $description;

    public PostPaymentIntentsIntentBodyExcludedPaymentMethodTypes|string $excluded_payment_method_types;

    public StringMap $expand;

    public PostPaymentIntentsIntentBodyHooks $hooks;

    public string|stdClass $metadata;

    public string|PostPaymentIntentsIntentBodyPaymentDetailsOption1 $payment_details;

    #[Length(max: 5000)]
    public string $payment_method;

    #[Length(max: 100)]
    public string $payment_method_configuration;

    public PostPaymentIntentsIntentBodyPaymentMethodData $payment_method_data;

    public PostPaymentIntentsIntentBodyPaymentMethodOptions $payment_method_options;

    public string $receipt_email;

    public SetupFutureUsage5 $setup_future_usage;

    public string|PostPaymentIntentsIntentBodyShippingOption1 $shipping;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix;

    public PostPaymentIntentsIntentBodyTransferData $transfer_data;

    public string $transfer_group;
}
