<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTaxRegistrationsBodyCountryOptionsUsStateSalesTaxElections;

final class PostTaxRegistrationsBodyCountryOptionsUsStateSalesTax extends DTO
{
    #[Required]
    public PostTaxRegistrationsBodyCountryOptionsUsStateSalesTaxElections $elections;
}
