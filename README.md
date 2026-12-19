# DuxN Apple Store — Đồ án Phần mềm Mã nguồn mở

- **Website chính thức:** https://nguyenhoangminhdung1.id.vn
- **Nền tảng:** WordPress + WooCommerce (100% mã nguồn mở chính thống, không sử dụng theme/plugin nulled).

## 1. Thành viên nhóm & Phân công

| STT | Họ và tên              | MSSV     | Phần phụ trách                                                               |
| --- | ---                    | ---      | ---                                                                          |
| 1   | Nguyễn Hoàng Minh Dũng |126000731 | Hạ tầng tên miền/HTTPS, WooCommerce, Custom Plugin, SEO, Bảo mật, Chatbot AI |

## 2. Cấu trúc mã nguồn tự phát triển

- `nhmd-apple-cam-ket/nhmd-apple-cam-ket.php`: Plugin tự viết hiển thị khung cam kết chính hãng từ DuxN Apple Store  ngay dưới nút **Thêm vào giỏ hàng** thông qua hook `woocommerce_after_add_to_cart_form`.

## 3. Bảng Giấy phép (Theme & Plugin sử dụng)

| Thành phần | Loại | Giấy phép | Nguồn tải |
| --- | --- | --- | --- |
| WordPress Core | CMS | GPLv2+ | wordpress.org |
| Blocksy | Theme | GPLv2+ | wordpress.org/themes/blocksy |
| Blocksy Companion | Plugin | GPLv2+ | wordpress.org/plugins/blocksy-companion |
| Converter for Media | Plugin | GPLv2+ | wordpress.org/plugins/webp-converter-for-media |
| WooCommerce | Plugin | GPLv3+ | wordpress.org/plugins/woocommerce |
| Stackable | Plugin | GPLv2+ | wordpress.org/plugins/stackable-ultimate-gutenberg-blocks |
| WPForms Lite | Plugin | GPLv2+ | wordpress.org/plugins/wpforms-lite |
| Chaty | Plugin | GPLv2+ | wordpress.org/plugins/chaty |
| Site Kit by Google | Plugin | Apache 2.0 | wordpress.org/plugins/google-site-kit |
| Rank Math SEO | Plugin | GPLv3 | wordpress.org/plugins/seo-by-rank-math |
| Limit Login Attempts Reloaded | Plugin | GPLv2+ | wordpress.org/plugins/limit-login-attempts-reloaded |
| All-In-One Security (AIOS) | Plugin | GPLv3 | wordpress.org/plugins/all-in-one-wp-security-and-firewall |
| UpdraftPlus | Plugin | GPLv3+ | wordpress.org/plugins/updraftplus |
| WP Super Cache | Plugin | GPLv2+ | wordpress.org/plugins/wp-super-cache |
| AI Engine | Plugin | GPLv2+ | wordpress.org/plugins/ai-engine |
| NHMD Cam Kết Chính Hãng Apple | Custom Plugin | GPLv2+ | Tự phát triển |

## 4. Ghi nguồn hình ảnh sản phẩm & bài viết

- Ảnh sản phẩm iPhone / MacBook / iPad / Phụ kiện: Nguồn chính thức từ Apple Newsroom / Apple.com (phục vụ mục đích học tập).
- Ảnh home-page-cta-ipad, product-7 và logo DuxN: dùng từ thư viện WordPress hiện có; nguồn gốc ban đầu chưa xác minh.
## 5. Hạng mục điểm cộng (+1đ)

- **Chatbot AI tư vấn Apple:** Tích hợp plugin AI Engine kết nối Google Gemini API (model `Gemini 3.8 Flash`), hiển thị dạng nút nổi ở góc dưới bên phải website; API Key được cấu hình và bảo mật hoàn toàn phía máy chủ WordPress (không đưa lên GitHub).
- **Đóng góp mã nguồn mở (Pull Request):** https://github.com/firstcontributions/first-contributions/pull/129772
