# 👤 User Fixtures

Pinned user accounts plus deterministic edge cases covering optional fields (country, firstname, lastname) and 255-char boundary limits on username/firstname/lastname. The admin account doubles as the author (`createdBy`) of all other fixture data. All accounts share the password `esv`.

Loaded by the `users` story (`UserStory`). Pinned cases below are the stable handles for functional tests (fetch by ULID or slug). Random filler is generated on top with [Foundry](https://github.com/zenstruck/foundry) + [Faker](https://fakerphp.github.io/).

---

## Pinned Cases

| Case                | Ulid                                   | Email                             | Username        | Country | Firstname       | Lastname        | Role       | Notes                                            |
|---------------------|----------------------------------------|-----------------------------------|-----------------|---------|-----------------|-----------------|------------|--------------------------------------------------|
| Perfect (admin)     | `019f340f-c408-0141-f8a8-8176ae6aa88e` | admin@esports-videos.com          | admin           | FR      | admin           | admin           | ROLE_ADMIN | All fields set; author (`createdBy`) of fixtures |
| Plain member        | `019f340f-c408-0141-f8a8-8176ae6aa88f` | user@esports-videos.com           | user            | FR      | user            | user            | ROLE_USER  | All fields set                                   |
| No country          | `019f340f-c408-0141-f8a8-8176ae6aa890` | no-country@esports-videos.com     | no-country      | null    | faker           | faker           | ROLE_USER  | Country omitted                                  |
| No name             | `019f340f-c408-0141-f8a8-8176ae6aa891` | no-name@esports-videos.com        | no-name         | faker   | null            | null            | ROLE_USER  | Firstname and lastname omitted                   |
| Firstname only      | `019f340f-c408-0141-f8a8-8176ae6aa892` | firstname-only@esports-videos.com | firstname-only  | faker   | Solo            | null            | ROLE_USER  | Lastname omitted                                 |
| Lastname only       | `019f340f-c408-0141-f8a8-8176ae6aa893` | lastname-only@esports-videos.com  | lastname-only   | faker   | null            | Solo            | ROLE_USER  | Firstname omitted                                |
| Max username (255)  | `019f340f-c408-0141-f8a8-8176ae6aa894` | max-username@esports-videos.com   | 255-char string | faker   | faker           | faker           | ROLE_USER  | Username at column limit                         |
| Max firstname (255) | `019f340f-c408-0141-f8a8-8176ae6aa896` | max-firstname@esports-videos.com  | max-firstname   | faker   | 255-char string | faker           | ROLE_USER  | Firstname at column limit                        |
| Max lastname (255)  | `019f340f-c408-0141-f8a8-8176ae6aa897` | max-lastname@esports-videos.com   | max-lastname    | faker   | faker           | 255-char string | ROLE_USER  | Lastname at column limit                         |
| Max all (255)       | `019f340f-c408-0141-f8a8-8176ae6aa895` | max-all@esports-videos.com        | 255-char string | faker   | 255-char string | 255-char string | ROLE_USER  | Every string field at column limit               |

## Random Filler

`UserFactory::createMany(10)` adds 10 extra users. Each gets a unique safe email, a Faker username, `ROLE_USER`, password `esv`, a Faker firstname/lastname, and an uppercased Faker country code.
