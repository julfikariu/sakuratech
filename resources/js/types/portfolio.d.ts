import type { PaginationLink } from '@/types/models';

export interface PortfolioAttachment {
    id: number;
    file_name: string;
    url: string;
}

export interface Portfolio {
    id: number;
    title: string;
    description?: string | null;
    thumb?: string | null;
    thumb_url?: string | null;
    link?: string | null;
    status: 0 | 1;
    status_label: string;
    attachments_count?: number;
    attachments?: PortfolioAttachment[];
    created_at?: string;
}

export interface PaginatedPortfolios {
    data: Portfolio[];
    current_page: number;
    last_page: number;
    per_page: number;
    total?: number;
    from?: number;
    to?: number;
    links: PaginationLink[];
}
