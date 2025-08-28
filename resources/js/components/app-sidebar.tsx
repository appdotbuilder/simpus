import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/react';
import { 
    BookOpen, 
    Folder, 
    LayoutGrid, 
    Users, 
    BookCopy, 
    UserCheck, 
    ArrowRightLeft, 
    FileText, 
    Settings, 
    Database
} from 'lucide-react';
import AppLogo from './app-logo';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
        icon: LayoutGrid,
    },
    {
        title: 'Data Master',
        href: '/master-data',
        icon: Database,
    },
    {
        title: 'Manajemen Anggota',
        href: '/members',
        icon: Users,
    },
    {
        title: 'Manajemen Buku',
        href: '/books',
        icon: BookCopy,
    },
    {
        title: 'Buku Tamu',
        href: '/guests',
        icon: UserCheck,
    },
    {
        title: 'Transaksi',
        href: '/transactions',
        icon: ArrowRightLeft,
    },
    {
        title: 'Laporan',
        href: '/reports',
        icon: FileText,
    },
    {
        title: 'Pengaturan',
        href: '/settings',
        icon: Settings,
    },
];

const footerNavItems: NavItem[] = [
    {
        title: 'Bantuan',
        href: '/help',
        icon: BookOpen,
    },
    {
        title: 'Panduan',
        href: '/guide',
        icon: Folder,
    },
];

export function AppSidebar() {
    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href="/dashboard" prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
