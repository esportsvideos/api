<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\ChangeProposalFactory;
use App\DataFixtures\Factory\EditorFactory;
use App\DataFixtures\Factory\GameFactory;
use App\DataFixtures\Factory\MusicFactory;
use App\DataFixtures\Factory\PlayerFactory;
use App\DataFixtures\Factory\TagFactory;
use App\DataFixtures\Factory\UserFactory;
use App\DataFixtures\Factory\VideoFactory;
use App\DataFixtures\Story\Traits\PinsUlid;
use App\Enum\ChangeProposalAction;
use App\Enum\ChangeProposalEntityType;
use App\Enum\ChangeProposalStatus;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\faker;

/**
 * Deterministic ChangeProposal test cases + random filler.
 *
 * The public consts (ULID) are the stable handles for functional tests.
 * Coverage spans every action (create/update/delete), every status
 * (pending/approved/rejected) and the nullable dimensions (user, entityUlid,
 * payload, review*).
 */
#[AsFixture(name: 'change_proposals')]
final class ChangeProposalStory extends Story
{
    use PinsUlid;

    // Pending update of an existing video.
    public const string CHANGE_PROPOSAL_PENDING_UPDATE_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb301';

    // Create proposal: no target entity yet (entityUlid null).
    public const string CHANGE_PROPOSAL_CREATE_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb302';

    // Delete proposal.
    public const string CHANGE_PROPOSAL_DELETE_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb303';

    // Approved (reviewedAt + reviewedBy set).
    public const string CHANGE_PROPOSAL_APPROVED_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb304';

    // Rejected (with a reviewer note).
    public const string CHANGE_PROPOSAL_REJECTED_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb305';

    // Contributor since deleted (user null) — proposal kept for history.
    public const string CHANGE_PROPOSAL_NO_USER_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb306';

    // No payload.
    public const string CHANGE_PROPOSAL_NO_PAYLOAD_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb307';

    // Very long review comment (text overflow / rendering).
    public const string CHANGE_PROPOSAL_LONG_REVIEW_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb308';

    // Proposals targeting other entity types (game/player/tag/editor/music).
    public const string CHANGE_PROPOSAL_GAME_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb30a';
    public const string CHANGE_PROPOSAL_PLAYER_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb30b';
    public const string CHANGE_PROPOSAL_TAG_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb30c';
    public const string CHANGE_PROPOSAL_EDITOR_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb30d';
    public const string CHANGE_PROPOSAL_MUSIC_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb30e';

    // Delete a video<->player relation (composite target: both ulids in payload).
    public const string CHANGE_PROPOSAL_DELETE_VIDEO_PLAYER_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb30f';

    public function build(): void
    {
        // Referential data: proposals are authored/reviewed by users and target videos.
        UserStory::load();
        VideoStory::load();

        $this->createDeterministic();
        $this->createRandomFiller();
    }

    private function createDeterministic(): void
    {
        $user = UserFactory::find(['email' => UserStory::USER_EMAIL]);
        $admin = UserFactory::find(['email' => UserStory::ADMIN_EMAIL]);
        $targetUlid = VideoFactory::find(['slug' => VideoStory::VIDEO_PERFECT_SLUG])->getUlid();

        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_PENDING_UPDATE_ULID, [
            'user' => $user,
            'action' => ChangeProposalAction::UPDATE,
            'entityType' => ChangeProposalEntityType::VIDEO,
            'entityUlid' => $targetUlid,
            'status' => ChangeProposalStatus::PENDING,
        ]);

