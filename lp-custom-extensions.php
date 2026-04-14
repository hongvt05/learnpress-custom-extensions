<?php
/*
Plugin Name: LearnPress Custom Extensions
Description: Plugin hiển thị thanh thông báo, shortcode thống kê khóa học và custom CSS cho LearnPress.
Version: 1.0
Author: Hồng Cute 
Text Domain: lp-custom-ext
*/

// Ngăn chặn truy cập trực tiếp vào file
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// YÊU CẦU 1: Thanh thông báo cho khóa học
add_action('wp_footer', 'lp_custom_notification_bar');

function lp_custom_notification_bar() {
    if ( ! is_singular( 'lp_course' ) ) {
        return;
    }

    $message = '';

    if ( is_user_logged_in() ) {
        $current_user = wp_get_current_user();

        $message = sprintf( 'Chào %s, bạn đã sẵn sàng bắt đầu bài học hôm nay chưa?', esc_html( $current_user->display_name ) );
    } else {
        $message = 'Đăng nhập để lưu tiến độ học tập!';
    }

    echo '<div class="lp-custom-notice-bar" style="position: fixed; top: 0; left: 0; width: 100%; background-color: #2c3e50; color: #ffffff; text-align: center; padding: 12px 20px; z-index: 99999; font-weight: bold; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">' . $message . '</div>';
    
    echo '<style>body { padding-top: 45px !important; }</style>';
}

// YÊU CẦU 2: Shortcode thống kê chi tiết khóa học
add_shortcode('lp_course_info', 'lp_custom_course_info_shortcode');

function lp_custom_course_info_shortcode($atts) {

    if ( ! class_exists( 'LearnPress' ) ) {
        return '<p>Vui lòng cài đặt và kích hoạt LearnPress.</p>';
    }

    $atts = shortcode_atts( array(
        'id' => 0
    ), $atts, 'lp_course_info' );

    $course_id = intval( $atts['id'] );
    if ( ! $course_id ) {
        return '<p>Vui lòng nhập ID khóa học. Ví dụ: [lp_course_info id="123"]</p>';
    }

    $course = learn_press_get_course( $course_id );
    if ( ! $course ) {
        return '<p>Không tìm thấy khóa học này.</p>';
    }

    $lesson_count = $course->count_items( 'lp_lesson' );

    $duration = $course->get_duration(); 

    $user_id   = get_current_user_id();
    $lp_user   = learn_press_get_user( $user_id );
    $status    = 'Chưa đăng ký';

    if ( $lp_user && is_user_logged_in() ) {
        if ( $lp_user->has_finished_course( $course_id ) ) {
            $status = '<span style="color: green; font-weight:bold;">Đã hoàn thành</span>';
        } elseif ( $lp_user->has_enrolled_course( $course_id ) ) {
            $status = '<span style="color: orange; font-weight:bold;">Đã đăng ký</span>';
        }
    }

    ob_start();
    ?>
    <div class="lp-course-custom-stats" style="border: 2px solid #e2e8f0; padding: 20px; border-radius: 8px; background: #f8fafc; max-width: 400px; margin: 20px 0;">
        <h4 style="margin-top: 0; color: #1e293b;">Thông tin khóa học</h4>
        <ul style="list-style-type: none; padding-left: 0; margin-bottom: 0;">
            <li style="margin-bottom: 8px;">📚 <strong>Số lượng bài học:</strong> <?php echo esc_html( $lesson_count ); ?></li>
            <li style="margin-bottom: 8px;">⏱️ <strong>Thời gian dự kiến:</strong> <?php echo esc_html( $duration ); ?></li>
            <li>🎓 <strong>Trạng thái của bạn:</strong> <?php echo current_user_can('administrator') ? 'Quản trị viên' : $status; ?></li>
        </ul>
    </div>
    <?php
    return ob_get_clean();
}

// YÊU CẦU 3: Tùy biến CSS nút bấm LearnPress (Phiên bản Tổng lực)
add_action('wp_head', 'lp_custom_button_styles', 999); 

function lp_custom_button_styles() {
    ?>
    <style>
        .learn-press .lp-course-buttons button, 
        .learn-press .lp-course-buttons .lp-button,
        .learn-press .button-purchase-course,
        .learn-press .button-enroll-course,
        .learn-press .button-finish-course,
        #learn-press-course-curriculum button,
        .lp-button.button-purchase-course {
            background-color: #e87e37 !important; /* Màu đen */
            background: #df8054 !important; 
            color: #ffffff !important;
            border-radius: 6px !important;
            border: none !important;
            font-weight: bold !important;
            box-shadow: none !important;
            text-shadow: none !important;
        }

        .learn-press .lp-course-buttons button:hover,
        .learn-press .lp-course-buttons .lp-button:hover,
        .button-purchase-course:hover {
            background-color: #333333 !important;
            color: #ffffff !important;
        }
    </style>
    <?php
}