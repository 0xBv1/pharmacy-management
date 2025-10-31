<?php

namespace App\Services;

use App\Repositories\BlogRepository;
use App\Services\ImageUploadService;

class BlogService
{
    public function __construct(
        protected BlogRepository $repository,
        protected ImageUploadService $imageUploadService
    ) {
    }

    /**
     * Create a new blog.
     *
     * @param array $data
     * @param mixed $request
     * @return \App\Models\Blog
     */
    public function create(array $data, $request): \App\Models\Blog
    {
        // Handle image upload with variants
        if ($request && $request->hasFile('image')) {
            $data['image'] = $this->imageUploadService->uploadWithVariants(
                $request->file('image'),
                config('image.paths.blogs', 'images/blogs')
            );
        }

        // Handle banner upload (large size)
        if ($request && $request->hasFile('banner')) {
            $data['banner'] = $this->imageUploadService->uploadBanner(
                $request->file('banner'),
                config('image.paths.blogs', 'images/blogs') . '/banners'
            );
        }

        $data['status'] = $data['status'] ?? true;

        return $this->repository->create($data);
    }

    /**
     * Update a blog.
     *
     * @param \App\Models\Blog $blog
     * @param array $data
     * @param mixed $request
     * @return \App\Models\Blog
     */
    public function update(\App\Models\Blog $blog, array $data, $request): \App\Models\Blog
    {
        // Handle image upload with variants
        if ($request && $request->hasFile('image')) {
            $data['image'] = $this->imageUploadService->uploadWithVariants(
                $request->file('image'),
                config('image.paths.blogs', 'images/blogs'),
                $blog->image
            );
        }

        // Handle banner upload (large size)
        if ($request && $request->hasFile('banner')) {
            $data['banner'] = $this->imageUploadService->uploadBanner(
                $request->file('banner'),
                config('image.paths.blogs', 'images/blogs') . '/banners',
                $blog->banner
            );
        }

        // Handle translatable fields merge
        if ($request && $request->has('title')) {
            $existingTitle = $blog->title ?? [];
            $data['title'] = array_merge($existingTitle, $data['title']);
        }

        if ($request && $request->has('description')) {
            $existingDescription = $blog->description ?? [];
            $data['description'] = array_merge($existingDescription, $data['description']);
        }

        return $this->repository->update($blog, $data);
    }

    /**
     * Delete a blog.
     *
     * @param \App\Models\Blog $blog
     * @return bool
     */
    public function delete(\App\Models\Blog $blog): bool
    {
        // Delete images if exist
        if ($blog->image) {
            $this->imageUploadService->delete($blog->image);
        }
        if ($blog->banner) {
            $this->imageUploadService->delete($blog->banner);
        }

        return $this->repository->delete($blog);
    }
}

