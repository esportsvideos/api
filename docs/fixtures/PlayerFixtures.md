# 🕹️ Player Fixtures

Deterministic Player test cases covering the full matrix of optional-field combinations (linked user or not, partial names, nickname counts) plus column-length boundaries at 255 characters. Also exercises child `PlayerNickname` generation from zero up to many.

Loaded by the `players` story (`PlayerStory`). Pinned cases below are the stable handles for functional tests (fetch by ULID or slug). Random filler is generated on top with [Foundry](https://github.com/zenstruck/foundry) + [Faker](https://fakerphp.github.io/).

---

## Pinned Cases

| Case                     | Ulid                                   | Main nickname                | Slug                        | Firstname | Lastname     | Country | Linked user             | Notes                                                  |
|--------------------------|----------------------------------------|------------------------------|-----------------------------|-----------|--------------|---------|-------------------------|--------------------------------------------------------|
| Perfect                  | `019f3400-3e1c-986a-7b65-cbe3e5ccad01` | `Player perfect`             | `player-perfect`            | `Lee`     | `Sang-hyeok` | `KR`    | `UserStory::USER_EMAIL` | All fields set; 3 nicknames                            |
| No user                  | `019f3400-3e1c-986a-7b65-cbe3e5ccad02` | `Player without user`        | `player-no-user`            | faker     | faker        | faker   | `null`                  | No linked user account; 0 nicknames                    |
| No nicknames             | `019f3400-3e1c-986a-7b65-cbe3e5ccad03` | `Player without nicknames`   | `player-no-nicknames`       | faker     | faker        | faker   | `null`                  | 0 nicknames                                            |
| Many nicknames           | `019f3400-3e1c-986a-7b65-cbe3e5ccad04` | `Player with many nicknames` | `player-many-nicknames`     | faker     | faker        | faker   | `null`                  | 12 nicknames (pagination / listing)                    |
| No name                  | `019f3400-3e1c-986a-7b65-cbe3e5ccad05` | `null`                       | `null`                      | `null`    | `null`       | `null`  | `null`                  | mainNickname null → slug stays null; 0 nicknames       |
| Max nickname (255)       | `019f3400-3e1c-986a-7b65-cbe3e5ccad06` | 255-char string              | `player-max-nickname`       | faker     | faker        | faker   | `null`                  | mainNickname at max length; 0 nicknames                |
| Firstname only           | `019f3400-3e1c-986a-7b65-cbe3e5ccad07` | `Player firstname only`      | `player-firstname-only`     | `Faker`   | `null`       | faker   | `null`                  | Lastname null; 0 nicknames                             |
| Lastname only            | `019f3400-3e1c-986a-7b65-cbe3e5ccad08` | `Player lastname only`       | `player-lastname-only`      | `null`    | `Caps`       | faker   | `null`                  | Firstname null; 0 nicknames                            |
| Max nickname entry (255) | `019f3400-3e1c-986a-7b65-cbe3e5ccad09` | `Player max nickname entry`  | `player-max-nickname-entry` | faker     | faker        | faker   | `null`                  | 1 nickname whose `nickname` is a 255-char string       |
| Max slug (255)           | `019f3400-3e1c-986a-7b65-cbe3e5ccad0a` | `Player max slug`            | 255-char string             | faker     | faker        | faker   | `null`                  | Slug at column max length (fetch by ULID); 0 nicknames |

## Random Filler

`PlayerFactory::createMany(10)` creates 10 random players (faker nicknames, names, country codes; no linked user; authored by the admin). On top, `PlayerNicknameFactory::createMany(20, ...)` creates 20 random `PlayerNickname` rows, each attached to a randomly picked player from those 10.
