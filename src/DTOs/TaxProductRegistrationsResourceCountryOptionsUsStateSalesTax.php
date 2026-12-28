<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TaxProductRegistrationsResourceCountryOptionsUsStateSalesTaxElectionArray;

final class TaxProductRegistrationsResourceCountryOptionsUsStateSalesTax extends DTO
{
    public TaxProductRegistrationsResourceCountryOptionsUsStateSalesTaxElectionArray $elections;
}
