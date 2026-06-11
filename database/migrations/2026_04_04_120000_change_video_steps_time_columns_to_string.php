<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('video_steps', function (Blueprint $table) {
            $table->string('start_time', 12)->change();
            $table->string('end_time', 12)->change();
        });

        DB::table('video_steps')
            ->select(['id', 'start_time', 'end_time'])
            ->orderBy('id')
            ->chunkById(500, function ($steps): void {
                foreach ($steps as $step) {
                    DB::table('video_steps')
                        ->where('id', $step->id)
                        ->update([
                            'start_time' => $this->normalizeTimeValue($step->start_time),
                            'end_time' => $this->normalizeTimeValue($step->end_time),
                        ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('video_steps', function (Blueprint $table) {
            $table->float('start_time')->change();
            $table->float('end_time')->change();
        });
    }

    private function normalizeTimeValue(mixed $value): string
    {
        if ($value === null || $value === '') {
            return '00:00.000';
        }

        if (is_string($value) && str_contains($value, ':')) {
            $parts = explode(':', trim($value));

            if (count($parts) === 3) {
                return sprintf(
                    '%02d:%02d:%06.3f',
                    (int) $parts[0],
                    (int) $parts[1],
                    (float) $parts[2]
                );
            }

            if (count($parts) === 2) {
                return sprintf('%02d:%06.3f', (int) $parts[0], (float) $parts[1]);
            }
        }

        $seconds = (float) $value;
        $minutes = (int) floor($seconds / 60);
        $remainingSeconds = $seconds - ($minutes * 60);

        return sprintf('%02d:%06.3f', $minutes, $remainingSeconds);
    }
};
