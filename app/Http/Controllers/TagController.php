<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTagRequest;
use App\Services\TagService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TagController extends Controller
{
    public function __construct(private readonly TagService $tagService) {}

    public function index(): View
    {
        return view('tags.index', [
            'tags' => $this->tagService->getTagList(),
        ]);
    }

    public function store(StoreTagRequest $request): RedirectResponse
    {
        $this->tagService->createTag($request->validated());

        return redirect()
            ->route('tags.index')
            ->with('success', 'Tag created successfully.');
    }
}
