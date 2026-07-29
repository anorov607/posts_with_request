@props(['post'])

<article class="post-card">
    <h2><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
    <p>{{ Str::limit($post->body, 120) }}</p>
    <span class="badge">{{ $post->status }}</span>
</article>