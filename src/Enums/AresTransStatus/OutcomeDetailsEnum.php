<?php

declare(strict_types=1);

namespace StripeSDK\Enums\AresTransStatus;

/**
 * TransStatus field on the ARes
 *
 * Used by:
 * - three_d_secure_standalone_resource_outcome_details.Ares_trans_status
 * - three_d_secure_standalone_resource_outcome_details.Rreq_trans_status
 */
enum OutcomeDetailsEnum: string
{
    case A = 'A';
    case C = 'C';
    case D = 'D';
    case I = 'I';
    case N = 'N';
    case R = 'R';
    case S = 'S';
    case U = 'U';
    case Y = 'Y';
}