        // Create proposal — no target entity yet.
        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_CREATE_ULID, [
            'user' => $user,
            'action' => ChangeProposalAction::CREATE,
            'entityType' => ChangeProposalEntityType::VIDEO,
            'entityUlid' => null,
            'payload' => [
                'title' => 'A brand new video',
                'description' => faker()->paragraph(),
                'duration' => 600,
            ],
            'status' => ChangeProposalStatus::PENDING,
        ]);

        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_DELETE_ULID, [
            'user' => $user,
            'action' => ChangeProposalAction::DELETE,
            'entityType' => ChangeProposalEntityType::VIDEO,
            'entityUlid' => $targetUlid,
            'payload' => null,
            'status' => ChangeProposalStatus::PENDING,
        ]);

        // Approved by the admin.
        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_APPROVED_ULID, [
            'user' => $user,
            'action' => ChangeProposalAction::UPDATE,
            'entityType' => ChangeProposalEntityType::VIDEO,
            'entityUlid' => $targetUlid,
            'status' => ChangeProposalStatus::APPROVED,
            'reviewedAt' => new \DateTimeImmutable('-2 days'),
            'reviewedBy' => $admin,
            'reviewComment' => 'Looks good, merged.',
        ]);

        // Rejected by the admin, with a reason.
        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_REJECTED_ULID, [
            'user' => $user,
            'action' => ChangeProposalAction::UPDATE,
            'entityType' => ChangeProposalEntityType::VIDEO,
            'entityUlid' => $targetUlid,
            'status' => ChangeProposalStatus::REJECTED,
            'reviewedAt' => new \DateTimeImmutable('-1 day'),
            'reviewedBy' => $admin,
            'reviewComment' => 'Rejected: the proposed title is misleading.',
        ]);

        // Contributor deleted — user null, proposal kept.
        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_NO_USER_ULID, [
            'user' => null,
            'action' => ChangeProposalAction::UPDATE,
            'entityType' => ChangeProposalEntityType::VIDEO,
            'entityUlid' => $targetUlid,
            'status' => ChangeProposalStatus::PENDING,
        ]);

        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_NO_PAYLOAD_ULID, [
            'user' => $user,
            'action' => ChangeProposalAction::DELETE,
            'entityType' => ChangeProposalEntityType::VIDEO,
            'entityUlid' => $targetUlid,
            'payload' => null,
            'status' => ChangeProposalStatus::PENDING,
        ]);

        // Rejected with a very long review comment.
        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_LONG_REVIEW_ULID, [
            'user' => $user,
            'action' => ChangeProposalAction::UPDATE,
            'entityType' => ChangeProposalEntityType::VIDEO,
            'entityUlid' => $targetUlid,
            'status' => ChangeProposalStatus::REJECTED,
            'reviewedAt' => new \DateTimeImmutable('-1 day'),
            'reviewedBy' => $admin,
            'reviewComment' => faker()->paragraphs(10, true),
        ]);

        // Proposals targeting other entity types, each pointing at the sibling
        // stories' PERFECT entity (entityType + entityUlid pairing).
        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_GAME_ULID, [
            'user' => $user,
            'action' => ChangeProposalAction::UPDATE,
            'entityType' => ChangeProposalEntityType::GAME,
            'entityUlid' => GameFactory::find(['slug' => GameStory::GAME_PERFECT_SLUG])->getUlid(),
            'status' => ChangeProposalStatus::PENDING,
        ]);

        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_PLAYER_ULID, [
            'user' => $user,
            'action' => ChangeProposalAction::UPDATE,
            'entityType' => ChangeProposalEntityType::PLAYER,
            'entityUlid' => PlayerFactory::find(['slug' => PlayerStory::PLAYER_PERFECT_SLUG])->getUlid(),
            'status' => ChangeProposalStatus::PENDING,
        ]);

        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_TAG_ULID, [
            'user' => $user,
            'action' => ChangeProposalAction::UPDATE,
            'entityType' => ChangeProposalEntityType::TAG,
            'entityUlid' => TagFactory::find(['slug' => TagStory::TAG_PERFECT_SLUG])->getUlid(),
            'status' => ChangeProposalStatus::PENDING,
        ]);

        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_EDITOR_ULID, [
            'user' => $user,
            'action' => ChangeProposalAction::DELETE,
            'entityType' => ChangeProposalEntityType::EDITOR,
            'entityUlid' => EditorFactory::find(['nickname' => EditorStory::EDITOR_PERFECT_NICKNAME])->getUlid(),
            'payload' => null,
            'status' => ChangeProposalStatus::APPROVED,
            'reviewedAt' => new \DateTimeImmutable('-1 day'),
            'reviewedBy' => $admin,
            'reviewComment' => 'Duplicate editor, removed.',
        ]);

        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_MUSIC_ULID, [
            'user' => $user,
            'action' => ChangeProposalAction::UPDATE,
            'entityType' => ChangeProposalEntityType::MUSIC,
            'entityUlid' => MusicFactory::find(['title' => MusicStory::MUSIC_PERFECT_TITLE])->getUlid(),
            'status' => ChangeProposalStatus::PENDING,
        ]);

        // Delete a video<->player relation. The join has no ULID of its own, so
        // the composite target lives in the payload; entityUlid stays null.
        $this->createPinned(ChangeProposalFactory::new(), self::CHANGE_PROPOSAL_DELETE_VIDEO_PLAYER_ULID, [
            'user' => $user,
            'action' => ChangeProposalAction::DELETE,
            'entityType' => ChangeProposalEntityType::VIDEO_PLAYER,
            'entityUlid' => null,
            'payload' => [
                'video' => $targetUlid,
                'player' => PlayerFactory::find(['slug' => PlayerStory::PLAYER_PERFECT_SLUG])->getUlid(),
            ],
            'status' => ChangeProposalStatus::PENDING,
        ]);
    }

    private function createRandomFiller(): void
    {
        ChangeProposalFactory::createMany(10);
    }
}
