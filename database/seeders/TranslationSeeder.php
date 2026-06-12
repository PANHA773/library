<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Book;
use App\Models\Post;

class TranslationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Sample categories with translations
        $categories = [
            [
                'icon' => 'book',
                'en' => 'Fiction',
                'km' => 'ប្រភេទបង្រុម'
            ],
            [
                'icon' => 'science',
                'en' => 'Science',
                'km' => 'វិទ្យាសាស្ត្រ'
            ],
            [
                'icon' => 'history',
                'en' => 'History',
                'km' => 'ប្រវត្តិសាស្ត្រ'
            ],
            [
                'icon' => 'code',
                'en' => 'Technology',
                'km' => 'បច្ចេកវិទ្យា'
            ]
        ];

        foreach ($categories as $cat) {
            $en = $cat['en'];
            $km = $cat['km'];
            $icon = $cat['icon'];
            
            $category = Category::create([
                'name' => $en,
                'icon' => $icon
            ]);

            $category->translations()->createMany([
                ['locale' => 'en', 'name' => $en],
                ['locale' => 'km', 'name' => $km]
            ]);
        }

        // Sample books with translations
        $books = [
            [
                'category_id' => 1,
                'isbn' => '978-0-7432-7356-5',
                'publication_year' => 2024,
                'pages' => 352,
                'publisher' => 'PBSU Press',
                'en' => [
                    'title' => 'The Digital Journey',
                    'author_name' => 'Sarah Anderson',
                    'description' => 'A compelling story about the digital transformation of a small Khmer community.',
                    'abstract' => 'Discover how technology changed lives in a traditional village.'
                ],
                'km' => [
                    'title' => 'ដំណើរលើលេខឌីជីថល',
                    'author_name' => 'សារ៉ា អាន់ដឺសន',
                    'description' => 'រឿងគួរឱ្យចាប់អារម្មណ៍មួយអំពីការផ្លាស់ប្តូរឌីជីថលនៃសហគមន៍ខ្មែរតូចមួយ។',
                    'abstract' => 'ស្វាគមន៍ការរកឃើញពីរបៀបដែលបច្ចេកវិទ្យាបានផ្លាស់ប្តូរជីវិតក្នុងsVillage ប្រពៃណ័យ។'
                ]
            ],
            [
                'category_id' => 2,
                'isbn' => '978-0-14-028329-7',
                'publication_year' => 2023,
                'pages' => 528,
                'publisher' => 'Academic Press',
                'en' => [
                    'title' => 'Understanding Climate Change',
                    'author_name' => 'Dr. Michael Chen',
                    'description' => 'A comprehensive guide to climate science and its impacts on Southeast Asia.',
                    'abstract' => 'Learn the science behind our changing climate.'
                ],
                'km' => [
                    'title' => 'ការយល់ដឹងពីការផ្លាស់ប្តូរមតិលោក',
                    'author_name' => 'ឌ. មីឆែល ឈិន',
                    'description' => 'ការណែនាំលម្អិតអំពីវិទ្យាសាស្ត្រមតិលោក និងឥទ្ធិពលរបស់វាលើអាស៊ីអាគ្នេយ៍។',
                    'abstract' => 'រៀនវិទ្យាសាស្ត្របន្ទាប់ពីមតិលោករបស់យើង។'
                ]
            ],
            [
                'category_id' => 3,
                'isbn' => '978-0-06-112008-4',
                'publication_year' => 2022,
                'pages' => 480,
                'publisher' => 'Heritage Books',
                'en' => [
                    'title' => 'Khmer Empire: Rise and Glory',
                    'author_name' => 'Prof. David Smithson',
                    'description' => 'Explore the magnificent history of the Khmer Empire and its architectural wonders.',
                    'abstract' => 'The story of Angkor and its influence on Southeast Asia.'
                ],
                'km' => [
                    'title' => 'ចក្រភពខ្មែរ៖ ការលើកឡើងនិងសិរីលាភ',
                    'author_name' => 'ល.ស. ដេវីដ ស្មីតសុន',
                    'description' => 'ស្វាគមន៍ប្រវត្តិសាស្ត្របដិសណ្ឋានគ្មាន់ប្រឹង្គារ នៃចក្រភពខ្មែរ និងអស្ចារ្យកម្មលម្អ។',
                    'abstract' => 'រឿងរ៉ាវ់នៃអង្គរ និងឥទ្ធិពលរបស់វាលើអាស៊ីអាគ្នេយ៍។'
                ]
            ]
        ];

        foreach ($books as $b) {
            $book = Book::create([
                'category_id' => $b['category_id'],
                'title' => $b['en']['title'],
                'author_name' => $b['en']['author_name'],
                'isbn' => $b['isbn'],
                'publication_year' => $b['publication_year'],
                'pages' => $b['pages'],
                'publisher' => $b['publisher'],
                'description' => $b['en']['description'],
                'abstract' => $b['en']['abstract']
            ]);

            $book->translations()->createMany([
                [
                    'locale' => 'en',
                    'title' => $b['en']['title'],
                    'author_name' => $b['en']['author_name'],
                    'description' => $b['en']['description'],
                    'abstract' => $b['en']['abstract']
                ],
                [
                    'locale' => 'km',
                    'title' => $b['km']['title'],
                    'author_name' => $b['km']['author_name'],
                    'description' => $b['km']['description'],
                    'abstract' => $b['km']['abstract']
                ]
            ]);
        }

        // Sample posts with translations
        $posts = [
            [
                'en' => [
                    'title' => 'Welcome to PBSU Digital Library',
                    'author_name' => 'Admin',
                    'abstract' => 'We are excited to launch our new digital library platform.',
                    'content' => 'The PBSU Digital Library is now open to all students and researchers. This platform provides access to thousands of books, journals, and educational resources in both Khmer and English languages.'
                ],
                'km' => [
                    'title' => 'សូមស្វាគមន៍ការទាំងបណ្ណាល័យឌីជីថលរបស់ PBSU',
                    'author_name' => 'អ្នកគ្រប់គ្រង',
                    'abstract' => 'យើងរីករាយក្នុងការដាក់ឱ្យដំណើរការយានបង្ហាញលម្អិតឌីជីថលថ្មី។',
                    'content' => 'ឯកសារបណ្ណាល័យឌីជីថលរបស់ PBSU បានបើកឱ្យសិស្ស និងអ្នកស្វាគមន៍សម្រាកនូវសូត្របាក់រ។ វេទិកានេះផ្តល់ឱ្យមានលទ្ធិស្វាគមន៍ក្នុងការទទួលបានលេខឯកសារបរិយាយមិនរាប់មឈានចាប់ផ្តើមលើលេខ និងឯកសារបណ្ណាល័យក្នុងភាពាស៊ីខ្មែរនិងភាសាអង់គ្លេស។'
                ]
            ],
            [
                'en' => [
                    'title' => 'New Books Added This Month',
                    'author_name' => 'Librarian',
                    'abstract' => 'Discover the latest additions to our collection.',
                    'content' => 'This month we have added 50 new books across various categories. From science to literature, our collection continues to grow to meet your learning needs.'
                ],
                'km' => [
                    'title' => 'សៀវភៅថ្មីដែលបានបន្ថែមក្នុងខែនេះ',
                    'author_name' => 'បណ្ណារក្ស',
                    'abstract' => 'ស្វាគមន៍ការរកឃើញលើលក្ខណៈពិសេសថ្មីរបស់យើង។',
                    'content' => 'ក្នុងខែនេះយើងបានបន្ថែមសៀវភៅថ្មី ៥០ក្នុងលក្ខណៈពិសេសផ្សេងៗ។ ចាប់ផ្តើមពីវិទ្យាសាស្ត្របន្ទាប់ពីមតិលោក រ័ងចង់សម្រាងដែលកំពូលក្នុងការលើកឡើងសម្រាងរបស់យើង។'
                ]
            ]
        ];

        foreach ($posts as $p) {
            $post = Post::create([
                'title' => $p['en']['title'],
                'author_name' => $p['en']['author_name'],
                'abstract' => $p['en']['abstract'],
                'content' => $p['en']['content'],
                'published_at' => now(),
                'is_featured' => true
            ]);

            $post->translations()->createMany([
                [
                    'locale' => 'en',
                    'title' => $p['en']['title'],
                    'author_name' => $p['en']['author_name'],
                    'abstract' => $p['en']['abstract'],
                    'content' => $p['en']['content']
                ],
                [
                    'locale' => 'km',
                    'title' => $p['km']['title'],
                    'author_name' => $p['km']['author_name'],
                    'abstract' => $p['km']['abstract'],
                    'content' => $p['km']['content']
                ]
            ]);
        }

        echo "✅ Translation seeder completed successfully!\n";
        echo "📚 Created: 4 categories, 3 books, and 2 blog posts with Khmer & English translations\n";
    }
}
