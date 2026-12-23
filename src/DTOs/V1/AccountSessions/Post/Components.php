<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountSessions\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\AccountSessions\Post\Components\{
    AccountManagement, AccountOnboarding, BalanceReport, Balances, DisputesList, Documents, FinancialAccount,
    FinancialAccountTransactions, InstantPayoutsPromotion, IssuingCard, IssuingCardsList, NotificationBanner,
    PaymentDetails, PaymentDisputes, PaymentMethodSettings, Payments, PayoutDetails, PayoutReconciliationReport,
    Payouts, PayoutsList, TaxRegistrations, TaxSettings
};

final class Components extends DTO
{
    public AccountManagement $account_management;

    public AccountOnboarding $account_onboarding;

    public BalanceReport $balance_report;

    public Balances $balances;

    public DisputesList $disputes_list;

    public Documents $documents;

    public FinancialAccount $financial_account;

    public FinancialAccountTransactions $financial_account_transactions;

    public InstantPayoutsPromotion $instant_payouts_promotion;

    public IssuingCard $issuing_card;

    public IssuingCardsList $issuing_cards_list;

    public NotificationBanner $notification_banner;

    public PaymentDetails $payment_details;

    public PaymentDisputes $payment_disputes;

    public PaymentMethodSettings $payment_method_settings;

    public Payments $payments;

    public PayoutDetails $payout_details;

    public PayoutReconciliationReport $payout_reconciliation_report;

    public Payouts $payouts;

    public PayoutsList $payouts_list;

    public TaxRegistrations $tax_registrations;

    public TaxSettings $tax_settings;
}
