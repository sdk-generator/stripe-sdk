<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentLinksPaymentLinkBodyNameCollectionOption1 extends DTO
{
    public PostPaymentLinksPaymentLinkBodyNameCollectionOption1Business $business;

    public PostPaymentLinksPaymentLinkBodyNameCollectionOption1Individual $individual;
}
