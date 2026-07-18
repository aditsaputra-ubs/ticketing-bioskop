<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\BookingSeatModel;
use App\Models\PaymentModel;
use App\Models\ScheduleModel;
use Config\Midtrans;

class Customer extends AppController
{
    public function dashboard()
    {
        if ($redirect = $this->guard('customer')) {
            return $redirect;
        }

        $bookingModel = new BookingModel();
        $userId       = (int) session()->get('user_id');

        $data = [
            'title'          => 'Dashboard Pelanggan',
            'totalBookings'  => $bookingModel->where('user_id', $userId)->countAllResults(),
            'pendingBookings'=> $bookingModel->where(['user_id' => $userId, 'status' => 'pending'])->countAllResults(),
            'confirmedBookings'=> $bookingModel->where(['user_id' => $userId, 'status' => 'confirmed'])->countAllResults(),
            'recentBookings' => $bookingModel->getByUser($userId, 5),
        ];

        return $this->render('customer/dashboard', $data);
    }

    public function bookingForm(int $scheduleId)
    {
        if ($redirect = $this->guard('customer')) {
            return $redirect;
        }

        $scheduleModel    = new ScheduleModel();
        $bookingSeatModel = new BookingSeatModel();
        $schedule         = $scheduleModel->getDetail($scheduleId);

        if (! $schedule) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Jadwal tidak ditemukan.');
        }

        $bookedRows = $bookingSeatModel
            ->select('seat_number')
            ->where('schedule_id', $scheduleId)
            ->findAll();

        $bookedSeats = array_column($bookedRows, 'seat_number');

        $data = [
            'title'       => 'Pilih Kursi',
            'schedule'    => $schedule,
            'seats'       => $this->generateSeats((int) $schedule['total_seats']),
            'bookedSeats' => $bookedSeats,
            'midtransClientKey' => (new Midtrans())->clientKey,
        ];

