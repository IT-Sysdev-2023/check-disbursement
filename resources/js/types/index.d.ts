import { InertiaLinkProps } from '@inertiajs/react';
import { LucideIcon } from 'lucide-react';

export interface Auth {
    user: User;
}

export interface BreadcrumbItem {
    title: string;
    href: string;
}

export interface NavGroup {
    title: string;
    items: NavItem[];
}

export interface NavItem {
    title: string;
    href: NonNullable<InertiaLinkProps['href']>;
    icon?: LucideIcon | null;
    isActive?: boolean;
    submenu?: {
        title: string;
        href: NonNullable<InertiaLinkProps['href']>;
        icon: LucideIcon | null;
    }[];
}
interface Page<PageProps> {
    component: string;
    props: PageProps;
    url: string;
    version?: string;
}

export interface SharedData {
    name: string;
    flash: { status: boolean; message?: string; stream?: string };
    quote: { message: string; author: string };
    auth: Auth;
    sidebarOpen: boolean;
    notificationCount: number;
    [key: string]: unknown;
}

export interface User {
    id: number;
    name: string;
    username: string;
    email: string;
    avatar?: string;
    email_verified_at: string | null;
    two_factor_enabled?: boolean;
    created_at: string;
    updated_at: string;
    roles: Role[];
    permissions: Permission[];
    companyPermissions: {
        id: number;
        user_id: number;
        company_id: number;
        company: Company;
        created_at: string;
        updated_at: string;
    }[];
    [key: string]: unknown; // This allows for additional properties...
}

export interface SelectionType {
    label: string;
    value: number | string;
    bank_accounts?: {
        id: number;
        account_no: number | string;
    }[];
}

export interface BatchReleasingType {
    id: number;
    batch_reference: string;
    cheque_count: number;
    method: string;
    supplier: string;
}

export interface ClosingCheckDetailsType {
    id: number;
    cvNo: string;
    releasedAt: string;
    bank: string;
    checkNo: string;
    payee: string;
    amount: string;
    receivedBy: string;
    hasDocument: number;
}

export interface DateFilterType {
    start: string | null;
    end: string | null;
}

export type ActionHandler = (data?: ChequeType) => void;

export type ActionType = 'details' | 'borrow' | 'scan' | 'asssign';
export type ReleasingType =
    'Cebu' | 'Manila' | 'Internal' | 'Deposit' | 'Tagbilaran Pick-up';

export interface Company {
    id: number;
    code: string;
    company: string;
    name: string;
    created_at: string;
    updated_at: string;
}

export interface FilterType {
    selectedCompany: string;
    selectedBu: string;
    assignments: 'completed' | 'toAssign' | 'tagged';
    search: string;
    date: DateFilterType;
    tab: string;
    bank?: string;
    bankAccount?: string;
    documentType: string;
    default?: string;
}

export interface Role {
    created_at: string;
    guard_name: string;
    id: number;
    name: string;
    permissions: Permission[];
    pivot: PivotRole;
    updated_at: string;
}
export interface Permission {
    created_at: string;
    guard_name: string;
    id: number;
    name: string;
    pivot: PivotRole;
    updated_at: string;
}
export interface PivotRole {
    model_id: number;
    model_type: string;
    role_id: number;
}
export interface Cv {
    id: number;
    nav_table_id: number;
    remarks: string;
    cvNo: string;
    company: string;
    chequeNumber: number;
    chequeAmount: string;
    chequeDate: string;
    payee: string;
    bankAccountNo: string;
    bankName: string;
    borrowedCheque: BorrowedCheque;
    chequeStatus: ChequeStatus;
    tagLocation: TagLocation;
    amount: string;
    bank: string;
    created_at: string;
    updated_at: string;
}

export interface ChequeType {
    id: number;
    type: 'cv' | 'crf';
    sourceId: number;
    borrowedChequeId: number;
    chequeId: number;
    chequeNumber: string;
    chequeDate: string;
    statusOrder: string;
    payee: string;
    amount: string;
    company?: string;
    location: string;
    taggedAt: string | null;
    createdAt: string;
}

export interface Borrower {
    borrowerNo: number;
    borrower: string;
    reason: string;
    lastBorrowedAt: string;
    totalChecks: number;
    borrower: BorrowerDetails;
    check: string;
    primaryApproverName?: string;
    borrowerNoClean: number;
    doc?: string;
    checkable: Crf | Cv;
}

export interface BorrowerDetails {
    id: number;
    name: string;
    status: number;
}

export interface ManageChecks {
    id: number;
    chequeNumber: string;
    chequeDate: string;
    approverName: string;
    location: string;
    payee: string;
    scannedId?: number;
    type: string;
}

export interface ChequeResourceType {
    id: number;
    chequeId: number;
    chequeNumber: string;
    borrowedCheckId: number;
    chequeDateUnformatted: string;
    chequeDate: string;
    companyName: string;
    isReturned?: bool;
    approvedAt: string;
    statusOrder: string;
    chequeDateStatus?: string;
    amount: string;
    amountUnformatted: string;
    payee: string;
    taggedAt: string;
    type: string;
    createdAt: string;
    location: string;
    taggedLocation: string;
    approversName: string;
    scannedId?: number;
    scannedPayee?: string;
    scannedAmount?: string;
}

