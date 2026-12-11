<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of the card wallet, one of `apple_pay`, `google_pay`, or `link`. An additional hash is included on the Wallet subhash with a name matching this value. It contains additional information specific to the card wallet type.
 *
 * Used by:
 * - setup_attempt_payment_method_details_card_wallet.Type
 */
enum DetailsCardWalletEnum: string
{
    case ApplePay = 'apple_pay';
    case GooglePay = 'google_pay';
    case Link = 'link';
}
