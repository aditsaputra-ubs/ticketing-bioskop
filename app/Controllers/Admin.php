<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\CategoryModel;
use App\Models\MovieModel;
use App\Models\PaymentModel;
use App\Models\ScheduleModel;
use App\Models\TheaterModel;
use App\Models\UserModel;

class Admin extends AppController
{
    public function index()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        $bookingModel = new BookingModel();
        $paymentModel = new PaymentModel();

        $totalRevenue = $bookingModel->selectSum('total_amount')
            ->where('status', 'confirmed')
            ->first()['total_amount'] ?? 0;

        return $this->render('admin/dashboard', [
            'title'            => 'Dashboard Admin',
            'totalMovies'      => (new MovieModel())->countAllResults(),
            'totalTheaters'    => (new TheaterModel())->countAllResults(),
            'totalBookings'    => $bookingModel->countAllResults(),
            'pendingPayments'  => $paymentModel->where('status', 'pending')->countAllResults(),
            'recentBookings'   => $bookingModel->getAllDetailed(5),
            'totalRevenue'     => $totalRevenue,
            'confirmedBookings'=> $bookingModel->where('status', 'confirmed')->countAllResults(),
        ]);
    }

    // ==================== KATEGORI ====================

    public function categories()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        return $this->render('admin/categories/index', [
            'title'      => 'Kelola Kategori Film',
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function categoryCreate()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        return $this->render('admin/categories/form', [
            'title' => 'Tambah Kategori',
            'item'  => null,
        ]);
    }

    public function categoryStore()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        if (! $this->validate([
            'name'        => 'required|min_length[2]|max_length[100]|is_unique[categories.name]',
            'description' => 'permit_empty|max_length[500]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new CategoryModel())->insert([
            'name'        => trim((string) $this->request->getPost('name')),
            'description' => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function categoryEdit(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        $item = (new CategoryModel())->find($id);
        if (! $item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        return $this->render('admin/categories/form', [
            'title' => 'Edit Kategori',
            'item'  => $item,
        ]);
    }

    public function categoryUpdate(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        $model = new CategoryModel();
        $item  = $model->find($id);

        if (! $item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        $name = trim((string) $this->request->getPost('name'));
        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'description' => 'permit_empty|max_length[500]',
        ];

        if (strtolower($name) !== strtolower($item['name'])) {
            $rules['name'] .= '|is_unique[categories.name]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'name'        => $name,
            'description' => trim((string) $this->request->getPost('description')),
        ]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function categoryDelete(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        try {
            (new CategoryModel())->delete($id);
            return redirect()->to('/admin/kategori')->with('success', 'Kategori berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh film.');
        }
    }

    // ==================== THEATER ====================

    public function theaters()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        return $this->render('admin/theaters/index', [
            'title'    => 'Kelola Theater',
            'theaters' => (new TheaterModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function theaterCreate()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        return $this->render('admin/theaters/form', [
            'title' => 'Tambah Theater',
            'item'  => null,
        ]);
    }

    public function theaterStore()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        if (! $this->validate([
            'name'        => 'required|min_length[2]|max_length[100]|is_unique[theaters.name]',
            'total_seats' => 'required|integer|greater_than_equal_to[10]|less_than_equal_to[200]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new TheaterModel())->insert([
            'name'        => trim((string) $this->request->getPost('name')),
            'total_seats' => (int) $this->request->getPost('total_seats'),
        ]);

        return redirect()->to('/admin/theater')->with('success', 'Theater berhasil ditambahkan.');
    }

    public function theaterEdit(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        $item = (new TheaterModel())->find($id);
        if (! $item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Theater tidak ditemukan.');
        }

        return $this->render('admin/theaters/form', [
            'title' => 'Edit Theater',
            'item'  => $item,
        ]);
    }

    public function theaterUpdate(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        $model = new TheaterModel();
        $item  = $model->find($id);

        if (! $item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Theater tidak ditemukan.');
        }

        $name = trim((string) $this->request->getPost('name'));
        $rules = [
            'name'        => 'required|min_length[2]|max_length[100]',
            'total_seats' => 'required|integer|greater_than_equal_to[10]|less_than_equal_to[200]',
        ];

        if (strtolower($name) !== strtolower($item['name'])) {
            $rules['name'] .= '|is_unique[theaters.name]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'name'        => $name,
            'total_seats' => (int) $this->request->getPost('total_seats'),
        ]);

        return redirect()->to('/admin/theater')->with('success', 'Theater berhasil diperbarui.');
    }

    public function theaterDelete(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        try {
            (new TheaterModel())->delete($id);
            return redirect()->to('/admin/theater')->with('success', 'Theater berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/theater')->with('error', 'Theater tidak dapat dihapus karena masih digunakan pada jadwal.');
        }
    }

    // ==================== FILM ====================

    public function movies()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        return $this->render('admin/movies/index', [
            'title'  => 'Kelola Film',
            'movies' => (new MovieModel())->getAllWithCategory(),
        ]);
    }

    public function movieCreate()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        return $this->render('admin/movies/form', [
            'title'      => 'Tambah Film',
            'item'       => null,
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function movieStore()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        if (! $this->validate($this->movieRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new MovieModel())->insert($this->moviePayload());

        return redirect()->to('/admin/film')->with('success', 'Film berhasil ditambahkan.');
    }

    public function movieEdit(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        $item = (new MovieModel())->find($id);
        if (! $item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Film tidak ditemukan.');
        }

        return $this->render('admin/movies/form', [
            'title'      => 'Edit Film',
            'item'       => $item,
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function movieUpdate(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        $model = new MovieModel();
        if (! $model->find($id)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Film tidak ditemukan.');
        }

        if (! $this->validate($this->movieRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, $this->moviePayload());

        return redirect()->to('/admin/film')->with('success', 'Film berhasil diperbarui.');
    }

    public function movieDelete(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        try {
            (new MovieModel())->delete($id);
            return redirect()->to('/admin/film')->with('success', 'Film berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/film')->with('error', 'Film tidak dapat dihapus karena masih digunakan pada jadwal.');
        }
    }

    // ==================== JADWAL ====================

    public function schedules()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        return $this->render('admin/schedules/index', [
            'title'     => 'Kelola Jadwal Tayang',
            'schedules' => (new ScheduleModel())->getAllDetailed(),
        ]);
    }

    public function scheduleCreate()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        return $this->render('admin/schedules/form', [
            'title'    => 'Tambah Jadwal',
            'item'     => null,
            'movies'   => (new MovieModel())->orderBy('title', 'ASC')->findAll(),
            'theaters' => (new TheaterModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function scheduleStore()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        if (! $this->validate($this->scheduleRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        (new ScheduleModel())->insert($this->schedulePayload());

        return redirect()->to('/admin/jadwal')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function scheduleEdit(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        $item = (new ScheduleModel())->find($id);
        if (! $item) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Jadwal tidak ditemukan.');
        }

        return $this->render('admin/schedules/form', [
            'title'    => 'Edit Jadwal',
            'item'     => $item,
            'movies'   => (new MovieModel())->orderBy('title', 'ASC')->findAll(),
            'theaters' => (new TheaterModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function scheduleUpdate(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        $model = new ScheduleModel();
        if (! $model->find($id)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Jadwal tidak ditemukan.');
        }

        if (! $this->validate($this->scheduleRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, $this->schedulePayload());

        return redirect()->to('/admin/jadwal')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function scheduleDelete(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        try {
            (new ScheduleModel())->delete($id);
            return redirect()->to('/admin/jadwal')->with('success', 'Jadwal berhasil dihapus.');
        } catch (\Throwable $e) {
            return redirect()->to('/admin/jadwal')->with('error', 'Jadwal tidak dapat dihapus karena sudah mempunyai booking.');
        }
    }

    // ==================== BOOKING ====================

    public function bookings()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        return $this->render('admin/bookings/index', [
            'title'    => 'Kelola Booking',
            'bookings' => (new BookingModel())->getAllDetailed(),
        ]);
    }

    public function bookingDetail(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        $booking = (new BookingModel())->getDetail($id);

        if (! $booking) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Booking tidak ditemukan.');
        }

        return $this->render('admin/bookings/detail', [
            'title'   => 'Detail Booking',
            'booking' => $booking,
        ]);
    }

    public function bookingStatus(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        $status = (string) $this->request->getPost('status');

        if (! in_array($status, ['pending', 'confirmed', 'cancelled'], true)) {
            return redirect()->back()->with('error', 'Status booking tidak valid.');
        }

        (new BookingModel())->update($id, ['status' => $status]);

        return redirect()->back()->with('success', 'Status booking berhasil diperbarui.');
    }

    // ==================== PEMBAYARAN ====================

    public function payments()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        return $this->render('admin/payments/index', [
            'title'    => 'Kelola Pembayaran',
            'payments' => (new PaymentModel())->getAllDetailed(),
        ]);
    }

    public function paymentStatus(int $id)
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['pending', 'waiting', 'verified', 'rejected'], true)) {
            return redirect()->back()->with('error', 'Status pembayaran tidak valid.');
        }

        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->find($id);

        if (! $payment) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pembayaran tidak ditemukan.');
        }

        $paymentModel->update($id, ['status' => $status]);

        if ($status === 'verified') {
            (new BookingModel())->update($payment['booking_id'], ['status' => 'confirmed']);
        } elseif ($status === 'rejected') {
            (new BookingModel())->update($payment['booking_id'], ['status' => 'cancelled']);
        } else {
            (new BookingModel())->update($payment['booking_id'], ['status' => 'pending']);
        }

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    // ==================== USER ====================

    public function users()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        return $this->render('admin/users/index', [
            'title' => 'Data User',
            'users' => (new UserModel())->orderBy('created_at', 'DESC')->findAll(),
        ]);
    }

    // ==================== LAPORAN ====================

    public function reports()
    {
        if ($redirect = $this->guard('admin')) {
            return $redirect;
        }

        $from = (string) ($this->request->getGet('from') ?: date('Y-m-01'));
        $to   = (string) ($this->request->getGet('to') ?: date('Y-m-d'));

        $bookingModel = new BookingModel();
        $bookings     = $bookingModel->getReport($from, $to);

        $totalRevenue = 0;
        $confirmed    = 0;

        foreach ($bookings as $booking) {
            if ($booking['status'] === 'confirmed') {
                $confirmed++;
                $totalRevenue += (float) $booking['total_amount'];
            }
        }

        return $this->render('admin/reports/index', [
            'title'        => 'Laporan Booking',
            'bookings'     => $bookings,
            'from'         => $from,
            'to'           => $to,
            'totalRevenue' => $totalRevenue,
            'confirmed'    => $confirmed,
        ]);
    }

    private function movieRules(): array
    {
        return [
            'category_id'     => 'required|integer|is_not_unique[categories.id]',
            'title'           => 'required|min_length[2]|max_length[150]',
            'synopsis'        => 'required|min_length[10]',
            'duration_minutes'=> 'required|integer|greater_than_equal_to[30]|less_than_equal_to[400]',
            'age_rating'      => 'required|max_length[20]',
            'poster_url'      => 'permit_empty|valid_url_strict|max_length[500]',
        ];
    }

    private function moviePayload(): array
    {
        return [
            'category_id'      => (int) $this->request->getPost('category_id'),
            'title'            => trim((string) $this->request->getPost('title')),
            'synopsis'         => trim((string) $this->request->getPost('synopsis')),
            'duration_minutes' => (int) $this->request->getPost('duration_minutes'),
            'age_rating'       => trim((string) $this->request->getPost('age_rating')),
            'poster_url'       => trim((string) $this->request->getPost('poster_url')),
        ];
    }

    private function scheduleRules(): array
    {
        return [
            'movie_id'   => 'required|integer|is_not_unique[movies.id]',
            'theater_id' => 'required|integer|is_not_unique[theaters.id]',
            'show_date'  => 'required|valid_date[Y-m-d]',
            'show_time'  => 'required',
            'price'      => 'required|numeric|greater_than[0]',
        ];
    }

    private function schedulePayload(): array
    {
        return [
            'movie_id'   => (int) $this->request->getPost('movie_id'),
            'theater_id' => (int) $this->request->getPost('theater_id'),
            'show_date'  => (string) $this->request->getPost('show_date'),
            'show_time'  => (string) $this->request->getPost('show_time'),
            'price'      => (float) $this->request->getPost('price'),
        ];
    }
}
