<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Issuing\PersonalizationDesigns;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByPersonalizationDesign extends UriParams
{
    #[Length(max: 5000)]
    public string $personalization_design;
}
