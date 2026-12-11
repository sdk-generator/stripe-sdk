<?php

declare(strict_types=1);

namespace StripeSDK\Enums\AmountType;

/**
 * One of `fixed` or `maximum`. If `fixed`, the `amount` param refers to the exact amount to be charged in future payments. If `maximum`, the amount charged can be up to the value passed for the `amount` param.
 *
 * Used by:
 * - invoice_mandate_options_card.Amount_type
 * - invoice_mandate_options_payto.Amount_type
 * - invoice_payment_method_options_mandate_options_upi.Amount_type
 * - mandate_options_payto.Amount_type
 * - mandate_options_upi.Amount_type
 * - mandate_payto.Amount_type
 * - mandate_pix.Amount_type
 * - mandate_upi.Amount_type
 * - payment_intent_payment_method_options_mandate_options_payto.Amount_type
 * - payment_method_options_card_mandate_options.Amount_type
 * - payment_method_options_mandate_options_pix.Amount_type
 * - payment_method_options_mandate_options_upi.Amount_type
 * - and 40 more
 */
enum OptionsCardEnum: string
{
    case Fixed = 'fixed';
    case Maximum = 'maximum';
}
