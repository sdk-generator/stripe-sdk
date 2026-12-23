<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostPaymentLinksPaymentLinkBodyCustomFields, PostPaymentLinksPaymentLinkBodyLineItems,
    PostPaymentLinksPaymentLinkBodyOptionalItems, PostPaymentLinksPaymentLinkBodyPaymentMethodTypes,
    PostPaymentLinksPaymentLinkBodyShippingOptions, StringMap
};
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\{
    AfterCompletion, AutomaticTax, ConsentCollection, CustomText, InvoiceCreation, PaymentIntentData,
    PhoneNumberCollection, SubscriptionData, TaxIdCollection
};
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\NameCollection\Option1;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodOptions\Option1 as Option12;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\Restrictions\Option1 as Option13;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\ShippingAddressCollection\Option1 as Option14;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\TransferData\Option1 as Option15;
use \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\{
    PostBillingAddressCollection, PostCustomerCreation, PostPaymentMethodCollection, PostSubmitType
};

final class Post extends DTO
{
    public bool $active;

    public AfterCompletion $after_completion;

    public bool $allow_promotion_codes;

    public int|string $application_fee_amount;

    public float|string $application_fee_percent;

    public AutomaticTax $automatic_tax;

    public PostBillingAddressCollection $billing_address_collection;

    public ConsentCollection $consent_collection;

    public PostPaymentLinksPaymentLinkBodyCustomFields|string $custom_fields;

    public CustomText $custom_text;

    public PostCustomerCreation $customer_creation;

    public StringMap $expand;

    public string $inactive_message;

    public InvoiceCreation $invoice_creation;

    public PostPaymentLinksPaymentLinkBodyLineItems $line_items;

    public StringMap $metadata;

    public string|Option1 $name_collection;

    public string $on_behalf_of;

    public PostPaymentLinksPaymentLinkBodyOptionalItems|string $optional_items;

    public PaymentIntentData $payment_intent_data;

    public PostPaymentMethodCollection $payment_method_collection;

    public string|Option12 $payment_method_options;

    public PostPaymentLinksPaymentLinkBodyPaymentMethodTypes|string $payment_method_types;

    public PhoneNumberCollection $phone_number_collection;

    public string|Option13 $restrictions;

    public string|Option14 $shipping_address_collection;

    public PostPaymentLinksPaymentLinkBodyShippingOptions|string $shipping_options;

    public PostSubmitType $submit_type;

    public SubscriptionData $subscription_data;

    public TaxIdCollection $tax_id_collection;

    public string|Option15 $transfer_data;
}
