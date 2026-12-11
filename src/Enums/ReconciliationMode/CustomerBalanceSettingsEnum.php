<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ReconciliationMode;

/**
 * The configuration for how funds that land in the customer cash balance are reconciled.
 *
 * Used by:
 * - customer_balance_customer_balance_settings.Reconciliation_mode
 * - payment_intent.Confirmation_method
 * - V1.PaymentIntents.Post.Confirmation_method
 */
enum CustomerBalanceSettingsEnum: string
{
    case Automatic = 'automatic';
    case Manual = 'manual';
}
