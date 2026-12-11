<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ProductType;

/**
 * Used by:
 * - V1.Issuing.Disputes.Post.Evidence.Canceled.Product_type
 * - V1.Issuing.Disputes.Post.Evidence.Not_received.Product_type
 * - V1.Issuing.Disputes.Post.Evidence.Other.Product_type
 * - V1.Issuing.Disputes.ByDispute.Post.Evidence.Canceled.Product_type
 * - V1.Issuing.Disputes.ByDispute.Post.Evidence.Not_received.Product_type
 * - V1.Issuing.Disputes.ByDispute.Post.Evidence.Other.Product_type
 */
enum EvidenceCanceledEnum: string
{
    case Empty_ = '';
    case Merchandise = 'merchandise';
    case Service = 'service';
}
