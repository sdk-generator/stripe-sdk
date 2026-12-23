<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostCheckoutSessionsBodyAllowedPaymentMethodTypes, PostCheckoutSessionsBodyCustomFields,
    PostCheckoutSessionsBodyDiscounts, PostCheckoutSessionsBodyExcludedPaymentMethodTypes,
    PostCheckoutSessionsBodyLineItems, PostCheckoutSessionsBodyOptionalItems, PostCheckoutSessionsBodyShippingOptions,
    StringMap
};
use \StripeSDK\Enums\{
    BillingAddressCollection, CustomerCreation, Locale2, Mode2, OriginContext, PaymentMethodCollection,
    RedirectOnCompletion, SubmitType, UiMode
};

final class PostCheckoutSessionsBody extends DTO
{
    public PostCheckoutSessionsBodyAdaptivePricing $adaptive_pricing;

    public PostCheckoutSessionsBodyAfterExpiration $after_expiration;

    public bool $allow_promotion_codes;

    public PostCheckoutSessionsBodyAllowedPaymentMethodTypes $allowed_payment_method_types;

    public PostCheckoutSessionsBodyAutomaticTax $automatic_tax;

    public BillingAddressCollection $billing_address_collection;

    public PostCheckoutSessionsBodyBrandingSettings $branding_settings;

    public string $cancel_url;

    #[Length(max: 200)]
    public string $client_reference_id;

    public PostCheckoutSessionsBodyConsentCollection $consent_collection;

    public string $currency;

    public PostCheckoutSessionsBodyCustomFields $custom_fields;

    public PostCheckoutSessionsBodyCustomText $custom_text;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public CustomerCreation $customer_creation;

    public string $customer_email;

    public PostCheckoutSessionsBodyCustomerUpdate $customer_update;

    public PostCheckoutSessionsBodyDiscounts $discounts;

    public PostCheckoutSessionsBodyExcludedPaymentMethodTypes $excluded_payment_method_types;

    public StringMap $expand;

    public int $expires_at;

    #[Length(max: 200)]
    public string $integration_identifier;

    public PostCheckoutSessionsBodyInvoiceCreation $invoice_creation;

    public PostCheckoutSessionsBodyLineItems $line_items;

    public Locale2 $locale;

    public PostCheckoutSessionsBodyManagedPayments $managed_payments;

    public StringMap $metadata;

    public Mode2 $mode;

    public PostCheckoutSessionsBodyNameCollection $name_collection;

    public PostCheckoutSessionsBodyOptionalItems $optional_items;

    public OriginContext $origin_context;

    public PostCheckoutSessionsBodyPaymentIntentData $payment_intent_data;

    public PaymentMethodCollection $payment_method_collection;

    #[Length(max: 100)]
    public string $payment_method_configuration;

    public PostCheckoutSessionsBodyPaymentMethodData $payment_method_data;

    public PostCheckoutSessionsBodyPaymentMethodOptions $payment_method_options;

    public PostCheckoutSessionsBodyPermissions $permissions;

    public PostCheckoutSessionsBodyPhoneNumberCollection $phone_number_collection;

    public RedirectOnCompletion $redirect_on_completion;

    public string $return_url;

    public PostCheckoutSessionsBodySavedPaymentMethodOptions $saved_payment_method_options;

    public PostCheckoutSessionsBodySetupIntentData $setup_intent_data;

    public PostCheckoutSessionsBodyShippingAddressCollection $shipping_address_collection;

    public PostCheckoutSessionsBodyShippingOptions $shipping_options;

    public SubmitType $submit_type;

    public PostCheckoutSessionsBodySubscriptionData $subscription_data;

    public string $success_url;

    public PostCheckoutSessionsBodyTaxIdCollection $tax_id_collection;

    public UiMode $ui_mode;

    public PostCheckoutSessionsBodyWalletOptions $wallet_options;
}
