<?php

namespace App\Http\Controllers;

use Illuminate\support\Facades\Auth;
use App\Models\Publication;
use App\Models\Project;
use App\Models\User;
use App\Models\PublicationDocument;
use App\Notifications\PublicationStatusNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        if (Auth::user()->hasRole('author')) {
            $publications = Publication::with(['project', 'college', 'publication_documents', 'user.author.college'])
                ->when($request->status, fn($query, $status) => $query->where('status', $status))
                ->where('user_id', Auth::id())
                ->get();
        } else {
            $publications = Publication::with(['project', 'college', 'publication_documents', 'user.author.college'])
                ->when($request->status, fn($query, $status) => $query->where('status', $status))
                ->get();
        }
        return view('publication.index', compact('publications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $projects = Project::all();
        return view('publication.create', compact('projects'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'article_title' => ['required', 'string', 'max:255'],
            'journal_name' => ['required', 'string', 'max:255'],
            'date_published' => ['required', 'date'],
            'publication_documents' => ['required', 'array'],
            'publication_documents.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
        ]);

        $publication = Publication::create([
            'user_id' => Auth::id(),
            'project_id' => $validated['project_id'],
            'article_title' => $validated['article_title'],
            'journal_name' => $validated['journal_name'],
            'date_published' => $validated['date_published'],
        ]);

        if ($request->hasFile('publication_documents')) {
            foreach ($request->file('publication_documents') as $file) {
                $path = $file->store('documents/publications', 'public');

                PublicationDocument::create([
                    'publication_id' => $publication->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);
            }
        }

        $publication->user->notify(new PublicationStatusNotification($publication, 'Publication submitted successfully.'));

        $editors = User::where('role', 'editor')->get();
        foreach ($editors as $editor) {
            $editor->notify(new PublicationStatusNotification(
                $publication,
                'A new publication has been submitted for review.'
            ));
        }

        return redirect()->route('publications.index')->with('status', 'Publication submitted successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Publication $publication): View
    {
        $publication->load(['project', 'college', 'publication_documents', 'user.author.college']);
        return view('publication.show', compact('publication'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Publication $publication): View
    {
        $projects = Project::all();
        return view('publication.edit', compact('publication', 'projects'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Publication $publication): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'article_title' => ['required', 'string', 'max:255'],
            'journal_name' => ['required', 'string', 'max:255'],
            'date_published' => ['required', 'date'],
            'publication_documents' => ['nullable', 'array'],
            'publication_documents.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
        ]);

        // Re-evaluate college id in case the project was changed
        $project = Project::find($validated['project_id']);
        $collegeId = Auth::user()->author?->college_id ?? $project?->college_id;

        $publication->update([
            'project_id' => $validated['project_id'],
            'article_title' => $validated['article_title'],
            'journal_name' => $validated['journal_name'],
            'date_published' => $validated['date_published'],
        ]);

        if ($request->hasFile('publication_documents')) {
            foreach ($request->file('publication_documents') as $file) {
                $path = $file->store('documents/publications', 'public');

                PublicationDocument::create([
                    'publication_id' => $publication->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);
            }
        }

        // $publication->user->notify(new PublicationStatusNotification($publication, 'Publication updated successfully.'));

        // $editors = User::where('role', 'editor')->get();
        // foreach ($editors as $editor) {
        //     $editor->notify(new PublicationStatusNotification(
        //         $publication,
        //         'A publication has been updated.'
        //     ));
        // }

        return redirect()->route('publications.index')->with('status', 'Publication updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Publication $publication)
    {
        $publication->delete();
        return redirect()->route('publications.index')->with('status', 'Publication deleted successfully!');
    }

    public function review(Publication $publication)
    {
        if ($publication->status !== 'under review' && $publication->status !== 'approved') {
            $publication->update(['status' => 'under review']);
            $publication->user->notify(new PublicationStatusNotification($publication, 'Your publication is now under review.'));
        }

        return redirect()->route('publications.show', $publication->id)->with('status', 'Publication is under review!');
    }
    public function forRevision(Publication $publication)
    {
        $publication->update(['status' => 'for revision']);
        $publication->user->notify(new PublicationStatusNotification($publication, 'Your publication has been marked for revision.'));

        return redirect()->route('publications.index')->with('status', 'Publication marked as for revision!');
    }
    public function revise(Publication $publication): View
    {
        $projects = Project::all();
        return view('publication.revise', compact('publication', 'projects'));
    }

    public function revised(Request $request, Publication $publication): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'article_title' => ['required', 'string', 'max:255'],
            'journal_name' => ['required', 'string', 'max:255'],
            'date_published' => ['required', 'date'],
            'publication_documents' => ['nullable', 'array'],
            'publication_documents.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
        ]);

        // Re-evaluate college id in case the project was changed
        $project = Project::find($validated['project_id']);
        $collegeId = Auth::user()->author?->college_id ?? $project?->college_id;

        $publication->update([
            'project_id' => $validated['project_id'],
            'article_title' => $validated['article_title'],
            'journal_name' => $validated['journal_name'],
            'date_published' => $validated['date_published'],
            'status' => 'revised',
        ]);

        if ($request->hasFile('publication_documents')) {
            foreach ($request->file('publication_documents') as $file) {
                $path = $file->store('documents/publications', 'public');

                PublicationDocument::create([
                    'publication_id' => $publication->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);
            }
        }

        $publication->user->notify(new PublicationStatusNotification($publication, 'Your revised publication has been submitted.'));

        $editors = User::where('role', 'editor')->get();
        foreach ($editors as $editor) {
            $editor->notify(new PublicationStatusNotification(
                $publication,
                'A publication has been revised and resubmitted.'
            ));
        }

        return redirect()->route('publications.index')->with('status', 'Publication has been revised!');
    }

    public function approved(Publication $publication): RedirectResponse
    {
        $publication->update(['status' => 'approved']);
        $publication->user->notify(new PublicationStatusNotification($publication, 'Your publication has been approved.'));

        return redirect()->route('publications.index')->with('status', 'Publication approved successfully!');
    }
}
