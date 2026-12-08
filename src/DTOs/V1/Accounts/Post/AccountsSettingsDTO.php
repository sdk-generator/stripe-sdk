<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post;

/**
 * settings_specs
 *
 * Options for customizing how the account functions within Stripe.
 */
final class AccountsSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\Post\Settings\DebitPaymentsDTO $bacs_debit_payments;
    public \StripeSDK\DTOs\V1\Accounts\Post\Settings\SettingsBrandingDTO $branding;
    public \StripeSDK\DTOs\V1\Accounts\Post\Settings\CardIssuingDTO $card_issuing;
    public \StripeSDK\DTOs\V1\Accounts\Post\Settings\CardPaymentsDTO $card_payments;
    public \StripeSDK\DTOs\V1\Accounts\Post\Settings\SettingsInvoicesDTO $invoices;
    public \StripeSDK\DTOs\V1\Accounts\Post\Settings\SettingsPaymentsDTO $payments;
    public \StripeSDK\DTOs\V1\Accounts\Post\Settings\SettingsPayoutsDTO $payouts;
    public \StripeSDK\DTOs\V1\Accounts\Post\Settings\PaypayPaymentsDTO $paypay_payments;
    public \StripeSDK\DTOs\V1\Accounts\Post\Settings\SepaDebitPayments\DebitPaymentsDTO $sepa_debit_payments;
    public \StripeSDK\DTOs\V1\Accounts\Post\Settings\SettingsTreasuryDTO $treasury;
}
