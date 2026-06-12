# 🧪 Testing Multi-Language Support

Your PBSU Digital Library now has sample data in both **Khmer (ខ្មែរ)** and **English**!

## Quick Start

### 1. Start the Development Server
```bash
php artisan serve
```
Visit: **http://127.0.0.1:8000**

### 2. Test Language Switching
- Look at the top-right of the navbar for the flag buttons:
  - 🇬🇧 **English** 
  - 🇰🇭 **Khmer**
- Click each flag to switch languages
- The page content should change automatically

## What You Should See

### 📖 Books Page (http://127.0.0.1:8000/books)

**When Language = English:**
- Book titles appear in English
- Authors are English names
- Descriptions are in English
- Example: "The Digital Journey" by Sarah Anderson

**When Language = Khmer:**
- Book titles appear in Khmer
- Authors are in Khmer  
- Descriptions are in Khmer
- Example: "ដំណើរលើលេខឌីជីថល" by សារ៉ា អាន់ដឺសន

### Sample Books Added:
1. **The Digital Journey** / **ដំណើរលើលេខឌីជីថល**
   - Fiction category
   - 352 pages
   - Published 2024

2. **Understanding Climate Change** / **ការយល់ដឹងពីការផ្លាស់ប្តូរមតិលោក**
   - Science category
   - 528 pages
   - Published 2023

3. **Khmer Empire: Rise and Glory** / **ចក្រភពខ្មែរ៖ ការលើកឡើងនិងសិរីលាភ**
   - History category
   - 480 pages
   - Published 2022

### 📝 Blog/Home Page
- Blog posts also switch between English and Khmer
- 2 sample posts with full translations

### 🏷️ Categories
Sample categories in both languages:
- Fiction / ប្រភេទបង្រុម
- Science / វិទ្យាសាស្ត្រ
- History / ប្រវត្តិសាស្ត្រ
- Technology / প្রযুক্তি

## Testing Checklist

- [ ] Click 🇬🇧 flag → English text displays
- [ ] Click 🇰🇭 flag → Khmer text displays
- [ ] Refresh page → Language setting persists
- [ ] Visit different pages → Language follows across all pages
- [ ] Check books page → Titles/authors change with language
- [ ] Check categories → Category names change with language
- [ ] Search for book → Displays in current language

## How to Add More Translations

### Via Laravel Command
```php
// In routes/web.php or controller
$book = Book::create([...]);
$book->translations()->create([...]);
```

### Via Database SQL
```sql
INSERT INTO book_translations 
(book_id, locale, title, author_name, description, abstract, created_at, updated_at)
VALUES 
(1, 'en', 'Title', 'Author', 'Description', 'Abstract', NOW(), NOW()),
(1, 'km', 'ច書ដ', 'អ្នកនិពន្ធ', 'ការពិពណ៌នា', 'អរូប', NOW(), NOW());
```

## Database Details

**Translated data in tables:**
- `categories` + `category_translations` → 4 categories
- `books` + `book_translations` → 3 books
- `posts` + `post_translations` → 2 blog posts

**Total translations:** 18 translations (9 English + 9 Khmer)

## Troubleshooting

**Language not switching?**
- Clear browser cache (Ctrl+Shift+Delete)
- Check the session is saving (look for .storage/framework/sessions files)
- Verify SetLocale middleware is registered in app/Http/Kernel.php

**Text showing in wrong language?**
- Check database has translations for both locales
- Verify App::setLocale() is being called in middleware
- Check model's translation relationships are correct

**Missing Khmer font?**
- Font is included in Tailwind config
- Browser must support Unicode Khmer characters
- Try different browser if text appears as boxes

## Development Tips

1. **Add Translations Programmatically:**
```php
// In artisan tinker
$book = Book::find(1);
$book->translations()->create([
    'locale' => 'km',
    'title' => 'កីដាប្រឹង្គារ',
    'author_name' => 'អ្នកនិពន្ធ',
    'description' => '...',
    'abstract' => '...'
]);
```

2. **Check Current Locale:**
```php
// In blade template
Current locale: {{ app()->getLocale() }}
Session locale: {{ session('locale') }}
```

3. **Get Specific Translation:**
```php
$khmer_title = $book->getTranslation('km')->title;
$english_title = $book->getTranslation('en')->title;
```

---

**Next Steps:** Add more books with translations via the admin panel!
