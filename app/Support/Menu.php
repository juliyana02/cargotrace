<?php

namespace App\Support;

use App\Models\User;

class Menu
{
    public static function for(User $user): array
    {
        return match ($user->role) {
            'admin' => self::admin(),
            'courier' => self::courier(),
            'warehouse' => self::warehouse(),
            default => self::customer(),
        };
    }

    private static function item(string $label, string $route, string $icon, array $match, ?string $badge = null): array
    {
        return compact('label', 'route', 'icon', 'match', 'badge');
    }

    private static function admin(): array
    {
        return [
            ['title' => null, 'items' => [
                self::item('Dashboard', 'dashboard', 'home', ['dashboard']),
                self::item('Peta Pengiriman', 'map.index', 'map', ['map.*']),
                self::item('Shipments', 'shipments.index', 'box', ['shipments.*']),
                self::item('Tracking', 'tracking.index', 'pin', ['tracking.*']),
                self::item('Exceptions', 'exceptions.index', 'alert', ['exceptions.*'], 'exceptions'),
            ]],
            ['title' => 'Sumber Daya', 'items' => [
                self::item('Produk', 'products.index', 'tag', ['products.*']),
                self::item('Carriers', 'carriers.index', 'truck', ['carriers.*']),
                self::item('Lokasi & Pelabuhan', 'locations.index', 'anchor', ['locations.*']),
                self::item('Manajemen Pengguna', 'users.index', 'users', ['users.*']),
                self::item('Reports', 'reports.index', 'chart', ['reports.*']),
            ]],
            ['title' => 'Intelijen Global', 'items' => [
                self::item('Monitoring Cuaca', 'intel.weather', 'cloud', ['intel.weather']),
                self::item('Kurs & Nilai Tukar', 'intel.currency', 'dollar', ['intel.currency']),
            ]],
            ['title' => 'Sistem', 'items' => [
                self::item('Audit Logs', 'audit.index', 'file', ['audit.*']),
                self::item('Notifications', 'notifications.index', 'bell', ['notifications.*'], 'notifications'),
                self::item('Profil Saya', 'profile.edit', 'user', ['profile.*']),
            ]],
        ];
    }

    private static function customer(): array
    {
        return [
            ['title' => null, 'items' => [
                self::item('Dashboard', 'customer.dashboard', 'home', ['customer.dashboard']),
                self::item('Katalog Produk', 'customer.catalog', 'tag', ['customer.catalog']),
                self::item('Keranjang', 'customer.cart', 'cart', ['customer.cart*', 'customer.checkout*'], 'cart'),
                self::item('Pengiriman Saya', 'customer.shipments.index', 'box', ['customer.shipments.index']),
                self::item('Kirim Barang Sendiri', 'customer.shipments.create', 'send', ['customer.shipments.create', 'customer.shipments.store']),
                self::item('Lacak Paket', 'tracking.index', 'pin', ['tracking.*']),
                self::item('Laporkan Kendala', 'exceptions.create', 'alert', ['exceptions.*']),
            ]],
            ['title' => 'Akun', 'items' => [
                self::item('Notifications', 'notifications.index', 'bell', ['notifications.*'], 'notifications'),
                self::item('Profil Saya', 'profile.edit', 'user', ['profile.*']),
            ]],
        ];
    }

    private static function courier(): array
    {
        return [
            ['title' => null, 'items' => [
                self::item('Dashboard', 'courier.dashboard', 'home', ['courier.dashboard']),
                self::item('Tugas Pengiriman', 'courier.tasks.index', 'clipboard', ['courier.tasks.*']),
                self::item('Riwayat Pengantaran', 'courier.history', 'history', ['courier.history']),
                self::item('Lacak Paket', 'tracking.index', 'pin', ['tracking.*']),
                self::item('Laporkan Kendala', 'exceptions.create', 'alert', ['exceptions.*']),
            ]],
            ['title' => 'Akun', 'items' => [
                self::item('Notifications', 'notifications.index', 'bell', ['notifications.*'], 'notifications'),
                self::item('Profil Saya', 'profile.edit', 'user', ['profile.*']),
            ]],
        ];
    }

    private static function warehouse(): array
    {
        return [
            ['title' => null, 'items' => [
                self::item('Dashboard', 'warehouse.dashboard', 'home', ['warehouse.dashboard']),
                self::item('Paket di Gudang', 'warehouse.packages', 'box', ['warehouse.packages']),
                self::item('Catat Paket', 'warehouse.scan', 'clipboard', ['warehouse.scan', 'warehouse.scan.store']),
                self::item('Lacak Paket', 'tracking.index', 'pin', ['tracking.*']),
                self::item('Laporkan Kendala', 'exceptions.create', 'alert', ['exceptions.*']),
            ]],
            ['title' => 'Akun', 'items' => [
                self::item('Notifications', 'notifications.index', 'bell', ['notifications.*'], 'notifications'),
                self::item('Profil Saya', 'profile.edit', 'user', ['profile.*']),
            ]],
        ];
    }
}
