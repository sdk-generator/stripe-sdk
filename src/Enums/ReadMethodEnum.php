<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * How card details were read in this transaction.
 *
 * Used by:
 * - payment_method_card_present.Read_method
 * - payment_method_details_card_present.Read_method
 * - payment_method_details_interac_present.Read_method
 * - payment_method_interac_present.Read_method
 */
enum ReadMethodEnum: string
{
    case ContactEmv = 'contact_emv';
    case ContactlessEmv = 'contactless_emv';
    case ContactlessMagstripeMode = 'contactless_magstripe_mode';
    case MagneticStripeFallback = 'magnetic_stripe_fallback';
    case MagneticStripeTrack2 = 'magnetic_stripe_track2';
}
