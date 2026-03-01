<template>
    <Loader ref="loader" />

    <div class="container-fluid vh-100 bg-light p-0 overflow-hidden">
        <div class="row g-0 h-100">
            <div class="col-md-3 bg-white border-end d-flex flex-column h-100 shadow-sm">
                <div class="p-3 border-bottom bg-info bg-opacity-10">
                    <h5 class="fw-bold text-dark mb-0 d-flex align-items-center">
                        <i class="bi bi-chat-left-text-fill text-info me-2"></i> Messages
                    </h5>
                </div>

                <div class="p-2 border-bottom">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-light border-0"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control bg-light border-0 shadow-none"
                            placeholder="Search conversations...">
                    </div>
                </div>

                <div class="flex-grow-1 overflow-auto p-2 list-unstyled">
                    <div v-for="convo in conversations" :key="convo.conversation_id"
                        class="p-3 mb-2 rounded-3 cursor-pointer transition-all border shadow-sm position-relative"
                        :class="convo.is_read === 0 ? 'bg-primary text-white border-primary' : 'bg-white text-dark border-light'"
                        @click.prevent="selectConversation(convo)" style="cursor: pointer;">

                        <div class="d-flex align-items-center gap-3">
                            <div class="position-relative">
                                <img :src="convo.receiver_profile || 'default-profile.png'"
                                    class="rounded-circle border border-2 border-white shadow-sm"
                                    style="width: 45px; height: 45px; object-fit: cover;" />
                                <span v-if="convo.is_read === 0"
                                    class="position-absolute bottom-0 end-0 p-1 bg-danger border border-2 border-white rounded-circle"></span>
                            </div>

                            <div class="flex-grow-1 overflow-hidden">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 fw-bold text-truncate" style="font-size: 0.95rem;">{{
                                        convo.receiver_name }}</h6>
                                </div>
                                <p class="mb-0 small text-truncate opacity-75" style="font-size: 0.85rem;">
                                    {{ convo.last_message }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-9 d-flex flex-column h-100 bg-white shadow-inner">
                <div class="p-3 bg-white border-bottom d-flex align-items-center justify-content-between shadow-sm z-1">
                    <div class="d-flex align-items-center">
                        <img :src="activeLandlord.profilePicUrl" class="rounded-circle me-3 border shadow-sm"
                            style="width: 45px; height: 45px; object-fit: cover;" />
                        <div>
                            <h6 class="mb-0 fw-bold">
                                {{ activeLandlord.firstname ? activeLandlord.firstname + ' ' + activeLandlord.lastname :
                                'Select a tenant' }}
                            </h6>
                            <span class="badge bg-success-subtle text-success border border-success px-2 py-1"
                                style="font-size: 0.7rem;">
                              TENANT
                            </span>
                        </div>
                    </div>
                   
                </div>

                <div ref="chatContainer" class="flex-grow-1 overflow-auto p-4 bg-light"
                    style="background-image: url('https://www.transparenttextures.com/patterns/cubes.png');">
                    <div v-for="msg in messages" :key="msg.id" class="mb-4 d-flex"
                        :class="msg.senderID === currentUserID ? 'justify-content-end' : 'justify-content-start'">

                        <div class="max-width-70 shadow-sm p-3 position-relative" :class="msg.senderID === currentUserID
                            ? 'bg-primary text-white rounded-4 rounded-bottom-end-0'
                            : 'bg-white text-dark rounded-4 rounded-bottom-start-0 border'"
                            style="max-width: 65%;">

                            <p class="mb-1 fw-medium" style="line-height: 1.4;">{{ msg.message }}</p>

                            <div class="d-flex align-items-center justify-content-end gap-1 opacity-75"
                                style="font-size: 0.7rem;">
                                <span>{{ formatTime(msg.sentAt) }}</span>
                                <i v-if="msg.senderID === currentUserID" class="bi bi-check2-all text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-3 bg-white border-top shadow-lg">
                    <div class="input-group bg-light rounded-pill p-1 border">
                       
                        <input type="text" v-model="message" class="form-control bg-light border-0 shadow-none px-3"
                            placeholder="Type your message here..." @keyup.enter="pushMessage" />
                        <button class="btn btn-info text-white rounded-pill px-4 fw-bold shadow-sm"
                            @click="pushMessage">
                            SEND <i class="bi bi-send-fill ms-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.transition-all {
    transition: all 0.2s ease-in-out;
}

.cursor-pointer {
    cursor: pointer;
}

.max-width-70 {
    max-width: 70%;
}

.shadow-inner {
    box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.05);
}

/* Rounded corners for bubble tails */
.rounded-bottom-end-0 {
    border-bottom-right-radius: 0 !important;
}

.rounded-bottom-start-0 {
    border-bottom-left-radius: 0 !important;
}
</style>

