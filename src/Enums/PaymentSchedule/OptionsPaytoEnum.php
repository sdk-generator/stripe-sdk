<?php

declare(strict_types=1);

namespace StripeSDK\Enums\PaymentSchedule;

/**
 * The periodicity at which payments will be collected. Defaults to `adhoc`.
 *
 * Used by:
 * - mandate_options_payto.Payment_schedule
 * - mandate_payto.Payment_schedule
 * - payment_intent_payment_method_options_mandate_options_payto.Payment_schedule
 * - setup_intent_payment_method_options_mandate_options_payto.Payment_schedule
 */
enum OptionsPaytoEnum: string
{
    case Adhoc = 'adhoc';
    case Annual = 'annual';
    case Daily = 'daily';
    case Fortnightly = 'fortnightly';
    case Monthly = 'monthly';
    case Quarterly = 'quarterly';
    case SemiAnnual = 'semi_annual';
    case Weekly = 'weekly';
}
