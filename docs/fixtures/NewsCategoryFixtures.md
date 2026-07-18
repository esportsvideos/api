# 🗂️ NewsCategory Fixtures

Pinned `NewsCategory` test data: the "perfect" category (which doubles as the list-news-by-category handle) plus boundary cases for a max-length name, a missing description, and a very long description. Stable handles are the ULID (API identifier) and the name (unique, indexed).

Loaded by the `news_categories` story (`NewsCategoryStory`). Pinned cases below are the stable handles for functional tests (fetch by ULID or name). Random filler is generated on top with [Foundry](https://github.com/zenstruck/foundry) + [Faker](https://fakerphp.github.io/).

---

## Pinned Cases

| Case             | Ulid                                   | Name                                                                             | Description                           | Notes                                                                                                    |
|------------------|----------------------------------------|----------------------------------------------------------------------------------|---------------------------------------|----------------------------------------------------------------------------------------------------------|
| Perfect          | `019f341f-2bf3-59f5-def3-0c4751cd7203` | `News category perfect`                                                          | faker (`paragraph()`)                 | All fields set; also the "list news by category" handle (`NewsStory` attaches a known set of news here). |
| Max name         | `019f341f-2bf3-59f5-def3-0c4751cd7204` | 255-char string (`Very long news category name ` repeated ×20, truncated to 255) | faker (factory default `paragraph()`) | Name at max length (255); description left to factory default.                                           |
| No description   | `019f341f-2bf3-59f5-def3-0c4751cd7206` | `News category without description`                                              | null                                  | Description omitted.                                                                                     |
| Long description | `019f341f-2bf3-59f5-def3-0c4751cd7207` | `News category long description`                                                 | faker (`paragraphs(10, true)`)        | Very long description.                                                                                   |

## Random Filler

`NewsCategoryFactory::createMany(9)` generates 9 additional random categories, for roughly 10 total with the pinned cases. Factory defaults: `name` = faker unique 3 words, `description` = faker paragraph, `createdBy` = the admin user (`UserFactory::findAdmin()`).
