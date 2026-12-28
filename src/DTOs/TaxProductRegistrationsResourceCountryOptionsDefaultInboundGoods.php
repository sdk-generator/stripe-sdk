<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Models\DTO;

final class TaxProductRegistrationsResourceCountryOptionsDefaultInboundGoods extends DTO
{
    public TaxProductRegistrationsResourceCountryOptionsDefaultStandard $standard;

    #[Wire('type')]
    public const string TYPE = 'standard';
}
