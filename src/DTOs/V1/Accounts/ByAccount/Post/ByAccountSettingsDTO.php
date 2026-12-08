<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post;

/**
 * settings_specs_update
 *
 * Options for customizing how the account functions within Stripe.
 */
final class ByAccountSettingsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\DebitPaymentsDTO $bacs_debit_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\SettingsBrandingDTO $branding;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\CardIssuingDTO $card_issuing;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\CardPaymentsDTO $card_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\SettingsInvoicesDTO $invoices;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\SettingsPaymentsDTO $payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\SettingsPayoutsDTO $payouts;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\PaypayPaymentsDTO $paypay_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\SepaDebitPayments\DebitPaymentsDTO $sepa_debit_payments;
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\SettingsTreasuryDTO $treasury;
}
