<?php

namespace Database\Seeders;

use App\Models\DetailOrder;
use App\Models\Event;
use App\Models\Order;
use App\Models\Tiket;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $buyer = User::where('email', 'user@gmail.com')->firstOrFail();

        $orders = [
            [
                'event' => 'Konser Musik Rock',
                'order_date' => '2024-07-01 14:30:00',
                'total_harga' => 1500000,
                'ticket_type' => 'premium',
                'jumlah' => 1,
            ],
            [
                'event' => 'Pameran Seni Kontemporer',
                'order_date' => '2024-07-02 10:15:00',
                'total_harga' => 200000,
                'ticket_type' => 'premium',
                'jumlah' => 1,
            ],
        ];

        foreach ($orders as $data) {
            $event = Event::where('judul', $data['event'])->firstOrFail();
            $tiket = Tiket::where('event_id', $event->id)
                ->where('tipe', $data['ticket_type'])
                ->firstOrFail();

            $order = Order::updateOrCreate(
                [
                    'user_id' => $buyer->id,
                    'event_id' => $event->id,
                    'order_date' => $data['order_date'],
                ],
                ['total_harga' => $data['total_harga']]
            );

            DetailOrder::updateOrCreate(
                ['order_id' => $order->id, 'tiket_id' => $tiket->id],
                [
                    'jumlah' => $data['jumlah'],
                    'subtotal_harga' => $data['total_harga'],
                ]
            );
        }
    }
}
