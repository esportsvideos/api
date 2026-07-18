# 🚩 DeadLinkReport Fixtures

User-submitted reports flagging a video link as dead, along with their moderation state. The fixtures cover every status and the nullable dimensions (user, reason).

Loaded by the `dead_link_reports` story (`DeadLinkReportStory`). Pinned cases below are the stable handles for functional tests (fetch by ULID). Random filler is generated on top with [Foundry](https://github.com/zenstruck/foundry) + [Faker](https://fakerphp.github.io/).

---

## Pinned Cases

| Case        | Ulid                                   | Status      | Reason                                     | User   |
|-------------|----------------------------------------|-------------|--------------------------------------------|--------|
| Pending     | `019f3400-3e1c-986a-7b65-cbe3e5ccb401` | `pending`   | `'Link returns a 404.'`                    | user   |
| Validated   | `019f3400-3e1c-986a-7b65-cbe3e5ccb402` | `validated` | `'Confirmed dead, file removed by host.'`  | user   |
| Rejected    | `019f3400-3e1c-986a-7b65-cbe3e5ccb403` | `rejected`  | `'Link still works, could not reproduce.'` | user   |
| No user     | `019f3400-3e1c-986a-7b65-cbe3e5ccb404` | `pending`   | `'Broken link.'`                           | `null` |
| No reason   | `019f3400-3e1c-986a-7b65-cbe3e5ccb405` | `pending`   | `null`                                     | user   |
| Long reason | `019f3400-3e1c-986a-7b65-cbe3e5ccb406` | `pending`   | `faker paragraphs` (10)                    | user   |

Every pinned case attaches a random `videoLink` (`VideoLinkFactory::random()`).

## Random Filler

`DeadLinkReportFactory::createMany(10)` generates 10 extra random reports. Factory defaults: `user` random-or-create, `videoLink` random-or-create, status `pending`, and `reason` an optional faker sentence (may be `null`).
