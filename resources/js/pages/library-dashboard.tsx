import React from 'react';
import { Head } from '@inertiajs/react';
import { AppShell } from '@/components/app-shell';

interface Stats {
    total_books: number;
    total_members: number;
    active_borrowings: number;
    overdue_borrowings: number;
    today_visitors: number;
    available_books: number;
}

interface Borrowing {
    id: number;
    transaction_code: string;
    borrowed_at: string;
    due_date: string;
    status: string;
    member: {
        name: string;
        member_id: string;
    };
    book: {
        title: string;
        author: string;
    };
}

interface Guest {
    id: number;
    name: string;
    institution: string | null;
    purpose: string;
    visit_time: string;
}

interface Props {
    stats: Stats;
    recent_borrowings: Borrowing[];
    recent_guests: Guest[];
    [key: string]: unknown;
}

export default function LibraryDashboard({ stats, recent_borrowings, recent_guests }: Props) {
    return (
        <>
            <Head title="Dashboard Perpustakaan" />
            <AppShell>
                <div className="p-6">
                    <div className="mb-8">
                        <h1 className="text-3xl font-bold text-gray-900 dark:text-white mb-2">
                            📊 Dashboard Perpustakaan
                        </h1>
                        <p className="text-gray-600 dark:text-gray-400">
                            Selamat datang di sistem perpustakaan sekolah
                        </p>
                    </div>

                    {/* Stats Grid */}
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                        <div className="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700">
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Total Buku</p>
                                    <p className="text-3xl font-bold text-blue-600 dark:text-blue-400">{stats.total_books}</p>
                                </div>
                                <div className="text-4xl">📚</div>
                            </div>
                        </div>

                        <div className="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700">
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Total Anggota</p>
                                    <p className="text-3xl font-bold text-green-600 dark:text-green-400">{stats.total_members}</p>
                                </div>
                                <div className="text-4xl">👥</div>
                            </div>
                        </div>

                        <div className="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700">
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Sedang Dipinjam</p>
                                    <p className="text-3xl font-bold text-orange-600 dark:text-orange-400">{stats.active_borrowings}</p>
                                </div>
                                <div className="text-4xl">📖</div>
                            </div>
                        </div>

                        <div className="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700">
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Terlambat</p>
                                    <p className="text-3xl font-bold text-red-600 dark:text-red-400">{stats.overdue_borrowings}</p>
                                </div>
                                <div className="text-4xl">⚠️</div>
                            </div>
                        </div>

                        <div className="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700">
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Pengunjung Hari Ini</p>
                                    <p className="text-3xl font-bold text-purple-600 dark:text-purple-400">{stats.today_visitors}</p>
                                </div>
                                <div className="text-4xl">👨‍👩‍👧‍👦</div>
                            </div>
                        </div>

                        <div className="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700">
                            <div className="flex items-center justify-between">
                                <div>
                                    <p className="text-sm font-medium text-gray-600 dark:text-gray-400">Buku Tersedia</p>
                                    <p className="text-3xl font-bold text-indigo-600 dark:text-indigo-400">{stats.available_books}</p>
                                </div>
                                <div className="text-4xl">✅</div>
                            </div>
                        </div>
                    </div>

                    <div className="grid lg:grid-cols-2 gap-8">
                        {/* Recent Borrowings */}
                        <div className="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700">
                            <h2 className="text-xl font-bold text-gray-900 dark:text-white mb-4">
                                📋 Peminjaman Terbaru
                            </h2>
                            <div className="space-y-4">
                                {recent_borrowings.map((borrowing) => (
                                    <div key={borrowing.id} className="flex items-start space-x-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div className="flex-1">
                                            <p className="font-semibold text-gray-900 dark:text-white">
                                                {borrowing.book.title}
                                            </p>
                                            <p className="text-sm text-gray-600 dark:text-gray-400">
                                                oleh {borrowing.book.author}
                                            </p>
                                            <p className="text-sm text-gray-600 dark:text-gray-400">
                                                Dipinjam: {borrowing.member.name} ({borrowing.member.member_id})
                                            </p>
                                            <p className="text-xs text-gray-500 dark:text-gray-500">
                                                Jatuh tempo: {new Date(borrowing.due_date).toLocaleDateString('id-ID')}
                                            </p>
                                        </div>
                                        <div className={`px-2 py-1 text-xs rounded-full ${
                                            borrowing.status === 'borrowed' 
                                                ? 'bg-orange-100 text-orange-800 dark:bg-orange-900/20 dark:text-orange-400'
                                                : borrowing.status === 'overdue'
                                                ? 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400'
                                                : 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400'
                                        }`}>
                                            {borrowing.status === 'borrowed' ? 'Dipinjam' : 
                                             borrowing.status === 'overdue' ? 'Terlambat' : 'Dikembalikan'}
                                        </div>
                                    </div>
                                ))}
                                {recent_borrowings.length === 0 && (
                                    <p className="text-gray-500 dark:text-gray-400 text-center py-4">
                                        Belum ada peminjaman
                                    </p>
                                )}
                            </div>
                        </div>

                        {/* Recent Guests */}
                        <div className="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700">
                            <h2 className="text-xl font-bold text-gray-900 dark:text-white mb-4">
                                👋 Pengunjung Terbaru
                            </h2>
                            <div className="space-y-4">
                                {recent_guests.map((guest) => (
                                    <div key={guest.id} className="flex items-start space-x-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                        <div className="flex-1">
                                            <p className="font-semibold text-gray-900 dark:text-white">
                                                {guest.name}
                                            </p>
                                            {guest.institution && (
                                                <p className="text-sm text-gray-600 dark:text-gray-400">
                                                    {guest.institution}
                                                </p>
                                            )}
                                            <p className="text-sm text-gray-600 dark:text-gray-400">
                                                Tujuan: {guest.purpose}
                                            </p>
                                            <p className="text-xs text-gray-500 dark:text-gray-500">
                                                {new Date(guest.visit_time).toLocaleString('id-ID')}
                                            </p>
                                        </div>
                                    </div>
                                ))}
                                {recent_guests.length === 0 && (
                                    <p className="text-gray-500 dark:text-gray-400 text-center py-4">
                                        Belum ada pengunjung
                                    </p>
                                )}
                            </div>
                        </div>
                    </div>
                </div>
            </AppShell>
        </>
    );
}