<?php

declare(strict_types=1);

namespace App\DataFixtures\Story;

use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

#[AsFixture(name: 'main')]
final class MainStory extends Story
{
    public function build(): void
    {
        GameStory::load();
        TagStory::load();
        PlayerStory::load();
        VideoCategoryStory::load();
        EditorStory::load();
        MusicStory::load();
        VideoStory::load();
        UserFavoriteStory::load();
        PlaylistStory::load();
        ChangeProposalStory::load();
        DeadLinkReportStory::load();
        NewsStory::load();
    }
}
