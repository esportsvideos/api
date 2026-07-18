# 🎞️ Playlist Fixtures

Deterministic `Playlist` test cases plus random filler. Each playlist belongs to a user and holds an ordered set of `PlaylistVideo` child rows.

Loaded by the `playlists` story (`PlaylistStory`). Pinned cases below are the stable handles for functional tests (fetch by ULID). Random filler is generated on top with [Foundry](https://github.com/zenstruck/foundry) + [Faker](https://fakerphp.github.io/).

---

## Pinned Cases

| Case        | Ulid                                   | Title                                                                            | Videos count | Owner                     | Notes                                                                                                                                                                    |
|-------------|----------------------------------------|----------------------------------------------------------------------------------|--------------|---------------------------|--------------------------------------------------------------------------------------------------------------------------------------------------------------------------|
| Perfect     | `019f3400-3e1c-986a-7b65-cbe3e5ccb201` | `Playlist perfect`                                                               | 5            | `user@esports-videos.com` | Known ordered set of 5 `PlaylistVideo` rows (positions 0–4): `video-perfect`, `video-no-description`, `video-long-description`, `video-archived`, `video-many-comments`. |
| Empty       | `019f3400-3e1c-986a-7b65-cbe3e5ccb202` | `Playlist empty`                                                                 | 0            | `user@esports-videos.com` | No `PlaylistVideo` rows.                                                                                                                                                 |
| Single item | `019f3400-3e1c-986a-7b65-cbe3e5ccb203` | `Playlist single item`                                                           | 1            | `user@esports-videos.com` | One `PlaylistVideo` row at position 0 pointing to `video-perfect`.                                                                                                       |
| Many items  | `019f3400-3e1c-986a-7b65-cbe3e5ccb204` | `Playlist many items`                                                            | 12           | `user@esports-videos.com` | 12 distinct videos via `VideoFactory::randomRange(12, 12)`, ordered positions 0–11. For pagination / ordering tests.                                                     |
| Max title   | `019f3400-3e1c-986a-7b65-cbe3e5ccb205` | `255-char string` (`'Very long playlist title '` repeated 20×, truncated to 255) | 0            | `user@esports-videos.com` | Title at the maximum allowed length (255). Boundary case. No `PlaylistVideo` rows.                                                                                       |

Owner for all pinned cases is the plain member resolved via `UserFactory::find(['email' => UserStory::USER_EMAIL])` → `user@esports-videos.com`.

## Random Filler

`PlaylistFactory::createMany(10)` creates 10 extra playlists (title = `faker` unique 3-word sentence, owner = `UserFactory::randomOrCreate()`). For each, `VideoFactory::randomRange(3, 5)` yields between 3 and 5 distinct videos, and one `PlaylistVideo` is created per video with an incrementing `position`. Because `randomRange` returns a distinct set, every `(playlist, video)` pair stays unique.
