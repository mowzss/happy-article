<?php
declare (strict_types=1);

namespace app\common\upgrade\article;

use mowzs\cms\upgrade\UserPostConfigInstaller;

/**
 * 2026-12-16 投稿资格下沉到栏目 extend.allow_post（取代全局白名单）
 *
 * 取消 system_config.user_post_cids 全局栏目白名单，改为在栏目表 {module}_column
 * 增加通用扩展列 extend（JSON），以 allow_post 标记该栏目是否允许会员投稿。
 * 旧白名单值迁移到对应栏目的 extend.allow_post 后删除旧配置；新增栏目默认不允许投稿。
 * 这样 sites 等栏目极多的频道无需维护一份平行白名单，且后续栏目级开关可继续往 extend 加键。
 *
 * 由 cms-core 的 UserPostConfigInstaller 统一实现，本文件仅按模块调用。
 * 幂等：加列、配置迁移与导航均按存在性判断，可重复执行。
 */
class U2026121601
{
    public function run(): void
    {
        UserPostConfigInstaller::install('article');
    }
}
