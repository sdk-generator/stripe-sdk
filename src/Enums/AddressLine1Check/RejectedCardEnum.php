<?php

declare(strict_types=1);

namespace StripeSDK\Enums\AddressLine1Check;

/**
 * Result of the address line 1 check.
 *
 * Used by:
 * - insights_resources_payment_evaluation_rejected_card.Address_line1_check
 * - insights_resources_payment_evaluation_rejected_card.Address_postal_code_check
 * - insights_resources_payment_evaluation_rejected_card.Cvc_check
 * - insights_resources_payment_evaluation_succeeded_card.Address_line1_check
 * - insights_resources_payment_evaluation_succeeded_card.Address_postal_code_check
 * - insights_resources_payment_evaluation_succeeded_card.Cvc_check
 * - payments_primitives_payment_records_resource_payment_method_card_details_resource_checks.Address_line1_check
 * - payments_primitives_payment_records_resource_payment_method_card_details_resource_checks.Address_postal_code_check
 * - payments_primitives_payment_records_resource_payment_method_card_details_resource_checks.Cvc_check
 */
enum RejectedCardEnum: string
{
    case Fail = 'fail';
    case Pass = 'pass';
    case Unavailable = 'unavailable';
    case Unchecked = 'unchecked';
}
