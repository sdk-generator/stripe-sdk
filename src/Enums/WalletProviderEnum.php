<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The digital wallet for this token, if one was used.
 *
 * Used by:
 * - issuing.token.Wallet_provider
 * - issuing.transaction.Wallet
 * - V1.TestHelpers.Issuing.Authorizations.Post.Wallet
 */
enum WalletProviderEnum: string
{
    case ApplePay = 'apple_pay';
    case GooglePay = 'google_pay';
    case SamsungPay = 'samsung_pay';
}
