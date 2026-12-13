<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
  public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'first_name' => $this->first_name,
        'last_name' => $this->last_name,
        'email' => $this->email,
        'date_of_birth' => $this->date_of_birth,
        'gender' => $this->gender,

        'school_class' => $this->whenLoaded('schoolClass', function ($schoolClass) {
         return [
            'id' => $schoolClass->id,
            'name' => $schoolClass->name,
            'academic_year' => $schoolClass->academic_year,
        ];
        }),
    ];
}
}
