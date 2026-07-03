<?php
/**
 * Plugin Name: Custom Local APlayer for Sakurairo
 * Plugin URI:  github.com/naseele-vollerei/APlayer-for-Sakurairo
 * Description: 一个零耦合、全本地静态资源的全局吸底音乐播放器。结合 MetingJS 解析网易云/QQ音乐的免费音乐。
 * Version:     0.0.3
 * Author:      Naseele
 * License:     GPL3
 */

// 防止直接访问该文件
if (!defined('ABSPATH')) {
    exit;
}

/**
 * 引入本地的 CSS 和 JS 文件
 */
function custom_aplayer_enqueue_assets() {
    $plugin_url = plugin_dir_url(__FILE__);

    // 引入本地 APlayer CSS
    wp_enqueue_style('local-aplayer-css', $plugin_url . 'assets/APlayer.min.css', array(), '1.0.0');

    // 引入我的魔改 CSS
    wp_enqueue_style('custom-aplayer-style', $plugin_url . 'assets/custom-style.css', array('local-aplayer-css'), '1.0.1');
    
    // 引入本地 APlayer JS (在页面底部加载)
    wp_enqueue_script('local-aplayer-js', $plugin_url . 'assets/APlayer.min.js', array(), '1.0.0', true);

    // 引入本地 Meting JS (依赖于 APlayer，在页面底部加载)
    wp_enqueue_script('local-meting-js', $plugin_url . 'assets/Meting.min.js', array('local-aplayer-js'), '2.0.0', true);
}
// 将静态资源挂载到前台
add_action('wp_enqueue_scripts', 'custom_aplayer_enqueue_assets');

/**
 * 在页面底部插入 MetingJS 播放器容器
 */
function custom_aplayer_insert_footer() {
    // 请在此处修改你的歌单参数
    // server: netease (网易云), tencent (QQ音乐)
    // type: playlist (歌单), song (单曲)
    // id: 你的歌单ID或单曲ID
    $server = 'netease';
    $type   = 'playlist';
    $id     = '1145141919'; // <--- 换成自己的歌单 ID
    
    echo <<<HTML
    <meting-js
        server="{$server}"
        type="{$type}"
        id="{$id}"
        fixed="true"
        autoplay="false"
        loop="all"
        order="random"
        preload="auto"
        list-folded="true"
        list-max-height="500px">
    </meting-js>
HTML;
}
// 将播放器 HTML 挂载到 wp_footer 钩子上，优先级设为 100 确保在最底部
add_action('wp_footer', 'custom_aplayer_insert_footer', 100);
