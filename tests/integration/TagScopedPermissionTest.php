<?php

/*
 * This file is part of datlechin/flarum-silent-edit.
 *
 * Copyright (c) 2022 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\SilentEdit\Tests\integration;

use Carbon\Carbon;
use Flarum\Discussion\Discussion;
use Flarum\Group\Group;
use Flarum\Post\Post;
use Flarum\Tags\Tag;
use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use Flarum\User\User;
use PHPUnit\Framework\Attributes\Test;

class TagScopedPermissionTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('flarum-tags', 'datlechin-silent-edit');

        $edited = ['type' => 'comment', 'content' => '<t><p>Edited</p></t>', 'created_at' => Carbon::now()->subDay(), 'edited_at' => Carbon::now()->subHour(), 'edited_user_id' => 2];

        $this->prepareDatabase([
            User::class => [
                $this->normalUser(),
                ['id' => 3, 'username' => 'moderator', 'email' => 'moderator@machine.local', 'is_email_confirmed' => 1],
            ],
            'group_user' => [
                ['user_id' => 3, 'group_id' => Group::MODERATOR_ID],
            ],
            Tag::class => [
                ['id' => 1, 'name' => 'General', 'slug' => 'general', 'position' => 0, 'is_restricted' => false],
                ['id' => 2, 'name' => 'Support', 'slug' => 'support', 'position' => 1, 'is_restricted' => true],
                ['id' => 3, 'name' => 'Staff', 'slug' => 'staff', 'position' => 2, 'is_restricted' => true],
            ],
            'group_permission' => [
                ['permission' => 'discussion.clearLastEdit', 'group_id' => Group::MODERATOR_ID],
                ['permission' => 'tag2.viewForum', 'group_id' => Group::MEMBER_ID],
                ['permission' => 'tag2.discussion.clearLastEdit', 'group_id' => Group::MEMBER_ID],
                ['permission' => 'tag3.viewForum', 'group_id' => Group::MODERATOR_ID],
            ],
            Discussion::class => [
                ['id' => 1, 'title' => 'General', 'created_at' => Carbon::now()->subDay(), 'user_id' => 2, 'first_post_id' => 1, 'comment_count' => 1],
                ['id' => 2, 'title' => 'Support', 'created_at' => Carbon::now()->subDay(), 'user_id' => 2, 'first_post_id' => 2, 'comment_count' => 1],
                ['id' => 3, 'title' => 'Staff', 'created_at' => Carbon::now()->subDay(), 'user_id' => 3, 'first_post_id' => 3, 'comment_count' => 1],
            ],
            'discussion_tag' => [
                ['discussion_id' => 1, 'tag_id' => 1],
                ['discussion_id' => 2, 'tag_id' => 2],
                ['discussion_id' => 3, 'tag_id' => 3],
            ],
            Post::class => [
                ['id' => 1, 'discussion_id' => 1, 'number' => 1, 'user_id' => 2] + $edited,
                ['id' => 2, 'discussion_id' => 2, 'number' => 1, 'user_id' => 2] + $edited,
                ['id' => 3, 'discussion_id' => 3, 'number' => 1, 'user_id' => 3] + $edited,
            ],
        ]);
    }

    #[Test]
    public function a_tag_permission_allows_clearing_in_that_tag_only(): void
    {
        $this->assertSame(200, $this->clear(2, 2));
        $this->assertNull(Post::query()->findOrFail(2)->edited_at);

        $this->assertSame(403, $this->clear(1, 2));
        $this->assertNotNull(Post::query()->findOrFail(1)->edited_at);
    }

    #[Test]
    public function the_global_permission_does_not_reach_a_restricted_tag(): void
    {
        $this->assertSame(200, $this->clear(1, 3));

        $this->assertSame(403, $this->clear(3, 3));
        $this->assertNotNull(Post::query()->findOrFail(3)->edited_at);
    }

    private function clear(int $post, int $actor): int
    {
        $response = $this->send(
            $this->request('PATCH', "/api/posts/$post", [
                'authenticatedAs' => $actor,
                'json' => [
                    'data' => ['type' => 'posts', 'id' => (string) $post, 'attributes' => ['isEdited' => false]],
                ],
            ])
        );

        return $response->getStatusCode();
    }
}
