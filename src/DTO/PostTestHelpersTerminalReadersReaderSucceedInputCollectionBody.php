<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\SkipNonRequiredInputs;

final class PostTestHelpersTerminalReadersReaderSucceedInputCollectionBody extends DTO
{
    public StringMap $expand;

    public SkipNonRequiredInputs $skip_non_required_inputs;
}
