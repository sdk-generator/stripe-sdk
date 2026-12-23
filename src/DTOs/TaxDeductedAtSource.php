<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class TaxDeductedAtSource extends DTO
{
    #[Required, Length(max: 5000)]
    public string $id;

    #[Wire('object')]
    public const string OBJECT = 'tax_deducted_at_source';

    #[Required]
    public int $period_end;

    #[Required]
    public int $period_start;

    #[Required, Length(max: 5000)]
    public string $tax_deduction_account_number;
}
