<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The type of goods your business sells. Use `digital_content` if you sell digital content. Use `other` for all other types of goods or services.
 *
 * Used by:
 * - account_paypay_payments_settings.Goods_type
 * - V1.Accounts.Post.Settings.Paypay_payments.Goods_type
 * - V1.Accounts.ByAccount.Post.Settings.Paypay_payments.Goods_type
 */
enum GoodsTypeEnum: string
{
    case DigitalContent = 'digital_content';
    case Other = 'other';
}
