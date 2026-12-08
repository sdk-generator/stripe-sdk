<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountSessions\Post;

/**
 * account_session_create_components_param
 *
 * Each key of the dictionary represents an embedded component, and each embedded component maps to its configuration (e.g. whether it has been enabled or not).
 */
final class AccountSessionsComponentsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\AccountManagementDTO $account_management;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\AccountOnboardingDTO $account_onboarding;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\BalanceReportDTO $balance_report;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\ComponentsBalancesDTO $balances;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\DisputesListDTO $disputes_list;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\ComponentsDocumentsDTO $documents;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\FinancialAccountDTO $financial_account;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\AccountTransactionsDTO $financial_account_transactions;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\PayoutsPromotionDTO $instant_payouts_promotion;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\IssuingCardDTO $issuing_card;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\CardsListDTO $issuing_cards_list;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\NotificationBannerDTO $notification_banner;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\PaymentDetailsDTO $payment_details;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\PaymentDisputesDTO $payment_disputes;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\MethodSettingsDTO $payment_method_settings;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\ComponentsPaymentsDTO $payments;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\PayoutDetailsDTO $payout_details;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\ReconciliationReportDTO $payout_reconciliation_report;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\ComponentsPayoutsDTO $payouts;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\PayoutsListDTO $payouts_list;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\TaxRegistrationsDTO $tax_registrations;
    public \StripeSDK\DTOs\V1\AccountSessions\Post\Components\TaxSettingsDTO $tax_settings;
}
