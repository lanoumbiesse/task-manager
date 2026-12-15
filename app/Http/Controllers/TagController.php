<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Services\TagService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\TagStoreRequest;
use App\Http\Requests\TagUpdateRequest;

class TagController extends Controller
{
    public function __construct(
        protected TagService $tagService
    ) {}

    // Display all available tags.
    public function index(): View
    {
        $tags = $this->tagService->getAllTags();

        return view('tags.index', compact('tags'));
    }

    // Display the form for creating a tag.
    public function create(): View
    {
        return view('tags.create');
    }

    // Store a new tag.
    public function store(TagStoreRequest $request): RedirectResponse
    {
        $this->tagService->createTag($request->validated());

        return redirect()
            ->route('tags.index')
            ->with('success', 'Tag created successfully.');
    }

    // Display the form for editing a tag.
    public function edit(Tag $tag): View
    {
        return view('tags.edit', compact('tag'));
    }

    // Update an existing tag.
    public function update(
        TagUpdateRequest $request,
        Tag $tag
    ): RedirectResponse {
        $this->tagService->updateTag($tag, $request->validated());

        return redirect()
            ->route('tags.index')
            ->with('success', 'Tag updated successfully.');
    }

    // Delete a tag.
    public function destroy(Tag $tag): RedirectResponse
    {
        $this->tagService->deleteTag($tag);

        return redirect()
            ->route('tags.index')
            ->with('success', 'Tag deleted successfully.');
    }
}
