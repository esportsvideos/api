# 🎵 Music Fixtures

Deterministic Music test cases covering the optional-album variation and per-field 255-character boundary cases (title, artist, album, and all combined). Music is not sluggable.

Loaded by the `musics` story (`MusicStory`). Pinned cases below are the stable handles for functional tests (fetch by ULID; titles are unique in the fixtures for convenience). Random filler is generated on top with [Foundry](https://github.com/zenstruck/foundry) + [Faker](https://fakerphp.github.io/).

---

## Pinned Cases

| Case             | Ulid                                   | Title                   | Artist          | Album                 | Notes                          |
|------------------|----------------------------------------|-------------------------|-----------------|-----------------------|--------------------------------|
| Perfect          | `019f3400-3e1c-986a-7b65-cbe3e5ccb001` | `Music perfect`         | `The Prodigy`   | `The Fat of the Land` | Title + artist + album all set |
| No album         | `019f3400-3e1c-986a-7b65-cbe3e5ccb002` | `Music without album`   | faker           | `null`                | Album omitted                  |
| Max title (255)  | `019f3400-3e1c-986a-7b65-cbe3e5ccb003` | 255-char string         | faker           | `null`                | Title at column max length     |
| Max artist (255) | `019f3400-3e1c-986a-7b65-cbe3e5ccb004` | `Music with max artist` | 255-char string | `null`                | Artist at column max length    |
| Max album (255)  | `019f3400-3e1c-986a-7b65-cbe3e5ccb005` | `Music with max album`  | faker           | 255-char string       | Album at column max length     |
| Max all (255)    | `019f3400-3e1c-986a-7b65-cbe3e5ccb006` | 255-char string         | 255-char string | 255-char string       | Every field at max length      |

## Random Filler

`MusicFactory::createMany(10)` creates 10 random musics (faker title, artist, and optional album — some rows will have a null album; authored by the admin).
