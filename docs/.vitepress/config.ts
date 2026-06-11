import { defineConfig } from 'vitepress'

export default defineConfig({
  title: 'Hướng dẫn sử dụng nền tảng Little Cat',
  description: 'Hướng dẫn sử dụng nền tảng Little Cat',
  lang: 'vi',
  
  // Build output - output to public/guides
  outDir: '../public/guides',
  
  // Base path - serve từ /guides/
  base: '/guides/',
  
  themeConfig: {
    siteTitle: 'Hướng Dẫn Sử Dụng',
    
    logo: false,
    
    nav: [
      { text: 'Quay lại học bài', link: 'https://littlecat.vn' },
    ],
    
    sidebar: [
      {
        text: 'Tài liệu hướng dẫn',
        collapsed: false,
        items: [
          { text: 'Giới thiệu chung', link: '/general-introduction' },
          { text: 'Hướng dẫn Đăng ký / Đăng nhập', link: '/register-login' },
          { text: 'Hướng dẫn đổi mật khẩu', link: '/change-password' },
          { text: 'Hướng dẫn luyện nghe', link: '/listening-practice' },
          { text: 'Hướng dẫn luyện đọc', link: '/reading-practice' },
          { text: 'Hướng dẫn lồng tiếng', link: '/voice-acting-guide' },
          { text: 'Hướng dẫn đọc sách', link: '/book-reading-guide' },
        ]
      }
    ],
    
    footer: {
      message: 'Little Cat - Free nhưng rất Premium',
    },
    
    search: {
      provider: 'local',
      options: {
        translations: {
          button: {
            buttonText: 'Tìm kiếm',
            buttonAriaLabel: 'Tìm kiếm'
          },
          modal: {
            noResultsText: 'Không tìm thấy kết quả',
            resetButtonTitle: 'Xoá tìm kiếm',
            footer: {
              selectText: 'Chọn',
              navigateText: 'Di chuyển',
              closeText: 'Đóng'
            }
          }
        }
      }
    },
    
    lastUpdated: {
      text: 'Cập nhật lần cuối',
      formatOptions: {
        dateStyle: 'short',
        timeStyle: 'short'
      }
    }
  }
})
