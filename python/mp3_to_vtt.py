import whisper
from whisper.utils import get_writer
import os
import sys

def convert_audio_to_vtt(audio_file_path):
    # Kiểm tra file có tồn tại không
    if not os.path.exists(audio_file_path):
        print(f"Lỗi: Không tìm thấy file '{audio_file_path}'")
        return

    print("Bước 1: Đang nạp mô hình AI (Whisper 'base')...")
    # Có các mô hình: tiny, base, small, medium, large. 
    # Mô hình càng lớn nhận diện càng chuẩn nhưng chạy càng chậm. 'base' là đủ test nhanh.
    model = whisper.load_model("small")

    print(f"Bước 2: Đang nghe và chuyển đổi file '{audio_file_path}' thành văn bản...")
    # Whisper sẽ tự động nhận diện ngôn ngữ và bắt đầu dịch
    # Thêm fp16=False để tắt thông báo cảnh báo lỗi vàng trên máy Mac/CPU
    result = model.transcribe(audio_file_path, fp16=False)

    print("Bước 3: Đang xuất ra định dạng VTT...")
    # Lấy thư mục hiện tại làm thư mục xuất file
    output_directory = os.path.dirname(os.path.abspath(audio_file_path)) or "./"
    
    # Dùng utils của Whisper để tạo file VTT tự động
    vtt_writer = get_writer("vtt", output_directory)
    
    # Ghi kết quả vào file (nó sẽ tạo ra file trùng tên file mp3 nhưng đuôi là chữ .vtt)
    vtt_writer(result, audio_file_path)

    base_name = os.path.splitext(os.path.basename(audio_file_path))[0]
    out_path = os.path.join(output_directory, f"{base_name}.vtt")
    print(f"\nThành công! File phụ đề đã được lưu tại: {out_path}")

if __name__ == "__main__":
    # Yêu cầu truyền url file mp3 khi chạy script
    if len(sys.argv) < 2:
        print("Cách sử dụng: python mp3_to_vtt.py <đường_dẫn_tới_file_mp3>")
    else:
        file_path = sys.argv[1]
        convert_audio_to_vtt(file_path)
