<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class Deactivate extends UriParams
{
    #[Length(max: 5000)]
    public string $personalization_design;
}
