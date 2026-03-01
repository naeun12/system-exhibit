<template>
    <div class="container-fluid g-0 bg-light vh-100 overflow-hidden">
        <div class="row g-0 h-100">

            <aside class="col-md-4 col-lg-3 bg-white border-end d-flex flex-column h-100 shadow-sm">
                <div class="p-4 border-bottom bg-white sticky-top">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h4 class="fw-bold text-dark mb-0">Messages</h4>
                        <button class="btn btn-light btn-sm rounded-circle shadow-sm">
                            <i class="bi bi-pencil-square text-primary"></i>
                        </button>
                    </div>
                    <div class="input-group input-group-sm bg-light rounded-pill border-0 px-2">
                        <span class="input-group-text bg-transparent border-0"><i
                                class="bi bi-search text-muted"></i></span>
                        <input type="text" class="form-control bg-transparent border-0 shadow-none"
                            placeholder="Search chats...">
                    </div>
                </div>

                <div class="flex-grow-1 overflow-auto custom-scrollbar p-2">
                    <div v-for="convo in conversations" :key="convo.conversation_id"
                        class="convo-item d-flex align-items-center gap-3 p-3 rounded-4 mb-1 transition-all"
                        :class="isActiveConversation(convo.conversation_id) ? 'active-chat shadow-sm' : 'hover-bg'"
                        @click.prevent="selectConversation(convo)">

                        <div class="position-relative flex-shrink-0">
                            <img :src="convo.receiver_profile ? `/${convo.receiver_profile}` : '/default-profile.png'"
                                class="rounded-circle border-2 border-white shadow-sm"
                                style="width: 52px; height: 52px; object-fit: cover;" />
                            <span v-if="convo.is_read === 0"
                                class="position-absolute top-0 start-100 translate-middle p-2 bg-danger border border-2 border-white rounded-circle shadow-sm animate__animated animate__pulse animate__infinite">
                            </span>
                        </div>

                        <div class="flex-grow-1 overflow-hidden">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h6 class="mb-0 fw-bold text-truncate"
                                    :class="isActiveConversation(convo.conversation_id) ? 'text-white' : 'text-dark'">
                                    {{ convo.receiver_name }}
                                </h6>
                                <small class="smaller"
                                    :class="isActiveConversation(convo.conversation_id) ? 'text-white-50' : 'text-muted'">
                                    {{ formatTime(convo.last_message_time) }}
                                </small>
                            </div>
                            <p class="mb-0 small text-truncate fw-medium"
                                :class="isActiveConversation(convo.conversation_id) ? 'text-white-50' : (convo.is_read === 0 ? 'text-dark fw-bold' : 'text-muted')">
                                {{ convo.last_message }}
                            </p>
                        </div>
                    </div>
                </div>
            </aside>

            <main class="col-md-8 col-lg-9 d-flex flex-column h-100 bg-white">

                <header
                    class="p-3 border-bottom bg-white d-flex align-items-center justify-content-between shadow-sm z-1">
                    <div class="d-flex align-items-center">
                        <div class="position-relative me-3">
                            <img :src="activeLandlord.profilePicUrl ? '/' + activeLandlord.profilePicUrl : '/default-profile.png'"
                                class="rounded-circle border" style="width: 45px; height: 45px; object-fit: cover;" />
                            
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark">
                                {{ activeLandlord.firstname ? activeLandlord.firstname + ' ' + activeLandlord.lastname :
                                'Select a conversation' }}
                            </h6>
                           
                        </div>
                    </div>
                   
                </header>

                <div ref="chatContainer" class="flex-grow-1 p-4 overflow-auto bg-chat custom-scrollbar">
                    <div v-for="msg in messages" :key="msg.id" class="d-flex mb-4"
                        :class="msg.senderID === currentUserID ? 'justify-content-end' : 'justify-content-start'">

                        <div class="max-w-75 d-flex flex-column"
                            :class="msg.senderID === currentUserID ? 'align-items-end' : 'align-items-start'">
                            <div class="message-bubble px-3 py-2 shadow-sm"
                                :class="msg.senderID === currentUserID ? 'bg-primary text-white sent' : 'bg-white text-dark received border'">
                                <p class="mb-0">{{ msg.message }}</p>
                            </div>
                            <small class="text-muted smaller mt-1 px-1">
                                {{ formatTime(msg.sentAt) }} <i v-if="msg.senderID === currentUserID"
                                    class="bi bi-check2-all text-primary ms-1"></i>
                            </small>
                        </div>

                    </div>
                </div>

                <footer class="p-3 bg-white border-top">
                    <div class="container-fluid">
                        <div class="row align-items-center g-2">
                            
                            <div class="col">
                                <div class="input-group">
                                    <input type="text" v-model="message"
                                        class="form-control border-0 bg-light rounded-pill px-4 shadow-none py-2"
                                        placeholder="Type your message..." @keyup.enter="pushMessage" />
                                </div>
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-primary rounded-pill px-4 shadow-sm fw-bold transition-all"
                                    @click="pushMessage" :disabled="!message.trim()">
                                    Send <i class="bi bi-send-fill ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </footer>

            </main>
        </div>
    </div>
