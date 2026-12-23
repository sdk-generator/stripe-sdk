<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Registrations\Post\CountryOptions\Us;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTaxRegistrationsBodyCountryOptionsUsStateSalesTaxElections;

final class StateSalesTax extends DTO
{
    #[Required]
    public PostTaxRegistrationsBodyCountryOptionsUsStateSalesTaxElections $elections;
}
