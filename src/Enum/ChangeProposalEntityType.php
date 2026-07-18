<?php

declare(strict_types=1);

namespace App\Enum;

/**
 * The moderatable entity types a change proposal can target.
 *
 * Values map to the underlying table names. `VIDEO_PLAYER` targets the
 * video<->player join (no ULID of its own — the composite key lives in the
 * proposal payload).
 */
enum ChangeProposalEntityType: string
{
    case VIDEO = 'video';
    case GAME = 'game';
    case PLAYER = 'player';
    case TAG = 'tag';
    case EDITOR = 'editor';
    case MUSIC = 'music';
    case NEWS = 'news';
    case VIDEO_CATEGORY = 'video_category';
    case VIDEO_PLAYER = 'video_player';
    case VIDEO_LINK = 'video_link';
    case VIDEO_MUSIC = 'video_music';
    case VIDEO_PICTURE = 'video_picture';
    case VIDEO_COMMENT = 'video_comment';
}
