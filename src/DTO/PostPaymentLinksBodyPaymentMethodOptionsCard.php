<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentLinksBodyPaymentMethodOptionsCard extends DTO
{
    public PostPaymentLinksBodyPaymentMethodOptionsCardRestrictions $restrictions;
}
