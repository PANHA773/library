<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Book;
use App\Models\Category;
use Tests\TestCase;

class BookDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_book_details_page_loads_and_displays_dynamic_content()
    {
        // 1. Create a category
        $category = Category::create([
            'name' => 'Fiction',
            'icon' => 'book',
        ]);
        $category->translations()->createMany([
            ['locale' => 'en', 'name' => 'Fiction'],
            ['locale' => 'km', 'name' => 'ប្រភេទបង្រុម'],
        ]);

        // 2. Create a main book
        $book = Book::create([
            'category_id' => $category->id,
            'title' => 'The Digital Journey',
            'author_name' => 'Sarah Anderson',
            'author_title' => 'Senior Developer',
            'isbn' => '978-0-7432-7356-5',
            'publication_year' => 2024,
            'pages' => 352,
            'publisher' => 'PBSU Press',
            'format' => 'Digital PDF',
            'rating' => 4.8,
            'abstract' => 'Discover how technology changed lives.',
            'description' => 'A compelling story about dynamic transformation.',
            'image_url' => 'https://example.com/cover.jpg',
            'pdf_url' => 'https://example.com/book.pdf',
        ]);
        $book->translations()->createMany([
            [
                'locale' => 'en',
                'title' => 'The Digital Journey',
                'author_name' => 'Sarah Anderson',
                'author_title' => 'Senior Developer',
                'description' => 'A compelling story about dynamic transformation.',
                'abstract' => 'Discover how technology changed lives.',
            ],
            [
                'locale' => 'km',
                'title' => 'ដំណើរលើលេខឌីជីថល',
                'author_name' => 'សារ៉ា អាន់ដឺសន',
                'author_title' => 'អ្នកអភិវឌ្ឍន៍ជាន់ខ្ពស់',
                'description' => 'រឿងគួរឱ្យចាប់អារម្មណ៍មួយអំពីការផ្លាស់ប្តូរឌីជីថល។',
                'abstract' => 'ស្វាគមន៍ការរកឃើញពីរបៀបដែលបច្ចេកវិទ្យាបានផ្លាស់ប្តូរជីវិត។',
            ]
        ]);

        // 3. Create a related book
        $relatedBook = Book::create([
            'category_id' => $category->id,
            'title' => 'Another Book',
            'author_name' => 'John Smith',
            'isbn' => '978-0-12345-678-9',
            'publication_year' => 2023,
            'pages' => 200,
            'image_url' => 'https://example.com/another.jpg',
        ]);
        $relatedBook->translations()->createMany([
            ['locale' => 'en', 'title' => 'Another Book', 'author_name' => 'John Smith'],
            ['locale' => 'km', 'title' => 'សៀវភៅផ្សេងទៀត', 'author_name' => 'ចន ស្មីត'],
        ]);

        // 4. Test English Locale
        app()->setLocale('en');
        session(['locale' => 'en']);

        $response = $this->get('/books/' . $book->id);

        $response->assertStatus(200);
        $response->assertSee('The Digital Journey');
        $response->assertSee('Sarah Anderson');
        $response->assertSee('Senior Developer');
        $response->assertSee('978-0-7432-7356-5');
        $response->assertSee('352');
        $response->assertSee('PBSU Press');
        $response->assertSee('Digital PDF');
        $response->assertSee('Discover how technology changed lives.');
        $response->assertSee('A compelling story about dynamic transformation.');
        $response->assertSee('Another Book');

        // 5. Test Khmer Locale
        session(['locale' => 'km']);
        app()->setLocale('km');

        // Note: Laravel middleware session handling during testing is mock-based.
        // To force the locale switch test on the request, we can switch setting locale via route or set it directly.
        // Let's call /lang/km first to switch locale.
        $this->get('/lang/km');

        $response = $this->get('/books/' . $book->id);
        $response->assertStatus(200);
        $response->assertSee('ដំណើរលើលេខឌីជីថល');
        $response->assertSee('សារ៉ា អាន់ដឺសន');
        $response->assertSee('អ្នកអភិវឌ្ឍន៍ជាន់ខ្ពស់');
        $response->assertSee('ស្វាគមន៍ការរកឃើញពីរបៀបដែលបច្ចេកវិទ្យាបានផ្លាស់ប្តូរជីវិត។');
        $response->assertSee('រឿងគួរឱ្យចាប់អារម្មណ៍មួយអំពីការផ្លាស់ប្តូរឌីជីថល។');
        $response->assertSee('សៀវភៅពាក់ព័ន្ធ');
    }

    public function test_admin_can_view_edit_book_page()
    {
        $category = Category::create([
            'name' => 'Non-fiction',
            'icon' => 'book',
        ]);

        $book = Book::create([
            'category_id' => $category->id,
            'title' => 'Original Book Title',
            'author_name' => 'Original Author',
            'abstract' => 'Original Abstract',
            'description' => 'Original Description',
        ]);

        // Add English translation
        $book->translations()->create([
            'locale' => 'en',
            'title' => 'Original Book Title English',
            'author_name' => 'Original Author English',
            'abstract' => 'Original Abstract English',
            'description' => 'Original Description English',
        ]);

        $response = $this->withSession(['admin_authenticated' => true])
            ->get("/admin/books/{$book->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('Original Book Title English');
        $response->assertSee('Original Author English');
        $response->assertSee('Original Abstract English');
        $response->assertSee('Original Description English');
    }
}
