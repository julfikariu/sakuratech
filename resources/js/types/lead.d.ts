import type { PaginationLink } from '@/types/models';

export interface LeadService {
    id: number;
    title: string;
}

export interface Lead {
    id: number;
    name: string;
    email: string;
    phone?: string | null;
    subject?: string | null;
    message: string;
    service_id?: number | null;
    service?: LeadService | null;
    source: string;
    status: string;
    status_label: string;
    notes?: string | null;
    created_at?: string;
    updated_at?: string;
}

export interface PaginatedLeads {
    data: Lead[];
    current_page: number;
    last_page: number;
    per_page: number;
    total?: number;
    from?: number;
    to?: number;
    links: PaginationLink[];
}
