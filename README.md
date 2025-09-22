[2025-09-21]
- Đang refactor cho các seeder và mẫu components
    + Select number: done
    + Comparison: done
    + FillSequence: Done
    + FillBlank: Done
    + SortNumber: Done



@SortNumbersTestSeeder.php 
Tiếp theo hay refactor question type sort number theo các tiêu chí sau:

- Tạo 100 question
- Phạm vi sắp xếp chỉ từ 1 -  đến 20
- Ngẫu nhiên không trùng lặp các question
- Đưa cấu trúc array nên đưa key question_options vào item question
- Xem xét việc không cần dùng question_data trong questions có được không?
- Sử dụng column questions.correct_answer
- Sử dụng column questions.instruction
- Không được hard code dưới vue
