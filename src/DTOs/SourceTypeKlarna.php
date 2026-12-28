<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SourceTypeKlarna extends DTO
{
    public string $background_image_url;

    public ?string $client_token;

    public string $first_name;

    public string $last_name;

    public string $locale;

    public string $logo_url;

    public string $page_title;

    public string $pay_later_asset_urls_descriptive;

    public string $pay_later_asset_urls_standard;

    public string $pay_later_name;

    public string $pay_later_redirect_url;

    public string $pay_now_asset_urls_descriptive;

    public string $pay_now_asset_urls_standard;

    public string $pay_now_name;

    public string $pay_now_redirect_url;

    public string $pay_over_time_asset_urls_descriptive;

    public string $pay_over_time_asset_urls_standard;

    public string $pay_over_time_name;

    public string $pay_over_time_redirect_url;

    public string $payment_method_categories;

    public string $purchase_country;

    public string $purchase_type;

    public string $redirect_url;

    public int $shipping_delay;

    public string $shipping_first_name;

    public string $shipping_last_name;
}
