<?php
/**
 * Plugin Name: NHMD Cam Kết Chính Hãng Apple
 * Description: Hiển thị hộp cam kết bảo hành Apple tự động ngay dưới nút Thêm vào giỏ hàng trên trang sản phẩm WooCommerce.
 * Version: 1.0.0
 * Author: Nhóm NHMD Store
 * License: GPLv2 or later
 */

// 1. Chặn người lạ truy cập trực tiếp vào file PHP để đảm bảo bảo mật
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// 2. Hàm tạo khung cam kết chính hãng phong cách Apple
function nhmd_hien_thi_cam_ket_apple() {
    ?>
    <div style="margin-top: 16px; padding: 14px 16px; background: #f5f5f7; border: 1px solid #e5e5e7; border-radius: 10px; font-size: 14px; line-height: 1.6; color: #1d1d1f;">
        <strong style="display: block; margin-bottom: 6px; color: #0071e3;">Cam kết chính hãng từ DuxN Apple Store</strong>
        <div>✓ Sản phẩm chính hãng Apple VN/A, nguyên seal</div>
        <div>✓ Bảo hành chính hãng 12 tháng tại trung tâm ủy quyền</div>
        <div>✓ Hỗ trợ đổi trả trong 7 ngày nếu có lỗi nhà sản xuất</div>
    </div>
    <?php
}

// 3. Treo hàm vào móc (hook) nằm ngay dưới nút Thêm vào giỏ hàng
add_action( 'woocommerce_after_add_to_cart_form', 'nhmd_hien_thi_cam_ket_apple' );
