<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class LessonResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'video_url' => $this->whenLoaded('video', fn () => $this->video?->stream_url),
            'subtitle_vtt_url' => $this->whenLoaded('video', function () {
                $path = (string) ($this->video?->getRawOriginal('subtitle_vtt') ?? '');

                return $path !== '' ? Storage::disk('vietnix')->url($path) : null;
            }),
            'voice_acting_url' => $this->whenLoaded('video', function () {
                $path = (string) ($this->video?->voice_acting_file ?? '');

                return $path !== '' ? Storage::disk('vietnix')->url($path) : null;
            }),
        ];
    }
}
