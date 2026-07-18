<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\MovieModel;
use App\Models\ScheduleModel;

class Home extends AppController
{
    public function index()
    {
        $scheduleModel = new ScheduleModel();

        $data = [
            'title'     => 'Beranda',
            'schedules' => $scheduleModel->getUpcoming(),
        ];

        return $this->render('home/index', $data);
    }

    public function movieDetail(int $id)
    {
        $movieModel    = new MovieModel();
        $scheduleModel = new ScheduleModel();

        $movie = $movieModel->getWithCategory($id);

        if (!$movie) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Film tidak ditemukan.'
            );
        }

        $data = [
            'title'     => $movie['title'],
            'movie'     => $movie,
            'schedules' => $scheduleModel->getByMovie($id),
        ];

        return $this->render('home/movie_detail', $data);
    }

    public function search()
    {
        $keyword = $this->request->getGet('q');

        $movieModel = new MovieModel();
        $movies     = [];

        if ($keyword) {
            $movies = $movieModel
                ->select('movies.*, categories.name AS category_name')
                ->join('categories', 'categories.id = movies.category_id')
                ->like('movies.title', $keyword)
                ->orLike('movies.synopsis', $keyword)
                ->orderBy('movies.title', 'ASC')
                ->findAll();
        }

        return $this->render('home/search', [
            'title'   => 'Cari Film',
            'movies'  => $movies,
            'keyword' => $keyword,
        ]);
    }

    public function ticket(string $code)
    {
        $bookingModel = new BookingModel();
        $booking      = $bookingModel
            ->select('bookings.*, users.name AS customer_name, movies.title, movies.poster_url, schedules.show_date, schedules.show_time, theaters.name AS theater_name')
            ->join('users', 'users.id = bookings.user_id')
            ->join('schedules', 'schedules.id = bookings.schedule_id')
            ->join('movies', 'movies.id = schedules.movie_id')
            ->join('theaters', 'theaters.id = schedules.theater_id')
            ->where('bookings.booking_code', $code)
            ->where('bookings.status', 'confirmed')
            ->first();

        if (!$booking) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Tiket tidak ditemukan.');
        }

        return $this->render('home/ticket', [
            'title'   => 'E-Tiket: ' . $booking['booking_code'],
            'booking' => $booking,
        ]);
    }

    public function realtime()
    {
        $scheduleModel = new ScheduleModel();

        $schedules = $scheduleModel->getUpcoming();

        return $this->response->setJSON([
            'status' => true,
            'data'   => $schedules
        ]);
    }
}
