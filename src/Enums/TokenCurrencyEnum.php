<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The token currency that the transaction was sent with.
 *
 * Used by:
 * - payment_method_details_crypto.Token_currency
 */
enum TokenCurrencyEnum: string
{
    case PhantomCash = 'phantom_cash';
    case Usdc = 'usdc';
    case Usdg = 'usdg';
    case Usdp = 'usdp';
    case Usdsui = 'usdsui';
    case Usdt = 'usdt';
}
