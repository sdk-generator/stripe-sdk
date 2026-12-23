<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CollectInputs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostTerminalReadersReaderCollectInputsBodyInputs, StringMap};

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public PostTerminalReadersReaderCollectInputsBodyInputs $inputs;

    public StringMap $metadata;
}
