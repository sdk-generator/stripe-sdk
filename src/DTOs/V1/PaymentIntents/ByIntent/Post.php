<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\PaymentIntents\ByIntent\Post\{AllowedPaymentMethodTypes, ExcludedPaymentMethodTypes};
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\{Hooks, PaymentMethodData, PaymentMethodOptions, TransferData};
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\AmountDetails\Option1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\PaymentDetails\Option1 as PaymentDetailsOption1;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\Shipping\Option1 as ShippingOption1;
use \StripeSDK\Enums\PaymentIntentCaptureMethod;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\PostSetupFutureUsage;

final class Post extends DTO
{
    public AllowedPaymentMethodTypes $allowed_payment_method_types;

    public int $amount;

    public string|Option1 $amount_details;

    public int|string $application_fee_amount;

    public PaymentIntentCaptureMethod $capture_method;

    public string $currency;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 1000)]
    public string $description;

    public ExcludedPaymentMethodTypes|string $excluded_payment_method_types;

    public StringMap $expand;

    public Hooks $hooks;

    public string|stdClass $metadata;

    public string|PaymentDetailsOption1 $payment_details;

    #[Length(max: 5000)]
    public string $payment_method;

    #[Length(max: 100)]
    public string $payment_method_configuration;

    public PaymentMethodData $payment_method_data;

    public PaymentMethodOptions $payment_method_options;

    public string $receipt_email;

    public PostSetupFutureUsage $setup_future_usage;

    public string|ShippingOption1 $shipping;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix;

    public TransferData $transfer_data;

    public string $transfer_group;
}
