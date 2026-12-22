<?php

/*
 * This file is part of datlechin/flarum-silent-edit.
 *
 * Copyright (c) 2022 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\SilentEdit\Access;

use Flarum\Post\Post;
use Flarum\User\Access\AbstractPolicy;
use Flarum\User\User;

class PostPolicy extends AbstractPolicy
{
    // Core checks post abilities as `discussion.{ability}Posts`, but this
    // permission is `discussion.clearLastEdit`, so check the discussion ability.
    public function clearLastEdit(User $actor, Post $post): ?string
    {
        if ($post->discussion && $actor->can('clearLastEdit', $post->discussion)) {
            return $this->allow();
        }

        return null;
    }
}
