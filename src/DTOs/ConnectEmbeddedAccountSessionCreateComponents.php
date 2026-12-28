<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConnectEmbeddedAccountSessionCreateComponents extends DTO
{
    #[Required]
    public ConnectEmbeddedAccountConfigClaim $account_management;

    #[Required]
    public ConnectEmbeddedAccountConfigClaim $account_onboarding;

    #[Required]
    public ConnectEmbeddedBaseConfigClaim $balance_report;

    #[Required]
    public ConnectEmbeddedPayoutsConfig $balances;

    #[Required]
    public ConnectEmbeddedDisputesListConfig $disputes_list;

    #[Required]
    public ConnectEmbeddedBaseConfigClaim $documents;

    #[Required]
    public ConnectEmbeddedFinancialAccountConfigClaim $financial_account;

    #[Required]
    public ConnectEmbeddedFinancialAccountTransactionsConfigClaim $financial_account_transactions;

    #[Required]
    public ConnectEmbeddedInstantPayoutsPromotionConfig $instant_payouts_promotion;

    #[Required]
    public ConnectEmbeddedIssuingCardConfigClaim $issuing_card;

    #[Required]
    public ConnectEmbeddedIssuingCardsListConfigClaim $issuing_cards_list;

    #[Required]
    public ConnectEmbeddedAccountConfigClaim $notification_banner;

    #[Required]
    public ConnectEmbeddedPaymentsConfigClaim $payment_details;

    #[Required]
    public ConnectEmbeddedPaymentDisputesConfig $payment_disputes;

    #[Required]
    public ConnectEmbeddedPaymentMethodSettingsConfigClaim $payment_method_settings;

    #[Required]
    public ConnectEmbeddedPaymentsConfigClaim $payments;

    #[Required]
    public ConnectEmbeddedBaseConfigClaim $payout_details;

    #[Required]
    public ConnectEmbeddedBaseConfigClaim $payout_reconciliation_report;

    #[Required]
    public ConnectEmbeddedPayoutsConfig $payouts;

    #[Required]
    public ConnectEmbeddedBaseConfigClaim $payouts_list;

    #[Required]
    public ConnectEmbeddedBaseConfigClaim $tax_registrations;

    #[Required]
    public ConnectEmbeddedBaseConfigClaim $tax_settings;
}