export interface AssignedCheckNumber {
    id: number;
    check_number: string;
    cv_check_payment_id: number;
    caused_by: number;
    created_at: string;
    updated_at: string;
}
export interface BorrowedCheque {
    id: number;
    approverId?: number;
    borrower?: string;
    borrowerNo: string;
    borrowerNoClean: number;
    check: 'cv' | 'crf';
    checkable: ChequeType;
    exists_on_remote_server: boolean;
    lastBorrowedAt: string;
    reason: string;
    totalChecks?: number;
}

export interface ChequeStatus {
    id: number;
    status: 'released' | 'forwarded' | 'deposited' | 'cancelled' | 'staled';
    checkableType: 'CRF' | 'CV';
    cancelledReason: string;
    receiversName?: string | null;
    image: string | null;
    signature: string | null;
    checkable: Cv | Crf;
    createdAt: string;
    updated_at: string;
}

export interface CvHeader {
    cvNo: number;
    vendorNo: string;
    remarks: string;
}

export interface Crf {
    id: number;
    cvNo: string;
    filename: string;
    company: string;
    no: number;
    location: string;
    date: string;
    payee: string;
    particulars: string;
    amount: number;
    bank: string;
    checkDate?: string;
    chequeNumber: number;
    preparedBy: string;
    created_at: string;
    updated_at: string;
    chequeStatus: ChequeStatus;
    tagLocation: TagLocation;
}

export interface TagLocation {
    id: number;
    location: string;
    createdAt: string;
}
export interface Links {
    first: string;
    last: string;
    next: string | null;
    prev: string | null;
}

export interface Meta {
    current_page: number;
    from: number;
    last_page: number;
    links: {
        active: boolean;
        label: string;
        page?: number;
        url?: string;
    }[];
    path: string;
    per_page: number;
    to: number;
    total: number;
}
export interface InertiaPagination<T> {
    links: Links;
    meta: Meta;
    data: T[];
}

export interface PaginatorType<T> extends Meta {
    data: T[];
}

export interface ChequeStatusRangeType {
    account_no: string;
    bank: string;
    cheque_number: string;
    id: string;
    is_used: boolean;
    record?: {
        amount: string;
        bank: string;
        bu_name: string;
        cheque_date: string;
        cheque_number: string;
        company_name: string;
        created_at: string;
        crf_id?: number;
        document_date: string;
        document_no: string;
        has_crf: number;
        location?: string;
        payee: string;
        source_id: number;
        tagged_at?: string;
        type: string;
        uid: string;
    };
}

export type SelectionModelType = {
    type: 'include';
    ids: Set<GridRowId>;
    meta: Record<GridRowId, { type: 'cv' | 'crf'; chequeId: number }>;
    // taggedAt: string | null
};

export type DistinctMonths = Record<
    string,
    { cv_date: string; total: number }[]
>;

export interface Option {
    id: number | string;
    label: string;
}

export type FormData = {
    borrowedNo: (string | number)[];
    type: 'include' | 'exclude';
};

export interface ProgressState {
    [message: string]: {
        progress: number;
        buffer?: number;
        message: string;
        status: string;
        duplicates?: number;
    };
}
export interface SingleProgressState {
    progress: number;
    buffer?: number;
    message: string;
    status: string;
    duplicates?: number;
    isFinished: boolean;
}
export interface SelectedChequeType {
    id: number;
    status: string;
}

export interface ListSelectedChequeType {
    id: number;
    borrowedChequeId: number;
    amount: string;
    chequeDate: string;
    chequeNo: string;
    status: string;
    releasable?: boolean;
}

export interface ListSelectedChequeTaggingType {
    id: number;
    chequeId: number;
    type: string;
    borrowedChequeId: number;
    amount: string;
    chequeDate: string;
    chequeNo: string;
    status: string;
    releasable?: boolean;
}

export interface FileReport {
    extension: string;
    file: string;
    filename: string;
    last_modified: string;
}

export interface ScannedRecords {
    id: number;
    bank: string;
    bankAccountNumber: string;
    amountInWords: string;
    amount: number;
    bankAddress: string;
    bu?: string;
    chequeNo: string;
    chequeDate: string;
    micr: string;
    payee: string;
    postedDate?: string;
    serialCode?: string;
    seq?: string;
}

export interface CheckScannedDetails {
    id: number;
    borrowedId: number;
    type: 'cv' | 'crf';
    amount: string;
    checkNumber: string;
}

export interface IdType {
    id: number | string;
    type: number | string;
    borrowedId: number;
}

export interface ChequeStatusRangeMonitoring {
    newChequeNumber?: string;
    reason?: string;
    isCancelled: boolean;
    id: number | null;
    oldChequeNumber: string;
}
export interface EventType {
    percentage: number;
    total: number;
    message: string;
    currentIndex: number;
    totalFiles: number;
    status: string;
    key: string;
    duplicates: number;
    isFinished: boolean;
}

export interface FlashReponse {
    status: boolean;
    message: string;
    duplicates: string[];
    stream?: string;
}

export interface MonthType {
    days: DayType[][];
    m: number;
    month: string;
    y: number;
    totalMonthly: number;
    businessUnit?: string;
    totalNavRecords?: number;
}

export interface BuType {
    business_unit: string;
    months: Record<string, MonthType>;
}

interface DayType {
    crf: number;
    cv: number;
    day: number;
    isCurrent: boolean;
    isWeekend: boolean;
    totalRecord: number;
    holiday?: boolean;
}
