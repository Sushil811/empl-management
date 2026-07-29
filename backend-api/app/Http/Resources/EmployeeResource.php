<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'status' => $this->status,
            'joining_date' => $this->joining_date,
            // We can load relationships cleanly. If the department doesn't exist, it returns null.
            'department' => $this->whenLoaded('department', function () {
                return [
                    'id' => $this->department->id,
                    'name' => $this->department->name,
                ];
            }),
            'roles' => $this->getRoleNames(),
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
        ];
    }
}
