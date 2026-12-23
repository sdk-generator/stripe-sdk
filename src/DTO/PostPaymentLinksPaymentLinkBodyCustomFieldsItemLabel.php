<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class PostPaymentLinksPaymentLinkBodyCustomFieldsItemLabel extends DTO
{
    #[Required, Length(max: 100)]
    public string $custom;

    #[Wire('type')]
    public const string TYPE = 'custom';
}
