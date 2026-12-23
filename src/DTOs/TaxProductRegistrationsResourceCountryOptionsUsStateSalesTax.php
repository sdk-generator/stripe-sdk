<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\TaxProductRegistrationsResourceCountryOptionsUsStateSalesTaxElections;

final class TaxProductRegistrationsResourceCountryOptionsUsStateSalesTax extends DTO
{
    public TaxProductRegistrationsResourceCountryOptionsUsStateSalesTaxElections $elections;
}
