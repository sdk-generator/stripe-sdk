<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PaymentLinksResourceCustomFieldsArray, PaymentLinksResourceOptionalItemArray,
    PaymentLinksResourceShippingOptionArray, StringMap
};
use \StripeSDK\Collections\PaymentLink\PaymentMethodTypes;
use \StripeSDK\DTOs\PaymentLink\LineItems;
use \StripeSDK\Enums\Checkout\{
    SessionBillingAddressCollection, SessionCustomerCreation, SessionPaymentMethodCollection, SessionSubmitType
};

final class PaymentLink extends DTO
{
    #[Required]
    public bool $active;

    #[Required]
    public PaymentLinksResourceAfterCompletion $after_completion;

    #[Required]
    public bool $allow_promotion_codes;

    #[Discriminator('deleted', ['true' => DeletedApplication::class], whenMissing: Application::class)]
    public string|Application|DeletedApplication|null $application;

    public ?int $application_fee_amount;

    public ?float $application_fee_percent;

    #[Required]
    public PaymentLinksResourceAutomaticTax $automatic_tax;

    #[Required]
    public SessionBillingAddressCollection $billing_address_collection;

    public ?PaymentLinksResourceConsentCollection $consent_collection;

    #[Required]
    public string $currency;

    #[Required]
    public PaymentLinksResourceCustomFieldsArray $custom_fields;

    #[Required]
    public PaymentLinksResourceCustomText $custom_text;

    #[Required]
    public SessionCustomerCreation $customer_creation;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 5000), NullableField]
    public ?string $inactive_message;

    public ?PaymentLinksResourceInvoiceCreation $invoice_creation;

    public LineItems $line_items;

    #[Required]
    public bool $livemode;

    public ?PaymentPagesCheckoutSessionManagedPayments $managed_payments;

    #[Required]
    public StringMap $metadata;

    public PaymentLinksResourceNameCollection $name_collection;

    #[Wire('object')]
    public const string OBJECT = 'payment_link';

    public string|Account|null $on_behalf_of;

    public ?PaymentLinksResourceOptionalItemArray $optional_items;

    public ?PaymentLinksResourcePaymentIntentData $payment_intent_data;

    #[Required]
    public SessionPaymentMethodCollection $payment_method_collection;

    public ?PaymentLinksResourcePaymentMethodOptions $payment_method_options;

    public ?PaymentMethodTypes $payment_method_types;

    #[Required]
    public PaymentLinksResourcePhoneNumberCollection $phone_number_collection;

    public ?PaymentLinksResourceRestrictions $restrictions;

    public ?PaymentLinksResourceShippingAddressCollection $shipping_address_collection;

    #[Required]
    public PaymentLinksResourceShippingOptionArray $shipping_options;

    #[Required]
    public SessionSubmitType $submit_type;

    public ?PaymentLinksResourceSubscriptionData $subscription_data;

    #[Required]
    public PaymentLinksResourceTaxIdCollection $tax_id_collection;

    public ?PaymentLinksResourceTransferData $transfer_data;

    #[Required, Length(max: 5000)]
    public string $url;
}
