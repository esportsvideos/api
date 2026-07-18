<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\MusicFactory;
use App\DataFixtures\Story\Traits\PinsUlid;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\faker;

/**
 * Deterministic Music test cases + random filler.
 *
 * Music is not sluggable, so the stable handle for functional tests is the ULID
 * (the API identifier); the title is unique in the fixtures for convenience.
 */
#[AsFixture(name: 'musics')]
final class MusicStory extends Story
{
    use PinsUlid;

    // "Perfect" music: title + artist + album set.
    public const string MUSIC_PERFECT_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb001';
    public const string MUSIC_PERFECT_TITLE = 'Music perfect';

    // No album.
    public const string MUSIC_NO_ALBUM_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb002';
    public const string MUSIC_NO_ALBUM_TITLE = 'Music without album';

    // Title at the maximum allowed length (255).
    public const string MUSIC_MAX_TITLE_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb003';

    // Artist at the maximum allowed length (255).
    public const string MUSIC_MAX_ARTIST_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb004';

    // Album at the maximum allowed length (255).
    public const string MUSIC_MAX_ALBUM_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb005';

    // Every field at the maximum allowed length (255).
    public const string MUSIC_MAX_ALL_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb006';

    public const int TITLE_MAX_LENGTH = 255;

    public const int ARTIST_MAX_LENGTH = 255;

    public const int ALBUM_MAX_LENGTH = 255;

    public function build(): void
    {
        // Referential data: musics are authored by the admin (createdBy).
        UserStory::load();

        $this->createDeterministic();
        $this->createRandomFiller();
    }

    private function createDeterministic(): void
    {
        $this->createPinned(MusicFactory::new(), self::MUSIC_PERFECT_ULID, [
            'title' => self::MUSIC_PERFECT_TITLE,
            'artist' => 'The Prodigy',
            'album' => 'The Fat of the Land',
        ]);

        $this->createPinned(MusicFactory::new(), self::MUSIC_NO_ALBUM_ULID, [
            'title' => self::MUSIC_NO_ALBUM_TITLE,
            'artist' => faker()->name(),
            'album' => null,
        ]);

        // Title at the max allowed length (255 chars) — boundary case.
        $this->createPinned(MusicFactory::new(), self::MUSIC_MAX_TITLE_ULID, [
            'title' => substr(str_repeat('Very long music title ', 20), 0, self::TITLE_MAX_LENGTH),
            'artist' => faker()->name(),
        ]);

        // Artist at the max allowed length (255 chars) — boundary case.
        $this->createPinned(MusicFactory::new(), self::MUSIC_MAX_ARTIST_ULID, [
            'title' => 'Music with max artist',
            'artist' => substr(str_repeat('Very long artist name ', 20), 0, self::ARTIST_MAX_LENGTH),
        ]);

        // Album at the max allowed length (255 chars) — boundary case.
        $this->createPinned(MusicFactory::new(), self::MUSIC_MAX_ALBUM_ULID, [
            'title' => 'Music with max album',
            'artist' => faker()->name(),
            'album' => substr(str_repeat('Very long album name ', 20), 0, self::ALBUM_MAX_LENGTH),
        ]);

        // Every field at the max allowed length (255 chars) — combined boundary case.
        $this->createPinned(MusicFactory::new(), self::MUSIC_MAX_ALL_ULID, [
            'title' => substr(str_repeat('Very long music title ', 20), 0, self::TITLE_MAX_LENGTH),
            'artist' => substr(str_repeat('Very long artist name ', 20), 0, self::ARTIST_MAX_LENGTH),
            'album' => substr(str_repeat('Very long album name ', 20), 0, self::ALBUM_MAX_LENGTH),
        ]);
    }

    private function createRandomFiller(): void
    {
        MusicFactory::createMany(10);
    }
}
