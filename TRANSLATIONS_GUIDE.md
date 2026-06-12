# 🌐 Multi-Language Support Guide (Khmer & English)

Your database now supports both **Khmer (km)** and **English (en)** languages!

## Database Structure

The translation system uses separate translation tables:
- `category_translations` - Store category names in different languages
- `book_translations` - Store book content (title, description, abstract) in different languages
- `post_translations` - Store blog post content in different languages

## How to Add Content in Multiple Languages

### Via Database
```sql
-- Add a category with English name
INSERT INTO categories (name, icon, created_at, updated_at) 
VALUES ('Fiction', 'book', NOW(), NOW());

-- Add translations for that category
INSERT INTO category_translations (category_id, locale, name, created_at, updated_at)
VALUES 
  (1, 'en', 'Fiction', NOW(), NOW()),
  (1, 'km', 'ប្រភេទបង្រុម', NOW(), NOW());

-- Add a book with base information
INSERT INTO books (category_id, title, author_name, isbn, publication_year, created_at, updated_at)
VALUES (1, 'Sample Book', 'Author Name', '123-456-789', 2024, NOW(), NOW());

-- Add book translations
INSERT INTO book_translations (book_id, locale, title, author_name, description, abstract, created_at, updated_at)
VALUES
  (1, 'en', 'Sample Book', 'Author Name', 'English description here', 'English abstract', NOW(), NOW()),
  (1, 'km', 'សៀវភៅគំរូ', 'ឈ្មោះអ្នកនិពន្ធ', 'ការពិពណ៌នាខ្មែរ', 'អរូបខ្មែរ', NOW(), NOW());
```

### Via Laravel Artisan / PHP

```php
// In a seeder or controller
use App\Models\Category;
use App\Models\Book;

// Create category
$category = Category::create([
    'name' => 'Fiction',
    'icon' => 'book'
]);

// Add translations
$category->translations()->createMany([
    ['locale' => 'en', 'name' => 'Fiction'],
    ['locale' => 'km', 'name' => 'ប្រភេទបង្រុម'],
]);

// Create book
$book = Book::create([
    'category_id' => $category->id,
    'title' => 'Sample Book',
    'author_name' => 'Author Name',
    'isbn' => '123-456-789',
    'publication_year' => 2024
]);

// Add book translations
$book->translations()->createMany([
    [
        'locale' => 'en',
        'title' => 'Sample Book',
        'author_name' => 'Author Name',
        'description' => 'English description',
        'abstract' => 'English abstract'
    ],
    [
        'locale' => 'km',
        'title' => 'សៀវភៅគំរូ',
        'author_name' => 'ឈ្មោះអ្នកនិពន្ធ',
        'description' => 'ការពិពណ៌នាខ្មែរ',
        'abstract' => 'អរូបខ្មែរ'
    ]
]);
```

## How Content Display Works

**Automatic Translation Based on Current Locale:**

When you access content through the models, the system automatically returns the translated version based on the current language:

```php
// In your view or controller
$book = Book::find(1);

// If user selected Khmer language (locale = 'km')
echo $book->title;  // ឯលនា ឯលនា
echo $book->description; // ការពិពណ៌នាខ្មែរ

// If user selected English (locale = 'en')
echo $book->title;  // Sample Book
echo $book->description; // English description

// You can also get specific locale translation
$book->getTranslation('en')->title;  // 'Sample Book'
$book->getTranslation('km')->title;  // 'សៀវភៅគំរូ'
```

## Language Switching

Users can switch languages using the flag buttons in the navbar:
- 🇰🇭 Khmer
- 🇬🇧 English

The selected language is saved in the session and persists across pages.

## Database Tables

### category_translations
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| category_id | bigint | Foreign key to categories |
| locale | string | Language code (en, km) |
| name | string | Category name in this language |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |

### book_translations
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| book_id | bigint | Foreign key to books |
| locale | string | Language code (en, km) |
| title | string | Book title in this language |
| author_name | string | Author name in this language |
| author_title | string | Author title/credentials |
| description | text | Book description |
| abstract | text | Book abstract |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |

### post_translations
| Column | Type | Description |
|--------|------|-------------|
| id | bigint | Primary key |
| post_id | bigint | Foreign key to posts |
| locale | string | Language code (en, km) |
| title | string | Post title in this language |
| abstract | text | Post abstract |
| content | text | Post content |
| author_name | string | Author name in this language |
| created_at | timestamp | Creation timestamp |
| updated_at | timestamp | Last update timestamp |

## Migration Commands

To add more translations in the future:

```bash
# Create new translation tables if needed
php artisan make:migration create_your_model_translations_table

# Run migrations
php artisan migrate

# Rollback if needed
php artisan migrate:rollback
```

## Example: Full Translation Setup

```php
// In DatabaseSeeder or custom command
use App\Models\Category, Book, Post;

// 1. Create Categories with translations
$categories = [
    [
        'name' => 'Fiction',
        'translations' => [
            'en' => 'Fiction',
            'km' => 'ប្រភេទផ្គូផ្ឌូ'
        ]
    ],
    [
        'name' => 'Science',
        'translations' => [
            'en' => 'Science',
            'km' => 'វិទ្យាសាស្ត្រ'
        ]
    ]
];

foreach ($categories as $cat) {
    $category = Category::create(['name' => $cat['name'], 'icon' => 'book']);
    
    foreach ($cat['translations'] as $locale => $name) {
        $category->translations()->create(['locale' => $locale, 'name' => $name]);
    }
}

// 2. Create Books with translations
$books = [
    [
        'category_id' => 1,
        'title' => 'The Great Book',
        'author_name' => 'John Doe',
        'isbn' => '123-456',
        'translations' => [
            'en' => [
                'title' => 'The Great Book',
                'author_name' => 'John Doe',
                'description' => 'A wonderful story',
                'abstract' => 'An abstract...'
            ],
            'km' => [
                'title' => 'សៀវភៅដ៏ដូងលោក',
                'author_name' => 'ចន ដូ',
                'description' => 'រឿងល្អ',
                'abstract' => 'សង្ខេប...'
            ]
        ]
    ]
];

foreach ($books as $b) {
    $translations = $b['translations'];
    unset($b['translations']);
    
    $book = Book::create($b);
    
    foreach ($translations as $locale => $trans) {
        $book->translations()->create(array_merge($trans, ['locale' => $locale]));
    }
}
```

## Testing Translations

1. Open your website in a browser
2. Click on the language flags 🇰🇭 🇬🇧 in the navbar
3. The content should change based on the selected language
4. Add content through your admin panel with translations
5. Switch languages and see your content update automatically

---

**Support:** Both Khmer and English are fully supported. Fallback is English if no translation exists for the current locale.
