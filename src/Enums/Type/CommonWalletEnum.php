<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of mobile wallet, one of `apple_pay`, `google_pay`, `samsung_pay`, or `unknown`.
 *
 * Used by:
 * - payment_flows_private_payment_methods_card_present_common_wallet.Type
 */
enum CommonWalletEnum: string
{
    case ApplePay = 'apple_pay';
    case GooglePay = 'google_pay';
    case SamsungPay = 'samsung_pay';
    case Unknown = 'unknown';
}
