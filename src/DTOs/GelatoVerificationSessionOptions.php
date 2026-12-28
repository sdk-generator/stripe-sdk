<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Models\DTO;

final class GelatoVerificationSessionOptions extends DTO
{
    public GelatoSessionDocumentOptions $document;

    public GelatoSessionEmailOptions $email;

    public stdClass $id_number;

    public GelatoSessionMatchingOptions $matching;

    public GelatoSessionPhoneOptions $phone;
}
