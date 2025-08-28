import React from 'react';
import { Head, Link } from '@inertiajs/react';
import { Button } from '@/components/ui/button';
import { AppShell } from '@/components/app-shell';

export default function Welcome() {
    return (
        <>
            <Head title="Sistem Perpustakaan Sekolah" />
            <AppShell>
                <div className="min-h-screen bg-gradient-to-br from-blue-50 via-indigo-50 to-purple-50 dark:from-gray-900 dark:via-blue-900 dark:to-purple-900">
                    <div className="container mx-auto px-4 py-16">
                        {/* Hero Section */}
                        <div className="text-center mb-16">
                            <div className="flex justify-center mb-6">
                                <div className="w-24 h-24 bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl flex items-center justify-center shadow-xl">
                                    <span className="text-4xl">📚</span>
                                </div>
                            </div>
                            <h1 className="text-5xl font-bold text-gray-900 dark:text-white mb-4">
                                📖 Sistem Perpustakaan Sekolah
                            </h1>
                            <p className="text-xl text-gray-600 dark:text-gray-300 mb-8 max-w-2xl mx-auto">
                                Platform modern untuk mengelola perpustakaan sekolah dengan fitur lengkap 
                                untuk admin, petugas, dan kepala sekolah
                            </p>
                            <div className="flex flex-col sm:flex-row gap-4 justify-center">
                                <Link href="/login">
                                    <Button size="lg" className="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-8 py-3">
                                        🔑 Login
                                    </Button>
                                </Link>
                                <Link href="/register">
                                    <Button variant="outline" size="lg" className="border-2 px-8 py-3">
                                        📝 Daftar Akun
                                    </Button>
                                </Link>
                            </div>
                        </div>

                        {/* Features Grid */}
                        <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
                            <div className="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700">
                                <div className="text-4xl mb-4">📊</div>
                                <h3 className="text-xl font-bold mb-3 text-gray-900 dark:text-white">Dashboard Lengkap</h3>
                                <p className="text-gray-600 dark:text-gray-300">
                                    Pantau aktivitas perpustakaan dengan dashboard yang informatif dan real-time
                                </p>
                            </div>

                            <div className="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700">
                                <div className="text-4xl mb-4">👥</div>
                                <h3 className="text-xl font-bold mb-3 text-gray-900 dark:text-white">Manajemen Anggota</h3>
                                <p className="text-gray-600 dark:text-gray-300">
                                    Kelola data anggota dengan fitur cetak kartu barcode dan import/export data
                                </p>
                            </div>

                            <div className="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700">
                                <div className="text-4xl mb-4">📚</div>
                                <h3 className="text-xl font-bold mb-3 text-gray-900 dark:text-white">Manajemen Buku</h3>
                                <p className="text-gray-600 dark:text-gray-300">
                                    Katalog buku lengkap dengan pencarian canggih dan cetak label buku
                                </p>
                            </div>

                            <div className="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700">
                                <div className="text-4xl mb-4">📱</div>
                                <h3 className="text-xl font-bold mb-3 text-gray-900 dark:text-white">Scan Barcode</h3>
                                <p className="text-gray-600 dark:text-gray-300">
                                    Proses peminjaman dan pengembalian cepat dengan scan barcode menggunakan kamera
                                </p>
                            </div>

                            <div className="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700">
                                <div className="text-4xl mb-4">📑</div>
                                <h3 className="text-xl font-bold mb-3 text-gray-900 dark:text-white">Laporan PDF</h3>
                                <p className="text-gray-600 dark:text-gray-300">
                                    Generate laporan komprehensif dengan filter dan export ke PDF
                                </p>
                            </div>

                            <div className="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700">
                                <div className="text-4xl mb-4">⚙️</div>
                                <h3 className="text-xl font-bold mb-3 text-gray-900 dark:text-white">Pengaturan Fleksibel</h3>
                                <p className="text-gray-600 dark:text-gray-300">
                                    Kustomisasi logo, nama sekolah, dan pengaturan sistem secara dinamis
                                </p>
                            </div>
                        </div>

                        {/* User Roles */}
                        <div className="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl border border-gray-100 dark:border-gray-700 mb-16">
                            <h2 className="text-3xl font-bold text-center mb-8 text-gray-900 dark:text-white">
                                🎭 Peran Pengguna
                            </h2>
                            <div className="grid md:grid-cols-3 gap-6">
                                <div className="text-center p-6 bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/20 rounded-xl">
                                    <div className="text-4xl mb-3">👑</div>
                                    <h3 className="text-xl font-bold mb-2 text-red-800 dark:text-red-300">Admin</h3>
                                    <p className="text-red-600 dark:text-red-400 text-sm">
                                        Akses penuh ke semua fitur sistem dan manajemen data master
                                    </p>
                                </div>
                                
                                <div className="text-center p-6 bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 rounded-xl">
                                    <div className="text-4xl mb-3">👨‍💼</div>
                                    <h3 className="text-xl font-bold mb-2 text-blue-800 dark:text-blue-300">Petugas</h3>
                                    <p className="text-blue-600 dark:text-blue-400 text-sm">
                                        Mengelola transaksi peminjaman, pengembalian, dan buku tamu
                                    </p>
                                </div>
                                
                                <div className="text-center p-6 bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 rounded-xl">
                                    <div className="text-4xl mb-3">🏫</div>
                                    <h3 className="text-xl font-bold mb-2 text-green-800 dark:text-green-300">Kepala Sekolah</h3>
                                    <p className="text-green-600 dark:text-green-400 text-sm">
                                        Melihat laporan dan statistik perpustakaan secara menyeluruh
                                    </p>
                                </div>
                            </div>
                        </div>

                        {/* CTA Section */}
                        <div className="text-center bg-gradient-to-r from-blue-600 to-purple-600 text-white p-12 rounded-2xl shadow-2xl">
                            <h2 className="text-3xl font-bold mb-4">Siap untuk Memulai? 🚀</h2>
                            <p className="text-xl mb-8 opacity-90">
                                Bergabunglah dengan sistem perpustakaan digital yang modern dan efisien
                            </p>
                            <Link href="/login">
                                <Button size="lg" variant="secondary" className="bg-white text-blue-600 hover:bg-gray-100 px-8 py-3">
                                    Masuk ke Sistem 🔗
                                </Button>
                            </Link>
                        </div>
                    </div>
                </div>
            </AppShell>
        </>
    );
}