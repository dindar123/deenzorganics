<?php
/**
 * Deenz Organics - Shared Helper Utilities
 *
 * Common logic extracted from the storefront pages (cart, checkout, shop,
 * index, product) so that pricing, image resolution and product lookups
 * live in a single place.
 */

if (!function_exists('resolve_product_image')) {
    /**
     * Resolve the display image for a product/cart line item.
     *
     * Returns an absolute URL when the stored image is already one, maps
     * known walnut/garlic products to their bundled asset, or an empty
     * string when there is nothing to show (callers fall back to an emoji).
     *
     * @param array $item Product or cart item (uses 'main_image' and 'slug').
     */
    function resolve_product_image(array $item): string {
        $main_image = $item['main_image'] ?? '';
        if (empty($main_image)) {
            return '';
        }
        if (strpos($main_image, 'http://') === 0 || strpos($main_image, 'https://') === 0) {
            return $main_image;
        }
        $slug = strtolower($item['slug'] ?? '');
        if (strpos($main_image, 'walnut') !== false || strpos($slug, 'walnut') !== false) {
            return 'assets/images/walnut_bowl_1784651241527.jpg';
        }
        if (strpos($main_image, 'garlic') !== false || strpos($slug, 'garlic') !== false) {
            return 'assets/images/garlic_cloves_1784651257559.jpg';
        }
        return '';
    }
}

if (!function_exists('calculate_discount_percentage')) {
    /**
     * Whole-number percentage saved when a sale price is below the list price.
     * Returns 0 when there is no valid discount.
     */
    function calculate_discount_percentage($price, $sale_price): int {
        $price = (float) $price;
        $sale_price = (float) $sale_price;
        if ($sale_price <= 0 || $price <= 0 || $sale_price >= $price) {
            return 0;
        }
        return (int) round((($price - $sale_price) / $price) * 100);
    }
}

if (!function_exists('format_price')) {
    /**
     * Format a monetary amount as an Indian Rupee string (e.g. "₹1,417.50").
     */
    function format_price($amount): string {
        return '₹' . number_format((float) $amount, 2);
    }
}

if (!function_exists('calculate_coupon_discount')) {
    /**
     * Discount amount for a subtotal given a coupon type and value.
     */
    function calculate_coupon_discount($subtotal, string $coupon_type, $coupon_val): float {
        $subtotal = (float) $subtotal;
        $coupon_val = (float) $coupon_val;
        if ($coupon_type === 'percentage') {
            return ($subtotal * $coupon_val) / 100;
        }
        return $coupon_val;
    }
}

if (!function_exists('calculate_order_totals')) {
    /**
     * Compute the full order ledger (subtotal, discount, shipping, tax, total).
     *
     * Business rules: flat ₹50 shipping (free over ₹500 or on an empty order)
     * and 5% GST applied to the discounted subtotal.
     *
     * @param array $items  Line items, each with 'price' and 'quantity'.
     * @param array $coupon Optional ['code' => ..., 'type' => ..., 'val' => ...].
     * @return array{subtotal:float,discount:float,shipping:float,tax:float,total:float}
     */
    function calculate_order_totals(array $items, array $coupon = []): array {
        $subtotal = 0.0;
        foreach ($items as $item) {
            $subtotal += ((float) $item['price'] * (int) $item['quantity']);
        }

        $discount = 0.0;
        if (!empty($coupon['code'])) {
            $discount = calculate_coupon_discount(
                $subtotal,
                $coupon['type'] ?? 'percentage',
                $coupon['val'] ?? 0
            );
        }

        $shipping = ($subtotal > 500 || $subtotal == 0) ? 0.00 : 50.00;

        $tax = ($subtotal - $discount) * 0.05;
        if ($tax < 0) {
            $tax = 0.0;
        }

        $total = $subtotal - $discount + $shipping + $tax;
        if ($total < 0) {
            $total = 0.0;
        }

        return [
            'subtotal' => $subtotal,
            'discount' => $discount,
            'shipping' => $shipping,
            'tax'      => $tax,
            'total'    => $total,
        ];
    }
}

if (!function_exists('fetch_published_product')) {
    /**
     * Fetch a single published product row by id, or null when the database
     * is unavailable or the product does not exist. Never throws.
     *
     * @param PDO|null $pdo
     * @param int      $id
     */
    function fetch_published_product($pdo, int $id): ?array {
        if (!($pdo instanceof PDO)) {
            return null;
        }
        try {
            $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id AND status = 'published'");
            $stmt->execute(['id' => $id]);
            $row = $stmt->fetch();
            return $row ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
