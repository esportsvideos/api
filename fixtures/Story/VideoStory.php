<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\EditorFactory;
use App\DataFixtures\Factory\GameFactory;
use App\DataFixtures\Factory\MusicFactory;
use App\DataFixtures\Factory\PlayerFactory;
use App\DataFixtures\Factory\TagFactory;
use App\DataFixtures\Factory\UserFactory;
use App\DataFixtures\Factory\VideoCategoryFactory;
use App\DataFixtures\Factory\VideoCommentFactory;
use App\DataFixtures\Factory\VideoFactory;
use App\DataFixtures\Factory\VideoLinkFactory;
use App\DataFixtures\Factory\VideoMusicFactory;
use App\DataFixtures\Factory\VideoPictureFactory;
use App\DataFixtures\Story\Traits\PinsUlid;
use App\Entity\User;
use App\Entity\Video;
use App\Entity\VideoComment;
use App\Enum\PublicationStatus;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\faker;

/**
 * Deterministic Video test cases + random filler.
 *
 * The public consts (ULID + slug) are the stable handles for functional tests:
 * fetch by slug (unique, indexed) or by ULID (the API identifier).
 *
 * The PERFECT video is the wiring handle for every relation (tags/players/games/
 * editors + links/comments/musics/pictures), so the full read graph can be
 * asserted deterministically.
 */
#[AsFixture(name: 'videos')]
final class VideoStory extends Story
{
    use PinsUlid;

    // "Perfect" published video: every field + every relation set.
    public const string VIDEO_PERFECT_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb101';
    public const string VIDEO_PERFECT_SLUG = 'video-perfect';

    // No description.
    public const string VIDEO_NO_DESCRIPTION_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb102';
    public const string VIDEO_NO_DESCRIPTION_SLUG = 'video-no-description';

    // Draft (unpublished, no publisher).
    public const string VIDEO_DRAFT_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb103';
    public const string VIDEO_DRAFT_SLUG = 'video-draft';

    // Archived.
    public const string VIDEO_ARCHIVED_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb104';
    public const string VIDEO_ARCHIVED_SLUG = 'video-archived';

    // Published but released in the future (must be hidden from public listing).
    public const string VIDEO_FUTURE_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb105';
    public const string VIDEO_FUTURE_SLUG = 'video-future';

    // Published without a category.
    public const string VIDEO_NO_CATEGORY_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb106';
    public const string VIDEO_NO_CATEGORY_SLUG = 'video-no-category';

    // Published without a publisher (publishedBy null).
    public const string VIDEO_NO_PUBLISHER_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb107';
    public const string VIDEO_NO_PUBLISHER_SLUG = 'video-no-publisher';

    // Bare video: no relations at all (no tags/players/games/editors/links/…).
    public const string VIDEO_NO_RELATIONS_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb108';
    public const string VIDEO_NO_RELATIONS_SLUG = 'video-no-relations';

    // Has relations but no playable/download link.
    public const string VIDEO_NO_LINKS_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb109';
    public const string VIDEO_NO_LINKS_SLUG = 'video-no-links';

    // Many comments (pagination).
    public const string VIDEO_MANY_COMMENTS_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb10a';
    public const string VIDEO_MANY_COMMENTS_SLUG = 'video-many-comments';

    // Has comments including one from a since-deleted user (user null).
    public const string VIDEO_DELETED_COMMENTER_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb10b';
    public const string VIDEO_DELETED_COMMENTER_SLUG = 'video-deleted-commenter';

    // Very long description.
    public const string VIDEO_LONG_DESCRIPTION_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb10c';
    public const string VIDEO_LONG_DESCRIPTION_SLUG = 'video-long-description';

    // A single very long comment (text overflow / rendering).
    public const string VIDEO_LONG_COMMENT_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb10d';
    public const string VIDEO_LONG_COMMENT_SLUG = 'video-long-comment';

    // Title at the maximum allowed length (255).
    public const string VIDEO_MAX_TITLE_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb10e';
    public const string VIDEO_MAX_TITLE_SLUG = 'video-max-title';

