<?php

namespace App\Repositories\Eloquent;

use App\Models\Tag;
use App\Repositories\Contracts\TagRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class EloquentTagRepository implements TagRepositoryInterface
{
    // Retrieve all tags ordered alphabetically.
    public function getAll(): Collection
    {
        return Tag::orderBy('name')->get();
    }

    // Create a new tag.
    public function create(array $data): Tag
    {
        return Tag::create($data);
    }

    // Update an existing tag.
    public function update(Tag $tag, array $data): bool
    {
        return $tag->update($data);
    }

    // Delete a tag.
    public function delete(Tag $tag): bool
    {
        return $tag->delete();
    }
}
