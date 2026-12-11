<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of the card wallet, one of `amex_express_checkout`, `apple_pay`, `google_pay`, `masterpass`, `samsung_pay`, `visa_checkout`, or `link`. An additional hash is included on the Wallet subhash with a name matching this value. It contains additional information specific to the card wallet type.
 *
 * Used by:
 * - payment_method_card_wallet.Type
 * - payment_method_details_card_wallet.Type
 */
enum MethodCardWalletEnum: string
{
    case AmexExpressCheckout = 'amex_express_checkout';
    case ApplePay = 'apple_pay';
    case GooglePay = 'google_pay';
    case Link = 'link';
    case Masterpass = 'masterpass';
    case SamsungPay = 'samsung_pay';
    case VisaCheckout = 'visa_checkout';
}
