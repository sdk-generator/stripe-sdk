<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ReturnStatus;

/**
 * Used by:
 * - V1.Issuing.Disputes.Post.Evidence.Canceled.Return_status
 * - V1.Issuing.Disputes.Post.Evidence.Merchandise_not_as_described.Return_status
 * - V1.Issuing.Disputes.ByDispute.Post.Evidence.Canceled.Return_status
 * - V1.Issuing.Disputes.ByDispute.Post.Evidence.Merchandise_not_as_described.Return_status
 */
enum EvidenceCanceledEnum: string
{
    case Empty_ = '';
    case MerchantRejected = 'merchant_rejected';
    case Successful = 'successful';
}
