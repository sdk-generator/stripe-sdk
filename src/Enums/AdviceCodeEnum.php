<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * An enumerated value providing a more detailed explanation on [how to proceed with an error](https://docs.stripe.com/declines#retrying-issuer-declines).
 *
 * Used by:
 * - charge_outcome.Advice_code
 */
enum AdviceCodeEnum: string
{
    case ConfirmCardData = 'confirm_card_data';
    case DoNotTryAgain = 'do_not_try_again';
    case TryAgainLater = 'try_again_later';
}
