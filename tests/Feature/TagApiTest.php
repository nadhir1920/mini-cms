<?php

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists the tags with their published post count', function () {
    $tag = Tag::factory()->create();

    $published = Post::factory()->published()->count(2)->create();
    $draft = Post::factory()->create(['is_published' => false, 'published_at' => null]);

    $published->each(fn (Post $post) => $post->tags()->attach($tag));
    $draft->tags()->attach($tag);

    $this->getJson('/api/tags')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonStructure([
            'data' => ['*' => ['id', 'name', 'slug', 'posts_count']],
        ])
        ->assertJsonPath('data.0.slug', $tag->slug)
        ->assertJsonPath('data.0.posts_count', 2);
});

it('shows a single tag with its published post count', function () {
    $tag = Tag::factory()->create();
    $post = Post::factory()->published()->create();
    $post->tags()->attach($tag);

    $this->getJson('/api/tags/'.$tag->id)
        ->assertOk()
        ->assertJsonPath('data.id', $tag->id)
        ->assertJsonPath('data.slug', $tag->slug)
        ->assertJsonPath('data.posts_count', 1);
});

it('returns a JSON 404 for an unknown tag', function () {
    $this->getJson('/api/tags/999999')
        ->assertNotFound()
        ->assertJsonStructure(['message']);
});

it('filters the posts by tag slug', function () {
    $tag = Tag::factory()->create();
    $taggedPost = Post::factory()->published()->create(['title' => 'Article avec tag']);
    $otherPost = Post::factory()->published()->create(['title' => 'Article sans tag']);

    $taggedPost->tags()->attach($tag);

    $this->getJson('/api/posts?tag='.$tag->slug)
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $taggedPost->id)
        ->assertJsonPath('data.0.title', 'Article avec tag');

    expect($otherPost->id)->not->toBe($taggedPost->id);
});
