<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use App\Models\Note;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class NoteController extends Controller
{
    public function index(Request $request)
    {
        $validatedFilters = $request->validate([
            'search' => 'nullable|string|max:255',
            'tags' => 'nullable|array',
            'tags.*' => 'integer|exists:tags,id',
            'date' => 'nullable|date_format:Y-m-d',
        ]);

        $search = trim((string) ($validatedFilters['search'] ?? ''));
        $selectedTagIds = collect($validatedFilters['tags'] ?? [])
            ->map(fn ($tagId) => (int) $tagId)
            ->unique()
            ->values();
        $selectedDate = $validatedFilters['date'] ?? null;

        $query = Note::with(['user', 'tags', 'attachments'])
            ->latest();

        // Filter by one or more tags
        if ($selectedTagIds->isNotEmpty()) {
            $query->whereHas('tags', fn ($q) => $q->whereIn('tags.id', $selectedTagIds));
        }

        // Search by title/content
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Filter by created date
        if ($selectedDate !== null) {
            $query->whereDate('created_at', $selectedDate);
        }

        return Inertia::render('Notes/Index', [
            'notes' => $query->paginate(15)->withQueryString(),
            'tags'  => Tag::orderBy('name')->get(),
            'filters' => [
                'search' => $search !== '' ? $search : null,
                'tags' => $selectedTagIds->all(),
                'date' => $selectedDate,
            ],
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user === null) {
            abort(403);
        }

        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'content'    => 'nullable|string',
            'visibility' => 'in:public,private',
            'tag_ids'    => 'array',
            'tag_ids.*'  => 'exists:tags,id',
            'files'      => 'array|max:10',
            'files.*'    => 'file|max:10240|mimes:jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx',
        ]);

        $note = Note::create([
            'title'      => $validated['title'],
            'content'    => $validated['content'] ?? '',
            'visibility' => $validated['visibility'] ?? 'public',
            'user_id'    => $user->id,
        ]);

        if (!empty($validated['tag_ids'])) {
            $note->tags()->sync($validated['tag_ids']);
        }

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('attachments', 'public');
                $note->attachments()->create([
                    'filename'  => $file->getClientOriginalName(),
                    'path'      => $path,
                    'mime_type' => $file->getMimeType(),
                    'size'      => $file->getSize(),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Note berhasil dibuat.');
    }

    public function update(Request $request, Note $note)
    {
        Gate::authorize('update', $note);

        $validated = $request->validate([
            'title'      => 'required|string|max:255',
            'content'    => 'nullable|string',
            'visibility' => 'in:public,private',
            'tag_ids'    => 'array',
            'tag_ids.*'  => 'exists:tags,id',
            'files'      => 'array|max:10',
            'files.*'    => 'file|max:10240|mimes:jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx',
        ]);

        $note->update([
            'title'      => $validated['title'],
            'content'    => $validated['content'] ?? '',
            'visibility' => $validated['visibility'] ?? 'public',
        ]);

        $note->tags()->sync($validated['tag_ids'] ?? []);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $path = $file->store('attachments', 'public');
                $note->attachments()->create([
                    'filename'  => $file->getClientOriginalName(),
                    'path'      => $path,
                    'mime_type' => $file->getMimeType(),
                    'size'      => $file->getSize(),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Note berhasil diupdate.');
    }

    public function destroy(Note $note)
    {
        Gate::authorize('delete', $note);

        // Hapus file attachment dari storage
        foreach ($note->attachments as $attachment) {
            Storage::disk('public')->delete($attachment->path);
        }

        $note->delete();

        return redirect()->back()->with('success', 'Note berhasil dihapus.');
    }

    public function destroyAttachment(Attachment $attachment)
    {
        Gate::authorize('update', $attachment->note);
        Storage::disk('public')->delete($attachment->path);
        $attachment->delete();

        return redirect()->back()->with('success', 'File berhasil dihapus.');
    }
}
