<?php

use think\facade\Route;

Route::group('article', function () {

    //跳转规则
    Route::redirect('content/index/id/<id>', '/article/<id>.html');
    Route::redirect('details/index/id/<id>', '/article/<id>.html');
    Route::redirect('column/index/id/<id>', '/article/list_<id>.html');
    Route::redirect('columns/index/id/<id>', '/article/list_<id>.html');
    Route::redirect('tag/show/id/<id>', '/article/tag_<id>.html');
    Route::redirect('list_<id>', '/article/list-<id>.html');
    Route::redirect('tag_<id>', '/article/tag-<id>.html');
    Route::redirect('index', '/article.html');

    Route::get('', 'article/index/index');
    //前台内容页
    Route::get(':id$', 'article/details/index');
    //前台栏目内容列表
    Route::get('list-:id', 'article/columns/index');
    //前台标签内容列表
    Route::get('tag-:id$', 'article/tag/show');
    Route::get('tag', 'article/tag/index');
})->pattern(['id' => '\d+']);
