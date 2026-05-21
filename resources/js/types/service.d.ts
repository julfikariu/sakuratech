import type { PaginationLink } from '@/types/models';

export interface Service {
    id: number;
    title: string;
    slug: string;
    short_description?: string | null;
    description?: string | null;
    icon?: string | null;
    icon_url?: string | null;
    thumbnail?: string | null;
    thumbnail_url?: string | null;
    sort_order: number;
    is_featured: boolean;
    featured_label: string;
    status: boolean;
    status_label: string;
    created_at?: string;
}

export interface PaginatedServices {
    data: Service[];
    current_page: number;
    last_page: number;
    per_page: number;
    total?: number;
    from?: number;
    to?: number;
    links: PaginationLink[];
}
