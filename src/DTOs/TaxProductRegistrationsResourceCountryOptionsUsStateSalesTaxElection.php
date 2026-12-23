<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\TaxProductRegistrationsResourceCountryOptionsUsStateSalesTaxElectionType;

final class TaxProductRegistrationsResourceCountryOptionsUsStateSalesTaxElection extends DTO
{
    #[Length(max: 5000)]
    public string $jurisdiction;

    #[Required]
    public TaxProductRegistrationsResourceCountryOptionsUsStateSalesTaxElectionType $type;
}
