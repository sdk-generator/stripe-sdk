<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\PaymentIntents\Post\{AllowedPaymentMethodTypes, ExcludedPaymentMethodTypes};
use \StripeSDK\DTOs\V1\PaymentIntents\Post\{
    AmountDetails, AutomaticPaymentMethods, Hooks, PaymentDetails, PaymentMethodData, PaymentMethodOptions,
    RadarOptions, Shipping, TransferData
};
use \StripeSDK\DTOs\V1\PaymentIntents\Post\MandateData\Option1;
use \StripeSDK\Enums\{ConfirmationTokenSetupFutureUsage, PaymentIntentCaptureMethod, PaymentIntentConfirmationMethod};

final class Post extends DTO
{
    public AllowedPaymentMethodTypes $allowed_payment_method_types;

    #[Required]
    public int $amount;

    public AmountDetails $amount_details;

    public int $application_fee_amount;

    public AutomaticPaymentMethods $automatic_payment_methods;

    public PaymentIntentCaptureMethod $capture_method;

    public bool $confirm;

    public PaymentIntentConfirmationMethod $confirmation_method;

    #[Length(max: 5000)]
    public string $confirmation_token;

    #[Required]
    public string $currency;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 1000)]
    public string $description;

    public bool $error_on_requires_action;

    public ExcludedPaymentMethodTypes $excluded_payment_method_types;

    public StringMap $expand;

    public Hooks $hooks;

    #[Length(max: 5000)]
    public string $mandate;

    public string|Option1 $mandate_data;

    public StringMap $metadata;

    public bool|string $off_session;

    public string $on_behalf_of;

    public PaymentDetails $payment_details;

    #[Length(max: 5000)]
    public string $payment_method;

    #[Length(max: 100)]
    public string $payment_method_configuration;

    public PaymentMethodData $payment_method_data;

    public PaymentMethodOptions $payment_method_options;

    public RadarOptions $radar_options;

    public string $receipt_email;

    public string $return_url;

    public ConfirmationTokenSetupFutureUsage $setup_future_usage;

    public Shipping $shipping;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix;

    public TransferData $transfer_data;

    public string $transfer_group;

    public bool $use_stripe_sdk;
}
