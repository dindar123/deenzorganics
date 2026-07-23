<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

/**
 * Unit tests for get_all_seeded_reviews() in includes/reviews_data.php.
 *
 * The function generates seeded review data for two products. These tests
 * lock in its structure and invariants (counts, keys, value ranges and the
 * deterministic date generation) which previously had no coverage.
 */
final class ReviewsDataTest extends TestCase
{
    /** @var array<int, array<int, array<string, mixed>>> */
    private static array $reviews;

    public static function setUpBeforeClass(): void
    {
        self::$reviews = get_all_seeded_reviews();
    }

    public function testReturnsBothProductBuckets(): void
    {
        $this->assertArrayHasKey(1, self::$reviews);
        $this->assertArrayHasKey(2, self::$reviews);
        $this->assertCount(2, self::$reviews);
    }

    public function testEachProductHasExactly120Reviews(): void
    {
        $this->assertCount(120, self::$reviews[1]);
        $this->assertCount(120, self::$reviews[2]);
    }

    /**
     * @return iterable<string, array{int}>
     */
    public static function productProvider(): iterable
    {
        yield 'walnuts (product 1)' => [1];
        yield 'garlic (product 2)' => [2];
    }

    /**
     * @dataProvider productProvider
     */
    public function testEveryReviewHasRequiredKeys(int $productId): void
    {
        foreach (self::$reviews[$productId] as $review) {
            $this->assertArrayHasKey('author', $review);
            $this->assertArrayHasKey('rating', $review);
            $this->assertArrayHasKey('created_at', $review);
            $this->assertArrayHasKey('comment', $review);
        }
    }

    /**
     * @dataProvider productProvider
     */
    public function testRatingsAreWithinValidRange(int $productId): void
    {
        foreach (self::$reviews[$productId] as $review) {
            $this->assertIsInt($review['rating']);
            $this->assertGreaterThanOrEqual(1, $review['rating']);
            $this->assertLessThanOrEqual(5, $review['rating']);
        }
    }

    /**
     * @dataProvider productProvider
     */
    public function testAuthorsAndCommentsAreNonEmptyStrings(int $productId): void
    {
        foreach (self::$reviews[$productId] as $review) {
            $this->assertIsString($review['author']);
            $this->assertNotSame('', trim($review['author']));
            $this->assertIsString($review['comment']);
            $this->assertNotSame('', trim($review['comment']));
        }
    }

    /**
     * @dataProvider productProvider
     */
    public function testCreatedAtIsParseableDateTime(int $productId): void
    {
        foreach (self::$reviews[$productId] as $review) {
            $this->assertMatchesRegularExpression(
                '/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}$/',
                $review['created_at']
            );
            $this->assertNotFalse(
                strtotime($review['created_at']),
                'created_at should be a parseable date: ' . $review['created_at']
            );
        }
    }

    public function testResultIsDeterministic(): void
    {
        $this->assertSame(self::$reviews, get_all_seeded_reviews());
    }

    public function testProductBucketsAreDistinct(): void
    {
        $this->assertNotSame(
            self::$reviews[1][10]['comment'],
            self::$reviews[2][10]['comment']
        );
    }
}
