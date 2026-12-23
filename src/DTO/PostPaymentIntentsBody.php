<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostPaymentIntentsBodyAllowedPaymentMethodTypes, PostPaymentIntentsBodyExcludedPaymentMethodTypes, StringMap
};
use \StripeSDK\Enums\{CaptureMethod2, ConfirmationMethod, SetupFutureUsage4};

final class PostPaymentIntentsBody extends DTO
{
    public PostPaymentIntentsBodyAllowedPaymentMethodTypes $allowed_payment_method_types;

    #[Required]
    public int $amount;

    public PostPaymentIntentsBodyAmountDetails $amount_details;

    public int $application_fee_amount;

    public PostPaymentIntentsBodyAutomaticPaymentMethods $automatic_payment_methods;

    public CaptureMethod2 $capture_method;

    public bool $confirm;

    public ConfirmationMethod $confirmation_method;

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

    public PostPaymentIntentsBodyExcludedPaymentMethodTypes $excluded_payment_method_types;

    public StringMap $expand;

    public PostPaymentIntentsBodyHooks $hooks;

    #[Length(max: 5000)]
    public string $mandate;

    public string|PostPaymentIntentsBodyMandateDataOption1 $mandate_data;

    public StringMap $metadata;

    public bool|string $off_session;

    public string $on_behalf_of;

    public PostPaymentIntentsBodyPaymentDetails $payment_details;

    #[Length(max: 5000)]
    public string $payment_method;

    #[Length(max: 100)]
    public string $payment_method_configuration;

    public PostPaymentIntentsBodyPaymentMethodData $payment_method_data;

    public PostPaymentIntentsBodyPaymentMethodOptions $payment_method_options;

    public PostPaymentIntentsBodyRadarOptions $radar_options;

    public string $receipt_email;

    public string $return_url;

    public SetupFutureUsage4 $setup_future_usage;

    public PostPaymentIntentsBodyShipping $shipping;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix;

    public PostPaymentIntentsBodyTransferData $transfer_data;

    public string $transfer_group;

    public bool $use_stripe_sdk;
}
