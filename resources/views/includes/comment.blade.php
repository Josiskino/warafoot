@php($author = $comment->user_id && $comment->user ? trim($comment->user->firstname.' '.$comment->user->lastname) : $comment->name)
<div class="note">
    <p class="note-who"><b>{{ $author }}</b> <time datetime="{{ $comment->created_at->toDateString() }}">{{ $comment->created_at->locale('fr')->isoFormat('D MMMM YYYY') }}</time></p>
    <p>{!! nl2br(e($comment->content)) !!}</p>
</div>
