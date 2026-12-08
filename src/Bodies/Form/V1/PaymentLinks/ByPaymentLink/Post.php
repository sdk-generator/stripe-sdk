<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\PaymentLinks\ByPaymentLink;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'after_completion' => 'nested',
        'application_fee_amount' => 'nested',
        'application_fee_percent' => 'nested',
        'automatic_tax' => 'nested',
        'consent_collection' => 'nested',
        'custom_fields' => 'nested',
        'custom_text' => 'nested',
        'expand' => 'nested',
        'inactive_message' => 'nested',
        'invoice_creation' => 'nested',
        'line_items' => 'nested',
        'metadata' => 'deepObject',
        'name_collection' => 'nested',
        'on_behalf_of' => 'nested',
        'optional_items' => 'nested',
        'payment_intent_data' => 'nested',
        'payment_method_options' => 'nested',
        'payment_method_types' => 'nested',
        'phone_number_collection' => 'nested',
        'restrictions' => 'nested',
        'shipping_address_collection' => 'nested',
        'shipping_options' => 'nested',
        'subscription_data' => 'nested',
        'tax_id_collection' => 'nested',
        'transfer_data' => 'nested',
    ];

    /**
     * Whether the payment link's `url` is active. If `false`, customers visiting the URL will be shown a page saying that the link has been deactivated.
     */
    public bool $active;
    /**
     * Behavior after the purchase is complete.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\AfterCompletionDTO $after_completion;
    /**
     * Enables user redeemable promotion codes.
     */
    public bool $allow_promotion_codes;
    /**
     * The amount of the application fee (if any) that will be requested to be applied to the payment and transferred to the application owner's Stripe account. Can only be applied when there are no line items with recurring prices.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\FeeAmountDTO $application_fee_amount;
    /**
     * A non-negative decimal between 0 and 100, with at most two decimal places. This represents the percentage of the subscription invoice total that will be transferred to the application owner's Stripe account. There must be at least 1 line item with a recurring price to use this field.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\FeePercentDTO $application_fee_percent;
    /**
     * Configuration for automatic tax collection.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\AutomaticTaxDTO $automatic_tax;
    /**
     * Configuration for collecting the customer's billing address. Defaults to `auto`.
     */
    public \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\AddressCollectionEnum $billing_address_collection;
    /**
     * Configure fields to gather active consent from customers.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\ConsentCollectionDTO $consent_collection;
    /**
     * Collect additional information from your customer using custom fields. Up to 3 fields are supported. You can't set this parameter if `ui_mode` is `elements`.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomFieldsDTO $custom_fields;
    /**
     * Display additional text for your customers using custom text. You can't set this parameter if `ui_mode` is `elements`.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\CustomTextDTO $custom_text;
    /**
     * Configures whether [checkout sessions](https://docs.stripe.com/api/checkout/sessions) created by this payment link create a [Customer](https://docs.stripe.com/api/customers).
     */
    public \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\CustomerCreationEnum $customer_creation;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection $expand;
    /**
     * The custom message to be displayed to a customer when a payment link is no longer active.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InactiveMessageDTO $inactive_message;
    /**
     * Generate a post-purchase Invoice for one-time payments.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\InvoiceCreationDTO $invoice_creation;
    /**
     * The line items representing what is being sold. Each line item represents an item being sold. Up to 20 line items are supported.
     */
    public \StripeSDK\Collections\V1\PaymentLinks\ByPaymentLink\Post\LineItemsCollection $line_items;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`. Metadata associated with this Payment Link will automatically be copied to [checkout sessions](https://docs.stripe.com/api/checkout/sessions) created by this payment link.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\ByPaymentLinkMetadataMap $metadata;
    /**
     * Controls settings applied for collecting the customer's name.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\NameCollectionDTO $name_collection;
    /**
     * The account on behalf of which to charge.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\OnBehalfDTO $on_behalf_of;
    /**
     * A list of optional items the customer can add to their order at checkout. Use this parameter to pass one-time or recurring [Prices](https://docs.stripe.com/api/prices).
     * There is a maximum of 10 optional items allowed on a payment link, and the existing limits on the number of line items allowed on a payment link apply to the combined number of line items and optional items.
     * There is a maximum of 20 combined line items and optional items.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\OptionalItemsDTO $optional_items;
    /**
     * A subset of parameters to be passed to PaymentIntent creation for Checkout Sessions in `payment` mode.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\IntentDataDTO $payment_intent_data;
    /**
     * Specify whether Checkout should collect a payment method. When set to `if_required`, Checkout will not collect a payment method when the total due for the session is 0.This may occur if the Checkout Session includes a free trial or a discount.
     *
     * Can only be set in `subscription` mode. Defaults to `always`.
     *
     * If you'd like information on how to collect a payment method outside of Checkout, read the guide on [configuring subscriptions with a free trial](https://docs.stripe.com/payments/checkout/free-trials).
     */
    public \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\MethodCollectionEnum $payment_method_collection;
    /**
     * Payment-method-specific configuration.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\MethodOptionsDTO $payment_method_options;
    /**
     * The list of payment method types that customers can use. Pass an empty string to enable dynamic payment methods that use your [payment method settings](https://dashboard.stripe.com/settings/payment_methods).
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\MethodTypesDTO $payment_method_types;
    /**
     * Controls phone number collection settings during checkout.
     *
     * We recommend that you review your privacy policy and check with your legal contacts.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\NumberCollectionDTO $phone_number_collection;
    /**
     * Settings that restrict the usage of a payment link.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\ByPaymentLinkRestrictionsDTO $restrictions;
    /**
     * Configuration for collecting the customer's shipping address.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\AddressCollectionDTO $shipping_address_collection;
    /**
     * The shipping rate options to apply to [checkout sessions](https://docs.stripe.com/api/checkout/sessions) created by this payment link.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\ShippingOptionsDTO $shipping_options;
    /**
     * Describes the type of transaction being performed in order to customize relevant text on the page, such as the submit button. Changing this value will also affect the hostname in the [url](https://docs.stripe.com/api/payment_links/payment_links/object#url) property (example: `donate.stripe.com`).
     */
    public \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\SubmitTypeEnum $submit_type;
    /**
     * When creating a subscription, the specified configuration data will be used. There must be at least one line item with a recurring price to use `subscription_data`.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\SubscriptionDataDTO $subscription_data;
    /**
     * Controls tax ID collection during checkout.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\IdCollectionDTO $tax_id_collection;
    /**
     * The account (if any) the payments will be attributed to for tax reporting, and where funds from each payment will be transferred to.
     */
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\TransferDataDTO $transfer_data;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'active' => is_bool($value) ? $this->active = $value : parent::assignMember($name, $value),
            'allow_promotion_codes' => is_bool($value) ? $this->allow_promotion_codes = $value : parent::assignMember($name, $value),
            'billing_address_collection' => is_string($value) ? $this->billing_address_collection = \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\AddressCollectionEnum::from($value) : parent::assignMember($name, $value),
            'customer_creation' => is_string($value) ? $this->customer_creation = \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\CustomerCreationEnum::from($value) : parent::assignMember($name, $value),
            'expand' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => is_string($item)) ? $this->expand = new \StripeSDK\Collections\Account\CapabilityFutureRequirements\CurrentlyDueCollection($value) : parent::assignMember($name, $value),
            'payment_method_collection' => is_string($value) ? $this->payment_method_collection = \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\MethodCollectionEnum::from($value) : parent::assignMember($name, $value),
            'submit_type' => is_string($value) ? $this->submit_type = \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\SubmitTypeEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
