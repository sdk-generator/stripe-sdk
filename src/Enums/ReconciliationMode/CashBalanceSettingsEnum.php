<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ReconciliationMode;

/**
 * Used by:
 * - V1.Customers.Post.Cash_balance.Settings.Reconciliation_mode
 * - V1.Customers.ByCustomer.Post.Cash_balance.Settings.Reconciliation_mode
 * - V1.Customers.ByCustomer.CashBalance.Post.Settings.Reconciliation_mode
 */
enum CashBalanceSettingsEnum: string
{
    case Automatic = 'automatic';
    case Manual = 'manual';
    case MerchantDefault = 'merchant_default';
}
