# 🎬 Video Fixtures

The richest entity in the dataset. These fixtures deliberately cover every publication `status` (published / draft / archived), the future-release edge, the full relation graph (games / players / tags / editors + links / musics / pictures / comments), sparse variants (no description, no category, no publisher, no relations, no links), pagination stress (many comments / many links / many musics / many of each M2M), and column-boundary edges (max title, max slug, zero duration, max 32-bit duration, everything-at-max).

Loaded by the `videos` story (`VideoStory`). Pinned cases below are the stable handles for functional tests (fetch by ULID or slug). Random filler is generated on top with [Foundry](https://github.com/zenstruck/foundry) + [Faker](https://fakerphp.github.io/).

The **Perfect** case is the wiring handle for every relation, so the full read graph can be asserted deterministically.

---

## Pinned Cases

| Case              | Ulid                                   | Title                                                                 | Status    | Relations                                                                                                                      | Notes                                                                                                         |
|-------------------|----------------------------------------|-----------------------------------------------------------------------|-----------|--------------------------------------------------------------------------------------------------------------------------------|---------------------------------------------------------------------------------------------------------------|
| Perfect           | `019f3400-3e1c-986a-7b65-cbe3e5ccb101` | `Video perfect`                                                       | PUBLISHED | 1 game/player/tag/editor · category `Perfect` · 2 links (1 streaming + 1 direct-download) · 3 pictures · 5 comments · 2 musics | Fully wired handle; every field + every relation set. `releasedAt` -10 days. `description` = faker.           |
| No description    | `019f3400-3e1c-986a-7b65-cbe3e5ccb102` | `Video without description`                                           | PUBLISHED | none                                                                                                                           | `description` = null. `releasedAt` -5 days.                                                                   |
| Draft             | `019f3400-3e1c-986a-7b65-cbe3e5ccb103` | `Video draft`                                                         | DRAFT     | none                                                                                                                           | Unpublished; `publishedBy` = null. `releasedAt` -3 days.                                                      |
| Archived          | `019f3400-3e1c-986a-7b65-cbe3e5ccb104` | `Video archived`                                                      | ARCHIVED  | none                                                                                                                           | `releasedAt` -30 days.                                                                                        |
| Future (+1y)      | `019f3400-3e1c-986a-7b65-cbe3e5ccb105` | `Video future`                                                        | PUBLISHED | none                                                                                                                           | `releasedAt` +1 year — must be hidden from public listing.                                                    |
| No category       | `019f3400-3e1c-986a-7b65-cbe3e5ccb106` | `Video without category`                                              | PUBLISHED | none                                                                                                                           | `category` = null. `releasedAt` -4 days.                                                                      |
| No publisher      | `019f3400-3e1c-986a-7b65-cbe3e5ccb107` | `Video without publisher`                                             | PUBLISHED | none                                                                                                                           | `publishedBy` = null. `releasedAt` -4 days.                                                                   |
| No relations      | `019f3400-3e1c-986a-7b65-cbe3e5ccb108` | `Video without relations`                                             | PUBLISHED | none                                                                                                                           | Bare video; `category` = null. `releasedAt` -6 days.                                                          |
| No links          | `019f3400-3e1c-986a-7b65-cbe3e5ccb109` | `Video without links`                                                 | PUBLISHED | 1 game · no link                                                                                                               | Has a relation but nothing playable/downloadable. `releasedAt` -6 days.                                       |
| Many comments     | `019f3400-3e1c-986a-7b65-cbe3e5ccb10a` | `Video with many comments`                                            | PUBLISHED | 30 comments                                                                                                                    | Comments' `createdAt` staggered -30d…-1d (reflection) for deterministic date pagination. `releasedAt` -1 day. |
| Deleted commenter | `019f3400-3e1c-986a-7b65-cbe3e5ccb10b` | `Video with a deleted commenter`                                      | PUBLISHED | 3 comments (1 with `user` = null)                                                                                              | 2 normal comments + 1 whose author was deleted. `releasedAt` -4 days.                                         |
| Long description  | `019f3400-3e1c-986a-7b65-cbe3e5ccb10c` | `Video long description`                                              | PUBLISHED | none                                                                                                                           | `description` = faker 10 paragraphs. `releasedAt` -2 days.                                                    |
| Long comment      | `019f3400-3e1c-986a-7b65-cbe3e5ccb10d` | `Video with a very long comment`                                      | PUBLISHED | 1 comment                                                                                                                      | Single comment = faker 40 paragraphs (text overflow / rendering). `releasedAt` -1 day.                        |
| Max title (255)   | `019f3400-3e1c-986a-7b65-cbe3e5ccb10e` | 255-char string (`Very long video title ` repeated, truncated to 255) | PUBLISHED | none                                                                                                                           | Title at max allowed length. `releasedAt` -7 days.                                                            |
| Direct download   | `019f3400-3e1c-986a-7b65-cbe3e5ccb10f` | `Video with a direct download`                                        | PUBLISHED | 1 direct-download link                                                                                                         | Link carries quality + fileSize + format. `releasedAt` -8 days.                                               |
| Zero duration     | `019f3400-3e1c-986a-7b65-cbe3e5ccb110` | `Video with zero duration`                                            | PUBLISHED | none                                                                                                                           | `duration` = 0 (edge / inconsistent state). `releasedAt` -9 days.                                             |
| Max duration      | `019f3400-3e1c-986a-7b65-cbe3e5ccb111` | `Video with max duration`                                             | PUBLISHED | none                                                                                                                           | `duration` = 2147483647 (32-bit signed int overflow boundary). `releasedAt` -9 days.                          |
| Max slug (255)    | `019f3400-3e1c-986a-7b65-cbe3e5ccb112` | `Video max slug`                                                      | PUBLISHED | none                                                                                                                           | Slug = 255-char string (`very-long-video-slug-` repeated, truncated). Fetch by ULID. `releasedAt` -9 days.    |
| Many games        | `019f3400-3e1c-986a-7b65-cbe3e5ccb113` | `Video with many games`                                               | PUBLISHED | 8 games                                                                                                                        | M2M listing / filtering. `releasedAt` -5 days.                                                                |
| Many players      | `019f3400-3e1c-986a-7b65-cbe3e5ccb114` | `Video with many players`                                             | PUBLISHED | 8 players                                                                                                                      | `releasedAt` -5 days.                                                                                         |
| Many tags         | `019f3400-3e1c-986a-7b65-cbe3e5ccb115` | `Video with many tags`                                                | PUBLISHED | 8 tags                                                                                                                         | `releasedAt` -5 days.                                                                                         |
| Many editors      | `019f3400-3e1c-986a-7b65-cbe3e5ccb116` | `Video with many editors`                                             | PUBLISHED | 8 editors                                                                                                                      | `releasedAt` -5 days.                                                                                         |
| Many links        | `019f3400-3e1c-986a-7b65-cbe3e5ccb117` | `Video with many links`                                               | PUBLISHED | 10 links (9 streaming + 1 direct-download)                                                                                     | Streaming + download variants. `releasedAt` -5 days.                                                          |
| Many musics       | `019f3400-3e1c-986a-7b65-cbe3e5ccb118` | `Video with many musics`                                              | PUBLISHED | 8 musics (positions 0…7)                                                                                                       | Distinct musics; `(video, music)` pair is unique; ordered. `releasedAt` -5 days.                              |
| Max all           | `019f3400-3e1c-986a-7b65-cbe3e5ccb119` | 255-char string (`Very long video title ` repeated, truncated to 255) | PUBLISHED | 8 games · 8 players · 8 tags · 8 editors · 10 links · 8 pictures · 30 comments · 8 musics · category `Perfect`                 | Everything at max: `description` = faker 10 paragraphs, `duration` = 2147483647, `releasedAt` +1 year.        |

> Durations not listed above are faker `numberBetween(30, 7200)`. All pinned cases are `createdBy` / `publishedBy` the admin user (except where `publishedBy` = null is called out).

## Related Records

### 🔗 Video Links

`VideoLinkFactory` builds a safe, self-referencing URL rather than a real external link. The link's own ULID is set at construction, and `initialize()` (via `afterInstantiate`) rewrites the `link` to:

```
https://www.esports-videos.com/fake-link/{ulid}
```

Defaults: `type` = `STREAMING`, `clickCount` = faker `numberBetween(0, 5000)`, and `quality` / `fileSize` / `format` all null. The `directDownload()` state flips `type` to `DIRECT_LINK` and populates `quality` (random `VideoQuality`), `fileSize` (string, faker `numberBetween(50_000_000, 8_000_000_000)`), and `format` (random `VideoFormat`). `createdBy` = admin.

### 🎵 Video Music

`VideoMusicFactory` is the ordered join between a video and a music track. Defaults: `music` = `randomOrCreate`, `position` = 0. In the story, each `(video, music)` pair is unique and `position` is assigned explicitly (0, 1 on Perfect; 0…7 on Many musics / Max all) so the soundtrack ordering is deterministic.

### 🖼️ Video Pictures

`VideoPictureFactory` builds a stable image URL seeded by the picture's own ULID via `initialize()`:

```
https://picsum.photos/seed/{ulid}/1280/720
```

`createdBy` = admin. Perfect has 3 pictures; Max all has 8.

### 💬 Video Comments

`VideoCommentFactory` defaults: `user` = `randomOrCreate`, `comment` = faker `paragraph()`. Overridden in the story for the special cases — `user` = null (deleted commenter), a 40-paragraph body (long comment), and reflection-assigned `createdAt` staggered -30d…-1d (many comments) for deterministic date-ordered pagination.

## Random Filler

On top of the pinned cases, `createRandomFiller()` adds:

- **10** random videos (`VideoFactory::createMany(10)`).
- **10** streaming links, each attached to a random filler video, so every filler video is playable.
- **20** comments, each attached to a random filler video.
