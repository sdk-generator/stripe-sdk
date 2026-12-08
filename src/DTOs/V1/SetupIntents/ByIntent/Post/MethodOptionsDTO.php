<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post;

/**
 * payment_method_options_param
 *
 * Payment method-specific configuration for this SetupIntent.
 */
final class MethodOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\AcssDebitDTO $acss_debit;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\AmazonPayDTO $amazon_pay;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\BacsDebitDTO $bacs_debit;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\OptionsBizumDTO $bizum;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\OptionsBlikDTO $blik;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\OptionsCardDTO $card;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\CardPresentDTO $card_present;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\OptionsKlarnaDTO $klarna;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\OptionsLinkDTO $link;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\OptionsPaypalDTO $paypal;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\OptionsPaytoDTO $payto;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\OptionsPixDTO $pix;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\SepaDebitDTO $sepa_debit;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\OptionsUpiDTO $upi;
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\BankAccountDTO $us_bank_account;
}