    // Has a direct-download link (quality + fileSize + format set).
    public const string VIDEO_DIRECT_DOWNLOAD_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb10f';
    public const string VIDEO_DIRECT_DOWNLOAD_SLUG = 'video-direct-download';

    // Zero duration (edge / inconsistent state).
    public const string VIDEO_ZERO_DURATION_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb110';
    public const string VIDEO_ZERO_DURATION_SLUG = 'video-zero-duration';

    // Duration at the maximum 32-bit signed int (column overflow boundary).
    public const string VIDEO_MAX_DURATION_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb111';
    public const string VIDEO_MAX_DURATION_SLUG = 'video-max-duration';

    // Slug at the maximum allowed length (255). Fetch by ULID.
    public const string VIDEO_MAX_SLUG_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb112';

    // Many games (M2M listing / filtering).
    public const string VIDEO_MANY_GAMES_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb113';
    public const string VIDEO_MANY_GAMES_SLUG = 'video-many-games';

    // Many players.
    public const string VIDEO_MANY_PLAYERS_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb114';
    public const string VIDEO_MANY_PLAYERS_SLUG = 'video-many-players';

    // Many tags.
    public const string VIDEO_MANY_TAGS_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb115';
    public const string VIDEO_MANY_TAGS_SLUG = 'video-many-tags';

    // Many editors.
    public const string VIDEO_MANY_EDITORS_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb116';
    public const string VIDEO_MANY_EDITORS_SLUG = 'video-many-editors';

    // Many links (streaming + download variants).
    public const string VIDEO_MANY_LINKS_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb117';
    public const string VIDEO_MANY_LINKS_SLUG = 'video-many-links';

    // Many musics (ordered soundtrack).
    public const string VIDEO_MANY_MUSICS_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb118';
    public const string VIDEO_MANY_MUSICS_SLUG = 'video-many-musics';

    // Everything at max: all fields maxed + every relation populated heavily.
    public const string VIDEO_MAX_ALL_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb119';
    public const string VIDEO_MAX_ALL_SLUG = 'video-max-all';

    public const int MANY_COMMENTS_COUNT = 30;

    // Count for the "many relations" cases (M2M attach + link/music satellites).
    public const int MANY_RELATED_COUNT = 8;

    public const int MANY_LINKS_COUNT = 10;

    public const int TITLE_MAX_LENGTH = 255;

    public const int SLUG_MAX_LENGTH = 255;

    // Postgres INT is 32-bit signed.
    public const int DURATION_MAX = 2147483647;

    public function build(): void
    {
        // Referential data the videos hang off.
        UserStory::load();
        GameStory::load();
        TagStory::load();
        PlayerStory::load();
        EditorStory::load();
        MusicStory::load();
        VideoCategoryStory::load();

        $admin = UserFactory::find(['email' => UserStory::ADMIN_EMAIL]);

        $this->createDeterministic($admin);
        $this->createRandomFiller();
    }

