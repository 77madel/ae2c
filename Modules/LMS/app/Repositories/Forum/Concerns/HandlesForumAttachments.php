<?php

namespace Modules\LMS\Repositories\Forum\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\LMS\Models\Forum\ForumAttachment;
use Modules\LMS\Models\Forum\ForumPost;

trait HandlesForumAttachments
{
    protected function storeAttachments(ForumPost $post, Request $request): void
    {
        if (! $request->hasFile('attachments')) {
            Log::debug('ForumAttachments: no uploaded files detected', [
                'post_id' => $post->id,
            ]);

            return;
        }

        $files = $request->file('attachments');

        if (! is_array($files)) {
            $files = [$files];
        }

        $saved = 0;

        foreach ($files as $file) {
            if (! $file || ! $file->isValid()) {
                Log::warning('ForumAttachments: invalid file skipped', [
                    'post_id' => $post->id,
                    'name' => $file ? $file->getClientOriginalName() : null,
                ]);

                continue;
            }

            $filename = time() . '_' . Str::random(16) . '.' . $file->getClientOriginalExtension();

            Storage::disk('LMS')->putFileAs('public/forum/attachments', $file, $filename);

            $storedPath = 'public/forum/attachments/' . $filename;
            $mimeType = $file->getClientMimeType();
            $type = str_starts_with($mimeType, 'image/') ? 'image' : 'document';

            ForumAttachment::create([
                'attachable_id' => $post->id,
                'attachable_type' => ForumPost::class,
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $storedPath,
                'file_type' => $type,
                'mime_type' => $mimeType,
                'file_size' => $file->getSize(),
            ]);

            $saved++;
        }

        if ($saved === 0) {
            Log::warning('ForumAttachments: no file persisted', [
                'post_id' => $post->id,
            ]);
        } else {
            Log::info('Forum attachments saved', [
                'post_id' => $post->id,
                'count' => $saved,
            ]);
        }
    }

    protected function storeExternalLinks(ForumPost $post, Request $request): void
    {
        $rawLinks = (string) $request->input('external_links', '');

        $links = collect(preg_split('/\r?\n/', $rawLinks))
            ->map(fn ($link) => trim($link))
            ->filter(fn ($link) => ! empty($link));

        if ($links->isEmpty()) {
            Log::debug('ForumAttachments: no external links provided', [
                'post_id' => $post->id,
            ]);

            return;
        }

        $saved = 0;

        foreach ($links as $link) {
            if (! filter_var($link, FILTER_VALIDATE_URL)) {
                Log::warning('ForumAttachments: invalid link skipped', [
                    'post_id' => $post->id,
                    'url' => $link,
                ]);

                continue;
            }

            ForumAttachment::create([
                'attachable_id' => $post->id,
                'attachable_type' => ForumPost::class,
                'file_name' => parse_url($link, PHP_URL_HOST) ?: $link,
                'file_path' => null,
                'file_type' => 'link',
                'mime_type' => null,
                'file_size' => null,
                'url' => $link,
            ]);

            $saved++;
        }

        if ($saved > 0) {
            Log::info('Forum external links saved', [
                'post_id' => $post->id,
                'count' => $saved,
            ]);
        } else {
            Log::debug('ForumAttachments: no valid external links persisted', [
                'post_id' => $post->id,
            ]);
        }
    }
}


