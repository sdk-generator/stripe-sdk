<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class PaymentLinksResourceNameCollection extends DTO
{
    public PaymentLinksResourceBusinessName $business;

    public PaymentLinksResourceIndividualName $individual;
}