    private function createDeterministic(User $admin): void
    {
        // Fully wired: every relation points at the sibling stories' PERFECT handles.
        $perfect = $this->createPinned(VideoFactory::new(), self::VIDEO_PERFECT_ULID, [
            'slug' => self::VIDEO_PERFECT_SLUG,
            'title' => 'Video perfect',
            'description' => faker()->paragraph(),
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-10 days'),
            'category' => VideoCategoryFactory::find(['name' => VideoCategoryStory::VIDEO_CATEGORY_PERFECT_NAME]),
            'publishedBy' => $admin,
            'createdBy' => $admin,
            'games' => [GameFactory::find(['slug' => GameStory::GAME_PERFECT_SLUG])],
            'players' => [PlayerFactory::find(['slug' => PlayerStory::PLAYER_PERFECT_SLUG])],
            'tags' => [TagFactory::find(['slug' => TagStory::TAG_PERFECT_SLUG])],
            'editors' => [EditorFactory::find(['nickname' => EditorStory::EDITOR_PERFECT_NICKNAME])],
        ]);
        // A streaming link + a direct-download link.
        VideoLinkFactory::createOne(['video' => $perfect]);
        VideoLinkFactory::new()->directDownload()->create(['video' => $perfect]);
        VideoPictureFactory::createMany(3, ['video' => $perfect]);
        VideoCommentFactory::createMany(5, ['video' => $perfect]);
        // Two ordered musics (distinct musics — the (video, music) pair is unique).
        VideoMusicFactory::createOne([
            'video' => $perfect,
            'music' => MusicFactory::find(['title' => MusicStory::MUSIC_PERFECT_TITLE]),
            'position' => 0,
        ]);
        VideoMusicFactory::createOne([
            'video' => $perfect,
            'music' => MusicFactory::createOne(),
            'position' => 1,
        ]);

        $this->createPinned(VideoFactory::new(), self::VIDEO_NO_DESCRIPTION_ULID, [
            'slug' => self::VIDEO_NO_DESCRIPTION_SLUG,
            'title' => 'Video without description',
            'description' => null,
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-5 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);

        $this->createPinned(VideoFactory::new(), self::VIDEO_DRAFT_ULID, [
            'slug' => self::VIDEO_DRAFT_SLUG,
            'title' => 'Video draft',
            'status' => PublicationStatus::DRAFT,
            'releasedAt' => new \DateTimeImmutable('-3 days'),
            'publishedBy' => null,
            'createdBy' => $admin,
        ]);

        $this->createPinned(VideoFactory::new(), self::VIDEO_ARCHIVED_ULID, [
            'slug' => self::VIDEO_ARCHIVED_SLUG,
            'title' => 'Video archived',
            'status' => PublicationStatus::ARCHIVED,
            'releasedAt' => new \DateTimeImmutable('-30 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);

        $this->createPinned(VideoFactory::new(), self::VIDEO_FUTURE_ULID, [
            'slug' => self::VIDEO_FUTURE_SLUG,
            'title' => 'Video future',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('+1 year'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);

        $this->createPinned(VideoFactory::new(), self::VIDEO_NO_CATEGORY_ULID, [
            'slug' => self::VIDEO_NO_CATEGORY_SLUG,
            'title' => 'Video without category',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-4 days'),
            'category' => null,
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);

        $this->createPinned(VideoFactory::new(), self::VIDEO_NO_PUBLISHER_ULID, [
            'slug' => self::VIDEO_NO_PUBLISHER_SLUG,
            'title' => 'Video without publisher',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-4 days'),
            'publishedBy' => null,
            'createdBy' => $admin,
        ]);

        // Bare video: no relations at all.
        $this->createPinned(VideoFactory::new(), self::VIDEO_NO_RELATIONS_ULID, [
            'slug' => self::VIDEO_NO_RELATIONS_SLUG,
            'title' => 'Video without relations',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-6 days'),
            'category' => null,
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);

        // Has relations but no link (nothing playable/downloadable).
        $this->createPinned(VideoFactory::new(), self::VIDEO_NO_LINKS_ULID, [
            'slug' => self::VIDEO_NO_LINKS_SLUG,
            'title' => 'Video without links',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-6 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
            'games' => [GameFactory::find(['slug' => GameStory::GAME_PERFECT_SLUG])],
        ]);

        $manyComments = $this->createPinned(VideoFactory::new(), self::VIDEO_MANY_COMMENTS_ULID, [
            'slug' => self::VIDEO_MANY_COMMENTS_SLUG,
            'title' => 'Video with many comments',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-1 day'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);
        // Stagger createdAt (-30d to -1d) so date-ordered pagination is deterministic.
        // createdAt is private with no setter, so assign by reflection after instantiation
        // — before persist — overriding the CURRENT_TIMESTAMP default from the lifecycle callback.
        $createdAtProp = new \ReflectionProperty(VideoComment::class, 'createdAt');
        VideoCommentFactory::new()
            ->afterInstantiate(static function (VideoComment $comment) use ($createdAtProp): void {
                $createdAtProp->setValue(
                    $comment,
                    \DateTimeImmutable::createFromInterface(faker()->dateTimeBetween('-30 days', '-1 day')),
                );
            })
            ->many(self::MANY_COMMENTS_COUNT)
            ->create(['video' => $manyComments]);

        $deletedCommenter = $this->createPinned(VideoFactory::new(), self::VIDEO_DELETED_COMMENTER_ULID, [
            'slug' => self::VIDEO_DELETED_COMMENTER_SLUG,
            'title' => 'Video with a deleted commenter',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-4 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);
        // Two normal comments + one whose author was deleted.
        VideoCommentFactory::createMany(2, ['video' => $deletedCommenter]);
        VideoCommentFactory::createOne([
            'video' => $deletedCommenter,
            'user' => null,
        ]);

        $this->createPinned(VideoFactory::new(), self::VIDEO_LONG_DESCRIPTION_ULID, [
            'slug' => self::VIDEO_LONG_DESCRIPTION_SLUG,
            'title' => 'Video long description',
            'description' => faker()->paragraphs(10, true),
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-2 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);

        $longComment = $this->createPinned(VideoFactory::new(), self::VIDEO_LONG_COMMENT_ULID, [
            'slug' => self::VIDEO_LONG_COMMENT_SLUG,
            'title' => 'Video with a very long comment',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-1 day'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);
        VideoCommentFactory::createOne([
            'video' => $longComment,
            'comment' => implode("\n\n", faker()->paragraphs(40)),
        ]);

        // Title at the max allowed length (255 chars) — boundary case.
        $this->createPinned(VideoFactory::new(), self::VIDEO_MAX_TITLE_ULID, [
            'slug' => self::VIDEO_MAX_TITLE_SLUG,
            'title' => substr(str_repeat('Very long video title ', 20), 0, self::TITLE_MAX_LENGTH),
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-7 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);

        // A direct-download link with quality + fileSize + format.
        $directDownload = $this->createPinned(VideoFactory::new(), self::VIDEO_DIRECT_DOWNLOAD_ULID, [
            'slug' => self::VIDEO_DIRECT_DOWNLOAD_SLUG,
            'title' => 'Video with a direct download',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-8 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);
        VideoLinkFactory::new()->directDownload()->create(['video' => $directDownload]);

        // Zero duration — edge/inconsistent state.
        $this->createPinned(VideoFactory::new(), self::VIDEO_ZERO_DURATION_ULID, [
            'slug' => self::VIDEO_ZERO_DURATION_SLUG,
            'title' => 'Video with zero duration',
            'duration' => 0,
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-9 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);

        // Duration at the max 32-bit signed int — column overflow boundary.
        $this->createPinned(VideoFactory::new(), self::VIDEO_MAX_DURATION_ULID, [
            'slug' => self::VIDEO_MAX_DURATION_SLUG,
            'title' => 'Video with max duration',
            'duration' => self::DURATION_MAX,
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-9 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);

        // Slug at the max allowed length (255 chars) — column boundary case.
        $this->createPinned(VideoFactory::new(), self::VIDEO_MAX_SLUG_ULID, [
            'slug' => substr(str_repeat('very-long-video-slug-', 20), 0, self::SLUG_MAX_LENGTH),
            'title' => 'Video max slug',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-9 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);

        // Many games attached (M2M listing / filtering).
        $this->createPinned(VideoFactory::new(), self::VIDEO_MANY_GAMES_ULID, [
            'slug' => self::VIDEO_MANY_GAMES_SLUG,
            'title' => 'Video with many games',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-5 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
            'games' => GameFactory::randomRange(self::MANY_RELATED_COUNT, self::MANY_RELATED_COUNT),
        ]);

        // Many players attached.
        $this->createPinned(VideoFactory::new(), self::VIDEO_MANY_PLAYERS_ULID, [
            'slug' => self::VIDEO_MANY_PLAYERS_SLUG,
            'title' => 'Video with many players',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-5 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
            'players' => PlayerFactory::randomRange(self::MANY_RELATED_COUNT, self::MANY_RELATED_COUNT),
        ]);

        // Many tags attached.
        $this->createPinned(VideoFactory::new(), self::VIDEO_MANY_TAGS_ULID, [
            'slug' => self::VIDEO_MANY_TAGS_SLUG,
            'title' => 'Video with many tags',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-5 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
            'tags' => TagFactory::randomRange(self::MANY_RELATED_COUNT, self::MANY_RELATED_COUNT),
        ]);

        // Many editors attached.
        $this->createPinned(VideoFactory::new(), self::VIDEO_MANY_EDITORS_ULID, [
            'slug' => self::VIDEO_MANY_EDITORS_SLUG,
            'title' => 'Video with many editors',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-5 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
            'editors' => EditorFactory::randomRange(self::MANY_RELATED_COUNT, self::MANY_RELATED_COUNT),
        ]);

        // Many links (streaming + one direct-download).
        $manyLinks = $this->createPinned(VideoFactory::new(), self::VIDEO_MANY_LINKS_ULID, [
            'slug' => self::VIDEO_MANY_LINKS_SLUG,
            'title' => 'Video with many links',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-5 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);
        VideoLinkFactory::createMany(self::MANY_LINKS_COUNT - 1, ['video' => $manyLinks]);
        VideoLinkFactory::new()->directDownload()->create(['video' => $manyLinks]);

        // Many musics (distinct musics — the (video, music) pair is unique — ordered).
        $manyMusics = $this->createPinned(VideoFactory::new(), self::VIDEO_MANY_MUSICS_ULID, [
            'slug' => self::VIDEO_MANY_MUSICS_SLUG,
            'title' => 'Video with many musics',
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('-5 days'),
            'publishedBy' => $admin,
            'createdBy' => $admin,
        ]);
        foreach (MusicFactory::createMany(self::MANY_RELATED_COUNT) as $position => $music) {
            VideoMusicFactory::createOne([
                'video' => $manyMusics,
                'music' => $music,
                'position' => $position,
            ]);
        }

        // Everything at max: every field maxed + every relation populated heavily.
        $maxAll = $this->createPinned(VideoFactory::new(), self::VIDEO_MAX_ALL_ULID, [
            'slug' => self::VIDEO_MAX_ALL_SLUG,
            'title' => substr(str_repeat('Very long video title ', 20), 0, self::TITLE_MAX_LENGTH),
            'description' => faker()->paragraphs(10, true),
            'duration' => self::DURATION_MAX,
            'status' => PublicationStatus::PUBLISHED,
            'releasedAt' => new \DateTimeImmutable('+1 year'),
            'category' => VideoCategoryFactory::find(['name' => VideoCategoryStory::VIDEO_CATEGORY_PERFECT_NAME]),
            'publishedBy' => $admin,
            'createdBy' => $admin,
            'games' => GameFactory::randomRange(self::MANY_RELATED_COUNT, self::MANY_RELATED_COUNT),
            'players' => PlayerFactory::randomRange(self::MANY_RELATED_COUNT, self::MANY_RELATED_COUNT),
            'tags' => TagFactory::randomRange(self::MANY_RELATED_COUNT, self::MANY_RELATED_COUNT),
            'editors' => EditorFactory::randomRange(self::MANY_RELATED_COUNT, self::MANY_RELATED_COUNT),
        ]);
        VideoLinkFactory::createMany(self::MANY_LINKS_COUNT - 1, ['video' => $maxAll]);
        VideoLinkFactory::new()->directDownload()->create(['video' => $maxAll]);
        VideoPictureFactory::createMany(self::MANY_RELATED_COUNT, ['video' => $maxAll]);
        VideoCommentFactory::createMany(self::MANY_COMMENTS_COUNT, ['video' => $maxAll]);
        foreach (MusicFactory::createMany(self::MANY_RELATED_COUNT) as $position => $music) {
            VideoMusicFactory::createOne([
                'video' => $maxAll,
                'music' => $music,
                'position' => $position,
            ]);
        }
    }

    private function createRandomFiller(): void
    {
        $videos = VideoFactory::createMany(10);
        // A streaming link on each so filler videos are playable.
        VideoLinkFactory::createMany(10, fn (): array => [
            'video' => faker()->randomElement($videos),
        ]);
        VideoCommentFactory::createMany(20, fn (): array => [
            'video' => faker()->randomElement($videos),
        ]);
    }
}
