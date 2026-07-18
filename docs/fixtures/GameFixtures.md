# 🎮 Game Fixtures

Deterministic Game cases covering optional fields (description, icon), a broken-icon rendering case, and 255-char boundary limits on name and slug. Games are authored by the pinned admin user.

Loaded by the `games` story (`GameStory`). Pinned cases below are the stable handles for functional tests (fetch by ULID or slug). Random filler is generated on top with [Foundry](https://github.com/zenstruck/foundry) + [Faker](https://fakerphp.github.io/).

---

## Pinned Cases

| Case             | Ulid                                   | Name                     | Slug                  | Description         | Icon                      | Notes                                      |
|------------------|----------------------------------------|--------------------------|-----------------------|---------------------|---------------------------|--------------------------------------------|
| Perfect          | `019f3400-3e1c-986a-7b65-cbe3e5ccab01` | Game perfect             | game-perfect          | faker paragraph     | game-perfect.png          | All fields set                             |
| No description   | `019f3400-3e1c-986a-7b65-cbe3e5ccab02` | Game without description | game-no-description   | null                | game-no-description.png   | Description omitted                        |
| No icon          | `019f3400-3e1c-986a-7b65-cbe3e5ccab03` | Game without icon        | game-no-icon          | faker paragraph     | null                      | Icon omitted                               |
| Max name (255)   | `019f3400-3e1c-986a-7b65-cbe3e5ccab04` | 255-char string          | game-max-name         | faker paragraph     | null                      | Name at column limit                       |
| Long description | `019f3400-3e1c-986a-7b65-cbe3e5ccab05` | Game long description    | game-long-description | faker 10 paragraphs | game-long-description.png | Very long description                      |
| Wrong icon       | `019f3400-3e1c-986a-7b65-cbe3e5ccab06` | Game wrong icon          | game-wrong-icon       | faker paragraph     | does-not-exist.png        | Icon file missing (broken-image edge case) |
| Max slug (255)   | `019f3400-3e1c-986a-7b65-cbe3e5ccab07` | Game max slug            | 255-char slug         | faker paragraph     | null                      | Slug at column limit; fetch by ULID        |

## Random Filler

`GameFactory::createMany(10)` adds 10 extra games. Each gets a unique Faker name (up to 255 chars), an optional Faker paragraph description, a null icon, and `createdBy` set to the pinned admin user (`UserStory` is loaded first).
