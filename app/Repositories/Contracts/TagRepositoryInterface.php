<?php

namespace App\Repositories\Contracts;

use App\Models\Tag;
use Illuminate\Database\Eloquent\Collection;

interface TagRepositoryInterface
{
    // Retrieve all tags.
    public function getAll(): Collection;

    // Create a new tag.
    public function create(array $data): Tag;

    // Update an existing tag.
    public function update(Tag $tag, array $data): bool;

    // Delete a tag.
    public function delete(Tag $tag): bool;
}
