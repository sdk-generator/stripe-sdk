<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Type of owner referenced.
 *
 * Used by:
 * - tax_i_ds_owner.Type
 * - V1.TaxIds.Get.Query.Owner.Type
 * - V1.TaxIds.Post.Owner.Type
 */
enum DsOwnerEnum: string
{
    case Account = 'account';
    case Application = 'application';
    case Customer = 'customer';
    case Self_ = 'self';
}
