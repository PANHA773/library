<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Book;
use App\Models\Post;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\TeamMember;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!session('admin_authenticated')) {
                return redirect()->route('admin.login');
            }

            return $next($request);
        })->only([
            'index',
            'createBook', 'storeBook', 'editBook', 'updateBook', 'destroyBook',
            'createPost', 'storePost', 'editPost', 'updatePost', 'destroyPost',
            'createCategory', 'storeCategory', 'editCategory', 'updateCategory', 'destroyCategory',
            'createMessage', 'storeMessage', 'editMessage', 'updateMessage', 'destroyMessage',
            'createTeamMember', 'storeTeamMember', 'editTeamMember', 'updateTeamMember', 'destroyTeamMember',
            'profile'
        ]);
    }

    public function index()
    {
        $stats = [
            ['label' => 'Books', 'value' => Book::count()],
            ['label' => 'Posts', 'value' => Post::count()],
            ['label' => 'Categories', 'value' => Category::count()],
            ['label' => 'Messages', 'value' => ContactMessage::count()],
            ['label' => 'Team', 'value' => TeamMember::count()],
        ];

        $recentBooks = Book::latest()->take(5)->get();
        $recentPosts = Post::latest('published_at')->take(5)->get();
        $recentCategories = Category::latest()->take(5)->get();
        $recentMessages = ContactMessage::latest()->take(5)->get();
        $recentTeamMembers = TeamMember::latest()->take(5)->get();

        return view('admin.index', compact('stats', 'recentBooks', 'recentPosts', 'recentCategories', 'recentMessages', 'recentTeamMembers'));
    }

    public function createBook()
    {
        return view('admin.form', ['type' => 'book', 'mode' => 'create', 'item' => new Book(), 'action' => route('admin.books.store'), 'method' => 'POST']);
    }

    public function storeBook(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'abstract' => ['nullable', 'string'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'format' => ['nullable', 'string', 'max:255'],
            'image_url' => ['nullable', 'string'],
            'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'pdf_url' => ['nullable', 'url'],
        ]);

        if ($request->hasFile('pdf_file')) {
            $data['pdf_path'] = $request->file('pdf_file')->store('book-pdfs', 'public');
            $data['pdf_url'] = null;
        } elseif (!empty($data['pdf_url'])) {
            $data['pdf_path'] = null;
        }

        unset($data['pdf_file']);

        Book::create($data);
        return redirect()->route('admin.index')->with('status', 'Book created successfully.');
    }

    public function editBook(Book $book)
    {
        return view('admin.edit', [
            'type' => 'book',
            'item' => $book,
            'action' => route('admin.books.update', $book),
            'method' => 'PUT',
        ]);
    }

    public function updateBook(Request $request, Book $book)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'abstract' => ['nullable', 'string'],
            'publisher' => ['nullable', 'string', 'max:255'],
            'format' => ['nullable', 'string', 'max:255'],
            'image_url' => ['nullable', 'string'],
            'pdf_file' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
            'pdf_url' => ['nullable', 'url'],
        ]);

        if ($request->hasFile('pdf_file')) {
            if ($book->pdf_path && Storage::disk('public')->exists($book->pdf_path)) {
                Storage::disk('public')->delete($book->pdf_path);
            }

            $data['pdf_path'] = $request->file('pdf_file')->store('book-pdfs', 'public');
            $data['pdf_url'] = null;
        } elseif (!empty($data['pdf_url'])) {
            if ($book->pdf_path && Storage::disk('public')->exists($book->pdf_path)) {
                Storage::disk('public')->delete($book->pdf_path);
            }
            $data['pdf_path'] = null;
        }

        unset($data['pdf_file']);

        $book->update($data);

        return redirect()->route('admin.index')->with('status', 'Book updated successfully.');
    }

    public function destroyBook(Book $book)
    {
        $book->delete();

        return redirect()->route('admin.index')->with('status', 'Book deleted successfully.');
    }

    public function editPost(Post $post)
    {
        return view('admin.post-form', ['mode' => 'edit', 'item' => $post, 'action' => route('admin.posts.update', $post), 'method' => 'PUT']);
    }

    public function createPost()
    {
        return view('admin.post-form', ['mode' => 'create', 'item' => new Post(), 'action' => route('admin.posts.store'), 'method' => 'POST']);
    }

    public function storePost(Request $request)
    {
        $request->validate([
            'en_title' => ['required', 'string', 'max:255'],
            'en_author_name' => ['nullable', 'string', 'max:255'],
            'en_abstract' => ['nullable', 'string'],
            'en_content' => ['nullable', 'string'],
            'km_title' => ['required', 'string', 'max:255'],
            'km_author_name' => ['nullable', 'string', 'max:255'],
            'km_abstract' => ['nullable', 'string'],
            'km_content' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string'],
        ]);

        $post = Post::create([
            'title' => $request->en_title,
            'author_name' => $request->en_author_name,
            'abstract' => $request->en_abstract,
            'content' => $request->en_content,
            'image_url' => $request->image_url,
            'published_at' => now(),
        ]);

        // Add English translation
        $post->translations()->create([
            'locale' => 'en',
            'title' => $request->en_title,
            'author_name' => $request->en_author_name,
            'abstract' => $request->en_abstract,
            'content' => $request->en_content,
        ]);

        // Add Khmer translation
        $post->translations()->create([
            'locale' => 'km',
            'title' => $request->km_title,
            'author_name' => $request->km_author_name,
            'abstract' => $request->km_abstract,
            'content' => $request->km_content,
        ]);

        return redirect()->route('admin.index')->with('status', 'Post created successfully with both English and Khmer translations!');
    }

    public function updatePost(Request $request, Post $post)
    {
        $request->validate([
            'en_title' => ['required', 'string', 'max:255'],
            'en_author_name' => ['nullable', 'string', 'max:255'],
            'en_abstract' => ['nullable', 'string'],
            'en_content' => ['nullable', 'string'],
            'km_title' => ['required', 'string', 'max:255'],
            'km_author_name' => ['nullable', 'string', 'max:255'],
            'km_abstract' => ['nullable', 'string'],
            'km_content' => ['nullable', 'string'],
            'image_url' => ['nullable', 'string'],
        ]);

        // Update main post with English content
        $post->update([
            'title' => $request->en_title,
            'author_name' => $request->en_author_name,
            'abstract' => $request->en_abstract,
            'content' => $request->en_content,
            'image_url' => $request->image_url,
        ]);

        // Update or create English translation
        $enTranslation = $post->translations()->where('locale', 'en')->first();
        if ($enTranslation) {
            $enTranslation->update([
                'title' => $request->en_title,
                'author_name' => $request->en_author_name,
                'abstract' => $request->en_abstract,
                'content' => $request->en_content,
            ]);
        } else {
            $post->translations()->create([
                'locale' => 'en',
                'title' => $request->en_title,
                'author_name' => $request->en_author_name,
                'abstract' => $request->en_abstract,
                'content' => $request->en_content,
            ]);
        }

        // Update or create Khmer translation
        $kmTranslation = $post->translations()->where('locale', 'km')->first();
        if ($kmTranslation) {
            $kmTranslation->update([
                'title' => $request->km_title,
                'author_name' => $request->km_author_name,
                'abstract' => $request->km_abstract,
                'content' => $request->km_content,
            ]);
        } else {
            $post->translations()->create([
                'locale' => 'km',
                'title' => $request->km_title,
                'author_name' => $request->km_author_name,
                'abstract' => $request->km_abstract,
                'content' => $request->km_content,
            ]);
        }

        return redirect()->route('admin.index')->with('status', 'Post updated successfully with both English and Khmer translations!');
    }

    public function destroyPost(Post $post)
    {
        $post->delete();

        return redirect()->route('admin.index')->with('status', 'Post deleted successfully.');
    }

    public function createCategory()
    {
        return view('admin.form', ['type' => 'category', 'mode' => 'create', 'item' => new Category(), 'action' => route('admin.categories.store'), 'method' => 'POST']);
    }

    public function editCategory(Category $category)
    {
        return view('admin.form', ['type' => 'category', 'mode' => 'edit', 'item' => $category, 'action' => route('admin.categories.update', $category), 'method' => 'PUT']);
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
        ]);
        Category::create($data);
        return redirect()->route('admin.index')->with('status', 'Category created successfully.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'icon' => ['nullable', 'string', 'max:255'],
        ]);
        $category->update($data);
        return redirect()->route('admin.index')->with('status', 'Category updated successfully.');
    }

    public function destroyCategory(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.index')->with('status', 'Category deleted successfully.');
    }

    public function createMessage()
    {
        return view('admin.form', ['type' => 'message', 'mode' => 'create', 'item' => new ContactMessage(), 'action' => route('admin.messages.store'), 'method' => 'POST']);
    }

    public function editMessage(ContactMessage $message)
    {
        return view('admin.form', ['type' => 'message', 'mode' => 'edit', 'item' => $message, 'action' => route('admin.messages.update', $message), 'method' => 'PUT']);
    }

    public function storeMessage(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);
        ContactMessage::create($data);
        return redirect()->route('admin.index')->with('status', 'Message created successfully.');
    }

    public function updateMessage(Request $request, ContactMessage $message)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
        ]);
        $message->update($data);
        return redirect()->route('admin.index')->with('status', 'Message updated successfully.');
    }

    public function destroyMessage(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.index')->with('status', 'Message deleted successfully.');
    }

    public function createTeamMember()
    {
        return view('admin.form', [
            'type' => 'team-member',
            'mode' => 'create',
            'item' => new TeamMember(),
            'action' => route('admin.team-members.store'),
            'method' => 'POST',
        ]);
    }

    public function editTeamMember(TeamMember $teamMember)
    {
        return view('admin.form', [
            'type' => 'team-member',
            'mode' => 'edit',
            'item' => $teamMember,
            'action' => route('admin.team-members.update', $teamMember),
            'method' => 'PUT',
        ]);
    }

    public function storeTeamMember(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'email' => ['nullable', 'email', 'max:255'],
            'telegram_url' => ['nullable', 'url'],
            'facebook_url' => ['nullable', 'url'],
        ]);

        if ($request->hasFile('image_file')) {
            $data['image_path'] = $request->file('image_file')->store('team-members', 'public');
            $data['image_url'] = null;
        }

        unset($data['image_file']);

        TeamMember::create($data);

        return redirect()->route('admin.index')->with('status', 'Team member created successfully.');
    }

    public function updateTeamMember(Request $request, TeamMember $teamMember)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'image_url' => ['nullable', 'string'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'email' => ['nullable', 'email', 'max:255'],
            'telegram_url' => ['nullable', 'url'],
            'facebook_url' => ['nullable', 'url'],
        ]);

        if ($request->hasFile('image_file')) {
            if ($teamMember->image_path && Storage::disk('public')->exists($teamMember->image_path)) {
                Storage::disk('public')->delete($teamMember->image_path);
            }

            $data['image_path'] = $request->file('image_file')->store('team-members', 'public');
            $data['image_url'] = null;
        }

        unset($data['image_file']);

        $teamMember->update($data);

        return redirect()->route('admin.index')->with('status', 'Team member updated successfully.');
    }

    public function destroyTeamMember(TeamMember $teamMember)
    {
        if ($teamMember->image_path && Storage::disk('public')->exists($teamMember->image_path)) {
            Storage::disk('public')->delete($teamMember->image_path);
        }

        $teamMember->delete();

        return redirect()->route('admin.index')->with('status', 'Team member deleted successfully.');
    }

    public function profile()
    {
        return view('admin.profile');
    }
}
