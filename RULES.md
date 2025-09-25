# Coding Rules

1. Khi thao tác có liên quan đến database thì thực hiện như sau

```
cd /Users/khoipham/Data/Projects/docker-base && docker-compose exec php84 bash  -c "cd /var/www/EnglishTemplate

```

2. Tuân thủ nguyên tắc code nếu class được use hoặc import vào mà không sử dụng thì xoá đoạn code use đó đi
- Ví dụ use Illuminate\Support\Facades\Hash;
- import { route } from 'ziggy-js'
Nếu không dùng thì xoá đi

3. Không khai báo biến nếu không sử dụng
