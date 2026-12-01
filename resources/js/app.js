import axios from 'axios';
import Alpine from 'alpinejs';

window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.withCredentials = true;

const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
}

const CURRENCY_SYMBOLS = {
    USD: '$',
    MYR: 'RM ',
    EUR: '€',
    GBP: '£',
    SGD: 'S$',
    AUD: 'A$',
    CAD: 'CA$',
    JPY: '¥',
};

// Global Alpine Store for Recurlly
Alpine.store('recurly', {
    subscriptions: [],
    stats: {
        monthlyTotal: 0,
        yearlyTotal: 0,
        activeCount: 0,
        totalCount: 0,
        categories: [],
    },
    currency: localStorage.getItem('recurly_currency') || 'MYR',
    theme: (() => {
        try {
            const saved = localStorage.getItem('color-scheme');
            return saved === 'light' || saved === 'dark' ? saved : 'dark';
        } catch (e) {
            return 'dark';
        }
    })(),
    isDarkMode: (() => {
        try {
            return localStorage.getItem('color-scheme') !== 'light';
        } catch (e) {
            return true;
        }
    })(),
    searchQuery: '',
    selectedCategory: 'All',
    statusFilter: 'all',
    isLoading: false,

    // Modal states
    isModalOpen: false,
    modalMode: 'create', // 'create' | 'edit'
    formData: {
        id: null,
        name: '',
        price: '',
        currency: 'MYR',
        category: 'Entertainment',
        billing_cycle: 'monthly',
        renewal_date: new Date().toISOString().split('T')[0],
        is_active: true,
        remind_days_before: 3,
        payment_method: 'Visa •••• 4242',
        card_color: '#F7D267',
        icon_color: '#000000',
        logo_type: 'generic',
        notes: '',
    },

    // Delete confirmation modal state
    isDeleteModalOpen: false,
    subToDelete: null,

    // Logout confirmation modal state
    isLogoutModalOpen: false,

    // Toast notification state
    toastMessage: '',
    toastType: 'success', // 'success' | 'error'
    toastVisible: false,
    toastTimeout: null,

    init() {
        this.applyTheme(this.theme);
        window.addEventListener('storage', (event) => {
            if (event.key === 'color-scheme') {
                const next = event.newValue === 'light' ? 'light' : 'dark';
                this.theme = next;
                this.isDarkMode = next === 'dark';
                this.applyTheme(next);
            }
        });
        this.fetchSubscriptions();
        this.fetchStats();
    },

    applyTheme(mode) {
        const isDark = mode === 'dark';
        const meta = document.querySelector('meta[name="color-scheme"]');
        if (meta) {
            meta.setAttribute('content', isDark ? 'dark' : 'light');
        }
        document.documentElement.classList.toggle('dark', isDark);
        document.documentElement.classList.toggle('light', !isDark);
    },

    setTheme(mode, showToast = true) {
        const normalized = mode === 'light' ? 'light' : 'dark';
        this.theme = normalized;
        this.isDarkMode = normalized === 'dark';
        this.applyTheme(normalized);
        try {
            localStorage.setItem('color-scheme', normalized);
        } catch (e) {}
        if (showToast) {
            this.notify(`Switched to ${normalized === 'dark' ? 'Dark' : 'Light'} Mode`, 'success');
        }
    },

    toggleTheme() {
        this.setTheme(this.isDarkMode ? 'light' : 'dark');
    },

    setCurrency(cur) {
        this.currency = cur;
        localStorage.setItem('recurly_currency', cur);
        this.notify(`Currency changed to ${cur}`, 'success');
    },

    formatCurrency(amount) {
        const sym = CURRENCY_SYMBOLS[this.currency] || `${this.currency} `;
        const val = parseFloat(amount) || 0;
        return `${sym}${val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    },

    notify(message, type = 'success') {
        this.toastMessage = message;
        this.toastType = type;
        this.toastVisible = true;
        if (this.toastTimeout) clearTimeout(this.toastTimeout);
        this.toastTimeout = setTimeout(() => {
            this.toastVisible = false;
        }, 3500);
    },

    async fetchSubscriptions() {
        this.isLoading = true;
        try {
            const response = await window.axios.get('/api/subscriptions');
            this.subscriptions = response.data;
        } catch (error) {
            console.error('Failed to load subscriptions', error);
        } finally {
            this.isLoading = false;
        }
    },

    async fetchStats() {
        try {
            const response = await window.axios.get('/api/subscriptions-stats');
            this.stats = response.data;
        } catch (error) {
            console.error('Failed to load stats', error);
        }
    },

    // Subscriptions CRUD
    openCreateModal(initialData = {}) {
        this.modalMode = 'create';
        const today = new Date().toISOString().split('T')[0];
        this.formData = {
            id: null,
            name: initialData.name || '',
            price: initialData.price !== undefined ? initialData.price : '',
            currency: initialData.currency || this.currency,
            category: initialData.category || 'Entertainment',
            billing_cycle: initialData.billingCycle || initialData.billing_cycle || 'monthly',
            renewal_date: initialData.renewalDate || initialData.renewal_date || today,
            is_active: initialData.isActive !== undefined ? initialData.isActive : true,
            remind_days_before: initialData.remindDaysBefore || 3,
            payment_method: initialData.paymentMethod || 'Visa •••• 4242',
            card_color: initialData.cardColor || '#F7D267',
            icon_color: initialData.iconColor || '#6366f1',
            logo_type: initialData.logoType || 'generic',
            notes: initialData.notes || '',
        };
        this.isModalOpen = true;
    },

    openEditModal(sub) {
        this.modalMode = 'edit';
        this.formData = {
            id: sub.id,
            name: sub.name,
            price: sub.price,
            currency: sub.currency || this.currency,
            category: sub.category || 'Entertainment',
            billing_cycle: sub.billing_cycle || sub.billingCycle || 'monthly',
            renewal_date: sub.renewal_date || sub.renewalDate || sub.next_billing_date || '',
            is_active: sub.is_active !== undefined ? sub.is_active : sub.isActive,
            remind_days_before: sub.remind_days_before ?? sub.remindDaysBefore ?? 3,
            payment_method: sub.payment_method || sub.paymentMethod || 'Visa •••• 4242',
            card_color: sub.card_color || sub.cardColor || '#F7D267',
            icon_color: sub.icon_color || sub.iconColor || '#6366f1',
            logo_type: sub.logo_type || sub.logoType || 'generic',
            notes: sub.notes || '',
        };
        this.isModalOpen = true;
    },

    closeModal() {
        this.isModalOpen = false;
    },

    async saveSubscription() {
        if (!this.formData.name || this.formData.price === '' || this.formData.price === null) {
            this.notify('Please provide a name and price', 'error');
            return;
        }

        try {
            if (this.modalMode === 'create') {
                const response = await window.axios.post('/api/subscriptions', this.formData);
                this.subscriptions.unshift(response.data);
                this.notify(`Added ${this.formData.name} subscription!`, 'success');
            } else {
                const response = await window.axios.patch(`/api/subscriptions/${this.formData.id}`, this.formData);
                const idx = this.subscriptions.findIndex(s => s.id === this.formData.id);
                if (idx !== -1) {
                    this.subscriptions[idx] = response.data;
                }
                this.notify(`Updated ${this.formData.name}!`, 'success');
            }
            this.closeModal();
            this.fetchStats();
        } catch (error) {
            console.error('Save failed', error);
            const msg = error.response?.data?.message || 'Failed to save subscription';
            this.notify(msg, 'error');
        }
    },

    // Quick add app directly from Explore catalog
    async quickAddExploreApp(payload) {
        try {
            const today = new Date();
            const nextRenewal = new Date(today);
            const cycle = payload.billingCycle || payload.billing_cycle || 'monthly';
            if (cycle === 'yearly') {
                nextRenewal.setFullYear(today.getFullYear() + 1);
            } else if (cycle === 'weekly') {
                nextRenewal.setDate(today.getDate() + 7);
            } else {
                nextRenewal.setMonth(today.getMonth() + 1);
            }
            const renewalDate = nextRenewal.toISOString().split('T')[0];

            const postData = {
                name: payload.name,
                price: payload.price,
                currency: payload.currency || this.currency,
                category: payload.category || 'Entertainment',
                billing_cycle: payload.billingCycle || payload.billing_cycle || 'monthly',
                renewal_date: payload.renewalDate || payload.renewal_date || renewalDate,
                remind_days_before: payload.remindDaysBefore || 3,
                payment_method: payload.paymentMethod || 'Visa •••• 4242',
                card_color: payload.cardColor || '#F7D267',
                icon_color: payload.iconColor || '#000000',
                notes: payload.notes || `Added from Explore Apps`,
                is_active: true,
            };

            const response = await window.axios.post('/api/subscriptions', postData);
            this.subscriptions.unshift(response.data);
            this.notify(`Added ${payload.name} to your subscriptions!`, 'success');
            this.fetchStats();
            return response.data;
        } catch (error) {
            console.error('Quick add failed', error);
            const msg = error.response?.data?.message || 'Failed to add subscription';
            this.notify(msg, 'error');
            throw error;
        }
    },

    // Delete with confirmation modal
    openDeleteModal(sub) {
        this.subToDelete = sub;
        this.isDeleteModalOpen = true;
    },

    closeDeleteModal() {
        this.isDeleteModalOpen = false;
        this.subToDelete = null;
    },

    async confirmDelete() {
        if (!this.subToDelete) return;
        const sub = this.subToDelete;
        try {
            await window.axios.delete(`/api/subscriptions/${sub.id}`);
            this.subscriptions = this.subscriptions.filter(s => s.id !== sub.id);
            this.notify(`Deleted ${sub.name}`, 'success');
            this.closeDeleteModal();
            this.fetchStats();
        } catch (error) {
            console.error('Delete failed', error);
            this.notify('Failed to delete subscription', 'error');
        }
    },

    // Quick active toggle
    async toggleActive(sub) {
        try {
            const response = await window.axios.post(`/api/subscriptions/${sub.id}/toggle`);
            const updated = response.data.subscription;
            sub.is_active = updated.is_active;
            sub.isActive = updated.is_active;
            this.notify(`${sub.name} is now ${sub.is_active ? 'Active' : 'Inactive'}`, 'success');
            this.fetchStats();
        } catch (error) {
            console.error('Toggle failed', error);
            this.notify('Failed to update status', 'error');
        }
    },

    // Logout Confirmation
    openLogoutModal() {
        this.isLogoutModalOpen = true;
    },

    closeLogoutModal() {
        this.isLogoutModalOpen = false;
    },

    confirmLogout() {
        const logoutForm = document.getElementById('global-logout-form');
        if (logoutForm) {
            logoutForm.submit();
        }
    },

    // Check if app name already in user subscriptions
    isSubscribed(name) {
        if (!name) return false;
        const clean = name.toLowerCase().trim();
        return this.subscriptions.some(s => s.name && s.name.toLowerCase().trim().includes(clean));
    },

    // Filtered subscriptions
    get filteredSubscriptions() {
        return this.subscriptions.filter(sub => {
            const matchesSearch = !this.searchQuery || sub.name.toLowerCase().includes(this.searchQuery.toLowerCase());
            const matchesCategory = this.selectedCategory === 'All' || sub.category === this.selectedCategory;
            const isActive = sub.is_active !== undefined ? sub.is_active : sub.isActive;
            const matchesStatus = this.statusFilter === 'all' ||
                (this.statusFilter === 'active' && isActive) ||
                (this.statusFilter === 'inactive' && !isActive);

            return matchesSearch && matchesCategory && matchesStatus;
        });
    },
});

window.Alpine = Alpine;
Alpine.start();
