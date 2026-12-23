<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Post\{Options, ProvidedDetails};
use \StripeSDK\Enums\Type103;

final class Post extends DTO
{
    public StringMap $expand;

    public StringMap $metadata;

    public Options $options;

    public ProvidedDetails $provided_details;

    public Type103 $type;
}
