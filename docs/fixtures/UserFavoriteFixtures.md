# ⭐ UserFavorite Fixtures

Deterministic `UserFavorite` test cases plus random filler. `UserFavorite` is a join row with a composite-unique `(user, video)` pair — it has no ULID and is not API-exposed on its own, so the stable handles are the `(user, video)` pairs named below via sibling stories' user emails and video slugs.

Loaded by the `user_favorites` story (`UserFavoriteStory`). Pinned cases below are the stable handles for functional tests (fetch by ULID). Random filler is generated on top with [Foundry](https://github.com/zenstruck/foundry) + [Faker](https://fakerphp.github.io/).

---

## Pinned Cases

No ULID pins — `UserFavorite` is a composite-unique join row. The deterministic favorites are documented by scenario instead:

| Scenario                | User                                                         | Video(s)                                                                                                   | Count | Notes                                                                      |
|-------------------------|--------------------------------------------------------------|------------------------------------------------------------------------------------------------------------|-------|----------------------------------------------------------------------------|
| Member's favorites list | `user@esports-videos.com`                                    | `video-perfect`, `video-no-description`, `video-long-description`, `video-archived`, `video-many-comments` | 5     | The plain member's known "my favorites" set. One `UserFavorite` per slug.  |
| Admin favorites perfect | `admin@esports-videos.com`                                   | `video-perfect`                                                                                            | 1     | Distinct `(user, video)` pair — admin also favorites the perfect video.    |
| Popular video           | 8 distinct random users via `UserFactory::randomRange(8, 8)` | `video-max-all`                                                                                            | 8     | Favorite-count handle: one popular video favorited by many distinct users. |

## Random Filler

`UserFavoriteFactory::createMany(10, ...)` creates 10 extra favorites. Each uses a fresh user (`UserFactory::createOne()`) paired with `VideoFactory::random()`. Minting a new user per favorite guarantees the composite-unique `(user, video)` pair is always distinct, so no unique-constraint collisions can occur.
