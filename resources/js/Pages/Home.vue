<template>
    <MasterLayout>
        <!-- Hero Section with Slider -->
        <section
            class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 text-white"
        >
            <div class="absolute inset-0 bg-black opacity-20" />
            <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
                <div class="text-center">
                    <h1
                        class="text-4xl md:text-6xl font-bold mb-6 animate-fade-in"
                    >
                        Học tập thông minh,
                        <span class="text-yellow-400"
                            >Thành công vượt trội</span
                        >
                    </h1>
                    <p
                        class="text-xl md:text-2xl mb-8 text-blue-100 max-w-3xl mx-auto"
                    >
                        Nền tảng luyện thi trực tuyến hàng đầu dành cho học sinh
                        tiểu học và trung học cơ sở
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a
                            href="/quizzes"
                            class="px-8 py-4 bg-yellow-400 text-blue-900 font-bold text-lg rounded-lg hover:bg-yellow-300 transition-all duration-300 transform hover:scale-105 shadow-lg"
                        >
                            Bắt đầu học ngay
                        </a>
                        <a
                            href="/about"
                            class="px-8 py-4 border-2 border-white text-white font-bold text-lg rounded-lg hover:bg-white hover:text-blue-900 transition-all duration-300"
                        >
                            Tìm hiểu thêm
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section class="py-20 bg-white">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2
                        class="text-3xl md:text-4xl font-bold text-gray-900 mb-4"
                    >
                        Tại sao chọn chúng tôi?
                    </h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Chúng tôi cung cấp giải pháp học tập toàn diện giúp con
                        bạn phát triển tối đa tiềm năng
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <!-- Feature 1 -->
                    <div
                        class="bg-gradient-to-br from-blue-50 to-indigo-50 p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300"
                    >
                        <div
                            class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mb-6"
                        >
                            <ion-icon
                                name="school-outline"
                                class="text-2xl text-white"
                            />
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">
                            Chương trình học đa dạng
                        </h3>
                        <p class="text-gray-600">
                            Từ lớp 1 đến lớp 9 với đầy đủ các môn học: Toán,
                            Tiếng Việt, Tiếng Anh, Khoa học
                        </p>
                    </div>

                    <!-- Feature 2 -->
                    <div
                        class="bg-gradient-to-br from-green-50 to-emerald-50 p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300"
                    >
                        <div
                            class="w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mb-6"
                        >
                            <ion-icon
                                name="trophy-outline"
                                class="text-2xl text-white"
                            />
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">
                            Hệ thống đánh giá thông minh
                        </h3>
                        <p class="text-gray-600">
                            Theo dõi tiến độ học tập, phân tích điểm mạnh yếu và
                            đưa ra lộ trình học phù hợp
                        </p>
                    </div>

                    <!-- Feature 3 -->
                    <div
                        class="bg-gradient-to-br from-purple-50 to-pink-50 p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300"
                    >
                        <div
                            class="w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mb-6"
                        >
                            <ion-icon
                                name="people-outline"
                                class="text-2xl text-white"
                            />
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">
                            Giáo viên chuyên nghiệp
                        </h3>
                        <p class="text-gray-600">
                            Đội ngũ giáo viên giàu kinh nghiệm, tận tâm và luôn
                            sẵn sàng hỗ trợ học sinh
                        </p>
                    </div>

                    <!-- Feature 4 -->
                    <div
                        class="bg-gradient-to-br from-orange-50 to-red-50 p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300"
                    >
                        <div
                            class="w-16 h-16 bg-orange-600 rounded-full flex items-center justify-center mb-6"
                        >
                            <ion-icon
                                name="time-outline"
                                class="text-2xl text-white"
                            />
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">
                            Học mọi lúc, mọi nơi
                        </h3>
                        <p class="text-gray-600">
                            Học tập linh hoạt trên mọi thiết bị, phù hợp với
                            lịch trình của gia đình
                        </p>
                    </div>

                    <!-- Feature 5 -->
                    <div
                        class="bg-gradient-to-br from-teal-50 to-cyan-50 p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300"
                    >
                        <div
                            class="w-16 h-16 bg-teal-600 rounded-full flex items-center justify-center mb-6"
                        >
                            <ion-icon
                                name="game-controller-outline"
                                class="text-2xl text-white"
                            />
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">
                            Học tập vui vẻ
                        </h3>
                        <p class="text-gray-600">
                            Phương pháp học tập tương tác, trò chơi giáo dục
                            giúp trẻ hứng thú học tập
                        </p>
                    </div>

                    <!-- Feature 6 -->
                    <div
                        class="bg-gradient-to-br from-indigo-50 to-blue-50 p-8 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300"
                    >
                        <div
                            class="w-16 h-16 bg-indigo-600 rounded-full flex items-center justify-center mb-6"
                        >
                            <ion-icon
                                name="shield-checkmark-outline"
                                class="text-2xl text-white"
                            />
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-4">
                            An toàn và bảo mật
                        </h3>
                        <p class="text-gray-600">
                            Môi trường học tập an toàn, bảo vệ thông tin cá nhân
                            của học sinh và phụ huynh
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section
            class="py-20 bg-gradient-to-r from-blue-600 to-indigo-700 text-white"
        >
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-16">
                    <h2 class="text-3xl md:text-4xl font-bold mb-4">
                        Thành tựu của chúng tôi
                    </h2>
                    <p class="text-xl text-blue-100">
                        Những con số biết nói về chất lượng dịch vụ
                    </p>
                </div>

                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div
                            class="text-4xl md:text-5xl font-bold text-yellow-400 mb-2"
                        >
                            10,000+
                        </div>
                        <div class="text-lg text-blue-100">
                            Học sinh đang học
                        </div>
                    </div>
                    <div class="text-center">
                        <div
                            class="text-4xl md:text-5xl font-bold text-yellow-400 mb-2"
                        >
                            95%
                        </div>
                        <div class="text-lg text-blue-100">Tỷ lệ đậu cao</div>
                    </div>
                    <div class="text-center">
                        <div
                            class="text-4xl md:text-5xl font-bold text-yellow-400 mb-2"
                        >
                            500+
                        </div>
                        <div class="text-lg text-blue-100">
                            Bài thi mỗi ngày
                        </div>
                    </div>
                    <div class="text-center">
                        <div
                            class="text-4xl md:text-5xl font-bold text-yellow-400 mb-2"
                        >
                            4.9/5
                        </div>
                        <div class="text-lg text-blue-100">
                            Đánh giá từ phụ huynh
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-20 bg-white">
            <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                    Sẵn sàng bắt đầu hành trình học tập?
                </h2>
                <p class="text-xl text-gray-600 mb-8">
                    Tham gia cùng hàng nghìn học sinh đã tin tưởng và thành công
                    với chúng tôi
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a
                        href="/register"
                        class="px-8 py-4 bg-blue-600 text-white font-bold text-lg rounded-lg hover:bg-blue-700 transition-all duration-300 transform hover:scale-105 shadow-lg"
                    >
                        Đăng ký miễn phí
                    </a>
                    <a
                        href="/contact"
                        class="px-8 py-4 border-2 border-blue-600 text-blue-600 font-bold text-lg rounded-lg hover:bg-blue-600 hover:text-white transition-all duration-300"
                    >
                        Liên hệ tư vấn
                    </a>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-12">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid md:grid-cols-4 gap-8">
                    <div>
                        <div class="flex items-center mb-4">
                            <div
                                class="h-8 w-32 bg-blue-600 rounded-lg flex items-center justify-center"
                            >
                                <span class="text-white font-bold text-lg"
                                    >Quiz App</span
                                >
                            </div>
                        </div>
                        <p class="text-gray-400">
                            Nền tảng luyện thi trực tuyến hàng đầu, giúp học
                            sinh phát triển toàn diện.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold mb-4">
                            Liên kết nhanh
                        </h3>
                        <ul class="space-y-2">
                            <li>
                                <a
                                    href="/"
                                    class="text-gray-400 hover:text-white transition-colors"
                                    >Trang chủ</a
                                >
                            </li>
                            <li>
                                <a
                                    href="/quizzes"
                                    class="text-gray-400 hover:text-white transition-colors"
                                    >Luyện thi</a
                                >
                            </li>
                            <li>
                                <a
                                    href="/subjects"
                                    class="text-gray-400 hover:text-white transition-colors"
                                    >Môn học</a
                                >
                            </li>
                            <li>
                                <a
                                    href="/about"
                                    class="text-gray-400 hover:text-white transition-colors"
                                    >Giới thiệu</a
                                >
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold mb-4">Hỗ trợ</h3>
                        <ul class="space-y-2">
                            <li>
                                <a
                                    href="/help"
                                    class="text-gray-400 hover:text-white transition-colors"
                                    >Trung tâm trợ giúp</a
                                >
                            </li>
                            <li>
                                <a
                                    href="/contact"
                                    class="text-gray-400 hover:text-white transition-colors"
                                    >Liên hệ</a
                                >
                            </li>
                            <li>
                                <a
                                    href="/privacy"
                                    class="text-gray-400 hover:text-white transition-colors"
                                    >Chính sách bảo mật</a
                                >
                            </li>
                            <li>
                                <a
                                    href="/terms"
                                    class="text-gray-400 hover:text-white transition-colors"
                                    >Điều khoản sử dụng</a
                                >
                            </li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold mb-4">Liên hệ</h3>
                        <ul class="space-y-2 text-gray-400">
                            <li>📧 info@quizapp.com</li>
                            <li>📞 1900-1234</li>
                            <li>🏢 123 Đường ABC, Quận 1, TP.HCM</li>
                        </ul>
                    </div>
                </div>

                <div
                    class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400"
                >
                    <p>&copy; 2024 Quiz App. Tất cả quyền được bảo lưu.</p>
                </div>
            </div>
        </footer>
    </MasterLayout>
</template>

<script setup>
import MasterLayout from '../Components/Layouts/MasterLayout.vue';
</script>

<style scoped>
.animate-fade-in {
    animation: fadeIn 1s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>
