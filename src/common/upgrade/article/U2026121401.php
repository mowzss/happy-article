<?php
declare (strict_types=1);

namespace app\common\upgrade\article;

use mowzs\cms\upgrade\UserPostConfigInstaller;

/**
 * 2026-12-14 会员投稿开关（本模块 system_config）
 *
 * 为当前模块写入三项投稿配置：user_post_enable / user_post_audit / user_post_cids。
 * 由 cms-core 的 UserPostConfigInstaller 统一实现，本文件仅按模块调用，
 * 保证本模块即使在 system 全局升级之后才安装，也能在自身安装时写入配置。
 * 幂等：配置与导航均按存在性判断，可重复执行。
 */
class U2026121401
{
    public function run(): void
    {
        UserPostConfigInstaller::install('article');
    }
}
