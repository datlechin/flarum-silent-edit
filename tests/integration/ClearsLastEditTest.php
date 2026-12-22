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
use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use Flarum\User\User;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;

class ClearsLastEditTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-silent-edit');

        $this->prepareDatabase([
            User::class => [
                $this->normalUser(),
                ['id' => 3, 'username' => 'moderator', 'email' => 'moderator@machine.local', 'is_email_confirmed' => 1],
            ],
            'group_user' => [
                ['user_id' => 3, 'group_id' => Group::MODERATOR_ID],
            ],
            'group_permission' => [
                ['permission' => 'discussion.clearLastEdit', 'group_id' => Group::MODERATOR_ID],
            ],
            Discussion::class => [
                ['id' => 1, 'title' => 'A discussion', 'created_at' => Carbon::now()->subDay(), 'user_id' => 2, 'first_post_id' => 1, 'comment_count' => 1],
            ],
            Post::class => [
                ['id' => 1, 'discussion_id' => 1, 'number' => 1, 'created_at' => Carbon::now()->subDay(), 'user_id' => 2, 'type' => 'comment', 'content' => '<t><p>Edited</p></t>', 'edited_at' => Carbon::now()->subHour(), 'edited_user_id' => 2],
            ],
        ]);
    }

    #[Test]
    public function a_moderator_clears_an_edit_made_through_the_api(): void
    {
        $this->setting('allow_post_editing', '-1');

        $edit = $this->patch(1, ['content' => 'Edited again'], 2);

        $this->assertSame(200, $edit->getStatusCode(), (string) $edit->getBody());
        $this->assertNotNull($this->post(1)->edited_at);

        $response = $this->patch(1, ['isEdited' => false], 3);

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());

        $post = $this->post(1);
        $this->assertNull($post->edited_at);
        $this->assertNull($post->edited_user_id);
        $this->assertSame('Edited again', $post->content);

        $data = json_decode((string) $response->getBody(), true)['data'];
        $this->assertNull($data['attributes']['editedAt']);
        $this->assertNull($data['relationships']['editedUser']['data']);
        $this->assertArrayNotHasKey('isEdited', $data['attributes']);
    }

    #[Test]
    public function an_admin_can_clear_the_last_edit(): void
    {
        $response = $this->patch(1, ['isEdited' => false], 1);

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());
        $this->assertNull($this->post(1)->edited_at);
    }

    #[Test]
    public function the_author_cannot_clear_their_own_edit_without_the_permission(): void
    {
        $this->setting('allow_post_editing', '-1');

        $response = $this->patch(1, ['isEdited' => false], 2);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertNotNull($this->post(1)->edited_at);
        $this->assertSame(2, $this->post(1)->edited_user_id);
    }

    #[Test]
    public function sending_true_leaves_the_edit_in_place(): void
    {
        $response = $this->patch(1, ['isEdited' => true], 3);

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());
        $this->assertNotNull($this->post(1)->edited_at);
    }

    #[Test]
    public function is_edited_cannot_be_sent_when_creating_a_post(): void
    {
        $response = $this->send(
            $this->request('POST', '/api/posts', [
                'authenticatedAs' => 1,
                'json' => [
                    'data' => [
                        'type' => 'posts',
                        'attributes' => ['content' => 'A reply', 'isEdited' => false],
                        'relationships' => ['discussion' => ['data' => ['type' => 'discussions', 'id' => '1']]],
                    ],
                ],
            ])
        );

        $this->assertSame(403, $response->getStatusCode(), (string) $response->getBody());
        $this->assertSame(1, Post::query()->count());
    }

    #[Test]
    public function the_post_says_who_can_clear_the_last_edit(): void
    {
        $this->assertTrue($this->canClearLastEdit(3));
        $this->assertTrue($this->canClearLastEdit(1));
        $this->assertFalse($this->canClearLastEdit(2));
        $this->assertFalse($this->canClearLastEdit(null));
    }

    #[Test]
    public function the_discussion_page_lists_the_ability_on_each_post(): void
    {
        $response = $this->send(
            $this->request('GET', '/api/posts', ['authenticatedAs' => 3])
                ->withQueryParams(['filter' => ['discussion' => '1']])
        );

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());

        $data = json_decode((string) $response->getBody(), true)['data'];
        $this->assertTrue($data[0]['attributes']['canClearLastEdit']);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    private function patch(int $id, array $attributes, ?int $actor = null): ResponseInterface
    {
        return $this->send(
            $this->request('PATCH', "/api/posts/$id", [
                'authenticatedAs' => $actor,
                'json' => [
                    'data' => ['type' => 'posts', 'id' => (string) $id, 'attributes' => $attributes],
                ],
            ])
        );
    }

    private function canClearLastEdit(?int $actor): bool
    {
        $response = $this->send($this->request('GET', '/api/posts/1', ['authenticatedAs' => $actor]));

        $this->assertSame(200, $response->getStatusCode(), (string) $response->getBody());

        return json_decode((string) $response->getBody(), true)['data']['attributes']['canClearLastEdit'];
    }

    private function post(int $id): Post
    {
        return Post::query()->findOrFail($id);
    }
}
