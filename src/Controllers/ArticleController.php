<?php

namespace App\Controllers;

use App\Models\Article;

class ArticleController {

    public function index() {
        return Article::all();
    }

    public function store($data) {
        return Article::create($data['title'], $data['content']);
    }

    public function edit($id) {
        return Article::find($id);
    }

    public function update($id, $data) {
        return Article::update($id, $data['title'], $data['content']);
    }

    public function destroy($id) {
        return Article::delete($id);
    }
}
