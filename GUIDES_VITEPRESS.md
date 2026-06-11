# VitePress Guides Setup

Hệ thống hướng dẫn sử dụng **VitePress** - một static site generator dựa trên Vite và Vue.js.

## 📁 Cấu Trúc

```
docs/
├── .vitepress/
│   └── config.ts           # Cấu hình VitePress
├── package.json            # Dependencies cho VitePress
├── index.md                # Trang chủ guides
├── getting-started.md      # Hướng dẫn bắt đầu
├── using-courses.md        # Hướng dẫn sử dụng khoá học
├── voice-acting.md         # Hướng dẫn voice acting
├── progress-tracking.md    # Hướng dẫn theo dõi tiến độ
└── faq.md                  # Câu hỏi thường gặp

public/guides/             # Build output (generated)
```

## 🚀 Chạy Dev Server

VitePress dev server chạy trên port **5176** (riêng biệt từ Laravel port 5175).

```bash
# Cách 1: Từ thư mục docs
cd docs
npm install
npm run docs:dev

# Cách 2: Từ root project (với script đã setup)
npm run docs:dev
```

Sau đó truy cập: `http://localhost:5176/`

## 🔨 Build cho Production

VitePress sẽ build markdown thành static HTML files và output vào `public/guides/`.

```bash
# Từ root project
npm run build

# Hoặc riêng docs
npm run docs:build
```

Output sẽ nằm tại: `public/guides/`

## 📝 Thêm Hướng Dẫn Mới

### Cách 1: Tạo file markdown mới

```bash
# Tạo file trong docs/
docs/my-new-guide.md
```

### Cách 2: Cập nhật sidebar

Sửa `docs/.vitepress/config.ts` để thêm guide vào sidebar:

```javascript
sidebar: [
  {
    text: 'Danh mục mới',
    collapsed: false,
    items: [
      { text: 'Hướng dẫn mới', link: '/my-new-guide' },
    ]
  }
]
```

## 📄 Markdown Syntax được hỗ trợ

VitePress hỗ trợ markdown tiêu chuẩn + mở rộng:

```markdown
# Heading 1
## Heading 2
### Heading 3

**Bold text**
*Italic text*
***Bold italic***

- List item 1
- List item 2

1. Numbered item 1
2. Numbered item 2

[Link](https://example.com)

`inline code`

\`\`\`javascript
// Code block
const x = 10;
\`\`\`

> Blockquote

| Col 1 | Col 2 |
|-------|-------|
| A     | B     |

::: tip
Tip message
:::

::: warning
Warning message
:::

::: danger
Danger message
:::
```

## 🌐 Serving Static Files

Sau khi build, routes `/guides/*` sẽ serve static files từ `public/guides/`.

**PHP/Laravel sẽ tự động serve** nội dung từ `public/` folder, vì vậy không cần cấu hình thêm.

## 🔄 Deployment Flow

1. **Dev**: Chạy VitePress dev server (`npm run docs:dev`) cùng với Laravel
2. **Build**: Chạy `npm run build` trước khi deploy
3. **Deploy**: Upload `public/guides/` cùng với code khác
4. **Prod**: Nginx/Laravel serve static files từ `/guides/`

## 📦 Dependencies

VitePress sẽ được install trong thư mục `docs/` với script:

```bash
npm run docs:build
```

## 🐛 Troubleshooting

### Port 5176 đã được sử dụng

```bash
# Chỉ định port khác
cd docs && npm run docs:dev -- --port 5177
```

### Build không generate files

```bash
# Xoá node_modules và cài lại
cd docs
rm -rf node_modules
npm install
npm run docs:build
```

### Build output không có gì

- Kiểm tra `.vitepress/config.ts` - `outDir` phải là `../public/guides`
- Kiểm tra các file markdown có nội dung không
- Chạy build command từ thư mục `docs`

## 📚 Docs Chính thức

Tìm hiểu thêm: https://vitepress.dev/

---

**Notes:**
- VitePress build là static HTML - rất nhanh
- Không cần PHP parser phức tạp
- Có search, sidebar, navigation tự động
- Support dark mode, mobile responsive
