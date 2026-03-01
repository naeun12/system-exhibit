<template>
    <Loader ref="loader" />

    <div class="notifications-container p-4 bg-light min-vh-100">
        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
            <div class="d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 p-2 rounded-3 me-3">
                    <i class="bi bi-bell-fill text-warning fs-4"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0">Activity Feed</h3>
                    <p class="text-muted small mb-0">Keep track of tenant requests and system alerts</p>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold" @click="markAllAsRead"
                    :disabled="notifications.length === 0">
                    <i class="bi bi-check-all me-1"></i> Mark All Read
                </button>
                <button class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-bold" @click="clearAllNotifications"
                    :disabled="notifications.length === 0">
                    <i class="bi bi-eraser me-1"></i> Clear
                </button>
            </div>
        </div>

        <div class="notification-list mx-auto" style="max-width: 900px;">
            <div v-if="notifications.length === 0" class="text-center py-5 bg-white rounded-4 shadow-sm border">
                <i class="bi bi-mailbox display-1 text-muted opacity-25 d-block mb-3"></i>
                <h5 class="text-muted fw-bold">All caught up!</h5>
                <p class="text-muted small">New notifications will appear here as they arrive.</p>
            </div>

            <div v-for="notification in notifications" :key="notification.id"
                class="card border-0 shadow-sm mb-3 rounded-4 overflow-hidden position-relative transition-all hover-shadow"
                :class="!notification.readAt ? 'border-start border-4 border-primary' : 'border-start border-4 border-light opacity-75'">

                <div class="card-body p-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-secondary bg-opacity-10 d-flex align-items-center justify-content-center fw-bold text-secondary"
                                style="width: 48px; height: 48px;">
                                {{ notification.sender?.firstname?.charAt(0) || 'S' }}{{
                                    notification.sender?.lastname?.charAt(0) || 'Y' }}
                            </div>
                        </div>

                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <h6 class="mb-1 fw-bold text-dark">
                                    {{ notification.sender?.firstname }} {{ notification.sender?.lastname }}
                                    <span class="badge bg-light text-muted fw-normal ms-2 border">{{ notification.action
                                        }}</span>
                                </h6>
                                <small class="text-muted" style="font-size: 0.75rem;">
                                    {{ notification.created_at }}
                                </small>
                            </div>

                            <p class="text-dark mb-2 mt-1" style="font-size: 0.95rem;">{{ notification.message }}</p>

                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center small">
                                    <i v-if="notification.readAt" class="bi bi-check2-all text-success me-1"></i>
                                    <i v-else class="bi bi-dot text-primary fs-3 lh-1"></i>
                                    <span :class="notification.readAt ? 'text-muted' : 'text-primary fw-bold'">
                                        {{ notification.readAt ? 'Seen ' + notification.readAt : "New Update" }}
                                    </span>
                                </div>
                                <button class="btn btn-link btn-sm text-decoration-none fw-bold p-0"
                                    @click="markNotificationAsRead(notification.id)">
                                    View Details <i class="bi bi-chevron-right small"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="ismodalviewNotifications" class="modal fade show d-block" tabindex="-1"
            style="background-color: rgba(0, 0, 0, 0.6); backdrop-filter: blur(4px);">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-dark text-white border-0 py-3">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-info-circle me-2 text-info"></i> Notification Detail
                        </h5>
                        <button type="button" class="btn-close btn-close-white"
                            @click="ismodalviewNotifications = false"></button>
                    </div>
                    <div class="modal-body p-4 text-center">
                        <div class="mb-3">
                            <i class="bi bi-chat-left-quote fs-1 text-primary opacity-50"></i>
                        </div>
                        <h5 class="fw-bold mb-3">{{ selectedNotification.title || "Notification Update" }}</h5>
                        <p class="text-muted mb-4 fs-6">{{ selectedNotification.message }}</p>

                        <div class="bg-light p-3 rounded-3 d-inline-block w-100">
                            <div class="row small text-muted">
                                <div class="col-6 text-start">Status:</div>
                                <div class="col-6 text-end fw-bold">
                                    <span v-if="selectedNotification.readAt" class="text-success">Seen</span>
                                    <span v-else class="text-primary">New</span>
                                </div>
                                <div class="col-6 text-start">Timestamp:</div>
                                <div class="col-6 text-end fw-bold text-dark">{{ selectedNotification.created_at }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary w-100 rounded-3 fw-bold"
                            @click="ismodalviewNotifications = false">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <Modalconfirmation ref="modal" />
    </div>
</template>

<style scoped>
.transition-all {
    transition: all 0.3s ease;
}

.hover-shadow:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1) !important;
}

.cursor-pointer {
    cursor: pointer;
}

.badge {
    font-size: 0.75rem;
    letter-spacing: 0.5px;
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
            landlord_id: '',
            ismodalviewNotifications: false,
            selectedNotification: {},
        };
    },
    methods: {
        subscribeToNotifications() {
            if (this.hasSubscribed) return;
            this.hasSubscribed = true;

            this.receiverID = this.landlord_id;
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
                const response = await axios.get(`/get/notifications/landlord/${this.landlord_id}`);
                if (response.data.status === 'success') {
                    this.notifications = response.data.notifications;
                }
            } catch (error) {
                console.error(error);
            }
        },
        async markNotificationAsRead(id) {
            try {
                const res = await axios.post(`/mark/read/landlord/${id}`);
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
                await axios.post(`/notifications/mark-all-as-read`, { landlord_id: this.landlord_id }, {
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
                await axios.post(`/clear/notifications`, { landlord_id: this.landlord_id }, {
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
        const el = document.getElementById('notificationsLandlord');
        if (el) {
            this.landlord_id = el.getAttribute('data-landlord-id');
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