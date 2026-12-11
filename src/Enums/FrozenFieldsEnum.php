<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - invoiceitem.Frozen_fieldsItem
 */
enum FrozenFieldsEnum: string
{
    case Discounts = 'discounts';
    case Pricing = 'pricing';
    case Quantity = 'quantity';
}
