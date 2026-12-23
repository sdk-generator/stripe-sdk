<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Type103;

final class PostIdentityVerificationSessionsSessionBody extends DTO
{
    public StringMap $expand;

    public StringMap $metadata;

    public PostIdentityVerificationSessionsSessionBodyOptions $options;

    public PostIdentityVerificationSessionsSessionBodyProvidedDetails $provided_details;

    public Type103 $type;
}
