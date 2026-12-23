<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountSessionsBodyComponents extends DTO
{
    public PostAccountSessionsBodyComponentsAccountManagement $account_management;

    public PostAccountSessionsBodyComponentsAccountOnboarding $account_onboarding;

    public PostAccountSessionsBodyComponentsBalanceReport $balance_report;

    public PostAccountSessionsBodyComponentsBalances $balances;

    public PostAccountSessionsBodyComponentsDisputesList $disputes_list;

    public PostAccountSessionsBodyComponentsDocuments $documents;

    public PostAccountSessionsBodyComponentsFinancialAccount $financial_account;

    public PostAccountSessionsBodyComponentsFinancialAccountTransactions $financial_account_transactions;

    public PostAccountSessionsBodyComponentsInstantPayoutsPromotion $instant_payouts_promotion;

    public PostAccountSessionsBodyComponentsIssuingCard $issuing_card;

    public PostAccountSessionsBodyComponentsIssuingCardsList $issuing_cards_list;

    public PostAccountSessionsBodyComponentsNotificationBanner $notification_banner;

    public PostAccountSessionsBodyComponentsPaymentDetails $payment_details;

    public PostAccountSessionsBodyComponentsPaymentDisputes $payment_disputes;

    public PostAccountSessionsBodyComponentsPaymentMethodSettings $payment_method_settings;

    public PostAccountSessionsBodyComponentsPayments $payments;

    public PostAccountSessionsBodyComponentsPayoutDetails $payout_details;

    public PostAccountSessionsBodyComponentsPayoutReconciliationReport $payout_reconciliation_report;

    public PostAccountSessionsBodyComponentsPayouts $payouts;

    public PostAccountSessionsBodyComponentsPayoutsList $payouts_list;

    public PostAccountSessionsBodyComponentsTaxRegistrations $tax_registrations;

    public PostAccountSessionsBodyComponentsTaxSettings $tax_settings;
}
