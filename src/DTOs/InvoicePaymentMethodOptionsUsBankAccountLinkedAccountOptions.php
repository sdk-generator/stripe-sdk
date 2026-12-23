<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptionsPermissions,
    InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptionsPrefetch
};

final class InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptions extends DTO
{
    public InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptionsFilters $filters;

    public InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptionsPermissions $permissions;

    public ?InvoicePaymentMethodOptionsUsBankAccountLinkedAccountOptionsPrefetch $prefetch;
}
