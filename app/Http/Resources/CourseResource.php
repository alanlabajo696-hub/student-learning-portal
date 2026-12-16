<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'students_count' => (int) ($this->students_count ?? 0),
            'is_enrolled' => (bool) ($this->is_enrolled ?? false),
        ];
    }
}
