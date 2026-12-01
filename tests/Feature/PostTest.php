<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostTest extends TestCase
{
    use RefreshDatabase;


    public function test_lessons_are_listed_newest_first_and_paginated(): void
    {
        // 12 постів з різними датами; одна категорія на всі, бо CategoryFactory бере назви з короткого унікального списку
        $category = Category::factory()->create();
        foreach (range(1, 12) as $day) {
            Post::factory()->recycle($category)->create([
                'title' => "Lesson number {$day}",
                'created_at' => now()->subDays($day),
            ]);
        }

        $this->get('/posts')
            ->assertOk()
            ->assertSee('Lesson number 1')
            ->assertDontSee('Lesson number 11')
            ->assertSee('page=2', false);

        $this->get('/posts?page=2')
            ->assertOk()
            ->assertSee('Lesson number 11')
            ->assertSee('Lesson number 12');
    }

    public function test_lesson_page_shows_author_tags_and_comments(): void
    {
        $post = Post::factory()->create();
        $tag = Tag::factory()->create();
        $post->tags()->attach($tag);
        $comment = Comment::factory()->for($post)->create();

        $this->get(route('posts.show', $post))
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee($post->user->name)
            ->assertSee('#'.$tag->name)
            ->assertSee($comment->content)
            ->assertSee($comment->user->name);
    }
}
