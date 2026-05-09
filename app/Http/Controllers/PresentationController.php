<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Presentation;
use App\Models\Document;
use App\Models\Project;
use App\Models\User;
use Illuminate\View\View;
use App\Notifications\PresentationStatusNotification;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class PresentationController extends Controller
{
    public function index(Request $request): View
    {
        if (Auth::user()->hasRole('author')) {
            $presentations = Presentation::with(['project', 'college', 'documents', 'user.author.college'])
                ->when($request->status, fn($query, $status) => $query->where('status', $status))
                ->where('user_id', Auth::id())
                ->get();
        } else {
            $presentations = Presentation::with(['project', 'college', 'documents', 'user.author.college'])
                ->when($request->status, fn($query, $status) => $query->where('status', $status))->get();
        }
        return view('presentation.index', compact('presentations'));
    }

    public function create(): View
    {
        $projects = Project::all();
        return view('presentation.create', compact('projects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'paper_title' => ['required', 'string', 'max:255'],
            'event_name' => ['required', 'string', 'max:255'],
            'venue' => ['required', 'string', 'max:255'],
            'date_presented' => ['required', 'date'],
            'documents' => ['required', 'array'],
            'documents.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
        ]);

        $presentation = Presentation::create([
            'user_id' => Auth::id(),
            'project_id' => $validated['project_id'],
            'paper_title' => $validated['paper_title'],
            'event_name' => $validated['event_name'],
            'venue' => $validated['venue'],
            'date_presented' => $validated['date_presented'],
        ]);

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('documents/presentations', 'public');

                Document::create([
                    'presentation_id' => $presentation->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);
            }
        }

        $presentation->user->notify(new PresentationStatusNotification($presentation, 'Presentation submitted successfully.'));

        $editors = User::where('role', 'editor')->get();
        foreach ($editors as $editor) {
            $editor->notify(new PresentationStatusNotification(
                $presentation,
                'A new presentation has been submitted for review.'
            ));
        }

        return redirect()->route('presentations.index')->with('status', 'Presentation submitted successfully!');
    }

    public function show(Presentation $presentation): View
    {
        $presentation->load(['project', 'college', 'documents', 'user.author.college']);
        return view('presentation.show', compact('presentation'));
    }

    public function edit(Presentation $presentation): View
    {
        $projects = Project::all();
        return view('presentation.edit', compact('presentation', 'projects'));
    }

    public function update(Request $request, Presentation $presentation): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'paper_title' => ['required', 'string', 'max:255'],
            'event_name' => ['required', 'string', 'max:255'],
            'venue' => ['required', 'string', 'max:255'],
            'date_presented' => ['required', 'date'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
        ]);

        // Re-evaluate college id in case the project was changed
        $project = Project::find($validated['project_id']);
        $collegeId = Auth::user()->author?->college_id ?? $project?->college_id;

        $presentation->update([
            'project_id' => $validated['project_id'],
            'paper_title' => $validated['paper_title'],
            'event_name' => $validated['event_name'],
            'venue' => $validated['venue'],
            'date_presented' => $validated['date_presented'],
        ]);

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('documents/presentations', 'public');

                Document::create([
                    'presentation_id' => $presentation->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);
            }
        }

        // $presentation->user->notify(new PresentationStatusNotification($presentation, 'Presentation updated successfully.'));

        // $editors = User::where('role', 'editor')->get();
        // foreach ($editors as $editor) {
        //     $editor->notify(new PresentationStatusNotification(
        //         $presentation,
        //         'A presentation has been updated.'
        //     ));
        // }

        return redirect()->route('presentations.index')->with('status', 'Presentation updated successfully!');
    }

    public function destroy(Presentation $presentation): RedirectResponse
    {
        $presentation->delete();
        return redirect()->route('presentations.index')->with('status', 'Presentation deleted successfully!');
    }

    public function review(Presentation $presentation)
    {
        if ($presentation->status !== 'under review' && $presentation->status !== 'approved') {
            $presentation->update(['status' => 'under review']);
            $presentation->user->notify(new PresentationStatusNotification($presentation, 'Your presentation is now under review.'));
        }

        return redirect()->route('presentations.show', $presentation->id)->with('status', 'Presentation is under review!');
    }
    public function forRevision(Presentation $presentation)
    {
        $presentation->update(['status' => 'for revision']);
        $presentation->user->notify(new PresentationStatusNotification($presentation, 'Your presentation has been marked for revision.'));

        return redirect()->route('presentations.index')->with('status', 'Presentation marked as for revision!');
    }
    public function revise(Presentation $presentation): View
    {
        $projects = Project::all();
        return view('presentation.revise', compact('presentation', 'projects'));
    }

    public function revised(Request $request, Presentation $presentation): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'paper_title' => ['required', 'string', 'max:255'],
            'event_name' => ['required', 'string', 'max:255'],
            'venue' => ['required', 'string', 'max:255'],
            'date_presented' => ['required', 'date'],
            'documents' => ['nullable', 'array'],
            'documents.*' => ['file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:10240'],
        ]);

        // Re-evaluate college id in case the project was changed
        $project = Project::find($validated['project_id']);
        $collegeId = Auth::user()->author?->college_id ?? $project?->college_id;

        $presentation->update([
            'project_id' => $validated['project_id'],
            'paper_title' => $validated['paper_title'],
            'event_name' => $validated['event_name'],
            'venue' => $validated['venue'],
            'date_presented' => $validated['date_presented'],
            'status' => 'revised',
        ]);

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('documents/presentations', 'public');

                Document::create([
                    'presentation_id' => $presentation->id,
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                ]);
            }
        }

        $presentation->user->notify(new PresentationStatusNotification($presentation, 'Your revised presentation has been submitted.'));

        $editors = User::where('role', 'editor')->get();
        foreach ($editors as $editor) {
            $editor->notify(new PresentationStatusNotification(
                $presentation,
                'A presentation has been revised and resubmitted.'
            ));
        }

        return redirect()->route('presentations.index')->with('status', 'Presentation has been revised!');
    }

    public function approved(Presentation $presentation): RedirectResponse
    {
        $presentation->update(['status' => 'approved']);
        $presentation->user->notify(new PresentationStatusNotification($presentation, 'Your presentation has been approved.'));

        return redirect()->route('presentations.index')->with('status', 'Presentation approved successfully!');
    }
}
