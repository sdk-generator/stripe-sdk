<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The balance type of your Stripe balance to draw this payout from. Balances for different payment sources are kept separately. You can find the amounts with the Balances API. One of `bank_account`, `card`, or `fpx`.
 *
 * Used by:
 * - V1.Payouts.Post.Source_type
 * - V1.Transfers.Post.Source_type
 */
enum SourceTypeEnum: string
{
    case BankAccount = 'bank_account';
    case Card = 'card';
    case Fpx = 'fpx';
}
