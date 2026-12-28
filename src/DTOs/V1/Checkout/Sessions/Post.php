<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Checkout\Sessions\Post\{
    AllowedPaymentMethodTypes, CustomFields, Discounts, ExcludedPaymentMethodTypes, LineItems, OptionalItems,
    ShippingOptions
};
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\{
    AdaptivePricing, AfterExpiration, AutomaticTax, BrandingSettings, ConsentCollection, CustomText, CustomerUpdate,
    InvoiceCreation, ManagedPayments, NameCollection, PaymentIntentData, PaymentMethodData, PaymentMethodOptions,
    Permissions, PhoneNumberCollection, SavedPaymentMethodOptions, SetupIntentData, ShippingAddressCollection,
    SubscriptionData, TaxIdCollection, WalletOptions
};
use \StripeSDK\Enums\Checkout\{
    SessionBillingAddressCollection, SessionCustomerCreation, SessionLocale, SessionMode, SessionOriginContext,
    SessionPaymentMethodCollection, SessionRedirectOnCompletion, SessionSubmitType, SessionUiMode
};

final class Post extends DTO
{
    public AdaptivePricing $adaptive_pricing;

    public AfterExpiration $after_expiration;

    public bool $allow_promotion_codes;

    public AllowedPaymentMethodTypes $allowed_payment_method_types;

    public AutomaticTax $automatic_tax;

    public SessionBillingAddressCollection $billing_address_collection;

    public BrandingSettings $branding_settings;

    public string $cancel_url;

    #[Length(max: 200)]
    public string $client_reference_id;

    public ConsentCollection $consent_collection;

    public string $currency;

    public CustomFields $custom_fields;

    public CustomText $custom_text;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public SessionCustomerCreation $customer_creation;

    public string $customer_email;

    public CustomerUpdate $customer_update;

    public Discounts $discounts;

    public ExcludedPaymentMethodTypes $excluded_payment_method_types;

    public StringMap $expand;

    public int $expires_at;

    #[Length(max: 200)]
    public string $integration_identifier;

    public InvoiceCreation $invoice_creation;

    public LineItems $line_items;

    public SessionLocale $locale;

    public ManagedPayments $managed_payments;

    public StringMap $metadata;

    public SessionMode $mode;

    public NameCollection $name_collection;

    public OptionalItems $optional_items;

    public SessionOriginContext $origin_context;

    public PaymentIntentData $payment_intent_data;

    public SessionPaymentMethodCollection $payment_method_collection;

    #[Length(max: 100)]
    public string $payment_method_configuration;

    public PaymentMethodData $payment_method_data;

    public PaymentMethodOptions $payment_method_options;

    public Permissions $permissions;

    public PhoneNumberCollection $phone_number_collection;

    public SessionRedirectOnCompletion $redirect_on_completion;

    public string $return_url;

    public SavedPaymentMethodOptions $saved_payment_method_options;

    public SetupIntentData $setup_intent_data;

    public ShippingAddressCollection $shipping_address_collection;

    public ShippingOptions $shipping_options;

    public SessionSubmitType $submit_type;

    public SubscriptionData $subscription_data;

    public string $success_url;

    public TaxIdCollection $tax_id_collection;

    public SessionUiMode $ui_mode;

    public WalletOptions $wallet_options;
}
