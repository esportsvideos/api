<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\UserFactory;
use App\DataFixtures\Factory\UserFavoriteFactory;
use App\DataFixtures\Factory\VideoFactory;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

/**
 * Deterministic UserFavorite test cases + random filler.
 *
 * UserFavorite is a join row (no ULID / not API-exposed on its own): the stable
 * handles are the (user, video) pairs, which the constants below name via the
 * sibling stories' user emails and video slugs.
 */
#[AsFixture(name: 'user_favorites')]
final class UserFavoriteStory extends Story
{
    // The plain member (UserStory::USER) favorites this known set of videos —
    // the deterministic "my favorites" list.
    public const array USER_FAVORITE_VIDEO_SLUGS = [
        VideoStory::VIDEO_PERFECT_SLUG,
        VideoStory::VIDEO_NO_DESCRIPTION_SLUG,
        VideoStory::VIDEO_LONG_DESCRIPTION_SLUG,
        VideoStory::VIDEO_ARCHIVED_SLUG,
        VideoStory::VIDEO_MANY_COMMENTS_SLUG,
    ];

    // A "popular" video favorited by many distinct users (favorite-count handle).
    public const string POPULAR_VIDEO_SLUG = VideoStory::VIDEO_MAX_ALL_SLUG;

    public const int POPULAR_FAVORITES_COUNT = 8;

    public function build(): void
    {
        // Referential data: favorites point at users + videos.
        UserStory::load();
        VideoStory::load();

        $this->createDeterministic();
        $this->createRandomFiller();
    }

    private function createDeterministic(): void
    {
        $user = UserFactory::find(['email' => UserStory::USER_EMAIL]);
        $admin = UserFactory::find(['email' => UserStory::ADMIN_EMAIL]);

        // The member's known favorites list.
        foreach (self::USER_FAVORITE_VIDEO_SLUGS as $slug) {
            UserFavoriteFactory::createOne([
                'user' => $user,
                'video' => VideoFactory::find(['slug' => $slug]),
            ]);
        }

        // Admin favorites the perfect video (distinct (user, video) pair).
        UserFavoriteFactory::createOne([
            'user' => $admin,
            'video' => VideoFactory::find(['slug' => VideoStory::VIDEO_PERFECT_SLUG]),
        ]);

        // A popular video favorited by many distinct users.
        $popular = VideoFactory::find(['slug' => self::POPULAR_VIDEO_SLUG]);
        foreach (UserFactory::randomRange(self::POPULAR_FAVORITES_COUNT, self::POPULAR_FAVORITES_COUNT) as $favouriter) {
            UserFavoriteFactory::createOne([
                'user' => $favouriter,
                'video' => $popular,
            ]);
        }
    }

    private function createRandomFiller(): void
    {
        // Fresh user per favorite guarantees the (user, video) pair is unique.
        UserFavoriteFactory::createMany(10, static fn (): array => [
            'user' => UserFactory::createOne(),
            'video' => VideoFactory::random(),
        ]);
    }
}
