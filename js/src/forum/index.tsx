import app from 'flarum/forum/app';
import { extend } from 'flarum/common/extend';
import Button from 'flarum/common/components/Button';
import type Post from 'flarum/common/models/Post';
import type ItemList from 'flarum/common/utils/ItemList';
import PostControls from 'flarum/forum/utils/PostControls';
import type Mithril from 'mithril';

export { default as extend } from './extend';

app.initializers.add('datlechin-silent-edit', () => {
  extend(PostControls, 'moderationControls', function (items: ItemList<Mithril.Children>, post: Post) {
    if (!post.canClearLastEdit() || !post.editedUser()) return;

    items.add(
      'clearLastEdit',
      <Button icon="fas fa-volume-mute" onclick={() => clearLastEdit(post)}>
        {app.translator.trans('datlechin-silent-edit.forum.post_controls.clear_last_edit_button')}
      </Button>
    );
  });
});

function clearLastEdit(post: Post) {
  return post.save({ isEdited: false }).then(() => m.redraw());
}
