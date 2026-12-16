<?php
declare (strict_types=1);

namespace app\common\upgrade\article;

use mowzs\cms\upgrade\UserPostConfigInstaller;

/**
 * 2026-12-16 投稿栏目配置由 text 升级为 xmselect（远程多选）
 *
 * 将 user_post_cids 的字段类型改为 xmselect：后台「会员投稿栏目」由手填逗号分隔 ID
 * 改为可搜索、可多选的远程栏目选择（数据源 {module}_column），解决 sites 等栏目
 * 数量多的频道难以维护白名单的问题。已存在的记录就地修正并保留原 value（逗号分隔
 * 白名单格式与新控件提交值一致，无需迁移数据）。
 *
 * 由 cms-core 的 UserPostConfigInstaller 统一实现，本文件仅按模块调用。
 * 幂等：配置与导航均按存在性判断，可重复执行。
 */
class U2026121601
{
    public function run(): void
    {
        UserPostConfigInstaller::install('article');
    }
}
