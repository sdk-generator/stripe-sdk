<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Checkout;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PaymentPagesCheckoutSessionCustomFieldsArray, PaymentPagesCheckoutSessionDiscountArray,
    PaymentPagesCheckoutSessionOptionalItemArray, PaymentPagesCheckoutSessionShippingOptionArray, StringMap, Strings
};
use \StripeSDK\DTOs\{
    CheckoutSessionPaymentMethodOptions, CheckoutSessionWalletOptions, Customer, DeletedCustomer, Invoice,
    PaymentFlowsPaymentIntentPresentmentDetails, PaymentIntent, PaymentLink,
    PaymentMethodConfigBizPaymentMethodConfigurationDetails, PaymentPagesCheckoutSessionAdaptivePricing,
    PaymentPagesCheckoutSessionAfterExpiration, PaymentPagesCheckoutSessionAutomaticTax,
    PaymentPagesCheckoutSessionBrandingSettings, PaymentPagesCheckoutSessionCollectedInformation,
    PaymentPagesCheckoutSessionConsent, PaymentPagesCheckoutSessionConsentCollection,
    PaymentPagesCheckoutSessionCurrencyConversion, PaymentPagesCheckoutSessionCustomText,
    PaymentPagesCheckoutSessionCustomerDetails, PaymentPagesCheckoutSessionInvoiceCreation,
    PaymentPagesCheckoutSessionManagedPayments, PaymentPagesCheckoutSessionNameCollection,
    PaymentPagesCheckoutSessionPermissions, PaymentPagesCheckoutSessionPhoneNumberCollection,
    PaymentPagesCheckoutSessionSavedPaymentMethodOptions, PaymentPagesCheckoutSessionShippingAddressCollection,
    PaymentPagesCheckoutSessionShippingCost, PaymentPagesCheckoutSessionTaxIdCollection,
    PaymentPagesCheckoutSessionTotalDetails, SetupIntent, Subscription
};
use \StripeSDK\DTOs\Checkout\Session\LineItems;
use \StripeSDK\Enums\Checkout\{
    SessionBillingAddressCollection, SessionCustomerCreation, SessionLocale, SessionMode, SessionOriginContext,
    SessionPaymentMethodCollection, SessionPaymentStatus, SessionRedirectOnCompletion, SessionStatus, SessionSubmitType,
    SessionUiMode
};

final class Session extends DTO
{
    public ?PaymentPagesCheckoutSessionAdaptivePricing $adaptive_pricing;

    public ?PaymentPagesCheckoutSessionAfterExpiration $after_expiration;

    public ?bool $allow_promotion_codes;

    public ?Strings $allowed_payment_method_types;

    public ?int $amount_subtotal;

    public ?int $amount_total;

    #[Required]
    public PaymentPagesCheckoutSessionAutomaticTax $automatic_tax;

    public ?SessionBillingAddressCollection $billing_address_collection;

    public PaymentPagesCheckoutSessionBrandingSettings $branding_settings;

    #[Length(max: 5000), NullableField]
    public ?string $cancel_url;

    #[Length(max: 5000), NullableField]
    public ?string $client_reference_id;

    #[Length(max: 5000), NullableField]
    public ?string $client_secret;

    public ?PaymentPagesCheckoutSessionCollectedInformation $collected_information;

    public ?PaymentPagesCheckoutSessionConsent $consent;

    public ?PaymentPagesCheckoutSessionConsentCollection $consent_collection;

    #[Required]
    public int $created;

    public ?string $currency;

    public ?PaymentPagesCheckoutSessionCurrencyConversion $currency_conversion;

    #[Required]
    public PaymentPagesCheckoutSessionCustomFieldsArray $custom_fields;

    #[Required]
    public PaymentPagesCheckoutSessionCustomText $custom_text;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class)]
    public string|Customer|DeletedCustomer|null $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    public ?SessionCustomerCreation $customer_creation;

    public ?PaymentPagesCheckoutSessionCustomerDetails $customer_details;

    #[Length(max: 5000), NullableField]
    public ?string $customer_email;

    public ?PaymentPagesCheckoutSessionDiscountArray $discounts;

    public Strings $excluded_payment_method_types;

    #[Required]
    public int $expires_at;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 5000), NullableField]
    public ?string $integration_identifier;

    public string|Invoice|null $invoice;

    public ?PaymentPagesCheckoutSessionInvoiceCreation $invoice_creation;

    public LineItems $line_items;

    #[Required]
    public bool $livemode;

    public ?SessionLocale $locale;

    public ?PaymentPagesCheckoutSessionManagedPayments $managed_payments;

    public ?StringMap $metadata;

    #[Required]
    public SessionMode $mode;

    public PaymentPagesCheckoutSessionNameCollection $name_collection;

    #[Wire('object')]
    public const string OBJECT = 'checkout.session';

    public ?PaymentPagesCheckoutSessionOptionalItemArray $optional_items;

    public ?SessionOriginContext $origin_context;

    public string|PaymentIntent|null $payment_intent;

    public string|PaymentLink|null $payment_link;

    public ?SessionPaymentMethodCollection $payment_method_collection;

    public ?PaymentMethodConfigBizPaymentMethodConfigurationDetails $payment_method_configuration_details;

    public ?CheckoutSessionPaymentMethodOptions $payment_method_options;

    #[Required]
    public Strings $payment_method_types;

    #[Required]
    public SessionPaymentStatus $payment_status;

    public ?PaymentPagesCheckoutSessionPermissions $permissions;

    public PaymentPagesCheckoutSessionPhoneNumberCollection $phone_number_collection;

    public PaymentFlowsPaymentIntentPresentmentDetails $presentment_details;

    #[Length(max: 5000), NullableField]
    public ?string $recovered_from;

    public SessionRedirectOnCompletion $redirect_on_completion;

    #[Length(max: 5000)]
    public string $return_url;

    public ?PaymentPagesCheckoutSessionSavedPaymentMethodOptions $saved_payment_method_options;

    public string|SetupIntent|null $setup_intent;

    public ?PaymentPagesCheckoutSessionShippingAddressCollection $shipping_address_collection;

    public ?PaymentPagesCheckoutSessionShippingCost $shipping_cost;

    #[Required]
    public PaymentPagesCheckoutSessionShippingOptionArray $shipping_options;

    public ?SessionStatus $status;

    public ?SessionSubmitType $submit_type;

    public string|Subscription|null $subscription;

    #[Length(max: 5000), NullableField]
    public ?string $success_url;

    public PaymentPagesCheckoutSessionTaxIdCollection $tax_id_collection;

    public ?PaymentPagesCheckoutSessionTotalDetails $total_details;

    public ?SessionUiMode $ui_mode;

    #[Length(max: 5000), NullableField]
    public ?string $url;

    public ?CheckoutSessionWalletOptions $wallet_options;
}
