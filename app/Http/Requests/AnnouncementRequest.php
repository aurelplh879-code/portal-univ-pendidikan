<?php

namespace App\Http\Requests;

use App\Models\Announcement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $announcement = $this->route('announcement');
        $ignoreId = $announcement instanceof Announcement ? $announcement->getKey() : $announcement;

        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220', Rule::unique('announcements', 'slug')->ignore($ignoreId)],
            'content' => ['required', 'string'],
            'is_pinned' => ['nullable', 'boolean'],
            'status' => ['required', 'string', Rule::in(Announcement::STATUSES)],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
        ];
    }
}
