<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
        $weekly_data = $this->getWeeklyOrderData();

        $recent_orders = \App\Models\Order::latest()->take(5)->get()->map(function ($order) {
            return [
                'order_number' => $order->order_number ?? ('ORD-' . str_pad($order->id, 6, '0', STR_PAD_LEFT)),
                'name' => $order->name ?? ($order->user->name ?? 'Guest'),
                'created_at' => $order->created_at ? $order->created_at->format('Y-m-d H:i') : '-',
                'total' => (int) ($order->total_price ?? 0),
                'payment' => 'Transfer Bank',
                'status' => ucfirst($order->status ?? 'Menunggu'),
            ];
        })->toArray();

        $total_data = [
            'cards' => [
                [
                    'nama' => 'Product',
                    'jumlah' => \App\Models\Product::count(),
                    'icon' => '<svg class="w-5 h-5 text-[#6c2bd9]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>',
                    'bg' => '#e4d9ff'
                ],
                [
                    'nama' => 'Product Category',
                    'jumlah' => \App\Models\ProductCategory::count(),
                    'icon' => '<svg class="w-5 h-5 text-[#3b5bd9]" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>',
                    'bg' => '#cdd8ff'
                ],
                [
                    'nama' => 'Order',
                    'jumlah' => \App\Models\Order::count(),
                    'icon' => '<svg class="w-5 h-5 text-[#166534]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>',
                    'bg' => '#dcfce7'
                ],
                [
                    'nama' => 'User',
                    'jumlah' => \App\Models\User::count(),
                    'icon' => '<svg class="w-5 h-5 text-[#3730a3]" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z" /></svg>',
                    'bg' => '#e0e7ff'
                ],
                [
                    'nama' => 'Product Clicks',
                    'jumlah' => \App\Models\Product::sum('click'),
                    'icon' => '<svg class="w-5 h-5 text-[#92400e]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>',
                    'bg' => '#fef3c7'
                ]
            ],
            'chart' => [
                'labels' => $weekly_data->pluck('date')->toArray(),
                'orders' => $weekly_data->pluck('total_order')->toArray(),
                'revenue' => $weekly_data->pluck('total_revenue')->toArray(),
            ],
            'orders' => $recent_orders,
        ];
        
        return view('dashboard', compact('total_data'));
    }

    private function getWeeklyOrderData()
    {
        $dates = collect(range(0, 6))->map(function ($day) {
            return \Carbon\Carbon::now()->subDays($day)->format('Y-m-d');
        })->reverse()->values();

        $weekly_order_data = \App\Models\Order::selectRaw('DATE(created_at) as date, COUNT(*) as total_order, SUM(total_price) as total_revenue')
            ->whereIn('status', ['selesai', 'Selesai'])
            ->whereDate('created_at', '>=', $dates->first())
            ->whereDate('created_at', '<=', $dates->last())
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        $weekly_order_data = $dates->map(function ($date) use ($weekly_order_data) {
            return [
                'date' => \Carbon\Carbon::parse($date)->format('d F Y'),
                'total_order' => $weekly_order_data->get($date)->total_order ?? 0,
                'total_revenue' => (int) ($weekly_order_data->get($date)->total_revenue ?? 0),
            ];
        });

        return $weekly_order_data;
    }
}
