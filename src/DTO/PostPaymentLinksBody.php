<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostPaymentLinksBodyCustomFields, PostPaymentLinksBodyLineItems, PostPaymentLinksBodyOptionalItems,
    PostPaymentLinksBodyPaymentMethodTypes, PostPaymentLinksBodyShippingOptions, StringMap
};
use \StripeSDK\Enums\{BillingAddressCollection, CustomerCreation, PaymentMethodCollection, SubmitType};

final class PostPaymentLinksBody extends DTO
{
    public PostPaymentLinksBodyAfterCompletion $after_completion;

    public bool $allow_promotion_codes;

    public int $application_fee_amount;

    public float $application_fee_percent;

    public PostPaymentLinksBodyAutomaticTax $automatic_tax;

    public BillingAddressCollection $billing_address_collection;

    public PostPaymentLinksBodyConsentCollection $consent_collection;

    public string $currency;

    public PostPaymentLinksBodyCustomFields $custom_fields;

    public PostPaymentLinksBodyCustomText $custom_text;

    public CustomerCreation $customer_creation;

    public StringMap $expand;

    #[Length(max: 500)]
    public string $inactive_message;

    public PostPaymentLinksBodyInvoiceCreation $invoice_creation;

    #[Required]
    public PostPaymentLinksBodyLineItems $line_items;

    public PostPaymentLinksBodyManagedPayments $managed_payments;

    public StringMap $metadata;

    public PostPaymentLinksBodyNameCollection $name_collection;

    public string $on_behalf_of;

    public PostPaymentLinksBodyOptionalItems $optional_items;

    public PostPaymentLinksBodyPaymentIntentData $payment_intent_data;

    public PaymentMethodCollection $payment_method_collection;

    public PostPaymentLinksBodyPaymentMethodOptions $payment_method_options;

    public PostPaymentLinksBodyPaymentMethodTypes $payment_method_types;

    public PostPaymentLinksBodyPhoneNumberCollection $phone_number_collection;

    public PostPaymentLinksBodyRestrictions $restrictions;

    public PostPaymentLinksBodyShippingAddressCollection $shipping_address_collection;

    public PostPaymentLinksBodyShippingOptions $shipping_options;

    public SubmitType $submit_type;

    public PostPaymentLinksBodySubscriptionData $subscription_data;

    public PostPaymentLinksBodyTaxIdCollection $tax_id_collection;

    public PostPaymentLinksBodyTransferData $transfer_data;
}
