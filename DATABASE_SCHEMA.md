# 📊 Database Schema Reference

## Translation System Overview

Your database now uses a **translation pattern** where content in multiple languages is stored in separate translation tables.

---

## Main Tables with Translation Support

### 1. Categories
```
categories
├── id (bigint, PK)
├── name (string) - Fallback/default language
├── icon (string)
├── created_at (timestamp)
└── updated_at (timestamp)

↓ One-to-Many ↓

category_translations
├── id (bigint, PK)
├── category_id (bigint, FK)
├── locale (string) - 'en' or 'km'
├── name (string) - Translated category name
├── created_at (timestamp)
└── updated_at (timestamp)
    └── Unique constraint: (category_id, locale)
```

### 2. Books
```
books
├── id (bigint, PK)
├── category_id (bigint, FK)
├── title (string) - Fallback/default
├── author_name (string) - Fallback/default
├── author_title (string)
├── author_image (string)
├── description (text) - Fallback/default
├── abstract (text) - Fallback/default
├── publication_year (int)
├── isbn (string, unique)
├── language (string)
├── pages (int)
├── publisher (string)
├── format (string)
├── rating (decimal)
├── image_url (string)
├── cover_type (string)
├── tags (string)
├── pdf_url (string)
├── pdf_path (string)
├── created_at (timestamp)
└── updated_at (timestamp)

↓ One-to-Many ↓

book_translations
├── id (bigint, PK)
├── book_id (bigint, FK)
├── locale (string) - 'en' or 'km'
├── title (string) - Translated title
├── author_name (string) - Translated author
├── author_title (string) - Translated title
├── description (text) - Translated description
├── abstract (text) - Translated abstract
├── created_at (timestamp)
└── updated_at (timestamp)
    └── Unique constraint: (book_id, locale)
```

### 3. Posts (Blog)
```
posts
├── id (bigint, PK)
├── title (string) - Fallback/default
├── abstract (text) - Fallback/default
├── content (longtext) - Fallback/default
├── author_name (string) - Fallback/default
├── author_avatar (string)
├── published_at (timestamp)
├── image_url (string)
├── tags (string)
├── is_featured (boolean)
├── created_at (timestamp)
└── updated_at (timestamp)

↓ One-to-Many ↓

post_translations
├── id (bigint, PK)
├── post_id (bigint, FK)
├── locale (string) - 'en' or 'km'
├── title (string) - Translated title
├── abstract (text) - Translated abstract
├── content (longtext) - Translated content
├── author_name (string) - Translated author
├── created_at (timestamp)
└── updated_at (timestamp)
    └── Unique constraint: (post_id, locale)
```

---

## Key Relationships

| Main Table | Translation Table | Foreign Key | Relationship |
|-----------|-------------------|-------------|--------------|
| categories | category_translations | category_id | One-to-Many |
| books | book_translations | book_id | One-to-Many |
| posts | post_translations | post_id | One-to-Many |

---

## How Translations Work

### In Models (Laravel)
```php
// Book model has these relationships
$book->translations()    // All translations for this book
$book->getTranslation('km')  // Get specific locale translation
$book->title             // Auto-returns translated title based on current locale
```

### Current Session Data
The user's language selection is stored in the session:
```php
session('locale')  // Returns 'en' or 'km'
```

### Automatic Translation Selection
When you access a model attribute:
```php
App::setLocale('km');  // Set app locale to Khmer
$book = Book::find(1);
echo $book->title;  // Returns Khmer translation from book_translations
```

---

## Sample Data Currently in Database

### Categories (4 total)
| ID | English | Khmer | Icon |
|----|---------|-------|------|
| 1 | Fiction | ប្រភេទបង្រុម | book |
| 2 | Science | វិទ្យាសាស្ត្រ | science |
| 3 | History | ប្រវត្តិសាស្ត្រ | history |
| 4 | Technology | প្রযুক্তি | code |

### Books (3 total)
| ID | Title (EN) | Title (KM) | Category | Year |
|----|-----------|-----------|----------|------|
| 1 | The Digital Journey | ដំណើរលើលេខឌីជីថល | Fiction | 2024 |
| 2 | Understanding Climate Change | ការយល់ដឹងពីការផ្លាស់ប្តូរមតិលោក | Science | 2023 |
| 3 | Khmer Empire: Rise and Glory | ចក្រភពខ្មែរ៖ ការលើកឡើងនិងសិរីលាភ | History | 2022 |

### Posts (2 total)
| ID | Title (EN) | Title (KM) |
|----|-----------|-----------|
| 1 | Welcome to PBSU Digital Library | សូមស្វាគមន៍ការទាំងបណ្ណាល័យឌីជីថលរបស់ PBSU |
| 2 | New Books Added This Month | សៀវភៅថ្មីដែលបានបន្ថែមក្នុងខែនេះ |

---

## Translation Statistics

- **Total Main Items:** 9 (4 categories + 3 books + 2 posts)
- **Total Translations:** 18 (9 English + 9 Khmer)
- **Languages Supported:** 2 (English, Khmer)
- **Fallback Language:** English

---

## How to Query Translations

### SQL Examples

**Get all translations for a book:**
```sql
SELECT * FROM book_translations WHERE book_id = 1;
```

**Get Khmer translation:**
```sql
SELECT * FROM book_translations 
WHERE book_id = 1 AND locale = 'km';
```

**Get all books with their English titles:**
```sql
SELECT b.id, bt.title, b.isbn 
FROM books b
JOIN book_translations bt ON b.id = bt.book_id
WHERE bt.locale = 'en';
```

**Count translations per locale:**
```sql
SELECT locale, COUNT(*) as count 
FROM book_translations 
GROUP BY locale;
```

### Laravel Examples

**Get all translations:**
```php
$book = Book::with('translations')->find(1);
```

**Get Khmer books:**
```php
App::setLocale('km');
$books = Book::all();  // All attributes return Khmer
```

**Filter by language:**
```php
$khmerBooks = Book::whereHas('translations', function($q) {
    $q->where('locale', 'km');
})->get();
```

---

## Migration Files

The translation system uses these migration files:
- `XXXX_XX_XX_XXXXXX_create_category_translations_table.php`
- `XXXX_XX_XX_XXXXXX_create_book_translations_table.php`
- `XXXX_XX_XX_XXXXXX_create_post_translations_table.php`

Run migrations:
```bash
php artisan migrate
```

---

## Best Practices

✅ **DO:**
- Always create translations for all locales when adding content
- Use model accessors for automatic translation selection
- Test with both English and Khmer
- Provide fallback content in English

❌ **DON'T:**
- Edit main table fields directly if translations exist
- Forget to add translations for new locales
- Assume a translation exists (use getTranslation with fallback)

---

## Maintenance

### Backup Translations
```bash
# Export translations
php artisan db:seed --class=TranslationSeeder

# Backup tables
mysqldump -u root p_library category_translations book_translations post_translations > translations_backup.sql
```

### Clean Up Old Translations
```sql
-- Delete unused translations
DELETE FROM book_translations WHERE book_id NOT IN (SELECT id FROM books);
```

---

**Document Version:** 1.0  
**Last Updated:** 2024  
**Schema Version:** Laravel 12 + MySQL 8.0
