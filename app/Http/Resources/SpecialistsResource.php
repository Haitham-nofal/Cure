<?php

<<<<<<< HEAD
namespace App\Http\Resources;
=======
namespace App\Http\Resources\Search;
>>>>>>> 649c7ac (fix favorites and booking)

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SpecialistsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'id' => $this->id,
            'name' => $this->name,
            "icone" => $this->icone,
        ];
    }
}
