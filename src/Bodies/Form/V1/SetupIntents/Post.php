<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\SetupIntents;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'allowed_payment_method_types' => 'nested',
        'automatic_payment_methods' => 'nested',
        'excluded_payment_method_types' => 'nested',
        'expand' => 'nested',
        'flow_directions' => 'nested',
        'mandate_data' => 'nested',
        'metadata' => 'deepObject',
        'payment_method_data' => 'nested',
        'payment_method_options' => 'nested',
        'single_use' => 'nested',
    ];

    protected const array VALIDATION = [
        'confirmation_token' => [
            'maxLength' => 5000,
        ],
        'customer' => [
            'maxLength' => 5000,
        ],
        'customer_account' => [
            'maxLength' => 5000,
        ],
        'description' => [
            'maxLength' => 1000,
        ],
        'payment_method' => [
            'maxLength' => 5000,
        ],
        'payment_method_configuration' => [
            'maxLength' => 100,
        ],
    ];

    /**
     * The list of payment method types to allow for this SetupIntent. Stripe will only use methods in this list when determining the payment methods to offer. A list of valid payment method types can be found [here](https://docs.stripe.com/api/payment_methods/object#payment_method_object-type).
     */
    public \StripeSDK\Collections\AllowedPaymentMethodTypes\PaymentIntentEnumArray $allowed_payment_method_types;
    /**
     * If present, the SetupIntent's payment method will be attached to the in-context Stripe Account.
     *
     * It can only be used for this Stripe Account’s own money movement flows like InboundTransfer and OutboundTransfers. It cannot be set to true when setting up a PaymentMethod for a Customer, and defaults to false when attaching a PaymentMethod to a Customer.
     */
    public bool $attach_to_self;
    /**
     * When you enable this parameter, this SetupIntent accepts payment methods that you enable in the Dashboard and that are compatible with its other parameters.
     */
    public \StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodsDTO $automatic_payment_methods;
    /**
     * Set to `true` to attempt to confirm this SetupIntent immediately. This parameter defaults to `false`. If a card is the attached payment method, you can provide a `return_url` in case further authentication is necessary.
     */
    public bool $confirm;
    /**
     * ID of the ConfirmationToken used to confirm this SetupIntent.
     *
     * If the provided ConfirmationToken contains properties that are also being provided in this request, such as `payment_method`, then the values in this request will take precedence.
     */
    public string $confirmation_token {
        set {
            $this->assigning('confirmation_token', $value);
            $this->confirmation_token = $value;
        }
    }
    /**
     * ID of the Customer this SetupIntent belongs to, if one exists.
     *
     * If present, the SetupIntent's payment method will be attached to the Customer on successful setup. Payment methods attached to other Customers cannot be used with this SetupIntent.
     */
    public string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    /**
     * ID of the Account this SetupIntent belongs to, if one exists.
     *
     * If present, the SetupIntent's payment method will be attached to the Account on successful setup. Payment methods attached to other Accounts cannot be used with this SetupIntent.
     */
    public string $customer_account {
        set {
            $this->assigning('customer_account', $value);
            $this->customer_account = $value;
        }
    }
    /**
     * An arbitrary string attached to the object. Often useful for displaying to users.
     */
    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    /**
     * The list of payment method types to exclude from use with this SetupIntent.
     */
    public \StripeSDK\Collections\ExcludedPaymentMethodTypesEnumArray $excluded_payment_method_types;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Indicates the directions of money movement for which this payment method is intended to be used.
     *
     * Include `inbound` if you intend to use the payment method as the origin to pull funds from. Include `outbound` if you intend to use the payment method as the destination to send funds to. You can include both if you intend to use the payment method for both purposes.
     */
    public \StripeSDK\Collections\FlowDirectionsEnumArray $flow_directions;
    /**
     * This hash contains details about the mandate to create. This parameter can only be used with [`confirm=true`](https://docs.stripe.com/api/setup_intents/create#create_setup_intent-confirm).
     */
    public \StripeSDK\DTOs\V1\SetupIntents\Post\MandateDataDTO|\SDKGenerator\Runtime\Clear $mandate_data;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\SetupIntents\Post\SetupIntentsMetadataMap $metadata;
    /**
     * The Stripe account ID created for this SetupIntent.
     */
    public string $on_behalf_of;
    /**
     * ID of the payment method (a PaymentMethod, Card, or saved Source object) to attach to this SetupIntent.
     */
    public string $payment_method {
        set {
            $this->assigning('payment_method', $value);
            $this->payment_method = $value;
        }
    }
    /**
     * The ID of the [payment method configuration](https://docs.stripe.com/api/payment_method_configurations) to use with this SetupIntent.
     */
    public string $payment_method_configuration {
        set {
            $this->assigning('payment_method_configuration', $value);
            $this->payment_method_configuration = $value;
        }
    }
    /**
     * When included, this hash creates a PaymentMethod that is set as the [`payment_method`](https://docs.stripe.com/api/setup_intents/object#setup_intent_object-payment_method)
     * value in the SetupIntent.
     */
    public \StripeSDK\DTOs\V1\SetupIntents\Post\MethodDataDTO $payment_method_data;
    /**
     * Payment method-specific configuration for this SetupIntent.
     */
    public \StripeSDK\DTOs\V1\SetupIntents\Post\MethodOptionsDTO $payment_method_options;
    /**
     * The URL to redirect your customer back to after they authenticate or cancel their payment on the payment method's app or site. To redirect to a mobile application, you can alternatively supply an application URI scheme. This parameter can only be used with [`confirm=true`](https://docs.stripe.com/api/setup_intents/create#create_setup_intent-confirm).
     */
    public string $return_url;
    /**
     * If you populate this hash, this SetupIntent generates a `single_use` mandate after successful completion.
     *
     * Single-use mandates are only valid for the following payment methods: `acss_debit`, `alipay`, `au_becs_debit`, `bacs_debit`, `bancontact`, `boleto`, `ideal`, `link`, `sepa_debit`, and `us_bank_account`.
     */
    public \StripeSDK\DTOs\V1\SetupIntents\Post\SingleUseDTO $single_use;
    /**
     * Indicates how the payment method is intended to be used in the future. If not provided, this value defaults to `off_session`.
     */
    public \StripeSDK\Enums\SetupFutureUsage\ConfirmationTokenEnum $usage;
    /**
     * Set to `true` when confirming server-side and using Stripe.js, iOS, or Android client-side SDKs to handle the next actions.
     */
    public bool $use_stripe_sdk;
}