</template>

<style scoped>
/* Scrollbar Styling */
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #e2e8f0;
    border-radius: 10px;
}

/* Chat Theme Background */
.bg-chat {
    background-color: #f8fafc;
    background-image: radial-gradient(#e2e8f0 0.5px, transparent 0.5px);
    background-size: 20px 20px;
}

/* Convo Items */
.convo-item {
    cursor: pointer;
    border: 1px solid transparent;
}

.hover-bg:hover {
    background-color: #f1f5f9;
}

.active-chat {
    background-color: #0d6efd !important;
    border-color: #0d6efd;
}

/* Message Bubbles */
.max-w-75 {
    max-width: 75%;
}

.message-bubble {
    border-radius: 1.2rem;
    position: relative;
    font-size: 0.95rem;
    line-height: 1.5;
}

.sent {
    border-bottom-right-radius: 0.2rem;
}

.received {
    border-bottom-left-radius: 0.2rem;
}

.smaller {
    font-size: 0.75rem;
}

.dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

.transition-all {
    transition: all 0.2s ease;
}

/* Pulse animation for unread dot */
@keyframes pulse {
    0% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
    }

    70% {
        transform: scale(1);
        box-shadow: 0 0 0 5px rgba(220, 53, 69, 0);
    }

    100% {
        transform: scale(0.95);
        box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
    }
}

.animate__pulse {
    animation: pulse 2s infinite;
}
</style>

<script>
import axios from 'axios';

export default {
    data() {
        return {
            landlordID: '',
            conversations: [],
            pollInterval: null,
            activeConversationID: null,
            messages: [],
            newMessage: '',
            message: '',
            tenantID: '',
            currentUserID: '',
            echoChannel: null,

            currentUserRole: '',
            activeLandlord: {
                firstname: '',
                lastname: '',
                profilePicUrl: ''
            },
        };
    },

    methods: {
        fetchConversations() {
            axios.get(`/api/tenant/conversations/${this.tenantID}`)
                .then(res => {
                    this.conversations = res.data;
                    this.subscribeToConversations();
                    if (!this.activeConversationID && this.conversations.length > 0) {
                        this.selectConversation(this.conversations[0]);
                    }
                }).catch(err => {
                    console.error("Failed to fetch conversations:", err);
                });

        },
        async selectConversation(convo) {
            this.activeConversationID = convo.conversation_id;
            this.activeLandlord = {
                firstname: convo.receiver_name.split(' ')[0] || '',
                lastname: convo.receiver_name.split(' ')[1] || '',
                profilePicUrl: convo.receiver_profile || 'default-profile.png',
                is_read: convo.is_read
            };
            this.fetchMessages(convo.conversation_id);
            const res = await axios.post(`/api/tenant/markasread/${this.activeConversationID}`);

            if (res.data.success) {
                convo.is_read = 1;
            } else {
                console.error("Failed to mark conversation as read");
            }

        },
        fetchMessages(conversationID) {
            axios.get(`/api/get/tenant/messages/${conversationID}`)
                .then(res => {
                    this.messages = res.data;

                    this.scrollToBottom();

                }).catch(err => {
                    console.error("Failed to fetch messages:", err);
                });

        },
        subscribeToConversations() {
            this.conversations.forEach(convo => {
                const channelName = `chat.${convo.conversation_id}`;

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
        pushMessage() {
            const trimmedMessage = this.message.trim();

            if (!trimmedMessage) return;

            axios.post('/api/tenant/messages', {
                conversationID: this.activeConversationID,
                message: trimmedMessage,
                senderID: this.tenantID,
                senderRole: 'tenant',
            })
                .then(() => {
                    this.fetchMessages(this.activeConversationID);
                    this.message = '';
                })
                .catch(err => {
                    console.error("❌ Failed to send message:", err);
                    alert("Failed to send message. Please try again.");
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

        const el = document.getElementById('tenantmessage');
        this.tenantID = el.getAttribute('data-tenant-id')?.trim();
        this.landlordID = el.getAttribute('data-landlord-id')?.trim();
        this.fetchConversations();
        // this.pollInterval = setInterval(() => {
        //     this.fetchConversations();
        // }, 2000);
        this.currentUserID = this.tenantID;
        this.currentUserRole = 'tenant';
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
