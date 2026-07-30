<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\NewsCategoryFactory;
use App\DataFixtures\Factory\NewsCommentFactory;
use App\DataFixtures\Factory\NewsFactory;
use App\DataFixtures\Factory\UserFactory;
use App\DataFixtures\Story\Traits\PinsUlid;
use App\Entity\NewsCategory;
use App\Entity\NewsComment;
use App\Entity\User;
use App\Enum\PublicationStatus;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\faker;

/**
 * Deterministic News test cases + random filler.
 *
 * The public consts (ULID + slug) are the stable handles for functional tests:
 * fetch by slug (unique, indexed) or by ULID (the API identifier).
 */
#[AsFixture(name: 'news')]
final class NewsStory extends Story
{
    use PinsUlid;

    // "Perfect" published news, with 5 comments.
    public const string NEWS_PERFECT_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccaa95';
    public const string NEWS_PERFECT_SLUG = 'news-perfect';

    // Published, no comments.
    public const string NEWS_NO_COMMENTS_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccaa96';
    public const string NEWS_NO_COMMENTS_SLUG = 'news-no-comments';

    // Draft (unpublished, no release date).
    public const string NEWS_DRAFT_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccaa97';
    public const string NEWS_DRAFT_SLUG = 'news-draft';

    // Draft that still carries a (past) release date.
    public const string NEWS_DRAFT_WITH_DATE_ULID = '019f3420-d0f3-888f-61d6-bcceb6cc988c';
    public const string NEWS_DRAFT_WITH_DATE_SLUG = 'news-draft-with-date';

    // Archived.
    public const string NEWS_ARCHIVED_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccaa98';
    public const string NEWS_ARCHIVED_SLUG = 'news-archived';

    // Published but scheduled in the future (must be hidden from public listing).
    public const string NEWS_FUTURE_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccaa99';
    public const string NEWS_FUTURE_SLUG = 'news-published-in-future';

    // Published with very long content.
    public const string NEWS_LONG_CONTENT_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccaa9a';
    public const string NEWS_LONG_CONTENT_SLUG = 'news-long-content';

    // Published without a category.
    public const string NEWS_NO_CATEGORY_ULID = '019f340d-6da1-d1e9-b522-d0de3f09d145';
    public const string NEWS_NO_CATEGORY_SLUG = 'news-no-category';

    // Published without an author (createdBy null).
    public const string NEWS_NO_AUTHOR_ULID = '019f340d-6da1-d1e9-b522-d0de3f09d146';
    public const string NEWS_NO_AUTHOR_SLUG = 'news-no-author';

    // Published, has comments including one from a since-deleted user (user null).
    public const string NEWS_DELETED_COMMENTER_ULID = '019f3419-6259-5e54-573c-2c0cdfc3f5f5';
    public const string NEWS_DELETED_COMMENTER_SLUG = 'news-deleted-commenter';

    // Published with many comments (pagination).
    public const string NEWS_MANY_COMMENTS_ULID = '019f3419-6259-5e54-573c-2c0cdfc3f5f6';
    public const string NEWS_MANY_COMMENTS_SLUG = 'news-many-comments';

    // Published but with no release date (edge/inconsistent state).
    public const string NEWS_PUBLISHED_NO_DATE_ULID = '019f3419-6259-5e54-573c-2c0cdfc3f5f7';
    public const string NEWS_PUBLISHED_NO_DATE_SLUG = 'news-published-no-date';

    // Title at the maximum allowed length (255).
    public const string NEWS_MAX_TITLE_ULID = '019f341f-2bf3-59f5-def3-0c4751cd7204';
    public const string NEWS_MAX_TITLE_SLUG = 'news-max-title';

    // Published with a single very long comment (text overflow / rendering).
    public const string NEWS_LONG_COMMENT_ULID = '019f3419-6259-5e54-573c-2c0cdfc3f5f8';
    public const string NEWS_LONG_COMMENT_SLUG = 'news-long-comment';

    // Slug at the maximum allowed length (255). Fetch by ULID.
    public const string NEWS_MAX_SLUG_ULID = '019f3419-6259-5e54-573c-2c0cdfc3f5f9';

