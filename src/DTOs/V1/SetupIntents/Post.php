<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostSetupIntentsBodyAllowedPaymentMethodTypes, PostSetupIntentsBodyExcludedPaymentMethodTypes,
    PostSetupIntentsBodyFlowDirections, StringMap
};
use \StripeSDK\DTOs\V1\SetupIntents\Post\{AutomaticPaymentMethods, PaymentMethodData, PaymentMethodOptions, SingleUse};
use \StripeSDK\DTOs\V1\SetupIntents\Post\MandateData\Option1;
use \StripeSDK\Enums\V1\SetupIntents\PostUsage;

final class Post extends DTO
{
    public PostSetupIntentsBodyAllowedPaymentMethodTypes $allowed_payment_method_types;

    public bool $attach_to_self;

    public AutomaticPaymentMethods $automatic_payment_methods;

    public bool $confirm;

    #[Length(max: 5000)]
    public string $confirmation_token;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 1000)]
    public string $description;

    public PostSetupIntentsBodyExcludedPaymentMethodTypes $excluded_payment_method_types;

    public StringMap $expand;

    public PostSetupIntentsBodyFlowDirections $flow_directions;

    public string|Option1 $mandate_data;

    public StringMap $metadata;

    public string $on_behalf_of;

    #[Length(max: 5000)]
    public string $payment_method;

    #[Length(max: 100)]
    public string $payment_method_configuration;

    public PaymentMethodData $payment_method_data;

    public PaymentMethodOptions $payment_method_options;

    public string $return_url;

    public SingleUse $single_use;

    public PostUsage $usage;

    public bool $use_stripe_sdk;
}
