<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use App\DataFixtures\Factory\DeadLinkReportFactory;
use App\DataFixtures\Factory\UserFactory;
use App\DataFixtures\Factory\VideoLinkFactory;
use App\DataFixtures\Story\Traits\PinsUlid;
use App\Enum\DeadLinkReportStatus;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

use function Zenstruck\Foundry\faker;

/**
 * Deterministic DeadLinkReport test cases + random filler.
 *
 * The public consts (ULID) are the stable handles for functional tests.
 * Coverage spans every status (pending/validated/rejected) and the nullable
 * dimensions (user, reason).
 */
#[AsFixture(name: 'dead_link_reports')]
final class DeadLinkReportStory extends Story
{
    use PinsUlid;

    // Pending report with a reason.
    public const string DEAD_LINK_REPORT_PENDING_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb401';

    // Validated (the link really is dead).
    public const string DEAD_LINK_REPORT_VALIDATED_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb402';

    // Rejected (link still works).
    public const string DEAD_LINK_REPORT_REJECTED_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb403';

    // Reporter since deleted (user null) — report kept for history.
    public const string DEAD_LINK_REPORT_NO_USER_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb404';

    // No reason given.
    public const string DEAD_LINK_REPORT_NO_REASON_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb405';

    // Very long reason (text overflow / rendering).
    public const string DEAD_LINK_REPORT_LONG_REASON_ULID = '019f3400-3e1c-986a-7b65-cbe3e5ccb406';

    public function build(): void
    {
        // Referential data: reports point at users + video links.
        UserStory::load();
        VideoStory::load();

        $this->createDeterministic();
        $this->createRandomFiller();
    }

    private function createDeterministic(): void
    {
        $user = UserFactory::find(['email' => UserStory::USER_EMAIL]);

        $this->createPinned(DeadLinkReportFactory::new(), self::DEAD_LINK_REPORT_PENDING_ULID, [
            'user' => $user,
            'videoLink' => VideoLinkFactory::random(),
            'status' => DeadLinkReportStatus::PENDING,
            'reason' => 'Link returns a 404.',
        ]);

        $this->createPinned(DeadLinkReportFactory::new(), self::DEAD_LINK_REPORT_VALIDATED_ULID, [
            'user' => $user,
            'videoLink' => VideoLinkFactory::random(),
            'status' => DeadLinkReportStatus::VALIDATED,
            'reason' => 'Confirmed dead, file removed by host.',
        ]);

        $this->createPinned(DeadLinkReportFactory::new(), self::DEAD_LINK_REPORT_REJECTED_ULID, [
            'user' => $user,
            'videoLink' => VideoLinkFactory::random(),
            'status' => DeadLinkReportStatus::REJECTED,
            'reason' => 'Link still works, could not reproduce.',
        ]);

        // Reporter deleted — user null, report kept.
        $this->createPinned(DeadLinkReportFactory::new(), self::DEAD_LINK_REPORT_NO_USER_ULID, [
            'user' => null,
            'videoLink' => VideoLinkFactory::random(),
            'status' => DeadLinkReportStatus::PENDING,
            'reason' => 'Broken link.',
        ]);

        $this->createPinned(DeadLinkReportFactory::new(), self::DEAD_LINK_REPORT_NO_REASON_ULID, [
            'user' => $user,
            'videoLink' => VideoLinkFactory::random(),
            'status' => DeadLinkReportStatus::PENDING,
            'reason' => null,
        ]);

        $this->createPinned(DeadLinkReportFactory::new(), self::DEAD_LINK_REPORT_LONG_REASON_ULID, [
            'user' => $user,
            'videoLink' => VideoLinkFactory::random(),
            'status' => DeadLinkReportStatus::PENDING,
            'reason' => faker()->paragraphs(10, true),
        ]);
    }

    private function createRandomFiller(): void
    {
        DeadLinkReportFactory::createMany(10);
    }
}
