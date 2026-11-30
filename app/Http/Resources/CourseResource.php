<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CourseResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // StudentResource
        return [
            'id'=> $this->id,
            'title' => $this->title,
            'code' => $this->code,
            'description' => $this->description,
            'credits'=> $this->credits,
           
        ];
    }
}
