<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_lines', function (Blueprint $table) {
            $table->ulid('id')->primary();

            $table->foreignUlid('book_page_id')->constrained('book_pages')->cascadeOnDelete();

            // Thứ tự dòng trong trang
            $table->smallInteger('sort_order')->unsigned()->default(0);

            // Nội dung văn bản của dòng (VD: "This is an apple.")
            $table->string('text');

            /**
             * Ảnh minh hoạ:
             *   - multi_line: ảnh tương ứng với từng dòng (VD: 🍎)
             *   - single_line: ảnh đại diện duy nhất cho cả trang
             * Lưu path tương đối hoặc key S3.
             */
            $table->string('image_path')->nullable();

            // Đường dẫn file MP3 audio cho dòng này
            $table->string('audio_path')->nullable();

            /**
             * Speechmarks (AWS Polly format) để sync highlight word theo thời gian audio.
             * Cấu trúc mỗi phần tử:
             * {
             *   "time":  <ms từ đầu file>,
             *   "type":  "word" | "sentence" | "ssml" | "viseme",
             *   "start": <char offset bắt đầu trong text>,
             *   "end":   <char offset kết thúc>,
             *   "value": <từ hoặc câu tương ứng>
             * }
             */
            $table->json('speechmarks')->nullable();

            $table->timestamps();

            $table->index(['book_page_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_lines');
    }
};
