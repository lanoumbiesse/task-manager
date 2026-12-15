<?php

namespace App\Services;

use App\Models\Tag;
use App\Repositories\Contracts\TagRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TagService
{
    public function __construct(
        protected TagRepositoryInterface $tagRepository
    ) {}

    // Retrieve all available tags.
    public function getAllTags(): Collection
    {
        return $this->tagRepository->getAll();
    }

    // Create a new tag.
    public function createTag(array $data): Tag
    {
        return $this->tagRepository->create($data);
    }

    // Update an existing tag.
    public function updateTag(Tag $tag, array $data): bool
    {
        return $this->tagRepository->update($tag, $data);
    }

    // Delete a tag.
    public function deleteTag(Tag $tag): bool
    {
        return $this->tagRepository->delete($tag);
    }
}
