<?php

namespace App\Controllers;

use App\Models\MovieModel;
use App\Models\CategoryModel;
use CodeIgniter\HTTP\ResponseInterface;

class Api extends BaseController
{
    protected $format = 'json';

    private function json(array $data, int $code = 200): ResponseInterface
    {
        return $this->response->setStatusCode($code)->setJSON($data);
    }

    private function auth(): bool
    {
        $token = $this->request->getHeaderLine('X-API-Key') ?: $this->request->getGet('api_key');

        if ($token === 'cinematix-api-key-2026') {
            return true;
        }

        return session()->get('role') === 'admin';
    }

    public function movies()
    {
        $movieModel = new MovieModel();
        $request    = $this->request;

        $search  = $request->getGet('search');
        $category = $request->getGet('category');
        $limit   = (int) ($request->getGet('limit') ?: 10);
        $offset  = (int) ($request->getGet('offset') ?: 0);
        $orderBy = $request->getGet('order_by') ?: 'created_at';
        $order   = strtoupper($request->getGet('order') ?: 'DESC');
        $order   = in_array($order, ['ASC', 'DESC'], true) ? $order : 'DESC';

        $builder = $movieModel->select('movies.*, categories.name AS category_name')
            ->join('categories', 'categories.id = movies.category_id');

        if ($search) {
            $builder->like('movies.title', $search);
            $builder->orLike('movies.synopsis', $search);
        }

        if ($category) {
            $builder->where('categories.name', $category);
        }

        $total = $builder->countAllResults(false);

        $movies = $builder->orderBy("movies.$orderBy", $order)
            ->findAll($limit, $offset);

        return $this->json([
            'status' => true,
            'data'   => $movies,
            'total'  => $total,
            'limit'  => $limit,
            'offset' => $offset,
        ]);
    }

    public function movie(int $id)
    {
        $movie = (new MovieModel())->getWithCategory($id);

        if (!$movie) {
            return $this->json(['status' => false, 'message' => 'Film tidak ditemukan.'], 404);
        }

        return $this->json(['status' => true, 'data' => $movie]);
    }

    public function createMovie()
    {
        if (!$this->auth()) {
            return $this->json(['status' => false, 'message' => 'Unauthorized.'], 401);
        }

        $rules = [
            'category_id'      => 'required|integer|is_not_unique[categories.id]',
            'title'            => 'required|min_length[2]|max_length[150]',
            'synopsis'         => 'required|min_length[10]',
            'duration_minutes' => 'required|integer|greater_than_equal_to[30]|less_than_equal_to[400]',
            'age_rating'       => 'required|max_length[20]',
        ];

        $json = $this->request->getJSON(true);

        if ($json) {
            $this->request->setMethod('POST');
            foreach ($json as $key => $val) {
                $_POST[$key] = $val;
            }
        }

        if (!$this->validate($rules)) {
            return $this->json(['status' => false, 'errors' => $this->validator->getErrors()], 422);
        }

        $id = (new MovieModel())->insert([
            'category_id'      => (int) ($json['category_id'] ?? $this->request->getPost('category_id')),
            'title'            => trim($json['title'] ?? $this->request->getPost('title')),
            'synopsis'         => trim($json['synopsis'] ?? $this->request->getPost('synopsis')),
            'duration_minutes' => (int) ($json['duration_minutes'] ?? $this->request->getPost('duration_minutes')),
            'age_rating'       => trim($json['age_rating'] ?? $this->request->getPost('age_rating')),
            'poster_url'       => trim($json['poster_url'] ?? $this->request->getPost('poster_url') ?? ''),
        ], true);

        return $this->json(['status' => true, 'message' => 'Film berhasil ditambahkan.', 'id' => $id], 201);
    }

    public function updateMovie(int $id)
    {
        if (!$this->auth()) {
            return $this->json(['status' => false, 'message' => 'Unauthorized.'], 401);
        }

        $model = new MovieModel();
        $movie = $model->find($id);

        if (!$movie) {
            return $this->json(['status' => false, 'message' => 'Film tidak ditemukan.'], 404);
        }

        $json = $this->request->getJSON(true);

        if ($json) {
            foreach ($json as $key => $val) {
                $_POST[$key] = $val;
            }
        }

        $rules = [];
        if (isset($json['category_id']) || $this->request->getPost('category_id')) {
            $rules['category_id'] = 'required|integer|is_not_unique[categories.id]';
        }
        if (isset($json['title']) || $this->request->getPost('title')) {
            $rules['title'] = 'required|min_length[2]|max_length[150]';
        }
        if (isset($json['synopsis']) || $this->request->getPost('synopsis')) {
            $rules['synopsis'] = 'required|min_length[10]';
        }
        if (isset($json['duration_minutes']) || $this->request->getPost('duration_minutes')) {
            $rules['duration_minutes'] = 'required|integer|greater_than_equal_to[30]|less_than_equal_to[400]';
        }
        if (isset($json['age_rating']) || $this->request->getPost('age_rating')) {
            $rules['age_rating'] = 'required|max_length[20]';
        }

        if ($rules && !$this->validate($rules)) {
            return $this->json(['status' => false, 'errors' => $this->validator->getErrors()], 422);
        }

        $data = [];
        foreach (['category_id', 'title', 'synopsis', 'duration_minutes', 'age_rating', 'poster_url'] as $field) {
            if (isset($json[$field])) {
                $data[$field] = $json[$field];
            } elseif ($this->request->getPost($field)) {
                $data[$field] = $this->request->getPost($field);
            }
        }

        $model->update($id, $data);

        return $this->json(['status' => true, 'message' => 'Film berhasil diperbarui.']);
    }

    public function deleteMovie(int $id)
    {
        if (!$this->auth()) {
            return $this->json(['status' => false, 'message' => 'Unauthorized.'], 401);
        }

        $model = new MovieModel();
        $movie = $model->find($id);

        if (!$movie) {
            return $this->json(['status' => false, 'message' => 'Film tidak ditemukan.'], 404);
        }

        try {
            $model->delete($id);
            return $this->json(['status' => true, 'message' => 'Film berhasil dihapus.']);
        } catch (\Throwable $e) {
            return $this->json(['status' => false, 'message' => 'Film tidak dapat dihapus karena masih digunakan.'], 400);
        }
    }

    public function categories()
    {
        $categories = (new CategoryModel())->orderBy('name', 'ASC')->findAll();
        return $this->json(['status' => true, 'data' => $categories]);
    }
}
