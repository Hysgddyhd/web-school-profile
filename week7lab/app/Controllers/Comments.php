<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Comments extends BaseController
{
    public function index()
    {
        $model = model(CommentsModel::class);

        $data = [
            'comments_list' => $model->getComments(),
            'title'     => 'Comments history',
        ];

        return view('templates/header', $data)
            . view('comments/index')
            . view('templates/footer');
    }

    public function show(?string $name = null)
    {
        $model = model(CommentsModel::class);

        $data['comments'] = $model->getComments($name);
	if ($data['comments'] === null) {
            throw new PageNotFoundException('Cannot find the news item: ' . $name);
        }

        $data['title'] = $data['news']['title'];

        return view('templates/header', $data)
            . view('comments/view')
            . view('templates/footer');
    }
}
