<template>
    <Loader ref="loader" />

    <div class="notifications-container container py-4">
        <div class="header-card card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body d-flex align-items-center justify-content-between p-3 px-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="icon-circle bg-warning-soft">
                        <i class="bi bi-bell-fill text-warning fs-5"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold m-0">Notifications</h4>
                        <small class="text-muted">{{notifications.filter(n => !n.readAt).length}} unread
                            messages</small>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-light-success btn-sm rounded-pill px-3 fw-bold" @click="markAllAsRead"
                        :disabled="notifications.length === 0">
                        <i class="bi bi-check2-all me-1"></i> Mark all read
                    </button>
                    <button class="btn btn-light-danger btn-sm rounded-pill px-3 fw-bold" @click="clearAllNotifications"
                        :disabled="notifications.length === 0">
                        <i class="bi bi-trash me-1"></i> Clear all
                    </button>
                </div>
            </div>
        </div>

        <div class="notification-list scrollable-notifications">
            <div v-if="notifications.length === 0" class="text-center py-5 bg-white rounded-4 shadow-sm">
                <div class="empty-icon-wrapper mb-3">
                    <i class="bi bi-chat-left-dots text-muted display-4"></i>
                </div>
                <h5 class="fw-bold text-dark">All caught up!</h5>
                <p class="text-muted">You have no new notifications at this time.</p>
            </div>

            <div v-for="notification in notifications" :key="notification.id"
                class="notification-item card border-0 shadow-sm mb-3 rounded-4"
                :class="{ 'unread-bg': !notification.readAt }">

                <div class="card-body p-3">
                    <div class="d-flex gap-3">
                        <div class="position-relative">
                            <div class="avatar-box bg-primary-soft text-primary rounded-circle">
                                {{ notification.sender?.firstname?.charAt(0) }}{{
                                    notification.sender?.lastname?.charAt(0) }}
                            </div>
                            <span v-if="!notification.readAt" class="unread-dot-pulse"></span>
                        </div>

                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="fw-bold mb-0 text-dark">
                                        {{ notification.sender?.firstname }} {{ notification.sender?.lastname }}
                                        <span class="fw-normal text-muted small ms-1">• {{ notification.action }}</span>
                                    </h6>
                                    <p class="text-secondary my-1 text-sm">{{ notification.message }}</p>
                                    <div class="d-flex align-items-center gap-3">
                                        <small class="text-muted small-time">
                                            <i class="bi bi-clock me-1"></i>{{ formatDate(notification.created_at) }}
                                        </small>
                                        <small v-if="notification.readAt" class="text-success fw-bold small-time">
                                            <i class="bi bi-check2-circle"></i> Read {{ notification.readAt }}
                                        </small>
                                    </div>
                                </div>

                                <button class="btn btn-view-sm rounded-pill shadow-sm"
                                    @click="markNotificationAsRead(notification.id)">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="ismodalviewNotifications" class="modal fade show d-block" tabindex="-1"
            style="background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(8px);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-light border-0 py-3">
                        <h6 class="modal-title fw-bold text-uppercase letter-spacing-1 text-muted">Message Detail</h6>
                        <button type="button" class="btn-close" @click="ismodalviewNotifications = false"></button>
                    </div>
                    <div class="modal-body p-4 text-center">
                        <div class="icon-circle bg-primary-soft mx-auto mb-3">
                            <i class="bi bi-envelope-open text-primary fs-4"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-2">{{ selectedNotification.title || "New Update" }}</h4>
                        <p class="text-secondary lh-lg">{{ selectedNotification.message }}</p>
                        <hr class="my-4 opacity-10">
                        <div class="d-flex justify-content-center align-items-center gap-2 text-muted">
                            <i class="bi bi-calendar3"></i>
                            <small>{{ selectedNotification.created_at }}</small>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-3">
                        <button class="btn btn-dark w-100 rounded-3 py-2 fw-bold"
                            @click="ismodalviewNotifications = false">Dismiss</button>
                    </div>
                </div>
            </div>
        </div>

        <Modalconfirmation ref="modal" />
    </div>
</template>

<style scoped>
/* Color Accents */
.bg-warning-soft {
    background-color: #fff9db;
}

.bg-primary-soft {
    background-color: #eef4ff;
}

.btn-light-success {
    background-color: #dcfce7;
    color: #166534;
    border: none;
}

.btn-light-danger {
    background-color: #fee2e2;
    color: #991b1b;
    border: none;
}

/* Notification Item Styling */
.notification-item {
    transition: all 0.2s ease-in-out;
    border: 1px solid transparent !important;
}

.notification-item:hover {
    transform: translateX(5px);
    border-color: #e2e8f0 !important;
    background-color: #f8fafc;
}

.unread-bg {
    background-color: #f0f7ff !important;
    border-left: 4px solid #3b82f6 !important;
}

/* Avatar Box */
.avatar-box {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 0.9rem;
    letter-spacing: 1px;
}

