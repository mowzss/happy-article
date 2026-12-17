<?php
declare (strict_types=1);

namespace app\common\upgrade\article;

use mowzs\cms\upgrade\ContentRecLevelInstaller;

/**
 * 2026-12-17 内容表新增推荐等级字段 rec_lv
 *
 * 为 article_content 主表及所有 article_content_{mid} 模型分表增加 rec_lv（推荐等级）列与索引，
 * 供内容列表展示、快捷编辑与前台按等级筛选使用；字段取值定义见 mowzs\cms\extend\RecLevel。
 *
 * 由 cms-core 的 ContentRecLevelInstaller 统一实现，本文件仅按模块调用。
 * 幂等：列、索引按存在性判断，可重复执行。
 */
class U2026121701
{
    public function run(): void
    {
        ContentRecLevelInstaller::install('article');
    }
}