<script>
import axios from 'axios';
import Loader from '@/components/loader.vue';

export default {
    components: {
        Loader,


    },
    data() {
        return {
            landlordID: '',
            conversations: [],
            pollInterval: null,
            activeConversationID: null,
            messages: [],
            message: '',
            newMessage: '',

            tenantID: '',
            currentUserID: '',
            currentUserRole: '',
            echoChannel: null,

            activeConversationID: null,
            activeLandlord: {
                firstname: '',
                lastname: '',
                profilePicUrl: ''
            },
        };
    },

    methods: {
        fetchConversations() {
            this.$refs.loader.loading = true;

            axios.get(`/api/landlord/conversations/${this.landlordID}`)
                .then(res => {
                    this.conversations = res.data;
                    this.subscribeToConversations();
                    if (!this.activeConversationID && this.conversations.length > 0) {
                        this.selectConversation(this.conversations[0]);
                    }

                }).catch(err => {
                    console.error("Failed to fetch conversations:", err);
                }).finally(() => {
                    this.$refs.loader.loading = false;
                });

        },
        async selectConversation(convo) {


            this.activeConversationID = convo.conversation_id;
            this.activeLandlord = {
                firstname: convo.receiver_name.split(' ')[0] || '',
                lastname: convo.receiver_name.split(' ')[1] || '',
                profilePicUrl: convo.receiver_profile,
                is_read: convo.is_read
            };
            this.fetchMessages(convo.conversation_id);
            if (this.messagePollInterval) {
                clearInterval(this.messagePollInterval);
            }
            const res = await axios.post(`/api/landlord/markasread/${this.activeConversationID}`);

            if (res.data.success) {
                convo.is_read = 1;
            } else {
                console.error("Failed to mark conversation as read");
            }

        },
        fetchMessages(conversationID) {
            this.$refs.loader.loading = true;

            axios.get(`/api/get/landlord/messages/${conversationID}`)
                .then(res => {
                    this.messages = res.data;
                    this.scrollToBottom(); // 👈 auto scroll here

                }).catch(err => {
                    console.error("Failed to fetch messages:", err);
                }).finally()
            {
                this.$refs.loader.loading = false;

            };
        },

        pushMessage() {
            const trimmedMessage = this.message.trim();
            this.$refs.loader.loading = true;

            if (!trimmedMessage) return;

            axios.post('/api/landlord/messages', {
                conversationID: this.activeConversationID,
                message: trimmedMessage,
                senderID: this.landlordID,
                senderRole: 'landlord',
            })
                .then(() => {
                    this.fetchMessages(this.activeConversationID);
                    this.message = '';
                })
                .catch(err => {
                    console.error("❌ Failed to send message:", err);
                    alert("Failed to send message. Please try again.");
                }).finally()
            {
                this.$refs.loader.loading = false;

            };
        },
        subscribeToConversations() {
            this.conversations.forEach(convo => {
                const channelName = `chat.${convo.conversation_id}`;
                console.log(channelName);

                window.Echo.private(channelName)
                    .subscribed(() => {
                    })
                    .listen('.message.sent', (e) => {

                        // Check if this message is for the currently active conversation
                        if (this.activeConversationID == e.message.conversationID) {
                            this.messages.push(e.message);
                            this.scrollToBottom();
                        } else {
                            // Optional: update unread badge or notification
                            console.log(`🔔 New message in another conversation: ${e.message.conversationID}`);
                        }
                    })
                    .error((err) => {
                        console.error(`❌ Subscription error for ${channelName}:`, err);
                    });
            });
        },


        isActiveConversation(id) {
            return this.activeConversationID === id;
        },

        formatTime(datetime) {
            return new Date(datetime).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        },

        formatRole(role) {
            return role.charAt(0).toUpperCase() + role.slice(1);
        },
        scrollToBottom() {
            this.$nextTick(() => {
                const container = this.$refs.chatContainer;
                if (container) {
                    container.scrollTop = container.scrollHeight;
                }
            });
        }
    },

    mounted() {
        const container = document.getElementById('MessagingCenter');
        if (container) {
            this.landlordID = container.getAttribute('landlord_id');
            this.fetchConversations();

        } else {
            console.error("MessagingCenter container not found");
        }
        this.tenantID = localStorage.getItem("tenant_id") || 'your-default-id';
        this.currentUserID = this.landlordID;
        this.currentUserRole = 'landlord';
    },


};

</script>

<style scoped>
.list-group-item.active {
    background-color: #e7f1ff;
    border-left: 4px solid #0d6efd;
    font-weight: 500;
}

.transition {
    transition: background-color 0.2s ease-in-out;
}

::-webkit-scrollbar {
    width: 6px;
}

::-webkit-scrollbar-thumb {
    background-color: #adb5bd;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background-color: #868e96;
}
</style>
