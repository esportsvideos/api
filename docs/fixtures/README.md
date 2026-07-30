# 🧪 Fixtures Overview

Test fixtures for the esports-videos API. Data is built with [Foundry](https://github.com/zenstruck/foundry) factories organized into [Foundry stories](https://github.com/zenstruck/foundry#stories), one story per entity.

Each story mixes **deterministic pinned cases** (stable ULIDs/slugs used as handles in functional tests, covering edge cases and column boundaries) with **random filler** (bulk `createMany(...)` rows for realistic volume).

---

## ⚙️ Usage

Load everything (the `main` story loads every other story in dependency order):

```bash
bin/console foundry:load-fixtures main
```

Load a single entity's story by its fixture name:

```bash
bin/console foundry:load-fixtures users
bin/console foundry:load-fixtures videos
```

> `foundry:load-fixtures <name>` purges the database before each load. Stories are idempotent — loading `main` loads each dependency once, in order.

The default DB uses the `www-data` user inside the PHP container:

```bash
docker compose exec --user=www-data -T php bin/console foundry:load-fixtures main --no-interaction
```

## 📚 Fixture Files

| Story (fixture name) | Documentation                                          |
|----------------------|--------------------------------------------------------|
| `users`              | 👤 [UserFixtures](UserFixtures.md)                     |
| `games`              | 🎮 [GameFixtures](GameFixtures.md)                     |
| `tags`               | 🏷️ [TagFixtures](TagFixtures.md)                      |
| `players`            | 🕹️ [PlayerFixtures](PlayerFixtures.md)                |
| `editors`            | ✂️ [EditorFixtures](EditorFixtures.md)                 |
| `musics`             | 🎵 [MusicFixtures](MusicFixtures.md)                   |
| `video_categories`   | 📂 [VideoCategoryFixtures](VideoCategoryFixtures.md)   |
| `videos`             | 🎬 [VideoFixtures](VideoFixtures.md)                   |
| `user_favorites`     | ⭐ [UserFavoriteFixtures](UserFavoriteFixtures.md)      |
| `playlists`          | 🎞️ [PlaylistFixtures](PlaylistFixtures.md)            |
| `change_proposals`   | 📝 [ChangeProposalFixtures](ChangeProposalFixtures.md) |
| `dead_link_reports`  | 🚩 [DeadLinkReportFixtures](DeadLinkReportFixtures.md) |
| `news_categories`    | 🗂️ [NewsCategoryFixtures](NewsCategoryFixtures.md)    |
| `news`               | 📰 [NewsFixtures](NewsFixtures.md)                     |

## 🔗 Load Order

The `main` story loads dependencies first so foreign keys resolve:

```
games → tags → players → video_categories → editors → musics
      → videos → user_favorites → playlists
      → change_proposals → dead_link_reports → news
```

`users` is loaded transitively by every story that needs an author (`createdBy` = admin).

## 📝 Notes

- All fixture users (pinned and random filler) share the password **`esv`**.
- ULIDs are pinned via reflection (`PinsUlid` trait) so functional tests can reference exact rows.
- Sluggable entities also expose a `*_SLUG` const; fetch by slug (unique, indexed) or by ULID (the API identifier).
- Fixtures use 🧙 [Foundry](https://github.com/zenstruck/foundry) and 🤖 [Faker](https://fakerphp.github.io/).
