<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostTerminalReadersReaderCollectInputsBodyInputs, StringMap};

final class PostTerminalReadersReaderCollectInputsBody extends DTO
{
    public StringMap $expand;

    #[Required]
    public PostTerminalReadersReaderCollectInputsBodyInputs $inputs;

    public StringMap $metadata;
}
