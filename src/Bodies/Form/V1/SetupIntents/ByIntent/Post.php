<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\SetupIntents\ByIntent;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'allowed_payment_method_types' => 'nested',
        'excluded_payment_method_types' => 'nested',
        'expand' => 'nested',
        'flow_directions' => 'nested',
        'metadata' => 'nested',
        'payment_method_data' => 'nested',
        'payment_method_options' => 'nested',
    ];

    protected const array VALIDATION = [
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
    public \StripeSDK\Collections\AllowedPaymentMethodTypes\PaymentIntentEnumArray|\SDKGenerator\Runtime\Clear $allowed_payment_method_types;
    /**
     * If present, the SetupIntent's payment method will be attached to the in-context Stripe Account.
     *
     * It can only be used for this Stripe Account’s own money movement flows like InboundTransfer and OutboundTransfers. It cannot be set to true when setting up a PaymentMethod for a Customer, and defaults to false when attaching a PaymentMethod to a Customer.
     */
    public bool $attach_to_self;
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
    public \StripeSDK\Collections\ExcludedPaymentMethodTypesEnumArray|\SDKGenerator\Runtime\Clear $excluded_payment_method_types;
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
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\ByIntentMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * ID of the payment method (a PaymentMethod, Card, or saved Source object) to attach to this SetupIntent. To unset this field to null, pass in an empty string.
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
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\MethodDataDTO $payment_method_data;
    /**
     * Payment method-specific configuration for this SetupIntent.
     */
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\MethodOptionsDTO $payment_method_options;
}
