<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostPaymentLinksPaymentLinkBodyCustomFields, PostPaymentLinksPaymentLinkBodyLineItems,
    PostPaymentLinksPaymentLinkBodyOptionalItems, PostPaymentLinksPaymentLinkBodyPaymentMethodTypes,
    PostPaymentLinksPaymentLinkBodyShippingOptions, StringMap
};
use \StripeSDK\Enums\{BillingAddressCollection, CustomerCreation, PaymentMethodCollection, SubmitType};

final class PostPaymentLinksPaymentLinkBody extends DTO
{
    public bool $active;

    public PostPaymentLinksPaymentLinkBodyAfterCompletion $after_completion;

    public bool $allow_promotion_codes;

    public int|string $application_fee_amount;

    public float|string $application_fee_percent;

    public PostPaymentLinksPaymentLinkBodyAutomaticTax $automatic_tax;

    public BillingAddressCollection $billing_address_collection;

    public PostPaymentLinksPaymentLinkBodyConsentCollection $consent_collection;

    public PostPaymentLinksPaymentLinkBodyCustomFields|string $custom_fields;

    public PostPaymentLinksPaymentLinkBodyCustomText $custom_text;

    public CustomerCreation $customer_creation;

    public StringMap $expand;

    public string $inactive_message;

    public PostPaymentLinksPaymentLinkBodyInvoiceCreation $invoice_creation;

    public PostPaymentLinksPaymentLinkBodyLineItems $line_items;

    public StringMap $metadata;

    public string|PostPaymentLinksPaymentLinkBodyNameCollectionOption1 $name_collection;

    public string $on_behalf_of;

    public PostPaymentLinksPaymentLinkBodyOptionalItems|string $optional_items;

    public PostPaymentLinksPaymentLinkBodyPaymentIntentData $payment_intent_data;

    public PaymentMethodCollection $payment_method_collection;

    public string|PostPaymentLinksPaymentLinkBodyPaymentMethodOptionsOption1 $payment_method_options;

    public PostPaymentLinksPaymentLinkBodyPaymentMethodTypes|string $payment_method_types;

    public PostPaymentLinksPaymentLinkBodyPhoneNumberCollection $phone_number_collection;

    public string|PostPaymentLinksPaymentLinkBodyRestrictionsOption1 $restrictions;

    public string|PostPaymentLinksPaymentLinkBodyShippingAddressCollectionOption1 $shipping_address_collection;

    public PostPaymentLinksPaymentLinkBodyShippingOptions|string $shipping_options;

    public SubmitType $submit_type;

    public PostPaymentLinksPaymentLinkBodySubscriptionData $subscription_data;

    public PostPaymentLinksPaymentLinkBodyTaxIdCollection $tax_id_collection;

    public string|PostPaymentLinksPaymentLinkBodyTransferDataOption1 $transfer_data;
}
