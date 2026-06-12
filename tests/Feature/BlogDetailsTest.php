<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Post;
use Tests\TestCase;

class BlogDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_details_page_loads_and_displays_unescaped_content()
    {
        $post = Post::create([
            'title' => 'Sample Post Title',
            'author_name' => 'Admin User',
            'abstract' => 'This is the post abstract.',
            'content' => '<p>This is <strong>bold</strong> and <em>italic</em> content.</p>',
            'published_at' => now(),
        ]);
        $post->translations()->createMany([
            [
                'locale' => 'en',
                'title' => 'Sample Post Title',
                'author_name' => 'Admin User',
                'abstract' => 'This is the post abstract.',
                'content' => '<p>This is <strong>bold</strong> and <em>italic</em> content.</p>',
            ],
            [
                'locale' => 'km',
                'title' => 'ចំណងជើងសាកល្បង',
                'author_name' => 'អ្នកគ្រប់គ្រង',
                'abstract' => 'សេចក្តីសង្ខេបនៃអត្ថបទ',
                'content' => '<p>នេះជាខ្លឹមសារ <strong>ដិត</strong> និង <em>ទ្រេត</em>។</p>',
            ]
        ]);

        // 1. English view
        $response = $this->get('/blog/' . $post->id);

        $response->assertStatus(200);
        $response->assertSee('Sample Post Title');
        $response->assertSee('Admin User');
        $response->assertSee('This is the post abstract.');
        // Ensure HTML tags are not escaped in the response body
        $response->assertSee('This is <strong>bold</strong> and <em>italic</em> content.', false);

        // 2. Khmer view
        $this->get('/lang/km');
        $response = $this->get('/blog/' . $post->id);

        $response->assertStatus(200);
        $response->assertSee('ចំណងជើងសាកល្បង');
        $response->assertSee('អ្នកគ្រប់គ្រង');
        $response->assertSee('សេចក្តីសង្ខេបនៃអត្ថបទ');
        $response->assertSee('នេះជាខ្លឹមសារ <strong>ដិត</strong> និង <em>ទ្រេត</em>។', false);
    }
}
