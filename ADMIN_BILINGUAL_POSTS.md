# 📝 Bilingual Post Admin Guide

Your admin panel now supports creating and editing blog posts in **both English and Khmer** simultaneously!

## 🚀 Quick Start

1. **Navigate to Admin Panel:** http://127.0.0.1:8000/admin
2. **Click "Create Post"** or edit an existing post
3. **You'll see two tabs:** 🇬🇧 English | 🇰🇭 ខ្មែរ
4. **Fill in both languages** and click Save

## 📋 Form Structure

### English Tab (🇬🇧)
- **Title** - Post headline in English
- **Author Name** - Author's name in English
- **Abstract** - Brief summary (2-3 sentences)
- **Content** - Full post body (supports formatting)

### Khmer Tab (🇰🇭)
- **ចំណងជើង (Title)** - Post headline in Khmer
- **ឈ្មោះអ្នកនិពន្ធ (Author)** - Author's name in Khmer
- **សង្ខេប (Abstract)** - Brief summary in Khmer
- **ខ្លឹមសារ (Content)** - Full post body in Khmer

### Shared Fields (Both Languages)
- **Featured Image** - Image URL (appears in both English and Khmer versions)

## 🎯 How to Use

### Creating a New Post

```
1. Go to Admin Dashboard → Create Post
2. Fill the English Tab first:
   - Title: "Welcome to Our Library"
   - Author: "John Smith"
   - Abstract: "An introduction to digital library"
   - Content: "Full content in English..."
   
3. Click on ខ្មែរ tab to switch to Khmer
4. Fill in Khmer content:
   - ចំណងជើង: "សូមស្វាគមន៍ទៅបណ្ណាល័យ"
   - ឈ្មោះ: "ចន ស្មីត"
   - សង្ខេប: "ការណែនាំលម្អិត..."
   - ខ្លឹមសារ: "ខ្លឹមសារពេញលេញ..."

5. Add featured image URL (optional)
6. Click "Create Post"
```

### Editing an Existing Post

```
1. Go to Admin Dashboard → Find post → Edit
2. Both English and Khmer content will pre-fill
3. Modify either language or both
4. Save changes
```

## 🌐 How Translations Work

When a post is created/updated:
- **English content** is stored in `post_translations` with `locale='en'`
- **Khmer content** is stored in `post_translations` with `locale='km'`
- Both are linked to the main post

### On Frontend:
- When user selects 🇬🇧 English → Blog displays English version
- When user selects 🇰🇭 Khmer → Blog displays Khmer version

## 📝 Content Tips

### English Content
- Use clear, professional language
- Keep abstracts 2-3 sentences
- Structure content with paragraphs
- Suitable fonts: Inter (system default)

### Khmer Content
- Use proper Khmer Unicode characters (not transliteration)
- Khmer font automatically applied (Kantumruy Pro)
- You can use romanized Khmer if needed
- Same content structure as English

## 🔍 Verifying Your Post

After creating a post, check it displays correctly:

```
1. Visit your blog/home page
2. Look for your new post
3. Click 🇬🇧 flag → Should show English version
4. Click 🇰🇭 flag → Should show Khmer version
5. Verify all fields displayed correctly
```

## 💡 Best Practices

✅ **DO:**
- Always fill in both English AND Khmer fields
- Use the same featured image for both versions
- Keep titles concise (under 100 characters)
- Test after posting in both languages
- Use proper Unicode for Khmer text

❌ **DON'T:**
- Leave either language field empty
- Use transliteration instead of proper Khmer script
- Make very long titles
- Use unsupported image URLs
- Forget to save changes

## 📊 Database Structure

When you save a bilingual post:

```
posts table:
- id: 1
- title: "Welcome to Our Library" (English fallback)
- author_name: "John Smith"
- image_url: "https://..."
- published_at: 2024-06-11

post_translations table:
- id: 1, post_id: 1, locale: 'en', title: "Welcome to Our Library", ...
- id: 2, post_id: 1, locale: 'km', title: "សូមស្វាគមន៍", ...
```

## ⌨️ Keyboard Shortcuts (In Future)

Coming soon:
- `Tab` → Switch between language tabs
- `Ctrl+S` → Save post
- `Esc` → Cancel and go back

## 🐛 Troubleshooting

### Post not showing Khmer text?
- Check browser Unicode support
- Verify Khmer font is loaded (check DevTools)
- Try refreshing page

### Changes not saving?
- Check for validation errors (red text)
- Ensure both English and Khmer titles are filled
- Try a different browser

### Wrong language displaying?
- Clear browser cache
- Check session locale settings
- Verify flag was clicked and highlighted

## 📱 Mobile Admin

The bilingual form works on mobile:
- Swipe horizontally to switch tabs
- All fields responsive
- Touch-friendly buttons

## 🔐 Access Requirements

You need to be logged in as admin to:
- Create posts
- Edit posts
- Delete posts
- View draft posts

---

## Example: Complete Bilingual Post

### English Version
**Title:** Khmer Empire: A Digital Discovery
**Author:** Dr. Sarah Anderson
**Abstract:** Explore how digital archives preserve the legacy of the Khmer Empire through interactive exhibits and historical records.
**Content:** The Khmer Empire (802-1431 CE) was one of Southeast Asia's most powerful civilizations... [full content]

### Khmer Version
**ចំណងជើង:** ចក្រភពខ្មែរ៖ ការស្វាគមន៍ឌីជីថល
**ឈ្មោះ:** ឌ. សារ៉ា អាន់ដឺសុន
**សង្ខេប:** ស្វាគមន៍ការរកឃើញពីរបៀបដែលប័ណ្ណសារឌីជីថលរក្សាទុកលក្ខណៈពិសេសរបស់ចក្រភពខ្មែរ...
**ខ្លឹមសារ:** ចក្រភពខ្មែរ (802-1431 CE) គឺមានលក្ខណៈពិសេស... [ខ្លឹមសារពេញលេញ]

---

**Need Help?** Check TRANSLATIONS_GUIDE.md for more information about the translation system.
