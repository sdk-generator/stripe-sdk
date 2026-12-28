<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptions\{Permissions, Prefetch};

final class InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptions extends DTO
{
    public InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptionsFilters $filters;

    public Permissions $permissions;

    public ?Prefetch $prefetch;
}
