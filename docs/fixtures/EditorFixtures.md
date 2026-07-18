# ✂️ Editor Fixtures

Deterministic Editor test cases covering the linked-user variations and per-field 255-character boundary cases (nickname, firstname, lastname, and all combined). Editor is not sluggable.

Loaded by the `editors` story (`EditorStory`). Pinned cases below are the stable handles for functional tests (fetch by ULID or nickname). Random filler is generated on top with [Foundry](https://github.com/zenstruck/foundry) + [Faker](https://fakerphp.github.io/).

---

## Pinned Cases

| Case                | Ulid                                   | Nickname               | Firstname       | Lastname        | Linked user              | Notes                                         |
|---------------------|----------------------------------------|------------------------|-----------------|-----------------|--------------------------|-----------------------------------------------|
| Perfect             | `019f3400-3e1c-986a-7b65-cbe3e5ccaf01` | `editor-perfect`       | `Alexandre`     | `Dupont`        | `UserStory::ADMIN_EMAIL` | All fields set, linked user                   |
| No user             | `019f3400-3e1c-986a-7b65-cbe3e5ccaf02` | `editor-no-user`       | faker           | faker           | `null`                   | No linked user account                        |
| Max nickname (255)  | `019f3400-3e1c-986a-7b65-cbe3e5ccaf03` | 255-char string        | faker           | faker           | `null`                   | Nickname at column max length (fetch by ULID) |
| Max firstname (255) | `019f3400-3e1c-986a-7b65-cbe3e5ccaf04` | `editor-max-firstname` | 255-char string | faker           | `null`                   | Firstname at column max length                |
| Max lastname (255)  | `019f3400-3e1c-986a-7b65-cbe3e5ccaf05` | `editor-max-lastname`  | faker           | 255-char string | `null`                   | Lastname at column max length                 |
| Max all (255)       | `019f3400-3e1c-986a-7b65-cbe3e5ccaf06` | 255-char string        | 255-char string | 255-char string | `null`                   | Every field at max length (fetch by ULID)     |

## Random Filler

`EditorFactory::createMany(10)` creates 10 random editors (faker nickname, firstname, lastname; no linked user; authored by the admin).
