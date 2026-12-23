<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostPaymentLinksBodyCustomFields, PostPaymentLinksBodyLineItems, PostPaymentLinksBodyOptionalItems,
    PostPaymentLinksBodyPaymentMethodTypes, PostPaymentLinksBodyShippingOptions, StringMap
};
use \StripeSDK\DTOs\V1\PaymentLinks\Post\{
    AfterCompletion, AutomaticTax, ConsentCollection, CustomText, InvoiceCreation, ManagedPayments, NameCollection,
    PaymentIntentData, PaymentMethodOptions, PhoneNumberCollection, Restrictions, ShippingAddressCollection,
    SubscriptionData, TaxIdCollection, TransferData
};
use \StripeSDK\Enums\V1\PaymentLinks\{
    PostBillingAddressCollection, PostCustomerCreation, PostPaymentMethodCollection, PostSubmitType
};

final class Post extends DTO
{
    public AfterCompletion $after_completion;

    public bool $allow_promotion_codes;

    public int $application_fee_amount;

    public float $application_fee_percent;

    public AutomaticTax $automatic_tax;

    public PostBillingAddressCollection $billing_address_collection;

    public ConsentCollection $consent_collection;

    public string $currency;

    public PostPaymentLinksBodyCustomFields $custom_fields;

    public CustomText $custom_text;

    public PostCustomerCreation $customer_creation;

    public StringMap $expand;

    #[Length(max: 500)]
    public string $inactive_message;

    public InvoiceCreation $invoice_creation;

    #[Required]
    public PostPaymentLinksBodyLineItems $line_items;

    public ManagedPayments $managed_payments;

    public StringMap $metadata;

    public NameCollection $name_collection;

    public string $on_behalf_of;

    public PostPaymentLinksBodyOptionalItems $optional_items;

    public PaymentIntentData $payment_intent_data;

    public PostPaymentMethodCollection $payment_method_collection;

    public PaymentMethodOptions $payment_method_options;

    public PostPaymentLinksBodyPaymentMethodTypes $payment_method_types;

    public PhoneNumberCollection $phone_number_collection;

    public Restrictions $restrictions;

    public ShippingAddressCollection $shipping_address_collection;

    public PostPaymentLinksBodyShippingOptions $shipping_options;

    public PostSubmitType $submit_type;

    public SubscriptionData $subscription_data;

    public TaxIdCollection $tax_id_collection;

    public TransferData $transfer_data;
}