    public const int NEWS_MANY_COMMENTS_COUNT = 30;

    public const int SLUG_MAX_LENGTH = 255;

    // Number of news deterministically attached to NewsCategoryStory::PERFECT.
    public const int CATEGORY_PERFECT_NEWS_COUNT = 3;

    public const int TITLE_MAX_LENGTH = 255;

    public function build(): void
    {
        // Referential data the news/comments hang off.
        UserStory::load();
        NewsCategoryStory::load();

        $admin = UserFactory::find(['email' => UserStory::ADMIN_EMAIL]);
        $mainCategory = NewsCategoryFactory::find(['name' => NewsCategoryStory::PERFECT_NAME]);

        $this->createDeterministic($admin, $mainCategory);
        $this->createRandomFiller();
    }

    private function createDeterministic(User $admin, NewsCategory $mainCategory): void
    {
        $perfect = $this->createPinned(NewsFactory::new(), self::NEWS_PERFECT_ULID, [
            'slug' => self::NEWS_PERFECT_SLUG,
            'title' => 'News perfect',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-10 days'),
            'category' => NewsCategoryFactory::randomOrCreate(),
            'createdBy' => $admin,
        ]);
        NewsCommentFactory::createMany(5, ['news' => $perfect]);

        $this->createPinned(NewsFactory::new(), self::NEWS_NO_COMMENTS_ULID, [
            'slug' => self::NEWS_NO_COMMENTS_SLUG,
            'title' => 'News without comments',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-5 days'),
            'category' => NewsCategoryFactory::randomOrCreate(),
            'createdBy' => $admin,
        ]);

        $this->createPinned(NewsFactory::new(), self::NEWS_DRAFT_ULID, [
            'slug' => self::NEWS_DRAFT_SLUG,
            'title' => 'News draft',
            'status' => PublicationStatus::DRAFT,
            'releasedAt' => null,
            'category' => NewsCategoryFactory::randomOrCreate(),
            'createdBy' => $admin,
        ]);

        $this->createPinned(NewsFactory::new(), self::NEWS_DRAFT_WITH_DATE_ULID, [
            'slug' => self::NEWS_DRAFT_WITH_DATE_SLUG,
            'title' => 'News draft with date',
            'status' => PublicationStatus::DRAFT,
            'releasedAt' => new \DateTimeImmutable('-8 days'),
            'category' => NewsCategoryFactory::randomOrCreate(),
            'createdBy' => $admin,
        ]);

        $this->createPinned(NewsFactory::new(), self::NEWS_ARCHIVED_ULID, [
            'slug' => self::NEWS_ARCHIVED_SLUG,
            'title' => 'News archived',
            'status' => PublicationStatus::ARCHIVED,
            'releasedAt' => new \DateTimeImmutable('-30 days'),
            'category' => NewsCategoryFactory::randomOrCreate(),
            'createdBy' => $admin,
        ]);

        $this->createPinned(NewsFactory::new(), self::NEWS_FUTURE_ULID, [
            'slug' => self::NEWS_FUTURE_SLUG,
            'title' => 'News future',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('+10 days'),
            'category' => NewsCategoryFactory::randomOrCreate(),
            'createdBy' => $admin,
        ]);

        $this->createPinned(NewsFactory::new(), self::NEWS_LONG_CONTENT_ULID, [
            'slug' => self::NEWS_LONG_CONTENT_SLUG,
            'title' => 'News long content',
            'content' => faker()->paragraphs(10, true),
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-2 days'),
            'category' => NewsCategoryFactory::randomOrCreate(),
            'createdBy' => $admin,
        ]);

        $this->createPinned(NewsFactory::new(), self::NEWS_NO_CATEGORY_ULID, [
            'slug' => self::NEWS_NO_CATEGORY_SLUG,
            'title' => 'News without category',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-3 days'),
            'category' => null,
            'createdBy' => $admin,
        ]);

        $this->createPinned(NewsFactory::new(), self::NEWS_NO_AUTHOR_ULID, [
            'slug' => self::NEWS_NO_AUTHOR_SLUG,
            'title' => 'News without author',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-3 days'),
            'category' => NewsCategoryFactory::randomOrCreate(),
            'createdBy' => null,
        ]);

        $deletedCommenter = $this->createPinned(NewsFactory::new(), self::NEWS_DELETED_COMMENTER_ULID, [
            'slug' => self::NEWS_DELETED_COMMENTER_SLUG,
            'title' => 'News with a deleted commenter',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-4 days'),
            'category' => NewsCategoryFactory::randomOrCreate(),
            'createdBy' => $admin,
        ]);
        // Two normal comments + one whose author was deleted.
        NewsCommentFactory::createMany(2, ['news' => $deletedCommenter]);
        NewsCommentFactory::createOne([
            'news' => $deletedCommenter,
            'user' => null,
        ]);

        $manyComments = $this->createPinned(NewsFactory::new(), self::NEWS_MANY_COMMENTS_ULID, [
            'slug' => self::NEWS_MANY_COMMENTS_SLUG,
            'title' => 'News with many comments',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-1 day'),
            'category' => NewsCategoryFactory::randomOrCreate(),
            'createdBy' => $admin,
        ]);
        // Stagger createdAt (-30d to -1d) so date-ordered pagination is deterministic.
        // createdAt is private with no setter, so assign by reflection after instantiation
        // — before persist — overriding the CURRENT_TIMESTAMP default from the lifecycle callback.
        // Foundry seeds Faker, so the spread is reproducible across runs.
        $createdAtProp = new \ReflectionProperty(NewsComment::class, 'createdAt');
        NewsCommentFactory::new()
            ->afterInstantiate(static function (NewsComment $comment) use ($createdAtProp): void {
                $createdAtProp->setValue(
                    $comment,
                    \DateTimeImmutable::createFromInterface(faker()->dateTimeBetween('-30 days', '-1 day')),
                );
            })
            ->many(self::NEWS_MANY_COMMENTS_COUNT)
            ->create(['news' => $manyComments]);

        $longComment = $this->createPinned(NewsFactory::new(), self::NEWS_LONG_COMMENT_ULID, [
            'slug' => self::NEWS_LONG_COMMENT_SLUG,
            'title' => 'News with a very long comment',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-1 day'),
            'category' => NewsCategoryFactory::randomOrCreate(),
            'createdBy' => $admin,
        ]);
        NewsCommentFactory::createOne([
            'news' => $longComment,
            'comment' => implode("\n\n", faker()->paragraphs(40)),
        ]);

        $this->createPinned(NewsFactory::new(), self::NEWS_PUBLISHED_NO_DATE_ULID, [
            'slug' => self::NEWS_PUBLISHED_NO_DATE_SLUG,
            'title' => 'News published without date',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => null,
            'category' => NewsCategoryFactory::randomOrCreate(),
            'createdBy' => $admin,
        ]);

        // A known set of published news under the MAIN category (list-by-category).
        NewsFactory::createMany(self::CATEGORY_PERFECT_NEWS_COUNT, [
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-6 days'),
            'category' => $mainCategory,
            'createdBy' => $admin,
        ]);

        // Title at the max allowed length (255 chars) — boundary case.
        $this->createPinned(NewsFactory::new(), self::NEWS_MAX_TITLE_ULID, [
            'slug' => self::NEWS_MAX_TITLE_SLUG,
            'title' => substr(str_repeat('Very long news title ', 20), 0, self::TITLE_MAX_LENGTH),
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-7 days'),
            'category' => $mainCategory,
            'createdBy' => $admin,
        ]);

        // Slug at the max allowed length (255 chars) — column boundary case.
        $this->createPinned(NewsFactory::new(), self::NEWS_MAX_SLUG_ULID, [
            'slug' => substr(str_repeat('very-long-news-slug-', 20), 0, self::SLUG_MAX_LENGTH),
            'title' => 'News max slug',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-7 days'),
            'category' => $mainCategory,
            'createdBy' => $admin,
        ]);
    }

    private function createRandomFiller(): void
    {
        $randomNews = NewsFactory::createMany(10);
        NewsCommentFactory::createMany(15, static fn (): array => [
            'news' => faker()->randomElement($randomNews),
        ]);
    }
}
