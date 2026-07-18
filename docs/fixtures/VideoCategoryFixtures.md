# 📂 VideoCategory Fixtures

Deterministic `VideoCategory` test data covering the "perfect" record, a missing description, and boundary cases where the name and/or description sit at their maximum length. VideoCategory is not sluggable, so the stable handles are the ULID (the API identifier) and the name (unique, indexed).

Loaded by the `video_categories` story (`VideoCategoryStory`). Pinned cases below are the stable handles for functional tests (fetch by ULID or name). Random filler is generated on top with [Foundry](https://github.com/zenstruck/foundry) + [Faker](https://fakerphp.github.io/).

---

## Pinned Cases

| Case             | Ulid                                   | Name                                                                                  | Description                    | Notes                                      |
|------------------|----------------------------------------|---------------------------------------------------------------------------------------|--------------------------------|--------------------------------------------|
| Perfect          | `019f3400-3e1c-986a-7b65-cbe3e5ccae01` | `Video category perfect`                                                              | faker (`paragraph()`)          | All fields set.                            |
| No description   | `019f3400-3e1c-986a-7b65-cbe3e5ccae02` | `Video category without description`                                                  | null                           | Description omitted.                       |
| Max name         | `019f3400-3e1c-986a-7b65-cbe3e5ccae03` | 255-char string (`Very long video category name ` repeated ×20, truncated to 255)     | faker (`paragraph()`)          | Name at max length (255).                  |
| Long description | `019f3400-3e1c-986a-7b65-cbe3e5ccae04` | `Video category long description`                                                     | faker (`paragraphs(10, true)`) | Very long description.                     |
| Max all          | `019f3400-3e1c-986a-7b65-cbe3e5ccae05` | 255-char string (`Very long video category name all ` repeated ×20, truncated to 255) | faker (`paragraphs(10, true)`) | Name at max (255) + very long description. |

## Random Filler

`VideoCategoryFactory::createMany(10)` generates 10 additional random categories on top of the pinned cases. Factory defaults: `name` = faker unique 3 words, `description` = faker optional paragraph (may be null), `createdBy` = the admin user (`UserFactory::findAdmin()`).
