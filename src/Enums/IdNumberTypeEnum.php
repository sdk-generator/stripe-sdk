<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Type of ID number.
 *
 * Used by:
 * - gelato_id_number_report.Id_number_type
 * - gelato_verified_outputs.Id_number_type
 */
enum IdNumberTypeEnum: string
{
    case BrCpf = 'br_cpf';
    case SgNric = 'sg_nric';
    case UsSsn = 'us_ssn';
}
