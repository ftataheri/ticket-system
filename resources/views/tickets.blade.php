<!DOCTYPE html>
<html>

<head>
    <title>Tickets</title>
</head>

<body class="bg-gray-100 min-h-screen p-10">

    <div id="app">
        <div
            v-if="user"
            class="bg-white rounded-xl shadow-md p-6 mb-6 flex justify-between items-center">

            <div>

                <h2 class="text-2xl font-bold text-gray-800">
                    Welcome @{{ user.name }}
                </h2>

                <p class="text-gray-500 mt-2">
                    Role: @{{ user.role }}
                </p>

            </div>

            <button
                @click="logout"
                class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg">
                Logout
            </button>

        </div>
        <button v-if="user && user.role === 'user'"
            @click="showCreateModal = true"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg mb-6 shadow">
            + Create New Ticket
        </button>

        <div v-if="showCreateModal">

            <div class="fixed inset-0 bg-black/50 flex items-center justify-center">

                <div
                    class="bg-white w-[450px] p-8 rounded-2xl shadow-2xl">

                    <h2 class="text-2xl font-bold mb-6">
                        Create Ticket
                    </h2>

                    <form @submit.prevent="createTicket">

                        <input
                            v-model="form.title"
                            type="text"
                            placeholder="Title"
                            class="w-full border rounded-lg p-3 mb-4">

                        <textarea
                            v-model="form.description"
                            placeholder="Description"
                            class="w-full border rounded-lg p-3 mb-4"></textarea>

                        <label class="block mb-2 font-medium">

                            Attachment
                            <span class="text-red-500">*</span>

                        </label>

                        <input
                            ref="attachmentInput"
                            type="file"
                            @change="handleFileUpload"
                            class="mb-4">

                        <div
                            v-if="fileNotification.show"
                            class="bg-red-600 text-white p-3 rounded-lg mb-4">
                            @{{ fileNotification.message }}
                        </div>

                        <div class="flex gap-3">

                            <button
                                type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg">
                                Submit
                            </button>

                            <button
                                type="button"
                                @click="showCreateModal = false"
                                class="bg-gray-300 hover:bg-gray-400 px-5 py-2 rounded-lg">
                                Cancel
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

        <div
            v-if="notification.show"
            :class="
                notification.type === 'success'
                    ? 'bg-green-600'
                    : 'bg-red-600'
            "
            class="
                text-white
                p-4
                rounded-lg
                mb-6
            ">

            @{{ notification.message }}

        </div>
        <div
            v-for="ticket in tickets"
            :key="ticket.id"
            class="bg-white rounded-xl shadow-md p-6 mb-5">

            <div class="flex justify-between items-start">

                <div>

                    <h3 class="text-xl font-bold text-gray-800">
                        @{{ ticket.title }}
                    </h3>

                    <p class="text-gray-600 mt-3">
                        @{{ ticket.description }}
                    </p>

                </div>

                <span
                    class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                    @{{ ticket.status }}
                </span>

            </div>

            <div
                v-if="user && (user.role === 'admin_level_1' || user.role === 'admin_level_2')"
                class="mt-5 flex gap-3">

                <button
                    @click="approveTicket(ticket.id)"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                    Approve
                </button>

                <button
                    @click="rejectTicket(ticket.id)"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                    Reject
                </button>

            </div>

        </div>

    </div>
    <script src="assets/libs/vue.global.js"></script>
    <script src="assets/libs/axios.min.js"></script>
    <script src="assets/libs/tailwind_css_3_4.17"></script>
    <script src="assets/js/tickets.js"></script>


</body>

</html>