/* Unread Pulse */
.unread-dot-pulse {
    position: absolute;
    top: 0;
    right: 0;
    width: 12px;
    height: 12px;
    background-color: #3b82f6;
    border: 2px solid white;
    border-radius: 50%;
}

/* Buttons */
.btn-view-sm {
    font-size: 0.75rem;
    font-weight: 700;
    padding: 6px 16px;
    background: white;
    color: #334155;
    border: 1px solid #e2e8f0;
}

.btn-view-sm:hover {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

.small-time {
    font-size: 0.7rem;
    letter-spacing: 0.5px;
    text-transform: uppercase;
}

.letter-spacing-1 {
    letter-spacing: 1px;
}

/* Custom Scrollbar */
.scrollable-notifications {
    max-height: 70vh;
    overflow-y: auto;
    padding-right: 5px;
}

.scrollable-notifications::-webkit-scrollbar {
    width: 6px;
}

.scrollable-notifications::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
</style>
<script>
import axios from 'axios';
import NotificationList from '@/components/notifications.vue';
import Loader from '@/components/loader.vue';
import Modalconfirmation from '@/components/modalconfirmation.vue';
export default {
    components: {
        Loader,
        Modalconfirmation,
        NotificationList,
    },
    data() {
        return {
            // Notification Data
            notifications: [],
            tenant_id: '',
            ismodalviewNotifications: false,
            selectedNotification: {},
        };
    },
    methods: {
        subscribeToNotifications() {
            if (this.hasSubscribed) return;
            this.hasSubscribed = true;

            this.receiverID = this.tenant_id;
            Echo.private(`notifications.${this.receiverID}`)
                .subscribed(() => {
                    console.log('✔ Subscribed!');
                })
                .listen('.NewNotificationEvent', (e) => {
                    this.notifications.unshift(e); // save for list
                    this.$refs.toastRef.pushNotification({
                        title: e.title || 'New Notification',
                        message: e.message,
                        color: 'success',
                    });
                });
        },
        async getNotificationsList() {
            try {
                const response = await axios.get(`/get/notifications/tenant/${this.tenant_id}`);
                if (response.data.status === 'success') {
                    this.notifications = response.data.notifications;
                }
            } catch (error) {
                console.error(error);
            }
        },
        async markNotificationAsRead(id) {
            try {
                const res = await axios.post(`/mark/read/tenant/${id}`);
                this.ismodalviewNotifications = true;
                this.selectedNotification = res.data.notification;
                this.getNotificationsList();
            } catch (error) {
                console.error(error);
            }
        },

        async markAllAsRead() {
            const confirmed = await this.$refs.modal.show({
                title: 'Mark Notifications',
                message: `Confirm to mark all notifications as read?`,
                functionName: 'Mark Notifications',
            });
            if (!confirmed) {
                return;
            }
            try {
                this.$refs.loader.loading = true;
                await axios.post(`/notifications/mark-all-as-read/tenant`, { tenant_id: this.tenant_id }, {
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
                    }

                });
                this.getNotificationsList();

            } catch (error) {

            }
            finally {
                this.$refs.loader.loading = false;

            }


        },
        async clearAllNotifications() {
            const confirmed = await this.$refs.modal.show({
                title: 'Clear Notifications',
                message: `Confirm to clear all notifications?`,
                functionName: 'Clear Notifications',
            });
            if (!confirmed) {
                return;
            }
            try {
                this.$refs.loader.loading = true;
                await axios.post(`/clear/notifications/tenant`, { tenant_id: this.tenant_id }, {
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
                    }

                });
                this.getNotificationsList();

            } catch (error) {

            }
            finally {
                this.$refs.loader.loading = false;

            }

        }
    },
    mounted() {
        const el = document.getElementById('notificationsTenant');
        if (el) {
            this.tenant_id = el.getAttribute('data-tenant-id');
        }

        this.subscribeToNotifications();
        this.getNotificationsList();
    }
};
</script>

<style scoped>
.notifications-container {
    font-family: Arial, sans-serif;
    max-width: 1000px;
    margin: 0 auto;
    padding: 20px;
}

.header h2 {
    display: inline-block;
    position: relative;
    font-size: 24px;
    font-weight: bold;
}

.header h2::after {
    content: "";
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 100%;
    height: 2px;
    background-color: #007bff;
}

.notification-item {
    border-left: 4px solid #007bff;
}

.avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
}

.user-info strong {
    font-size: 16px;
}

.user-info span {
    font-size: 14px;
    color: #666;
}

.card-body p {
    font-size: 14px;
    line-height: 1.6;
}

/* Scrollable notifications container */
.scrollable-notifications {
    max-height: 700px;
    /* Adjust height */
    overflow-y: auto;
    padding-right: 5px;
    /* para di magka-cut scrollbar */
}

.scrollable-notifications::-webkit-scrollbar {
    width: 6px;
}

.scrollable-notifications::-webkit-scrollbar-thumb {
    background-color: rgba(0, 0, 0, 0.2);
    border-radius: 10px;
}

.scrollable-notifications::-webkit-scrollbar-track {
    background: transparent;
}
</style>