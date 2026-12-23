<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\Type98;

final class PostIdentityVerificationSessionsSessionBody extends DTO
{
    public StringMap $expand;

    public StringMap $metadata;

    public PostIdentityVerificationSessionsSessionBodyOptions $options;

    public PostIdentityVerificationSessionsSessionBodyProvidedDetails $provided_details;

    public Type98 $type;
}
