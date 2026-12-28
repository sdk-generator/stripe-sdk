<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Terminal\Readers\ByReader\SucceedInputCollection;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\TestHelpers\Terminal\Readers\ByReader\SucceedInputCollection\PostSkipNonRequiredInputs;

final class Post extends DTO
{
    public StringMap $expand;

    public PostSkipNonRequiredInputs $skip_non_required_inputs;
}
