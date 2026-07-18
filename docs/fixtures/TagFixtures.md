# 🏷️ Tag Fixtures

Deterministic Tag cases covering the optional description field and 255-char boundary limits on name and slug. Tags are authored by the pinned admin user.

Loaded by the `tags` story (`TagStory`). Pinned cases below are the stable handles for functional tests (fetch by ULID or slug). Random filler is generated on top with [Foundry](https://github.com/zenstruck/foundry) + [Faker](https://fakerphp.github.io/).

---

## Pinned Cases

| Case             | Ulid                                   | Name                    | Slug                 | Description         | Notes                               |
|------------------|----------------------------------------|-------------------------|----------------------|---------------------|-------------------------------------|
| Perfect          | `019f3400-3e1c-986a-7b65-cbe3e5ccac01` | Tag perfect             | tag-perfect          | faker paragraph     | All fields set                      |
| No description   | `019f3400-3e1c-986a-7b65-cbe3e5ccac02` | Tag without description | tag-no-description   | null                | Description omitted                 |
| Max name (255)   | `019f3400-3e1c-986a-7b65-cbe3e5ccac03` | 255-char string         | tag-max-name         | faker paragraph     | Name at column limit                |
| Long description | `019f3400-3e1c-986a-7b65-cbe3e5ccac04` | Tag long description    | tag-long-description | faker 10 paragraphs | Very long description               |
| Max slug (255)   | `019f3400-3e1c-986a-7b65-cbe3e5ccac05` | Tag max slug            | 255-char slug        | faker paragraph     | Slug at column limit; fetch by ULID |

## Random Filler

`TagFactory::createMany(10)` adds 10 extra tags. Each gets a unique Faker name (up to 255 chars), an optional Faker paragraph description, and `createdBy` set to the pinned admin user (`UserStory` is loaded first).
