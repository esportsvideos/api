# 📝 ChangeProposal Fixtures

Moderation queue entries: each `ChangeProposal` records a proposed create/update/delete against a moderatable entity, along with its review state. The fixtures cover every action, every status and every nullable dimension (user, entityUlid, payload, review fields).

Loaded by the `change_proposals` story (`ChangeProposalStory`). Pinned cases below are the stable handles for functional tests (fetch by ULID). Random filler is generated on top with [Foundry](https://github.com/zenstruck/foundry) + [Faker](https://fakerphp.github.io/).

---

## Pinned Cases

| Case                | Ulid                                   | Action   | Entity type    | Target (entityUlid or payload)                                                                         | Status     | Reviewer | Notes                                                                                  |
|---------------------|----------------------------------------|----------|----------------|--------------------------------------------------------------------------------------------------------|------------|----------|----------------------------------------------------------------------------------------|
| Pending update      | `019f3400-3e1c-986a-7b65-cbe3e5ccb301` | `update` | `video`        | entityUlid → VIDEO_PERFECT                                                                             | `pending`  | `null`   | Pending update of an existing video.                                                   |
| Create (no target)  | `019f3400-3e1c-986a-7b65-cbe3e5ccb302` | `create` | `video`        | entityUlid `null`; payload `{title: 'A brand new video', description: faker paragraph, duration: 600}` | `pending`  | `null`   | Create proposal — no target entity yet.                                                |
| Delete              | `019f3400-3e1c-986a-7b65-cbe3e5ccb303` | `delete` | `video`        | entityUlid → VIDEO_PERFECT; payload `null`                                                             | `pending`  | `null`   | Delete proposal.                                                                       |
| Approved            | `019f3400-3e1c-986a-7b65-cbe3e5ccb304` | `update` | `video`        | entityUlid → VIDEO_PERFECT                                                                             | `approved` | admin    | reviewedAt `-2 days`, reviewComment `'Looks good, merged.'`                            |
| Rejected            | `019f3400-3e1c-986a-7b65-cbe3e5ccb305` | `update` | `video`        | entityUlid → VIDEO_PERFECT                                                                             | `rejected` | admin    | reviewedAt `-1 day`, reviewComment `'Rejected: the proposed title is misleading.'`     |
| No user             | `019f3400-3e1c-986a-7b65-cbe3e5ccb306` | `update` | `video`        | entityUlid → VIDEO_PERFECT                                                                             | `pending`  | `null`   | Contributor deleted, user `null`, proposal kept for history.                           |
| No payload          | `019f3400-3e1c-986a-7b65-cbe3e5ccb307` | `delete` | `video`        | entityUlid → VIDEO_PERFECT; payload `null`                                                             | `pending`  | `null`   | payload `null`.                                                                        |
| Long review         | `019f3400-3e1c-986a-7b65-cbe3e5ccb308` | `update` | `video`        | entityUlid → VIDEO_PERFECT                                                                             | `rejected` | admin    | reviewedAt `-1 day`, reviewComment `faker paragraphs` (10). Text overflow / rendering. |
| Game                | `019f3400-3e1c-986a-7b65-cbe3e5ccb30a` | `update` | `game`         | entityUlid → GAME_PERFECT                                                                              | `pending`  | `null`   | Targets the sibling Game story's PERFECT entity.                                       |
| Player              | `019f3400-3e1c-986a-7b65-cbe3e5ccb30b` | `update` | `player`       | entityUlid → PLAYER_PERFECT                                                                            | `pending`  | `null`   | Targets the sibling Player story's PERFECT entity.                                     |
| Tag                 | `019f3400-3e1c-986a-7b65-cbe3e5ccb30c` | `update` | `tag`          | entityUlid → TAG_PERFECT                                                                               | `pending`  | `null`   | Targets the sibling Tag story's PERFECT entity.                                        |
| Editor              | `019f3400-3e1c-986a-7b65-cbe3e5ccb30d` | `delete` | `editor`       | entityUlid → EDITOR_PERFECT; payload `null`                                                            | `approved` | admin    | reviewedAt `-1 day`, reviewComment `'Duplicate editor, removed.'`                      |
| Music               | `019f3400-3e1c-986a-7b65-cbe3e5ccb30e` | `update` | `music`        | entityUlid → MUSIC_PERFECT                                                                             | `pending`  | `null`   | Targets the sibling Music story's PERFECT entity.                                      |
| Delete video↔player | `019f3400-3e1c-986a-7b65-cbe3e5ccb30f` | `delete` | `video_player` | entityUlid `null`; payload `{video: VIDEO_PERFECT ulid, player: PLAYER_PERFECT ulid}`                  | `pending`  | `null`   | The join has no ULID of its own — the composite target lives in the payload.           |

## Entity Types

The `ChangeProposalEntityType` enum defines every allowed target. Values map to the underlying table names.

- `video`
- `game`
- `player`
- `tag`
- `editor`
- `music`
- `news`
- `video_category`
- `video_player`
- `video_link`
- `video_music`
- `video_picture`
- `video_comment`

## Random Filler

`ChangeProposalFactory::createMany(10)` generates 10 extra random proposals. Factory defaults: `user` random-or-create, action `update`, `entityType` a random enum case, `entityUlid` `null`, payload `{title: faker sentence, description: faker paragraph}`, status `pending`, and `reviewedAt` / `reviewedBy` / `reviewComment` all `null`.
