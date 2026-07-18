<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\PlaylistFactory;
use App\DataFixtures\Factory\PlaylistVideoFactory;
use App\DataFixtures\Factory\UserFactory;
use App\DataFixtures\Factory\VideoFactory;
use App\DataFixtures\Story\Traits\PinsUlid;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

/**
 * Deterministic Playlist test cases + random filler.
 *
 * The public consts (ULID) are the stable handles for functional tests: fetch by
 * ULID (the API identifier). Ordered items are PlaylistVideo rows.
 */
#[AsFixture(name: 'playlists')]
final class PlaylistStory extends Story
{
    use PinsUlid;

    // "Perfect" playlist: titled, owned by the member, several ordered videos.
    public const string PLAYLIST_PERFECT_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb201';

    // Empty playlist (no items).
    public const string PLAYLIST_EMPTY_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb202';

    // Single item.
    public const string PLAYLIST_SINGLE_ITEM_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb203';

    // Many items (pagination / ordering).
    public const string PLAYLIST_MANY_ITEMS_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb204';

    // Title at the maximum allowed length (255).
    public const string PLAYLIST_MAX_TITLE_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb205';

    // The perfect playlist holds this known ordered set of videos.
    public const array PERFECT_VIDEO_SLUGS = [
        VideoStory::VIDEO_PERFECT_SLUG,
        VideoStory::VIDEO_NO_DESCRIPTION_SLUG,
        VideoStory::VIDEO_LONG_DESCRIPTION_SLUG,
        VideoStory::VIDEO_ARCHIVED_SLUG,
        VideoStory::VIDEO_MANY_COMMENTS_SLUG,
    ];

    public const int MANY_ITEMS_COUNT = 12;

    public const int TITLE_MAX_LENGTH = 255;

    public function build(): void
    {
        // Referential data: playlists belong to users and reference videos.
        UserStory::load();
        VideoStory::load();

        $this->createDeterministic();
        $this->createRandomFiller();
    }

    private function createDeterministic(): void
    {
        $user = UserFactory::find(['email' => UserStory::USER_EMAIL]);

        // Perfect: a known ordered set of videos.
        $perfect = $this->createPinned(PlaylistFactory::new(), self::PLAYLIST_PERFECT_ULID, [
            'title' => 'Playlist perfect',
            'user' => $user,
        ]);
        foreach (self::PERFECT_VIDEO_SLUGS as $position => $slug) {
            PlaylistVideoFactory::createOne([
                'playlist' => $perfect,
                'video' => VideoFactory::find(['slug' => $slug]),
                'position' => $position,
            ]);
        }

        // Empty playlist — no items.
        $this->createPinned(PlaylistFactory::new(), self::PLAYLIST_EMPTY_ULID, [
            'title' => 'Playlist empty',
            'user' => $user,
        ]);

        // Single item.
        $singleItem = $this->createPinned(PlaylistFactory::new(), self::PLAYLIST_SINGLE_ITEM_ULID, [
            'title' => 'Playlist single item',
            'user' => $user,
        ]);
        PlaylistVideoFactory::createOne([
            'playlist' => $singleItem,
            'video' => VideoFactory::find(['slug' => VideoStory::VIDEO_PERFECT_SLUG]),
            'position' => 0,
        ]);

        // Many items — distinct videos, ordered.
        $manyItems = $this->createPinned(PlaylistFactory::new(), self::PLAYLIST_MANY_ITEMS_ULID, [
            'title' => 'Playlist many items',
            'user' => $user,
        ]);
        foreach (VideoFactory::randomRange(self::MANY_ITEMS_COUNT, self::MANY_ITEMS_COUNT) as $position => $video) {
            PlaylistVideoFactory::createOne([
                'playlist' => $manyItems,
                'video' => $video,
                'position' => $position,
            ]);
        }

        // Title at the max allowed length (255 chars) — boundary case.
        $this->createPinned(PlaylistFactory::new(), self::PLAYLIST_MAX_TITLE_ULID, [
            'title' => substr(str_repeat('Very long playlist title ', 20), 0, self::TITLE_MAX_LENGTH),
            'user' => $user,
        ]);
    }

    private function createRandomFiller(): void
    {
        $playlists = PlaylistFactory::createMany(10);
        foreach ($playlists as $playlist) {
            // randomRange returns a distinct set, so (playlist, video) stays unique.
            foreach (VideoFactory::randomRange(3, 5) as $position => $video) {
                PlaylistVideoFactory::createOne([
                    'playlist' => $playlist,
                    'video' => $video,
                    'position' => $position,
                ]);
            }
        }
    }
}