        return $this->render('customer/booking_form', $data);
    }

    public function storeBooking()
    {
        if ($redirect = $this->guard('customer')) {
            return $redirect;
        }

        $scheduleId = (int) $this->request->getPost('schedule_id');
        $seats      = $this->request->getPost('seats');

        if ($scheduleId < 1 || ! is_array($seats) || count($seats) < 1) {
            return redirect()->back()->withInput()->with('error', 'Pilih minimal satu kursi.');
        }

        $seats = array_values(array_unique(array_map(
            static fn ($seat) => strtoupper(trim((string) $seat)),
            $seats
        )));

        $scheduleModel    = new ScheduleModel();
        $bookingModel     = new BookingModel();
        $bookingSeatModel = new BookingSeatModel();
        $schedule         = $scheduleModel->getDetail($scheduleId);

        if (! $schedule) {
            return redirect()->to('/')->with('error', 'Jadwal tidak ditemukan.');
        }

        $showTimestamp = strtotime($schedule['show_date'] . ' ' . $schedule['show_time']);
        if ($showTimestamp < time()) {
            return redirect()->to('/')->with('error', 'Jadwal tersebut sudah lewat.');
        }

        $validSeats = $this->generateSeats((int) $schedule['total_seats']);
        foreach ($seats as $seat) {
            if (! in_array($seat, $validSeats, true)) {
                return redirect()->back()->withInput()->with('error', 'Pilihan kursi tidak valid.');
            }
        }

        $alreadyBooked = $bookingSeatModel
            ->where('schedule_id', $scheduleId)
            ->whereIn('seat_number', $seats)
            ->findAll();

        if ($alreadyBooked) {
            return redirect()->back()->withInput()->with('error', 'Salah satu kursi baru saja dipesan pengguna lain. Silakan pilih ulang.');
        }

        $db = db_connect();
        $db->transBegin();

        try {
            $bookingCode = 'TKT-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
            $ticketCount = count($seats);
            $totalAmount = $ticketCount * (float) $schedule['price'];

            $bookingId = $bookingModel->insert([
                'booking_code' => $bookingCode,
                'user_id'      => (int) session()->get('user_id'),
                'schedule_id'  => $scheduleId,
                'total_tickets'=> $ticketCount,
                'total_amount' => $totalAmount,
                'status'       => 'pending',
            ], true);

            foreach ($seats as $seat) {
                $bookingSeatModel->insert([
                    'booking_id' => $bookingId,
                    'schedule_id'=> $scheduleId,
                    'seat_number'=> $seat,
                ]);
            }

            $midtransConfig = new Midtrans();

            \Midtrans\Config::$serverKey    = $midtransConfig->serverKey;
            \Midtrans\Config::$clientKey    = $midtransConfig->clientKey;
            \Midtrans\Config::$isProduction = $midtransConfig->isProduction;
            \Midtrans\Config::$isSanitized  = $midtransConfig->isSanitized;
            \Midtrans\Config::$is3ds        = $midtransConfig->is3ds;

            $user = session()->get();

            $transactionDetails = [
                'order_id'    => $bookingCode,
                'gross_amount'=> (int) $totalAmount,
            ];

            $customerDetails = [
                'first_name' => $user['user_name'] ?? 'Customer',
                'email'      => $user['user_email'] ?? '',
            ];

            $itemDetails = [[
                'id'       => 'TICKET-' . $scheduleId,
                'price'    => (int) $schedule['price'],
                'quantity' => $ticketCount,
                'name'     => 'Tiket ' . $schedule['title'],
            ]];

            $params = [
                'transaction_details' => $transactionDetails,
                'customer_details'    => $customerDetails,
                'item_details'        => $itemDetails,
            ];

            $snapResponse = \Midtrans\Snap::createTransaction($params);

            $paymentModel = new PaymentModel();
            $paymentModel->insert([
                'booking_id'       => $bookingId,
                'method'           => 'midtrans',
                'status'           => 'pending',
                'snap_token'       => $snapResponse->token,
                'payment_url'      => $snapResponse->redirect_url,
                'gross_amount'     => $totalAmount,
                'paid_at'          => null,
            ]);

            if (! $db->transStatus()) {
                throw new \RuntimeException('Transaksi database gagal.');
            }

            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()->withInput()->with(
                'error',
                'Booking gagal diproses: ' . $e->getMessage()
            );
        }

        return redirect()->to('/pelanggan/booking/' . $bookingId)
            ->with('success', 'Booking berhasil. Silakan selesaikan pembayaran melalui Midtrans.');
    }

    public function bookings()
    {
        if ($redirect = $this->guard('customer')) {
            return $redirect;
        }

        $bookingModel = new BookingModel();

        return $this->render('customer/bookings', [
            'title'    => 'Riwayat Booking',
            'bookings' => $bookingModel->getByUser((int) session()->get('user_id')),
        ]);
    }

    public function bookingDetail(int $id)
    {
        if ($redirect = $this->guard('customer')) {
            return $redirect;
        }

        $bookingModel = new BookingModel();
        $booking      = $bookingModel->getDetail($id);

        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Booking tidak ditemukan.');
        }

        return $this->render('customer/booking_detail', [
            'title'   => 'Detail Booking',
            'booking' => $booking,
            'midtransClientKey' => (new Midtrans())->clientKey,
        ]);
    }

    public function paymentForm(int $bookingId)
    {
        if ($redirect = $this->guard('customer')) {
            return $redirect;
        }

        $bookingModel = new BookingModel();
        $booking      = $bookingModel->getDetail($bookingId);

        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Booking tidak ditemukan.');
        }

        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->getByBooking($bookingId);

        $midtransConfig = new Midtrans();
        return $this->render('customer/payment', [
            'title'               => 'Pembayaran',
            'booking'             => $booking,
            'payment'             => $payment,
            'midtransClientKey'   => $midtransConfig->clientKey,
            'midtransIsProduction'=> $midtransConfig->isProduction,
        ]);
    }

    public function createSnapTransaction(int $bookingId)
    {
        if ($redirect = $this->guard('customer')) {
            return $redirect;
        }

        $bookingModel = new BookingModel();
        $booking      = $bookingModel->getDetail($bookingId);

        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return $this->response->setJSON(['status' => false, 'message' => 'Booking tidak ditemukan.']);
        }

        try {
            $midtransConfig = new Midtrans();
            \Midtrans\Config::$serverKey    = $midtransConfig->serverKey;
            \Midtrans\Config::$clientKey    = $midtransConfig->clientKey;
            \Midtrans\Config::$isProduction = $midtransConfig->isProduction;
            \Midtrans\Config::$isSanitized  = $midtransConfig->isSanitized;
            \Midtrans\Config::$is3ds        = $midtransConfig->is3ds;

            $transactionDetails = [
                'order_id'    => $booking['booking_code'],
                'gross_amount'=> (int) $booking['total_amount'],
            ];

            $user = session()->get();
            $customerDetails = [
                'first_name' => $user['user_name'] ?? 'Customer',
                'email'      => $user['user_email'] ?? '',
            ];

            $itemDetails = [[
                'id'       => 'TICKET-' . $booking['schedule_id'],
                'price'    => (int) ($booking['total_amount'] / max($booking['total_tickets'], 1)),
                'quantity' => (int) $booking['total_tickets'],
                'name'     => 'Tiket ' . $booking['title'],
            ]];

            $params = [
                'transaction_details' => $transactionDetails,
                'customer_details'    => $customerDetails,
                'item_details'        => $itemDetails,
            ];

            $snapResponse = \Midtrans\Snap::createTransaction($params);

            $paymentModel = new PaymentModel();
            $existing = $paymentModel->getByBooking($bookingId);

            if ($existing) {
                $paymentModel->update($existing['id'], [
                    'snap_token'  => $snapResponse->token,
                    'payment_url' => $snapResponse->redirect_url,
                    'status'      => 'pending',
                    'method'      => 'midtrans',
                ]);
            } else {
                $paymentModel->insert([
                    'booking_id'   => $bookingId,
                    'method'       => 'midtrans',
                    'status'       => 'pending',
                    'snap_token'   => $snapResponse->token,
                    'payment_url'  => $snapResponse->redirect_url,
                    'gross_amount' => $booking['total_amount'],
                ]);
            }

            return $this->response->setJSON([
                'status'       => true,
                'snap_token'   => $snapResponse->token,
                'redirect_url' => $snapResponse->redirect_url,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Gagal membuat transaksi: ' . $e->getMessage(),
            ]);
        }
    }

    public function paymentNotification()
    {
        $midtransConfig = new Midtrans();
        \Midtrans\Config::$serverKey = $midtransConfig->serverKey;
        \Midtrans\Config::$isProduction = $midtransConfig->isProduction;

        try {
            $notif = new \Midtrans\Notification();
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(400)->setJSON(['status' => false, 'message' => $e->getMessage()]);
        }

        $transactionStatus = $notif->transaction_status;
        $paymentType       = $notif->payment_type;
        $orderId           = $notif->order_id;
        $fraudStatus       = $notif->fraud_status;
        $transactionId     = $notif->transaction_id;
        $grossAmount       = $notif->gross_amount;
        $settlementTime    = $notif->settlement_time ?? date('Y-m-d H:i:s');

        $bookingModel = new BookingModel();
        $paymentModel = new PaymentModel();

        $booking = $bookingModel->where('booking_code', $orderId)->first();

        if (!$booking) {
            return $this->response->setStatusCode(404)->setJSON(['status' => false, 'message' => 'Booking tidak ditemukan.']);
        }

        $payment = $paymentModel->getByBooking((int) $booking['id']);

        $paymentStatus = 'pending';
        $bookingStatus = 'pending';

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $paymentStatus = 'waiting';
                $bookingStatus = 'pending';
            }
        } elseif (in_array($transactionStatus, ['settlement', 'paid'], true)) {
            $paymentStatus = 'verified';
            $bookingStatus = 'confirmed';
        } elseif ($transactionStatus === 'pending') {
            $paymentStatus = 'pending';
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'], true)) {
            $paymentStatus = 'rejected';
            $bookingStatus = 'cancelled';
        }

        $paymentData = [
            'transaction_id'     => $transactionId,
            'transaction_status' => $transactionStatus,
            'payment_type'       => $paymentType,
            'gross_amount'       => $grossAmount,
            'settlement_time'    => $settlementTime,
            'status'             => $paymentStatus,
            'method'             => $paymentType,
        ];

        if (in_array($transactionStatus, ['settlement', 'paid', 'capture'], true)) {
            $paymentData['paid_at'] = $settlementTime;
        }

        if ($payment) {
            $paymentModel->update($payment['id'], $paymentData);
        } else {
            $paymentData['booking_id'] = $booking['id'];
            $paymentModel->insert($paymentData);
        }

        $bookingModel->update($booking['id'], ['status' => $bookingStatus]);

        return $this->response->setJSON(['status' => true]);
    }

    public function checkPayment(int $bookingId)
    {
        if ($redirect = $this->guard('customer')) {
            return $redirect;
        }

        $bookingModel = new BookingModel();
        $booking      = $bookingModel->getDetail($bookingId);

        if (! $booking || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            return $this->response->setJSON(['status' => false, 'message' => 'Booking tidak ditemukan.']);
        }

        try {
            $midtransConfig = new Midtrans();
            \Midtrans\Config::$serverKey    = $midtransConfig->serverKey;
            \Midtrans\Config::$isProduction = $midtransConfig->isProduction;

            $statusResponse = \Midtrans\Transaction::status($booking['booking_code']);

            $transactionStatus = $statusResponse->transaction_status;
            $paymentType       = $statusResponse->payment_type ?? 'midtrans';
            $transactionId     = $statusResponse->transaction_id ?? null;
            $fraudStatus       = $statusResponse->fraud_status ?? '';
            $settlementTime    = $statusResponse->settlement_time ?? date('Y-m-d H:i:s');
            $grossAmount       = $statusResponse->gross_amount ?? $booking['total_amount'];

            $paymentStatus = 'pending';
            $bookingStatus = 'pending';

            if ($transactionStatus === 'capture') {
                if ($fraudStatus === 'accept') {
                    $paymentStatus = 'waiting';
                    $bookingStatus = 'pending';
                }
            } elseif (in_array($transactionStatus, ['settlement', 'paid'], true)) {
                $paymentStatus = 'verified';
                $bookingStatus = 'confirmed';
            } elseif ($transactionStatus === 'pending') {
                $paymentStatus = 'pending';
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'], true)) {
                $paymentStatus = 'rejected';
                $bookingStatus = 'cancelled';
            }

            $paymentModel = new PaymentModel();
            $payment = $paymentModel->getByBooking($bookingId);

            $paymentData = [
                'transaction_id'     => $transactionId,
                'transaction_status' => $transactionStatus,
                'payment_type'       => $paymentType,
                'gross_amount'       => $grossAmount,
                'settlement_time'    => $settlementTime,
                'status'             => $paymentStatus,
                'method'             => $paymentType,
            ];

            if (in_array($transactionStatus, ['settlement', 'paid', 'capture'], true)) {
                $paymentData['paid_at'] = $settlementTime;
            }

            if ($payment) {
                $paymentModel->update($payment['id'], $paymentData);
            } else {
                $paymentData['booking_id'] = $bookingId;
                $paymentModel->insert($paymentData);
            }

            $bookingModel->update($bookingId, ['status' => $bookingStatus]);

            return $this->response->setJSON([
                'status'          => true,
                'payment_status'  => $paymentStatus,
                'booking_status'  => $bookingStatus,
                'method'          => payment_method_label($paymentType),
                'transaction_id'  => $transactionId,
                'settlement_time' => $settlementTime,
            ]);

        } catch (\Throwable $e) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Belum ada transaksi di Midtrans. Silakan lakukan pembayaran terlebih dahulu.',
            ]);
        }
    }

    private function generateSeats(int $totalSeats): array
    {
        $seats = [];
        $perRow = 10;

        for ($i = 0; $i < $totalSeats; $i++) {
            $row    = chr(65 + intdiv($i, $perRow));
            $number = ($i % $perRow) + 1;
            $seats[] = $row . $number;
        }

        return $seats;
    }
}
