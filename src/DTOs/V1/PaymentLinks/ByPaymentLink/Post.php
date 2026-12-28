<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\PaymentLinks\ByPaymentLink\Post\{
    CustomFields, LineItems, OptionalItems, PaymentMethodTypes, ShippingOptions
};
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\{
    AfterCompletion, AutomaticTax, ConsentCollection, CustomText, InvoiceCreation, PaymentIntentData,
    PhoneNumberCollection, SubscriptionData, TaxIdCollection
};
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\NameCollection\Option1;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodOptions\Option1 as PaymentMethodOptionsOption1;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\Restrictions\Option1 as RestrictionsOption1;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\ShippingAddressCollection\Option1 as ShippingAddressCollectionOption1;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\TransferData\Option1 as TransferDataOption1;
use \StripeSDK\Enums\Checkout\{
    SessionBillingAddressCollection, SessionCustomerCreation, SessionPaymentMethodCollection, SessionSubmitType
};

final class Post extends DTO
{
    public bool $active;

    public AfterCompletion $after_completion;

    public bool $allow_promotion_codes;

    public int|string $application_fee_amount;

    public float|string $application_fee_percent;

    public AutomaticTax $automatic_tax;

    public SessionBillingAddressCollection $billing_address_collection;

    public ConsentCollection $consent_collection;

    public CustomFields|string $custom_fields;

    public CustomText $custom_text;

    public SessionCustomerCreation $customer_creation;

    public StringMap $expand;

    public string $inactive_message;

    public InvoiceCreation $invoice_creation;

    public LineItems $line_items;

    public StringMap $metadata;

    public string|Option1 $name_collection;

    public string $on_behalf_of;

    public OptionalItems|string $optional_items;

    public PaymentIntentData $payment_intent_data;

    public SessionPaymentMethodCollection $payment_method_collection;

    public string|PaymentMethodOptionsOption1 $payment_method_options;

    public PaymentMethodTypes|string $payment_method_types;

    public PhoneNumberCollection $phone_number_collection;

    public string|RestrictionsOption1 $restrictions;

    public string|ShippingAddressCollectionOption1 $shipping_address_collection;

    public ShippingOptions|string $shipping_options;

    public SessionSubmitType $submit_type;

    public SubscriptionData $subscription_data;

    public TaxIdCollection $tax_id_collection;

    public string|TransferDataOption1 $transfer_data;
}
