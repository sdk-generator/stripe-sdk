<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings;

/**
 * payment_method_options
 */
final class MethodOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\AcssDebitDTO|\SDKGenerator\Runtime\Clear $acss_debit;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\OptionsBancontactDTO|\SDKGenerator\Runtime\Clear $bancontact;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\OptionsBillieDTO|\SDKGenerator\Runtime\Clear $billie;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\OptionsBlikDTO|\SDKGenerator\Runtime\Clear $blik;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\OptionsCardDTO|\SDKGenerator\Runtime\Clear $card;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\CustomerBalanceDTO|\SDKGenerator\Runtime\Clear $customer_balance;
    public \stdClass|\SDKGenerator\Runtime\Clear $konbini;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\OptionsPaytoDTO|\SDKGenerator\Runtime\Clear $payto;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\OptionsPixDTO|\SDKGenerator\Runtime\Clear $pix;
    public \stdClass|\SDKGenerator\Runtime\Clear $sepa_debit;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\OptionsUpiDTO|\SDKGenerator\Runtime\Clear $upi;
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\BankAccountDTO|\SDKGenerator\Runtime\Clear $us_bank_account;
}
